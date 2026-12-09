<?php
/**
 * Image crop processor
 *
 * @package imageplus
 * @subpackage processors
 */

use TreehillStudio\ImagePlus\Helper\ImageCrop;
use TreehillStudio\ImagePlus\Processors\Processor;

class ImagePlusImageCropProcessor extends Processor
{
    /**
     * {@inheritDoc}
     */
    public function process()
    {
        $this->registerShutdownHandler();

        if (!$this->getSource() || !$this->source->checkPolicy('create')) {
            return $this->failure($this->modx->lexicon('permission_denied'));
        }

        $filename = $this->prepareSrc((string)$this->getProperty('image'));
        if ($filename === '') {
            return $this->failure($this->modx->lexicon('imageplus.cropimage.error_file_not_set'));
        }

        $cropWidth = $this->getProperty('cropWidth');
        $cropHeight = $this->getProperty('cropHeight');
        if (empty($cropHeight) || empty($cropWidth)) {
            return $this->failure($this->modx->lexicon('imageplus.cropimage.error_cropheight_cropwidth'));
        }

        // A missing target size is sent as NaN or as empty string and is calculated by the aspect ratio of the crop
        $imageCrop = new ImageCrop($this->modx, $this->imageplus);
        $result = $imageCrop->create($this->source, $filename, [
            'x' => $this->getProperty('x'),
            'y' => $this->getProperty('y'),
            'cropWidth' => $cropWidth,
            'cropHeight' => $cropHeight,
            'scaleX' => $this->getProperty('scaleX'),
            'scaleY' => $this->getProperty('scaleY'),
            'targetWidth' => $this->getProperty('targetWidth'),
            'targetHeight' => $this->getProperty('targetHeight'),
        ], (int)$this->getProperty('resource_id'), (int)$this->getProperty('tv_id'), (string)$this->getProperty('format'));
        if (isset($result['error'])) {
            return $this->failure($result['error']);
        }
        return $this->success($this->modx->lexicon('imageplus.cropimage.success_image'), [
            'image' => $result['image'],
            'baseUrl' => $this->imageplus->getSourceObjectUrl($this->source, $result['image']),
            'width' => $cropWidth,
            'height' => $cropHeight
        ]);
    }
}

return 'ImagePlusImageCropProcessor';
