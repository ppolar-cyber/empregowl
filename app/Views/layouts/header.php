<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($metaDesc ?? 'EmpregOWL — Vagas compatíveis com seu perfil, na sua região.') ?>">
    <meta name="theme-color" content="#FBFAF7">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?>EmpregOWL</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 112'><path d='M50 104 C38 93 14 74 14 46 C14 31 24 21 35 23 C42 24 47 29 50 33 C53 29 58 24 65 23 C76 21 86 31 86 46 C86 74 62 93 50 104 Z' fill='%23F2F5FA' stroke='%231B1F23' stroke-width='3'/><circle cx='36' cy='45' r='4.5' fill='%231B1F23'/><circle cx='64' cy='45' r='4.5' fill='%231B1F23'/></svg>">

    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/main.css">
    <?php if (isset($extraCss)): ?>
        <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/<?= htmlspecialchars($extraCss) ?>">
    <?php endif; ?>

    <meta name="csrf-token" content="<?= Session::csrfToken() ?>">
</head>
<body class="<?= $bodyClass ?? '' ?>">
<div id="page-main">
