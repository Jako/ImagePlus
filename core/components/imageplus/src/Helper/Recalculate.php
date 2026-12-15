<?php
/**
 * Recalculate
 *
 * @package imageplus
 * @subpackage helper
 */

namespace TreehillStudio\ImagePlus\Helper;

use modTemplateVar;
use modTemplateVarResource;
use modX;
use TreehillStudio\ImagePlus\ImagePlus;
use xPDO;

/**
 * Recalculate the image crops in the values of the Image+ template variables after the image crops input option changed
 *
 * The target size of a stored image crop is replaced by the size of the image crop in the input option. If the aspect
 * ratio of the image crop changed, the image crop is skipped by default, because the crop area doesn't fit. Without
 * skipping, the crop area is trimmed to the new aspect ratio and keeps its center. The crop file of the changed image
 * crop is created again. The old crop files stay in the crop folder, the cleanup removes them.
 * Image crops, that are not in the input option anymore, and image crops without a stored crop area are skipped.
 *
 * In dry run mode, nothing is saved or created and the changes are only reported. The messages are logged in
 * core/cache/logs/imageplus_recalculate.log.
 */
class Recalculate
{
    /**
     * A reference to the modX instance
     * @var modX $modx
     */
    protected $modx;

    /**
     * A reference to the ImagePlus instance
     * @var ImagePlus $imageplus
     */
    protected $imageplus;

    /**
     * Report the changes without saving them
     * @var bool $dryRun
     */
    protected $dryRun;

    /**
     * The collected log messages
     * @var array $messages
     */
    protected $messages = [];

    /**
     * Recalculate constructor
     *
     * @param modX $modx A reference to the modX instance.
     * @param bool $dryRun Report the changes without saving them.
     */
    public function __construct(modX &$modx, bool $dryRun = true)
    {
        $this->modx =& $modx;
        $this->dryRun = $dryRun;

        $corePath = $this->modx->getOption('imageplus.core_path', null, $this->modx->getOption('core_path') . 'components/imageplus/');
        $this->imageplus = $this->modx->getService('imageplus', 'ImagePlus', $corePath . 'model/imageplus/', [
            'core_path' => $corePath
        ]);
    }

