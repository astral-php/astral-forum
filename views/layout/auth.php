<?php
$theme = $theme ?? 'maroon-light';
$mode = $mode ?? 'light';
$canvas = $canvas ?? 'pale';
$assetBase = rtrim((string) ($novaAssetBase ?? '/assets/nova'), '/');
?>
<!doctype html>
<html lang="<?= htmlspecialchars((string) ($lang ?? 'fr'), ENT_QUOTES, 'UTF-8') ?>"
      data-nova-theme="<?= htmlspecialchars((string) $theme, ENT_QUOTES, 'UTF-8') ?>"
      data-nova-mode="<?= htmlspecialchars((string) $mode, ENT_QUOTES, 'UTF-8') ?>"
      data-nova-canvas="<?= htmlspecialchars((string) $canvas, ENT_QUOTES, 'UTF-8') ?>"
      data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars((string) ($title ?? 'Connexion'), ENT_QUOTES, 'UTF-8') ?></title>
    <?php if (($novaEnabled ?? true) === true): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars((string) ($novaCss ?? $assetBase . '/nova.css?v=1.5.0'), ENT_QUOTES, 'UTF-8') ?>">
    <?php endif ?>
</head>
<body>
<main class="nova-page nova-auth-layout">
    <section class="nova-card">
        <div class="nova-card-header">
            <h1 class="nova-heading"><?= htmlspecialchars((string) ($brand ?? 'Astral'), ENT_QUOTES, 'UTF-8') ?></h1>
        </div>
        <?= $content ?? '' ?>
    </section>
</main>
<?php if (!empty($novaJs)): ?>
    <script src="<?= htmlspecialchars((string) $novaJs, ENT_QUOTES, 'UTF-8') ?>" defer></script>
<?php endif ?>
</body>
</html>
