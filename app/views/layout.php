<?php
// Charge automatiquement tous les CSS et JS présents dans public/assets
$racine = __DIR__ . '/../../public';
$css = glob($racine . '/assets/css/*.css');
$js  = glob($racine . '/assets/js/*.js');

// Ordre des JS : jQuery d'abord, puis popper, bootstrap, les autres, custom.js en dernier
usort($js, function ($a, $b) {
    $score = function ($f) {
        $n = basename($f);
        if (preg_match('/^jquery-\d/', $n)) return 0;
        if (strpos($n, 'popper') === 0) return 1;
        if (strpos($n, 'bootstrap') === 0) return 2;
        if ($n === 'custom.js') return 9;
        return 5;
    };
    return $score($a) <=> $score($b);
});
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre ?? 'Boutique') ?></title>
<?php foreach ($css as $f): ?>
  <link rel="stylesheet" href="/assets/css/<?= basename($f) ?>">
<?php endforeach; ?>
</head>
<body>
<?= $header ?>
<?= $contenu ?>
<?= $footer ?>
<?php foreach ($js as $f): ?>
  <script src="/assets/js/<?= basename($f) ?>"></script>
<?php endforeach; ?>
</body>
</html>
