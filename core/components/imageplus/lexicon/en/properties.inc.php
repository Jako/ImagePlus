<?php
/**
 * Properties Lexicon Entries for Image+
 *
 * @package imageplus
 * @subpackage lexicon
 */
$_lang['imageplus.imageplus.docid'] = 'Resource where the Image+ TV value is received from.';
$_lang['imageplus.imageplus.format'] = 'Image format of the image crop files. A crop file in another image format is created on the first output. Defaults to the format of the image crop file.';
$_lang['imageplus.imageplus.format_image'] = 'Format of the image crop file';
$_lang['imageplus.imageplus.options'] = 'phpThumb options. w, h, zc, f and q resize the image crop, all options are available in the options placeholder.';
$_lang['imageplus.imageplus.source'] = 'Media source ID, if the value is passed with the value property (i.e. a MIGX value). Defaults to the default media source.';
$_lang['imageplus.imageplus.tpl'] = 'Template chunk for the snippet output. The @CHUNK, @FILE, @CODE and @INLINE bindings are supported. Without a template chunk, the URL of the image crop file is returned.';
$_lang['imageplus.imageplus.check'] = 'Output image or noimage, depending on whether the value contains an image.';
$_lang['imageplus.imageplus.tvname'] = 'Name of the Image+ TV.';
$_lang['imageplus.imagepluscleanup.dryRun'] = 'Report the unused crop files without removing them.';
$_lang['imageplus.imagepluscleanup.minAge'] = 'Skip crop files, that are newer than this number of hours, because a crop is saved before the resource is saved.';
$_lang['imageplus.imagepluscleanup.path'] = 'Crop folder in the media sources. Defaults to the part of the imageplus.crop_path system setting before the first placeholder.';
$_lang['imageplus.imagepluscleanup.source'] = 'Comma-separated list of media source IDs. Defaults to the media sources of the Image+ template variables and the default media source.';
$_lang['imageplus.imageplusmigration.dryRun'] = 'Report the changes of the migration without saving them.';
$_lang['imageplus.imageplusmigration.calls'] = 'Migrate the ImagePlus snippet calls too.';
