<?php /** Layout for sign-in, setup and account pages. */ ?><!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e(($title ?? 'Admin') . ' · IACA') ?></title>
<link rel="icon" href="<?= e(asset('icon.svg')) ?>" type="image/svg+xml">
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
</head>
<body class="min-h-full font-sans">
<?= $content ?>
<script src="<?= e(asset('js/admin.js')) ?>"></script>
</body>
</html>
