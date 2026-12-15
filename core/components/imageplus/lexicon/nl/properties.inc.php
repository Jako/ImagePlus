<?php
/**
 * Properties Lexicon Entries for Image+
 *
 * @package imageplus
 * @subpackage lexicon
 */
$_lang['imageplus.imageplus.docid'] = 'Document waar de Image+ TV van geladen wordt.';
$_lang['imageplus.imageplus.format'] = 'Afbeeldingsformaat van de uitsnedebestanden. Een uitsnedebestand in een ander formaat wordt bij de eerste uitvoer aangemaakt. Standaard wordt het formaat van het uitsnedebestand gebruikt.';
$_lang['imageplus.imageplus.format_image'] = 'Formaat van het uitsnedebestand';
$_lang['imageplus.imageplus.options'] = 'phpThumb opties. w, h, zc, f en q wijzigen de grootte van de afbeeldingsuitsnede, alle opties zijn beschikbaar in de options placeholder.';
$_lang['imageplus.imageplus.source'] = 'Mediabron-ID, als de waarde met de eigenschap value wordt doorgegeven (bijv. een MIGX-waarde). Standaard de standaard mediabron.';
$_lang['imageplus.imageplus.tpl'] = 'Template chunk voor de snippet output. De bindings @CHUNK, @FILE, @CODE en @INLINE worden ondersteund. Zonder template chunk wordt de URL van het uitsnedebestand teruggegeven.';
$_lang['imageplus.imageplus.check'] = 'Geeft image of noimage terug, afhankelijk van of de waarde een afbeelding bevat.';
$_lang['imageplus.imageplus.tvname'] = 'Naam van de Image+ TV.';
$_lang['imageplus.imagepluscleanup.dryRun'] = 'De ongebruikte uitsnedebestanden melden zonder ze te verwijderen.';
$_lang['imageplus.imagepluscleanup.minAge'] = 'Uitsnedebestanden overslaan die nieuwer zijn dan dit aantal uren, omdat een uitsnede wordt opgeslagen voordat het document wordt opgeslagen.';
$_lang['imageplus.imagepluscleanup.path'] = 'Uitsnedemap in de mediabronnen. Standaard het deel van de systeeminstelling imageplus.crop_path vóór de eerste placeholder.';
$_lang['imageplus.imagepluscleanup.source'] = 'Kommagescheiden lijst van mediabron-ID’s. Standaard de mediabronnen van de Image+ template variabelen en de standaard mediabron.';
$_lang['imageplus.imageplusmigration.dryRun'] = 'De wijzigingen van de migratie melden zonder ze op te slaan.';
$_lang['imageplus.imageplusmigration.calls'] = 'Migreer ook de aanroepen van de ImagePlus snippet.';
$_lang['imageplus.imageplusrecalculate.dryRun'] = 'De wijzigingen tonen zonder ze op te slaan.';
$_lang['imageplus.imageplusrecalculate.skipWrongRatio'] = 'Uitsneden overslaan waarvan het uitsnedegebied een andere beeldverhouding heeft dan de uitsnede. Anders wordt het uitsnedegebied bijgesneden op de beeldverhouding en behoudt het zijn midden.';
$_lang['imageplus.imageplusrecalculate.tvname'] = 'Kommagescheiden lijst met namen of ID’s van de Image+ templatevariabelen. Standaard alle Image+ templatevariabelen.';
$_lang['imageplus.imageplusrecalculate.crop'] = 'Kommagescheiden lijst met sleutels van uitsneden. Standaard alle uitsneden.';
$_lang['imageplus.imageplusrecalculate.limit'] = 'Maximaal aantal te wijzigen waarden, 0 voor alle. Voer de snippet opnieuw uit om door te gaan.';
