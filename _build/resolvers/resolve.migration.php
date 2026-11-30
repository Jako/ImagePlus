<?php
/**
 * Resolve migration
 *
 * Migrate the Image+ 2.x template variable values and settings to Image+ 3.x. See
 * core/components/imageplus/src/Helper/Migration.php for details. The migration can be tested before with the
 * ImagePlusMigration snippet and the dryRun property.
 *
 * The migration runs only, if the migrate_legacy setup option is enabled. It is enabled by default, i.e. if the package
 * is installed without setup options.
 *
 * The ImagePlus snippet calls are only migrated on an upgrade from a version before 3.0.
 *
 * @package imageplus
 * @subpackage build
 *
 * @var array $options
 * @var xPDOTransport $transport
 */

use TreehillStudio\ImagePlus\Helper\Migration;

/** @var modX $modx */
$modx = $transport->xpdo;

switch ($options[xPDOTransport::PACKAGE_ACTION]) {
    case xPDOTransport::ACTION_INSTALL:
    case xPDOTransport::ACTION_UPGRADE:
        if (isset($options['migrate_legacy']) && !$options['migrate_legacy']) {
            $modx->log(xPDO::LOG_LEVEL_INFO, 'Skipped the migration of the Image+ 2.x template variables and settings.');
            break;
        }
        $corePath = $modx->getOption('imageplus.core_path', null, $modx->getOption('core_path') . 'components/imageplus/');
        require_once $corePath . 'vendor/autoload.php';

        $migration = new Migration($modx);
        $migration->run();

        // The previous package version, calls written for Image+ 3.x must not be changed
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
        if ($oldPackage && $oldPackage->compareVersion('3.0.0-pl', '>')) {
            $migration->migrateCalls();
        }
        break;
}
return true;
