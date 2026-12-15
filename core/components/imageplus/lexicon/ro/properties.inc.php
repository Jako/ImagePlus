<?php
/**
 * Properties Lexicon Entries for Image+
 *
 * @package imageplus
 * @subpackage lexicon
 */
$_lang['imageplus.imageplus.docid'] = 'Resursa din care se preia valoarea TV-ului Image+.';
$_lang['imageplus.imageplus.format'] = 'Formatul fișierelor de decupare a imaginii. Un fișier de decupare într-un alt format este creat la prima afișare. Implicit se folosește formatul fișierului de decupare.';
$_lang['imageplus.imageplus.format_image'] = 'Formatul fișierului de decupare';
$_lang['imageplus.imageplus.options'] = 'Opțiuni phpThumb. w, h, zc, f și q redimensionează decupajul imaginii, toate opțiunile sunt disponibile în substituentul options.';
$_lang['imageplus.imageplus.source'] = 'ID-ul sursei media, dacă valoarea este transmisă cu proprietatea value (de ex. o valoare MIGX). Implicit, sursa media implicită.';
$_lang['imageplus.imageplus.tpl'] = 'Chunk-ul șablon pentru ieșirea snippet-ului. Sunt acceptate bindingurile @CHUNK, @FILE, @CODE și @INLINE. Fără chunk șablon, se returnează URL-ul fișierului decupat.';
$_lang['imageplus.imageplus.check'] = 'Returnează image sau noimage, în funcție de existența unei imagini în valoare.';
$_lang['imageplus.imageplus.tvname'] = 'Numele TV-ului Image+.';
$_lang['imageplus.imagepluscleanup.dryRun'] = 'Afișează fișierele decupate nefolosite fără a le șterge.';
$_lang['imageplus.imagepluscleanup.minAge'] = 'Omite fișierele decupate mai noi decât acest număr de ore, deoarece un decupaj este salvat înainte de salvarea resursei.';
$_lang['imageplus.imagepluscleanup.path'] = 'Folderul decupajelor din sursele media. Implicit, partea setării de sistem imageplus.crop_path dinaintea primului substituent.';
$_lang['imageplus.imagepluscleanup.source'] = 'Listă de ID-uri de surse media separate prin virgulă. Implicit, sursele media ale variabilelor de șablon Image+ și sursa media implicită.';
$_lang['imageplus.imageplusmigration.dryRun'] = 'Afișează modificările migrării fără a le salva.';
$_lang['imageplus.imageplusmigration.calls'] = 'Migrează și apelurile snippet-ului ImagePlus.';
$_lang['imageplus.imageplusrecalculate.dryRun'] = 'Afișează modificările fără a le salva.';
$_lang['imageplus.imageplusrecalculate.skipWrongRatio'] = 'Omite decupările a căror zonă de decupare are alt raport de aspect decât decuparea. Altfel, zona de decupare este tăiată la raportul de aspect și își păstrează centrul.';
$_lang['imageplus.imageplusrecalculate.tvname'] = 'Listă separată prin virgulă de nume sau ID-uri ale variabilelor șablon Image+. Implicit, toate variabilele șablon Image+.';
$_lang['imageplus.imageplusrecalculate.crop'] = 'Listă separată prin virgulă de chei ale decupărilor. Implicit, toate decupările.';
$_lang['imageplus.imageplusrecalculate.limit'] = 'Numărul maxim de valori de modificat, 0 pentru toate. Rulați din nou snippetul pentru a continua.';
