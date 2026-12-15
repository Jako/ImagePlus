<?php
/**
 * Properties Lexicon Entries for Image+
 *
 * @package imageplus
 * @subpackage lexicon
 */
$_lang['imageplus.imageplus.docid'] = 'La Risorsa da cui il valore della TV di Image+ viene richiamato.';
$_lang['imageplus.imageplus.format'] = 'Formato immagine dei file di ritaglio. Un file di ritaglio in un altro formato viene creato al primo output. Per impostazione predefinita viene usato il formato del file di ritaglio.';
$_lang['imageplus.imageplus.format_image'] = 'Formato del file di ritaglio';
$_lang['imageplus.imageplus.options'] = 'Opzioni di phpThumb. w, h, zc, f e q ridimensionano il ritaglio dell’immagine, tutte le opzioni sono disponibili nel segnaposto options.';
$_lang['imageplus.imageplus.source'] = 'ID della media source, se il valore viene passato con la proprietà value (ad es. un valore MIGX). Predefinito: la media source predefinita.';
$_lang['imageplus.imageplus.tpl'] = 'Template chunk per l’output dello snippet. I binding @CHUNK, @FILE, @CODE e @INLINE sono supportati. Senza template chunk viene restituito l’URL del file di ritaglio.';
$_lang['imageplus.imageplus.check'] = 'Restituisce image o noimage a seconda che il valore contenga o meno un’immagine.';
$_lang['imageplus.imageplus.tvname'] = 'Nome della TV di Image+.';
$_lang['imageplus.imagepluscleanup.dryRun'] = 'Elenca i file di ritaglio non utilizzati senza rimuoverli.';
$_lang['imageplus.imagepluscleanup.minAge'] = 'Salta i file di ritaglio più recenti di questo numero di ore, perché un ritaglio viene salvato prima che la risorsa venga salvata.';
$_lang['imageplus.imagepluscleanup.path'] = 'Cartella dei ritagli nelle media source. Predefinito: la parte dell’impostazione di sistema imageplus.crop_path prima del primo segnaposto.';
$_lang['imageplus.imagepluscleanup.source'] = 'Elenco separato da virgole di ID di media source. Predefinito: le media source delle template variable di Image+ e la media source predefinita.';
$_lang['imageplus.imageplusmigration.dryRun'] = 'Elenca le modifiche della migrazione senza salvarle.';
$_lang['imageplus.imageplusmigration.calls'] = 'Migra anche le chiamate dello snippet ImagePlus.';
$_lang['imageplus.imageplusrecalculate.dryRun'] = 'Mostra le modifiche senza salvarle.';
$_lang['imageplus.imageplusrecalculate.skipWrongRatio'] = 'Salta i ritagli la cui area di ritaglio ha un rapporto d’aspetto diverso da quello del ritaglio. Altrimenti l’area di ritaglio viene adattata al rapporto d’aspetto e mantiene il suo centro.';
$_lang['imageplus.imageplusrecalculate.tvname'] = 'Elenco separato da virgole di nomi o ID delle variabili template di Image+. Per impostazione predefinita, tutte le variabili template di Image+.';
$_lang['imageplus.imageplusrecalculate.crop'] = 'Elenco separato da virgole di chiavi dei ritagli. Per impostazione predefinita, tutti i ritagli.';
$_lang['imageplus.imageplusrecalculate.limit'] = 'Numero massimo di valori da modificare, 0 per tutti. Eseguire di nuovo lo snippet per continuare.';
