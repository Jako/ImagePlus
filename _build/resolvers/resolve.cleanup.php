<?php
/**
 * Resolve cleanup
 *
 * @package imageplus
 * @subpackage build
 *
 * @var array $options
 * @var xPDOTransport $transport
 */

/** @var modX $modx */
$modx = $transport->xpdo;

$success = true;

if (!function_exists('recursiveRemoveFolder')) {
    function recursiveRemoveFolder($dir)
    {
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            (is_dir("$dir/$file")) ? recursiveRemoveFolder($dir . '/' . $file) : unlink($dir . '/' . $file);
        }
        return rmdir($dir);
    }
}

if (!function_exists('cleanupFolders')) {
    function cleanupFolders($modx, $corePath, $assetsPath, $cleanup, $package, $version)
    {
        $paths = [
            'core' => $corePath,
            'assets' => $assetsPath,
        ];
        $countFiles = 0;
        $countFolders = 0;
        foreach ($cleanup as $folder => $files) {
            foreach ($files as $file) {
                $legacyFile = $paths[$folder] . $file;
                if (file_exists($legacyFile)) {
                    if (is_dir($legacyFile)) {
                        recursiveRemoveFolder($legacyFile);
                        $countFolders++;
                    } else {
                        unlink($legacyFile);
                        $countFiles++;
                    }
                }
            }
        }
        if ($countFolders || $countFiles) {
            $modx->log(xPDO::LOG_LEVEL_INFO, 'Removed ' . $countFiles . ' legacy files and ' . $countFolders . ' legacy folders before ' . $package . ' ' . $version . '.');
        }
    }
}

if (!function_exists('cleanupMenu')) {
    function cleanupMenu($modx, $namespace, $newAction)
    {
        /** @var modAction[] $actions */
        $actions = $modx->getIterator('modAction', [
            'namespace:=' => $namespace,
            'controller' => 'index'
        ]);
        foreach ($actions as $action) {
            /** @var modMenu $menu */
            $menu = $modx->getObject('modMenu', $action->get('id'));
            if ($menu) {
                $menu->set('action', $newAction);
                $menu->save();
            }
            $action->remove();
        }
    }
}

if (!function_exists('cleanupPluginEvents')) {
    function cleanupPluginEvents($modx, $plugin, $events)
    {
        foreach ($events as $event) {
            $c = $modx->newQuery('modPluginEvent');
            $c->leftJoin('modPlugin', 'Plugin', [
                'modPluginEvent.pluginid = Plugin.id'
            ]);
            $c->where([
                'event' => $event,
                'Plugin.name' => $plugin
            ]);
            /** @var modPluginEvent $pluginEvent */
            $pluginEvent = $modx->getObject('modPluginEvent', $c);
            if ($pluginEvent) {
                $pluginEvent->remove();
                $modx->log(xPDO::LOG_LEVEL_INFO, 'Removed ' . $event . ' from ' . $plugin . ' plugin.');
            }
        }
    }
}

if (!function_exists('cleanupSmartyCache')) {
    function cleanupSmartyCache($modx, $templates)
    {
        $cachePath = $modx->getOption(xPDO::OPT_CACHE_PATH) . 'mgr/smarty/';
        if (!is_dir($cachePath)) {
            return;
        }
        // The compiled file names end with the template name, e.g. <hash>_0.file.imageplus.render.tpl.php
        $pattern = '/[._](' . implode('|', array_map('preg_quote', $templates)) . ')\.php$/';
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($cachePath, FilesystemIterator::SKIP_DOTS));
        $countFiles = 0;
        foreach ($files as $file) {
            if ($file->isFile() && preg_match($pattern, $file->getFilename()) && unlink($file->getPathname())) {
                $countFiles++;
            }
        }
        if ($countFiles) {
            $modx->log(xPDO::LOG_LEVEL_INFO, 'Removed ' . $countFiles . ' compiled Smarty templates.');
        }
    }
}

switch ($options[xPDOTransport::PACKAGE_ACTION]) {
    case xPDOTransport::ACTION_INSTALL:
    case xPDOTransport::ACTION_UPGRADE:
        $c = $modx->newQuery('transport.modTransportPackage');
        $c->where([
            'workspace' => 1,
            "(SELECT
            `signature`
            FROM {$modx->getTableName('transport.modTransportPackage')} AS `latestPackage`
            WHERE `latestPackage`.`package_name` = `modTransportPackage`.`package_name`
            ORDER BY
                `latestPackage`.`version_major` DESC,
                `latestPackage`.`version_minor` DESC,
                `latestPackage`.`version_patch` DESC,
                IF(`release` = '' OR `release` = 'ga' OR `release` = 'pl','z',`release`) DESC,
                `latestPackage`.`release_index` DESC
                LIMIT 1,1) = `modTransportPackage`.`signature`",
        ]);
        $c->where([
            'modTransportPackage.signature:LIKE' => $options['namespace'] . '-%',
            'modTransportPackage.installed:IS NOT' => null
        ]);
        $c->limit(1);

        /** @var modTransportPackage $oldPackage */
        $oldPackage = $modx->getObject('transport.modTransportPackage', $c);
        $corePath = $modx->getOption('core_path', null, MODX_CORE_PATH);
        $assetsPath = $modx->getOption('assets_path', null, MODX_ASSETS_PATH);

        if ($oldPackage && $oldPackage->compareVersion('2.8.8-pl2', '>')) {
            $cleanup = [
                'core' => [
                    'components/imageplus/model/cropengines'
                ]
            ];
            cleanupFolders($modx, $corePath, $assetsPath, $cleanup, 'ImagePlus', '2.8.8');
            cleanupPluginEvents($modx, 'ImagePlus', ['OnDocFormRender']);
        }
        if ($oldPackage && $oldPackage->compareVersion('3.0.0-pl', '>')) {
            $cleanup = [
                'assets' => [
                    'components/imageplus/img/mgr/jcrop.gif'
                ]
            ];
            cleanupFolders($modx, $corePath, $assetsPath, $cleanup, 'ImagePlus', '3.0.0');
            // The thumbnail fills the width of the template variable panel, its height is set by imageplus.thumbnail_height
            /** @var modSystemSetting $setting */
            $setting = $modx->getObject('modSystemSetting', ['key' => 'imageplus.thumbnail_width']);
            if ($setting && $setting->remove()) {
                $modx->log(xPDO::LOG_LEVEL_INFO, 'Removed the imageplus.thumbnail_width system setting.');
            }
            // The phpThumb crop engines are removed, the output uses the image crop files
            foreach (['modSystemSetting', 'modContextSetting'] as $settingClass) {
                /** @var modSystemSetting[]|modContextSetting[] $settings */
                $settings = $modx->getIterator($settingClass, ['key' => 'imageplus.cropEngineClass']);
                foreach ($settings as $setting) {
                    if (preg_match('/PhpThumb(Of|sUp|On)$/i', trim((string)$setting->get('value'))) && $setting->remove()) {
                        $modx->log(xPDO::LOG_LEVEL_INFO, 'Removed the imageplus.cropEngineClass ' . (($settingClass === 'modContextSetting') ? 'context setting of the context ' . $setting->get('context_key') : 'system setting') . ' with the removed crop engine ' . $setting->get('value') . '.');
                    }
                }
            }
        }
        // The input and output templates of the template variable have to be compiled again
        cleanupSmartyCache($modx, ['imageplus.render.tpl', 'imageplus.options.tpl']);
        $success = true;
        break;
    case xPDOTransport::ACTION_UNINSTALL:
        $success = true;
        break;
}
return $success;
