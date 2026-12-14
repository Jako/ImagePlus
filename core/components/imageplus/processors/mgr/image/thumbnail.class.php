<?php
/**
 * Image thumbnail processor
 *
 * Creates small thumbnails for the template variable preview with as little memory as possible:
 * - Generated thumbnails are cached and revalidated with an ETag
 * - Imagick is used if available, JPEG images are decoded at a reduced size
 * - GD is only used if the needed memory is available, the image is read from the file and not from a string
 * - The embedded EXIF thumbnail of a JPEG image is used if GD has not enough memory
 * - A placeholder is shown if no thumbnail can be created
 *
 * @package imageplus
 * @subpackage processors
 */

use TreehillStudio\ImagePlus\Helper\ImageOrientation;
use TreehillStudio\ImagePlus\Helper\MediaSourceFinder;
use TreehillStudio\ImagePlus\Helper\Thumbnail;
use TreehillStudio\ImagePlus\Processors\Processor;

class ImagePlusImageThumbnailProcessor extends Processor
{
    /** @var string Changing the version invalidates all cached thumbnails */
    const CACHE_VERSION = '3';

    /** @var int The maximum width/height of a thumbnail */
    const MAX_SIZE = 2000;

    /**
     * {@inheritDoc}
     */
    public function process()
    {
        // Don't block the parallel thumbnail requests of the preview with the session lock
        @session_write_close();

        $width = min(self::MAX_SIZE, max(0, (int)$this->getProperty('w', 0)));
        $height = min(self::MAX_SIZE, max(0, (int)$this->getProperty('h', 0)));
        if (!$width && !$height) {
            $width = 100;
        }

        $src = $this->prepareSrc((string)$this->getProperty('src'));
        $extension = strtolower(pathinfo($src, PATHINFO_EXTENSION));
        if ($src === '' || !in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'], true)) {
            $this->outputPlaceholder();
        }

        if (!$this->getSource() || !$this->source->checkPolicy('view')) {
            $this->outputPlaceholder();
        }

        // Prefer the local file, so that the file contents don't have to be held in memory
        $path = $this->source->getBasePath($src) . $src;
        $content = null;
        if ($path !== $src && is_file($path) && is_readable($path)) {
            $modified = filemtime($path);
            $fileSize = filesize($path);
        } else {
            $path = null;
            /** @var bool|array $object */
            $object = $this->source->getObjectContents($src);
            $content = (is_array($object) && isset($object['content'])) ? (string)$object['content'] : '';
            if ($content === '') {
                $this->outputPlaceholder();
            }
            $modified = $object['last_modified'] ?? '';
            $fileSize = strlen($content);
        }

        // JPEG images stay JPEG, all others become PNG to keep the transparency
        $outputExtension = in_array($extension, ['jpg', 'jpeg'], true) ? 'jpg' : 'png';
        $cacheKey = md5(implode('|', [self::CACHE_VERSION, $this->source->get('id'), $src, $modified, $fileSize, $width, $height]));
        $etag = '"' . $cacheKey . '"';
        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) {
            http_response_code(304);
            header('ETag: ' . $etag);
            exit;
        }

        $cacheFile = $this->modx->getCachePath() . 'imageplus/thumbnails/' . substr($cacheKey, 0, 2) . '/' . $cacheKey . '.' . $outputExtension;
        if (is_file($cacheFile)) {
            $this->output(file_get_contents($cacheFile), $outputExtension, $etag);
        }

        $imageSize = $path ? @getimagesize($path) : @getimagesizefromstring($content);
        if (!$imageSize || empty($imageSize[0]) || empty($imageSize[1])) {
            $this->outputPlaceholder();
        }
        // The thumbnail shows the upright image, the width and the height of a rotated image are swapped
        $orientation = 1;
        if ($imageSize['mime'] === 'image/jpeg') {
            $orientation = ImageOrientation::get($path ? (string)file_get_contents($path, false, null, 0, ImageOrientation::HEADER_LENGTH) : substr($content, 0, ImageOrientation::HEADER_LENGTH));
        }
        $isRotated = ImageOrientation::isRotated($orientation);
        $sourceWidth = $isRotated ? $imageSize[1] : $imageSize[0];
        $sourceHeight = $isRotated ? $imageSize[0] : $imageSize[1];
        $targetSize = Thumbnail::getTargetSize($sourceWidth, $sourceHeight, $width, $height);

        $renderer = new Thumbnail($this->modx);
        $thumbnail = null;
        // Imagick without autoOrient can't create the upright thumbnail of a rotated image, GD rotates it instead
        if (extension_loaded('imagick') && ($orientation === 1 || method_exists('Imagick', 'autoOrient'))) {
            $thumbnail = $renderer->createWithImagick($path, $content, $targetSize['width'], $targetSize['height'], $outputExtension);
        }
        if ($thumbnail === null) {
            $thumbnail = $renderer->createWithGd($path, $content, $imageSize, $fileSize, $targetSize['width'], $targetSize['height'], $outputExtension, $orientation);
        }
        if ($thumbnail === null && $imageSize['mime'] === 'image/jpeg') {
            $thumbnail = $renderer->createFromExif($path, $content, $orientation);
            if ($thumbnail !== null) {
                // The embedded EXIF thumbnail is only a fallback, so it is not cached and has no ETag
                $this->output($thumbnail, 'jpg');
            }
        }
        if ($thumbnail === null) {
            $this->modx->log(xPDO::LOG_LEVEL_ERROR, 'Not enough memory to create a thumbnail of ' . $src . ' (' . $imageSize[0] . 'x' . $imageSize[1] . ')', '', 'ImagePlusImageThumbnailProcessor');
            $this->outputPlaceholder();
        }

        $this->modx->getCacheManager()->writeFile($cacheFile, $thumbnail);
        $this->output($thumbnail, $outputExtension, $etag);
    }

    /**
     * Get the media source of the image. Without a media source in the request, the media source is searched, because
     * the grid column renderer doesn't know the template variable of the image.
     *
     * @return modMediaSource|null
     */
    protected function getSource()
    {
        if (!$this->source && (string)$this->getProperty('source', '') === '') {
            $this->setProperty('source', (new MediaSourceFinder($this->modx, $this->imageplus))->find(rawurldecode((string)$this->getProperty('src'))));
        }
        return parent::getSource();
    }

    /**
     * Output the thumbnail and stop the request
     *
     * @param string $thumbnail
     * @param string $extension
     * @param string|null $etag Without an ETag, the thumbnail is not cached by the browser
     */
    private function output(string $thumbnail, string $extension, ?string $etag = null)
    {
        header('Content-Type: ' . ($extension === 'jpg' ? 'image/jpeg' : 'image/png'));
        header('Content-Length: ' . strlen($thumbnail));
        if ($etag !== null) {
            header('Cache-Control: private, no-cache');
            header('ETag: ' . $etag);
        } else {
            header('Cache-Control: no-store');
        }
        echo $thumbnail;
        exit;
    }

    /**
     * Output a placeholder image and stop the request
     */
    private function outputPlaceholder()
    {
        $placeholder = '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="75" viewBox="0 0 100 75">' .
            '<rect width="100" height="75" fill="#e4e4e4"/>' .
            '<path d="M30 55l15-18 10 12 7-8 10 14z" fill="#b4b4b4"/>' .
            '<circle cx="62" cy="27" r="5" fill="#b4b4b4"/>' .
            '</svg>';
        header('Content-Type: image/svg+xml');
        header('Content-Length: ' . strlen($placeholder));
        header('Cache-Control: no-store');
        echo $placeholder;
        exit;
    }
}

return 'ImagePlusImageThumbnailProcessor';