    /**
     * Recalculate the image crops in the values of the Image+ template variables.
     *
     * @param string[] $tvs The names or ids of the template variables, all Image+ template variables by default
     * @param string[] $cropKeys The keys of the image crops, all image crops by default
     * @param int $limit The maximum number of values to change, 0 for all. Unchanged values don't count, so a next run continues.
     * @param bool $skipWrongRatio Skip the image crops with a crop area in another aspect ratio, otherwise the crop area is trimmed
     * @return void
     */
    public function run(array $tvs = [], array $cropKeys = [], int $limit = 0, bool $skipWrongRatio = true)
    {
        $c = $this->modx->newQuery('modTemplateVar', ['type' => 'imageplus']);
        if ($tvs) {
            $c->andCondition([
                'id:IN' => array_filter(array_map('intval', $tvs)) ?: [0],
                'OR:name:IN' => $tvs,
            ]);
        }
        $countValues = 0;
        $countCrops = 0;
        $countErrors = 0;
        $countSkipped = 0;
        $countFiles = 0;
        $tvSources = [];

        /** @var modTemplateVar[] $templateVars */
        $templateVars = $this->modx->getIterator('modTemplateVar', $c);
        $found = false;
        foreach ($templateVars as $tv) {
            $found = true;
            $properties = $tv->get('input_properties');
            $sizes = $this->imageplus->parseCropSizes((is_array($properties)) ? ($properties['sizes'] ?? '') : '');
            if (empty($sizes)) {
                $sizes = $this->imageplus->getDefaultCropSizes();
            }
            $format = ImageCrop::getTVFormat($properties);

            $q = $this->modx->newQuery('modTemplateVarResource');
            $q->leftJoin('modResource', 'Resource', ['Resource.id = modTemplateVarResource.contentid']);
            $q->select($this->modx->getSelectColumns('modTemplateVarResource', 'modTemplateVarResource'));
            $q->select(['context_key' => 'Resource.context_key']);
            $q->where(['tmplvarid' => $tv->get('id')]);
            /** @var modTemplateVarResource[] $tvResources */
            $tvResources = $this->modx->getIterator('modTemplateVarResource', $q);
            foreach ($tvResources as $tvResource) {
                if ($limit && $countValues >= $limit) {
                    break 2;
                }
                $oldValue = (string)$tvResource->get('value');
                $value = json_decode($oldValue, true);
                if (!is_array($value) || empty($value['image']) || empty($value['sizes']) || !is_array($value['sizes'])) {
                    continue;
                }
                $tvName = 'the template variable "' . $tv->get('name') . '" (' . $tv->get('id') . ') in the resource ' . $tvResource->get('contentid');

                // The media source of the template variable depends on the context of the resource
                $contextKey = $tvResource->get('context_key') ?: 'web';
                $sourceKey = $tv->get('id') . '-' . $contextKey;
                if (!array_key_exists($sourceKey, $tvSources)) {
                    $source = $tv->getSource($contextKey);
                    if ($source) {
                        $source->initialize();
                    }
                    $tvSources[$sourceKey] = $source ?: null;
                }
                $source = $tvSources[$sourceKey];
                if (!$source) {
                    $this->log(xPDO::LOG_LEVEL_ERROR, 'The media source of ' . $tvName . ' does not exist.');
                    $countErrors++;
                    continue;
                }

                $changed = 0;
                $imageCrop = new ImageCrop($this->modx, $this->imageplus);
                foreach ($value['sizes'] as $key => $size) {
                    if (!is_array($size) || !isset($sizes[$key]) || !is_array($sizes[$key]) || ($cropKeys && !in_array((string)$key, $cropKeys, true))) {
                        continue;
                    }
                    $cropName = 'the image crop "' . $key . '" of ' . $tvName;
                    $new = $this->getNewCrop($size, self::parseSize($sizes[$key]), $skipWrongRatio);
                    if (!$new) {
                        continue;
                    }
                    if (!empty($new['skipped'])) {
                        $this->log(xPDO::LOG_LEVEL_WARN, 'Skipped ' . $cropName . ', the crop area ' . $new['old']['cropWidth'] . 'x' . $new['old']['cropHeight'] . ' has another aspect ratio than the image crop. Image: ' . $value['image']);
                        $countSkipped++;
                        continue;
                    }
                    $description = $new['old']['cropWidth'] . 'x' . $new['old']['cropHeight'] . ' at ' . $new['old']['x'] . ',' . $new['old']['y'] .
                        ' to ' . $new['crop']['cropWidth'] . 'x' . $new['crop']['cropHeight'] . ' at ' . $new['crop']['x'] . ',' . $new['crop']['y'] .
                        ', target size ' . $new['old']['targetWidth'] . 'x' . $new['old']['targetHeight'] . ' to ' . $new['crop']['targetWidth'] . 'x' . $new['crop']['targetHeight'];
                    if (!$this->dryRun) {
                        $result = $imageCrop->create($source, (string)$value['image'], $new['crop'], (int)$tvResource->get('contentid'), (int)$tv->get('id'), $format);
                        if (isset($result['error'])) {
                            $this->log(xPDO::LOG_LEVEL_ERROR, 'Could not create the crop file of ' . $cropName . ': ' . $result['error'] . ' Image: ' . $value['image']);
                            $countErrors++;
                            continue;
                        }
                        $value['sizes'][$key]['image'] = $result['image'];
                        $value['sizes'][$key]['baseUrl'] = $this->imageplus->getSourceObjectUrl($source, $result['image']);
                        $countFiles++;
                    }
                    foreach (['x', 'y', 'cropWidth', 'cropHeight'] as $field) {
                        $value['sizes'][$key][$field] = $new['crop'][$field];
                    }
                    $value['sizes'][$key]['targetWidth'] = $new['target']['width'];
                    $value['sizes'][$key]['targetHeight'] = $new['target']['height'];
                    if (array_key_exists('proportion', $size)) {
                        $value['sizes'][$key]['proportion'] = $new['proportion'];
                    }
                    $this->log(xPDO::LOG_LEVEL_INFO, $this->verb('Recalculated', 'recalculate') . ' ' . $cropName . ': ' . $description . '. Image: ' . $value['image']);
                    $changed++;
                }
                if (!$changed) {
                    continue;
                }
                $tvResource->set('value', json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                if ($this->dryRun || $tvResource->save()) {
                    $countValues++;
                    $countCrops += $changed;
                } else {
                    $this->log(xPDO::LOG_LEVEL_ERROR, 'Could not save the value of ' . $tvName . '.');
                    $countErrors++;
                }
            }
        }

        if (!$found) {
            $this->log(xPDO::LOG_LEVEL_WARN, 'No Image+ template variable found.');
            return;
        }
        $this->log(xPDO::LOG_LEVEL_INFO, $this->verb('Recalculated', 'recalculate') . ' ' . $countCrops . ' image crops in ' . $countValues . ' values' .
            (($countFiles) ? ' and created ' . $countFiles . ' crop files' : '') . '.' .
            (($limit && $countValues >= $limit) ? ' The limit of ' . $limit . ' values is reached, run the snippet again to continue.' : ''));
        if ($countSkipped) {
            $this->log(xPDO::LOG_LEVEL_WARN, $countSkipped . ' image crops with another aspect ratio ' . (($this->dryRun) ? 'would be ' : 'were ') . 'skipped. Set skipWrongRatio to 0 to trim their crop area instead.');
        }
        if ($countErrors) {
            $this->log(xPDO::LOG_LEVEL_ERROR, $countErrors . ' errors, see the messages above.');
        }
        if (!$this->dryRun && $countValues) {
            // Cached pages could contain the url of an old crop file
            $this->modx->getCacheManager();
            $this->modx->cacheManager->refresh();
        }
    }

    /**
     * Get the collected messages.
     *
     * @return array
     */
    public function getMessages(): array
    {
        return $this->messages;
    }

    /**
     * Get the constraint of an image crop in the image crops input option: the target size and the aspect ratio.
     *
     * @param array $config The image crop in the input option, with one of size, proportion (ratio), width or height
     * @return array{width: int, height: int, ratio: float}
     */
    public static function parseSize(array $config): array
    {
        $width = 0;
        $height = 0;
        $ratio = 0.0;
        $proportion = (string)($config['proportion'] ?? $config['ratio'] ?? '');
        if (!empty($config['size'])) {
            if (preg_match('/^([0-9]*)x([0-9]*)$/', (string)$config['size'], $match)) {
                $width = (int)$match[1];
                $height = (int)$match[2];
                // A size without both values has no aspect ratio
                $ratio = ($width && $height) ? $width / $height : 0.0;
            }
        } elseif ($proportion !== '') {
            if (preg_match('/^([0-9]+)\s*x\s*([0-9]+)$/', $proportion, $match) && (int)$match[1] && (int)$match[2]) {
                $ratio = (int)$match[1] / (int)$match[2];
            }
        } elseif (!empty($config['width']) && preg_match('/^[0-9]+$/', (string)$config['width'])) {
            $width = (int)$config['width'];
        } elseif (!empty($config['height']) && preg_match('/^[0-9]+$/', (string)$config['height'])) {
            $height = (int)$config['height'];
        }
        return ['width' => $width, 'height' => $height, 'ratio' => $ratio];
    }

    /**
     * Trim the crop area to an aspect ratio. The crop area stays inside the old crop area and keeps its center.
     *
     * @param array $crop The normalized crop
     * @param float $ratio The aspect ratio (width / height), 0 for no aspect ratio
     * @return array The crop
     */
    public static function trimCrop(array $crop, float $ratio): array
    {
        if ($ratio <= 0 || $crop['cropWidth'] <= 0 || $crop['cropHeight'] <= 0) {
            return $crop;
        }
        // The sides of a crop area are integers, so the ratio can differ by a pixel
        if (abs($crop['cropWidth'] / $ratio - $crop['cropHeight']) <= 1 || abs($crop['cropHeight'] * $ratio - $crop['cropWidth']) <= 1) {
            return $crop;
        }
        if ($crop['cropWidth'] / $crop['cropHeight'] > $ratio) {
            $width = max(1, (int)round($crop['cropHeight'] * $ratio));
            $crop['x'] += (int)floor(($crop['cropWidth'] - $width) / 2);
            $crop['cropWidth'] = $width;
        } else {
            $height = max(1, (int)round($crop['cropWidth'] / $ratio));
            $crop['y'] += (int)floor(($crop['cropHeight'] - $height) / 2);
            $crop['cropHeight'] = $height;
        }
        return $crop;
    }

    /**
     * Get the recalculated crop of a stored image crop.
     *
     * @param array $size The stored image crop
     * @param array $constraint The constraint of the image crop in the input option, see parseSize
     * @param bool $skipWrongRatio Skip an image crop, if its crop area has to be trimmed
     * @return array|null The old crop, the new crop, the stored target size and the proportion, the old crop and skipped
     * for a skipped image crop or null, if nothing changes
     */
    protected function getNewCrop(array $size, array $constraint, bool $skipWrongRatio = true): ?array
    {
        $old = ImageCrop::normalizeCrop($size);
        if (!$old['cropWidth'] || !$old['cropHeight']) {
            return null;
        }
        $crop = self::trimCrop($old, $constraint['ratio']);
        if ($skipWrongRatio && $crop !== $old) {
            return ['old' => $old, 'skipped' => true];
        }
        $crop['targetWidth'] = $constraint['width'];
        $crop['targetHeight'] = $constraint['height'];
        $crop = ImageCrop::normalizeCrop($crop);
        if ($crop === $old) {
            return null;
        }
        return [
            'old' => $old,
            'crop' => $crop,
            // Like the crop window, the stored target size is the one of the input option
            'target' => ['width' => $constraint['width'], 'height' => $constraint['height']],
            'proportion' => ($constraint['ratio']) ? $this->getProportion($constraint['ratio']) : '',
        ];
    }

    /**
     * Get the proportion of an aspect ratio like 16x9, the proportion with a denominator up to 100 is preferred.
     *
     * @param float $ratio
     * @return string
     */
    protected function getProportion(float $ratio): string
    {
        for ($denominator = 1; $denominator <= 100; $denominator++) {
            $numerator = (int)round($ratio * $denominator);
            if ($numerator && abs($numerator / $denominator - $ratio) < 0.0005) {
                return $numerator . 'x' . $denominator;
            }
        }
        $numerator = max(1, (int)round($ratio * 1000));
        $gcd = function ($a, $b) use (&$gcd) {
            return $b ? $gcd($b, $a % $b) : $a;
        };
        $divisor = $gcd($numerator, 1000);
        return ($numerator / $divisor) . 'x' . (1000 / $divisor);
    }

    /**
     * Get the verb in the past tense or, in dry run mode, with "Would".
     *
     * @param string $past
     * @param string $base
     * @return string
     */
    protected function verb(string $past, string $base): string
    {
        return ($this->dryRun) ? 'Would ' . $base : $past;
    }

    /**
     * Log a message and collect it.
     *
     * The message is logged in the default log target and in core/cache/logs/imageplus_recalculate.log and collected
     * for the snippet output.
     *
     * @param int $level
     * @param string $message
     * @return void
     */
    protected function log(int $level, string $message)
    {
        if ($this->dryRun) {
            $message = 'Dry run: ' . $message;
        }
        $this->messages[] = [
            'level' => $level,
            'message' => $message,
        ];
        $this->modx->log($level, $message);
        $this->modx->log($level, $message, [
            'target' => 'FILE',
            'options' => [
                'filename' => 'imageplus_recalculate.log',
                'filepath' => $this->modx->getOption(xPDO::OPT_CACHE_PATH, null, MODX_CORE_PATH . 'cache/') . 'logs/',
            ]
        ]);
    }
}
