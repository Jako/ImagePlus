<?php
/**
 * ImagePlusRecalculate Snippet to recalculate the image crops after changing the image crops input option
 *
 * @package imageplus
 * @subpackage snippet
 *
 * @var modX $modx
 * @var array $scriptProperties
 */

use TreehillStudio\ImagePlus\Snippets\ImagePlusRecalculate;

$corePath = $modx->getOption('imageplus.core_path', null, $modx->getOption('core_path') . 'components/imageplus/');
/** @var ImagePlus $imageplus */
$imageplus = $modx->getService('imageplus', 'ImagePlus', $corePath . 'model/imageplus/', [
    'core_path' => $corePath
]);

$snippet = new ImagePlusRecalculate($modx, $scriptProperties);
if ($snippet instanceof TreehillStudio\ImagePlus\Snippets\ImagePlusRecalculate) {
    return $snippet->execute();
}
return 'TreehillStudio\ImagePlus\Snippets\ImagePlusRecalculate class not found';
