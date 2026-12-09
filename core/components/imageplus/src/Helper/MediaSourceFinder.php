<?php
/**
 * Media source finder
 *
 * @package imageplus
 * @subpackage helper
 */

namespace TreehillStudio\ImagePlus\Helper;

use modMediaSource;
use modX;
use PDO;
use TreehillStudio\ImagePlus\ImagePlus;

/**
 * Find the media source, that contains an image, if the media source is unknown (i.e. in a grid column)
 */
class MediaSourceFinder
{
    /** @var modX */
    private $modx;

    /** @var ImagePlus */
    private $imageplus;

    /**
     * @param modX $modx
     * @param ImagePlus $imageplus
     */
    public function __construct(modX $modx, ImagePlus $imageplus)
    {
        $this->modx = $modx;
        $this->imageplus = $imageplus;
    }

    /**
     * Find the media source, that contains the image: The media sources of the Image+ template variables and the
     * default media source are searched first, then all other media sources (i.e. the media source of a MIGX field).
     * Remote media sources can't be searched, so the media source of the Image+ template variables is used, if they
     * have only one.
     *
     * @param string $src
     * @return int
     */
    public function find(string $src): int
    {
        $defaultSourceId = (int)$this->modx->getOption('default_media_source');
        $src = ltrim($src, '/');
        if ($src === '' || str_contains($src, "\0") || preg_match('#(^|[/\\\\])\.\.([/\\\\]|$)#', $src)) {
            return $defaultSourceId;
        }

        $tvSourceIds = array_values(array_diff($this->imageplus->getTvSourceIds(), [$defaultSourceId]));
        $searchIds = array_merge($tvSourceIds, [$defaultSourceId]);
        $searchIds = array_merge($searchIds, array_diff($this->getSourceIds(), $searchIds));

        $this->modx->loadClass('sources.modMediaSource');
        foreach ($searchIds as $sourceId) {
            $source = modMediaSource::getDefaultSource($this->modx, $sourceId, false);
            if (!$source || !$source->getWorkingContext()) {
                continue;
            }
            $source->initialize();
            $path = $source->getBasePath($src) . $src;
            if ($path !== $src && is_file($path)) {
                return $sourceId;
            }
        }
        return (count($tvSourceIds) === 1) ? $tvSourceIds[0] : $defaultSourceId;
    }

    /**
     * Get the ids of all media sources
     *
     * @return int[]
     */
    private function getSourceIds(): array
    {
        $c = $this->modx->newQuery('sources.modMediaSource');
        $c->select('id');
        $ids = ($c->prepare() && $c->stmt->execute()) ? $c->stmt->fetchAll(PDO::FETCH_COLUMN) : [];
        return array_map('intval', $ids);
    }
}
