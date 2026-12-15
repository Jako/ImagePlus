<?php
/**
 * Properties Lexicon Entries for Image+
 *
 * @package imageplus
 * @subpackage lexicon
 */
$_lang['imageplus.imageplus.docid'] = 'Recurso desde el que se recibe el valor de Image+ TV.';
$_lang['imageplus.imageplus.format'] = 'Formato de imagen de los archivos de recorte. Un archivo de recorte en otro formato se crea en la primera salida. Por defecto se usa el formato del archivo de recorte.';
$_lang['imageplus.imageplus.format_image'] = 'Formato del archivo de recorte';
$_lang['imageplus.imageplus.options'] = 'Opciones de phpThumb. w, h, zc, f y q cambian el tamaño del recorte de la imagen, todas las opciones están disponibles en el marcador de posición options.';
$_lang['imageplus.imageplus.source'] = 'ID de la fuente de medios, si el valor se pasa con la propiedad value (p. ej., un valor de MIGX). Por defecto, la fuente de medios por defecto.';
$_lang['imageplus.imageplus.tpl'] = 'Trozo de plantilla para la salida del fragmento. Se admiten los bindings @CHUNK, @FILE, @CODE y @INLINE. Sin trozo de plantilla, se devuelve la URL del archivo de recorte.';
$_lang['imageplus.imageplus.check'] = 'Devuelve image o noimage según si el valor contiene una imagen.';
$_lang['imageplus.imageplus.tvname'] = 'Name of the Image+ TV.';
$_lang['imageplus.imagepluscleanup.dryRun'] = 'Informar de los archivos de recorte no usados sin eliminarlos.';
$_lang['imageplus.imagepluscleanup.minAge'] = 'Omitir los archivos de recorte más recientes que este número de horas, porque un recorte se guarda antes de guardar el recurso.';
$_lang['imageplus.imagepluscleanup.path'] = 'Carpeta de recortes en las fuentes de medios. Por defecto, la parte del ajuste de sistema imageplus.crop_path antes del primer marcador de posición.';
$_lang['imageplus.imagepluscleanup.source'] = 'Lista separada por comas de IDs de fuentes de medios. Por defecto, las fuentes de medios de las variables de plantilla de Image+ y la fuente de medios por defecto.';
$_lang['imageplus.imageplusmigration.dryRun'] = 'Informar de los cambios de la migración sin guardarlos.';
$_lang['imageplus.imageplusmigration.calls'] = 'Migrar también las llamadas al snippet ImagePlus.';
$_lang['imageplus.imageplusrecalculate.dryRun'] = 'Mostrar los cambios sin guardarlos.';
$_lang['imageplus.imageplusrecalculate.skipWrongRatio'] = 'Omitir los recortes cuya área de recorte tiene otra relación de aspecto que el recorte. De lo contrario, el área de recorte se ajusta a la relación de aspecto y mantiene su centro.';
$_lang['imageplus.imageplusrecalculate.tvname'] = 'Lista separada por comas de nombres o ID de las variables de plantilla de Image+. Por defecto, todas las variables de plantilla de Image+.';
$_lang['imageplus.imageplusrecalculate.crop'] = 'Lista separada por comas de claves de recortes. Por defecto, todos los recortes.';
$_lang['imageplus.imageplusrecalculate.limit'] = 'Número máximo de valores a cambiar, 0 para todos. Ejecute el snippet de nuevo para continuar.';
