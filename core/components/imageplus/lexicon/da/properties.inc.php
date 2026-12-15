<?php
/**
 * Properties Lexicon Entries for Image+
 *
 * @package imageplus
 * @subpackage lexicon
 */
$_lang['imageplus.imageplus.docid'] = 'Ressource hvorfra Image+ TV værdien bliver modtaget.';
$_lang['imageplus.imageplus.format'] = 'Billedformat for billedudsnitsfilerne. En udsnitsfil i et andet billedformat oprettes ved første output. Standard er formatet for udsnitsfilen.';
$_lang['imageplus.imageplus.format_image'] = 'Formatet for udsnitsfilen';
$_lang['imageplus.imageplus.options'] = 'phpThumb indstillinger. w, h, zc, f og q ændrer størrelsen på billedudsnittet, alle indstillinger er tilgængelige i options-pladsholderen.';
$_lang['imageplus.imageplus.source'] = 'Mediekilde-ID, hvis værdien overføres med value-egenskaben (dvs. en MIGX-værdi). Standard er standardmediekilden.';
$_lang['imageplus.imageplus.tpl'] = 'Skabelonchunk som snippet skal anvende. Bindingerne @CHUNK, @FILE, @CODE og @INLINE understøttes. Uden skabelonchunk returneres beskæringsfilens URL.';
$_lang['imageplus.imageplus.check'] = 'Udskriver image eller noimage, afhængigt af om værdien indeholder et billede.';
$_lang['imageplus.imageplus.tvname'] = 'Navnet på Image+ TV.';
$_lang['imageplus.imagepluscleanup.dryRun'] = 'Vis de ubrugte beskæringsfiler uden at fjerne dem.';
$_lang['imageplus.imagepluscleanup.minAge'] = 'Spring beskæringsfiler over, der er nyere end dette antal timer, fordi en beskæring gemmes, før ressourcen gemmes.';
$_lang['imageplus.imagepluscleanup.path'] = 'Beskæringsmappe i mediekilderne. Standard er den del af systemindstillingen imageplus.crop_path, der står før den første pladsholder.';
$_lang['imageplus.imagepluscleanup.source'] = 'Kommasepareret liste over mediekilde-ID’er. Standard er mediekilderne for Image+ template variables og standardmediekilden.';
$_lang['imageplus.imageplusmigration.dryRun'] = 'Vis migreringens ændringer uden at gemme dem.';
$_lang['imageplus.imageplusmigration.calls'] = 'Migrer også kald af ImagePlus snippet’en.';
$_lang['imageplus.imageplusrecalculate.dryRun'] = 'Vis ændringerne uden at gemme dem.';
$_lang['imageplus.imageplusrecalculate.skipWrongRatio'] = 'Spring beskæringer over, hvis beskæringsområde har et andet billedformat end beskæringen. Ellers beskæres beskæringsområdet til billedformatet og beholder sit centrum.';
$_lang['imageplus.imageplusrecalculate.tvname'] = 'Kommasepareret liste over navne eller ID’er på Image+ skabelonvariablerne. Som standard alle Image+ skabelonvariabler.';
$_lang['imageplus.imageplusrecalculate.crop'] = 'Kommasepareret liste over nøgler til beskæringer. Som standard alle beskæringer.';
$_lang['imageplus.imageplusrecalculate.limit'] = 'Maksimalt antal værdier, der skal ændres, 0 for alle. Kør snippeten igen for at fortsætte.';
