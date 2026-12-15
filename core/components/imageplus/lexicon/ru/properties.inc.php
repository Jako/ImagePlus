<?php
/**
 * Properties Lexicon Entries for Image+
 *
 * @package imageplus
 * @subpackage lexicon
 */
$_lang['imageplus.imageplus.docid'] = 'ID ресурса, из которого берется значение Image+ TV.';
$_lang['imageplus.imageplus.format'] = 'Формат файлов обрезки изображения. Файл обрезки в другом формате создаётся при первом выводе. По умолчанию используется формат файла обрезки.';
$_lang['imageplus.imageplus.format_image'] = 'Формат файла обрезки';
$_lang['imageplus.imageplus.options'] = 'Параметры phpThumb. w, h, zc, f и q изменяют размер фрагмента изображения, все параметры доступны в плейсхолдере options.';
$_lang['imageplus.imageplus.source'] = 'ID источника файлов, если значение передается свойством value (например, значение MIGX). По умолчанию источник файлов по умолчанию.';
$_lang['imageplus.imageplus.tpl'] = 'Чанк для оформления вывода сниппета. Поддерживаются привязки @CHUNK, @FILE, @CODE и @INLINE. Без чанка возвращается URL файла обрезки.';
$_lang['imageplus.imageplus.check'] = 'Выводит image или noimage в зависимости от того, содержит ли значение изображение.';
$_lang['imageplus.imageplus.tvname'] = 'Имя TV c Image+.';
$_lang['imageplus.imagepluscleanup.dryRun'] = 'Показать неиспользуемые файлы обрезок без их удаления.';
$_lang['imageplus.imagepluscleanup.minAge'] = 'Пропускать файлы обрезок новее указанного количества часов, так как обрезка сохраняется до сохранения ресурса.';
$_lang['imageplus.imagepluscleanup.path'] = 'Папка обрезок в источниках файлов. По умолчанию часть системной настройки imageplus.crop_path до первого плейсхолдера.';
$_lang['imageplus.imagepluscleanup.source'] = 'Список ID источников файлов через запятую. По умолчанию источники файлов TV Image+ и источник файлов по умолчанию.';
$_lang['imageplus.imageplusmigration.dryRun'] = 'Показать изменения миграции без их сохранения.';
$_lang['imageplus.imageplusmigration.calls'] = 'Также мигрировать вызовы сниппета ImagePlus.';
$_lang['imageplus.imageplusrecalculate.dryRun'] = 'Показать изменения без их сохранения.';
$_lang['imageplus.imageplusrecalculate.skipWrongRatio'] = 'Пропускать кадрирования, у которых область кадрирования имеет другое соотношение сторон, чем кадрирование. Иначе область кадрирования обрезается до соотношения сторон и сохраняет свой центр.';
$_lang['imageplus.imageplusrecalculate.tvname'] = 'Список имён или ID переменных шаблона Image+ через запятую. По умолчанию все переменные шаблона Image+.';
$_lang['imageplus.imageplusrecalculate.crop'] = 'Список ключей кадрирований через запятую. По умолчанию все кадрирования.';
$_lang['imageplus.imageplusrecalculate.limit'] = 'Максимальное количество изменяемых значений, 0 для всех. Чтобы продолжить, запустите сниппет снова.';
