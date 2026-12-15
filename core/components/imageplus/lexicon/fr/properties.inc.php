<?php
/**
 * Properties Lexicon Entries for Image+
 *
 * @package imageplus
 * @subpackage lexicon
 */
$_lang['imageplus.imageplus.docid'] = 'Ressource d’où provient la valeur de TV Image+ .';
$_lang['imageplus.imageplus.format'] = 'Format d’image des fichiers de recadrage. Un fichier de recadrage dans un autre format est créé lors du premier affichage. Par défaut, le format du fichier de recadrage est utilisé.';
$_lang['imageplus.imageplus.format_image'] = 'Format du fichier de recadrage';
$_lang['imageplus.imageplus.options'] = 'Options phpThumb. w, h, zc, f et q redimensionnent le recadrage de l’image, toutes les options sont disponibles dans le placeholder options.';
$_lang['imageplus.imageplus.source'] = 'ID de la source média, si la valeur est transmise avec la propriété value (p. ex. une valeur MIGX). Par défaut, la source média par défaut.';
$_lang['imageplus.imageplus.tpl'] = 'Fragment de code (chunck) pour la sortie du snippet. Les bindings @CHUNK, @FILE, @CODE et @INLINE sont pris en charge. Sans fragment de code, l’URL du fichier de recadrage est renvoyée.';
$_lang['imageplus.imageplus.check'] = 'Renvoie image ou noimage selon que la valeur contient une image ou non.';
$_lang['imageplus.imageplus.tvname'] = 'Nom de la TV Image+.';
$_lang['imageplus.imagepluscleanup.dryRun'] = 'Signaler les fichiers de recadrage inutilisés sans les supprimer.';
$_lang['imageplus.imagepluscleanup.minAge'] = 'Ignorer les fichiers de recadrage plus récents que ce nombre d’heures, car un recadrage est enregistré avant la ressource.';
$_lang['imageplus.imagepluscleanup.path'] = 'Dossier des recadrages dans les sources média. Par défaut, la partie du paramètre système imageplus.crop_path avant le premier placeholder.';
$_lang['imageplus.imagepluscleanup.source'] = 'Liste d’ID de sources média séparés par des virgules. Par défaut, les sources média des variables de modèle Image+ et la source média par défaut.';
$_lang['imageplus.imageplusmigration.dryRun'] = 'Signaler les modifications de la migration sans les enregistrer.';
$_lang['imageplus.imageplusmigration.calls'] = 'Migrer également les appels du snippet ImagePlus.';
$_lang['imageplus.imageplusrecalculate.dryRun'] = 'Afficher les modifications sans les enregistrer.';
$_lang['imageplus.imageplusrecalculate.skipWrongRatio'] = 'Ignorer les recadrages dont la zone de recadrage a un autre rapport d’aspect que le recadrage. Sinon, la zone de recadrage est ajustée au rapport d’aspect et garde son centre.';
$_lang['imageplus.imageplusrecalculate.tvname'] = 'Liste séparée par des virgules de noms ou d’ID des variables de modèle Image+. Par défaut, toutes les variables de modèle Image+.';
$_lang['imageplus.imageplusrecalculate.crop'] = 'Liste séparée par des virgules de clés de recadrage. Par défaut, tous les recadrages.';
$_lang['imageplus.imageplusrecalculate.limit'] = 'Nombre maximal de valeurs à modifier, 0 pour toutes. Exécutez à nouveau le snippet pour continuer.';
