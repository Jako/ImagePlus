<?php
/**
 * Thumbnail
 *
 * @package imageplus
 * @subpackage helper
 */

namespace TreehillStudio\ImagePlus\Helper;

use Imagick;
use modX;
use Throwable;
use xPDO;

/**
 * Create the thumbnail of an image with as little memory as possible
 *
 * The image is given as path of a local file or as file contents. Imagick is preferred, GD is used if the needed
 * memory is available and the embedded EXIF thumbnail of a JPEG image is the last fallback.
 */
class Thumbnail
{
    /** @var int The memory Imagick may use before it uses the disk cache */
    const IMAGICK_MEMORY = 134217728;

    /** @var modX */
    private $modx;

    /**
     * @param modX $modx
     */
    public function __construct(modX $modx)
    {
        $this->modx = $modx;
    }

    /**
     * Calculate the thumbnail size, that fits into the requested size without upscaling
     *
     * @param int $sourceWidth
     * @param int $sourceHeight
     * @param int $width
     * @param int $height
     * @return array{width: int, height: int}
     */
    public static function getTargetSize(int $sourceWidth, int $sourceHeight, int $width, int $height): array
    {
        $scales = [1];
        if ($width) {
            $scales[] = $width / $sourceWidth;
        }
        if ($height) {
            $scales[] = $height / $sourceHeight;
        }
        $scale = min($scales);
        return [
            'width' => max(1, (int)round($sourceWidth * $scale)),
            'height' => max(1, (int)round($sourceHeight * $scale)),
        ];
    }

    /**
     * Create the thumbnail with Imagick. The memory of Imagick is not counted in the PHP memory_limit,
     * and JPEG images are decoded at a reduced size.
     *
     * @param string|null $path
     * @param string|null $content
     * @param int $targetWidth
     * @param int $targetHeight
     * @param string $outputExtension
     * @return string|null
     */
    public function createWithImagick(?string $path, ?string $content, int $targetWidth, int $targetHeight, string $outputExtension): ?string
    {
        try {
            // Use the disk cache of ImageMagick instead of using too much memory
            Imagick::setResourceLimit(Imagick::RESOURCETYPE_MEMORY, self::IMAGICK_MEMORY);
            $image = new Imagick();
            // Let libjpeg decode the image at the smallest scale that is still large enough. The image could be
            // rotated by autoOrient, so the larger side is used for both sides.
            $decodeSize = max($targetWidth, $targetHeight) * 2;
            $image->setOption('jpeg:size', $decodeSize . 'x' . $decodeSize);
            if ($path) {
                // Read only the first frame of animated images
                $image->readImage($path . '[0]');
            } else {
                $image->readImageBlob($content);
                $image->setFirstIterator();
                $image = $image->getImage();
            }
            if (method_exists($image, 'autoOrient')) {
                $image->autoOrient();
            }
            // resizeImage is about four times faster than thumbnailImage and keeps the transparency of the image,
            // thumbnailImage makes transparent areas more opaque. The metadata is removed with stripImage below.
            $image->resizeImage($targetWidth, $targetHeight, Imagick::FILTER_LANCZOS, 1);
            if ($outputExtension === 'jpg') {
                $image->setImageFormat('jpeg');
                $image->setImageCompressionQuality(85);
            } else {
                $image->setImageFormat('png');
            }
            $image->stripImage();
            $thumbnail = $image->getImageBlob();
            $image->clear();
            return $thumbnail ?: null;
        } catch (Throwable $e) {
            $this->modx->log(xPDO::LOG_LEVEL_ERROR, 'Imagick could not create the thumbnail: ' . $e->getMessage(), '', 'ImagePlusImageThumbnailProcessor');
            return null;
        }
    }

    /**
     * Create the thumbnail with GD, if the needed memory is available
     *
     * @param string|null $path
     * @param string|null $content
     * @param array $imageSize
     * @param int $fileSize
     * @param int $targetWidth
     * @param int $targetHeight
     * @param string $outputExtension
     * @param int $orientation The EXIF orientation of the image
     * @return string|null
     */
    public function createWithGd(?string $path, ?string $content, array $imageSize, int $fileSize, int $targetWidth, int $targetHeight, string $outputExtension, int $orientation = 1): ?string
    {
        $header = $path ? (string)file_get_contents($path, false, null, 0, 32) : substr($content, 0, 32);
        $memoryNeeded = ImageMemory::estimate($imageSize, $fileSize, ImageMemory::getPngColorType($header), $outputExtension, $targetWidth, $targetHeight, $content !== null);
        if (ImageOrientation::isRotated($orientation)) {
            // The rotated image is a copy of the image
            $memoryNeeded += $imageSize[0] * $imageSize[1] * 4;
        }
        if (!ImageMemory::reserve($memoryNeeded)) {
            return null;
        }

        $sourceImage = $path ? self::createGdImageFromFile($path, $imageSize['mime']) : @imagecreatefromstring($content);
        if (!$sourceImage) {
            return null;
        }
        $sourceImage = ImageOrientation::apply($sourceImage, $orientation);
        $targetImage = imagecreatetruecolor($targetWidth, $targetHeight);
        if ($outputExtension === 'png') {
            imagealphablending($targetImage, false);
            imagesavealpha($targetImage, true);
            imagefill($targetImage, 0, 0, imagecolorallocatealpha($targetImage, 0, 0, 0, 127));
        }
        imagecopyresampled($targetImage, $sourceImage, 0, 0, 0, 0, $targetWidth, $targetHeight, imagesx($sourceImage), imagesy($sourceImage));
        // The image memory is released with unset (imagedestroy has no effect since PHP 8 and is deprecated since PHP 8.5)
        unset($sourceImage);

        ob_start();
        if ($outputExtension === 'jpg') {
            imagejpeg($targetImage, null, 85);
        } else {
            imagepng($targetImage);
        }
        $thumbnail = ob_get_clean();
        unset($targetImage);
        return $thumbnail ?: null;
    }

    /**
     * Create a GD image directly from a file, without reading the file contents into a string
     *
     * @param string $path
     * @param string $mime
     * @return resource|GdImage|false
     */
    private static function createGdImageFromFile(string $path, string $mime)
    {
        return match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/gif' => @imagecreatefromgif($path),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            'image/avif' => function_exists('imagecreatefromavif') ? @imagecreatefromavif($path) : false,
            default => false,
        };
    }

    /**
     * Get the thumbnail that is embedded in the EXIF data of a JPEG image
     *
     * @param string|null $path
     * @param string|null $content
     * @param int $orientation The EXIF orientation of the image, the embedded thumbnail has the same orientation
     * @return string|null
     */
    public function createFromExif(?string $path, ?string $content, int $orientation = 1): ?string
    {
        if (!function_exists('exif_thumbnail')) {
            return null;
        }
        if ($path) {
            $thumbnail = @exif_thumbnail($path);
        } else {
            $stream = fopen('php://memory', 'r+b');
            fwrite($stream, $content);
            rewind($stream);
            $thumbnail = @exif_thumbnail($stream);
            fclose($stream);
        }
        if ($thumbnail && $orientation !== 1) {
            $image = @imagecreatefromstring($thumbnail);
            if ($image) {
                $image = ImageOrientation::apply($image, $orientation);
                ob_start();
                imagejpeg($image, null, 85);
                $thumbnail = ob_get_clean();
                unset($image);
            }
        }
        return $thumbnail ?: null;
    }
}
