<?php
/**
 * ImagePlusRecalculate Snippet
 *
 * @package imageplus
 * @subpackage snippet
 */

namespace TreehillStudio\ImagePlus\Snippets;

use TreehillStudio\ImagePlus\Helper\Recalculate;
use xPDO;

/**
 * Class ImagePlusRecalculate
 */
class ImagePlusRecalculate extends Snippet
{
    /**
     * Get default snippet properties.
     *
     * @return array
     */
    public function getDefaultProperties()
    {
        return [
            // An empty value keeps the dry run
            'dryRun::bool' => true,
            // An empty value keeps skipping
            'skipWrongRatio::bool' => true,
            'tvname::explodeSeparated' => '',
            'crop::explodeSeparated' => '',
            'limit::int' => 0,
        ];
    }

    /**
     * Execute the snippet and return the result.
     *
     * @return string
     */
    public function execute()
    {
        // The snippet changes the values of the resources, so it is restricted to sudo users and administrators
        $user = $this->modx->user;
        if (!$user || !$user->hasSessionContext('mgr') || !($user->get('sudo') || $user->isMember('Administrator'))) {
            return '';
        }

        $recalculate = new Recalculate($this->modx, $this->getProperty('dryRun'));
        $recalculate->run(
            array_values(array_filter(array_map('trim', (array)$this->getProperty('tvname')), 'strlen')),
            array_values(array_filter(array_map('trim', (array)$this->getProperty('crop')), 'strlen')),
            max(0, (int)$this->getProperty('limit')),
            (bool)$this->getProperty('skipWrongRatio')
        );

        $levels = [
            xPDO::LOG_LEVEL_ERROR => 'ERROR',
            xPDO::LOG_LEVEL_WARN => 'WARN',
            xPDO::LOG_LEVEL_INFO => 'INFO',
        ];
        $output = [];
        foreach ($recalculate->getMessages() as $message) {
            $output[] = ($levels[$message['level']] ?? 'DEBUG') . ': ' . htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8');
        }
        return '<pre>' . implode("\n", $output) . '</pre>';
    }
}
