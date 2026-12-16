<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Coopérative de tracteurs') ?></title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #20252b;
            background: #f4f6f8;
            line-height: 1.5;
        }
        header {
            background: #214e34;
            color: #fff;
            padding: 1rem max(1rem, calc((100% - 1200px) / 2));
        }
        header > a { color: #fff; text-decoration: none; font-size: 1.15rem; }
        nav { display: flex; flex-wrap: wrap; gap: .6rem 1.2rem; margin-top: .7rem; }
        nav a { color: #fff; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
        .card {
            background: #fff;
            border-radius: 8px;
            padding: 1.2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.08);
            overflow-x: auto;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 0 1rem;
        }
        label { display: block; font-weight: bold; margin-bottom: .8rem; }
        input, select {
            display: block;
            width: 100%;
            padding: .55rem;
            margin-top: .25rem;
            border: 1px solid #b8bec5;
            border-radius: 4px;
            background: #fff;
            font: inherit;
            font-weight: normal;
        }
        button, .button {
            display: inline-block;
            border: 0;
            border-radius: 4px;
            padding: .65rem 1rem;
            background: #214e34;
            color: #fff;
            cursor: pointer;
            text-decoration: none;
            font: inherit;
        }
        button.secondary { background: #52616f; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: .6rem; border-bottom: 1px solid #dde1e5; text-align: left; }
        th { background: #e8f0ea; white-space: nowrap; }
        tfoot td { font-weight: bold; background: #f5f7f5; }
        .alert { padding: .8rem 1rem; border-radius: 5px; margin-bottom: 1rem; }
        .success { color: #145c32; background: #e0f4e7; }
        .error { color: #8a1c1c; background: #fde8e8; }
        .info { color: #174a70; background: #e5f2fb; }
        .errors { color: #8a1c1c; }
        .muted { color: #636c75; }
        .badge {
            display: inline-block;
            padding: .2rem .5rem;
            margin: .15rem;
            border-radius: 4px;
            background: #e0f4e7;
            color: #145c32;
        }
        .badge.unavailable { background: #fde8e8; color: #8a1c1c; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem; }
        .actions { display: flex; flex-wrap: wrap; gap: .6rem; align-items: end; }
        .actions label { margin-bottom: 0; }
        .small { font-size: .9rem; }
        @media (max-width: 700px) {
            th, td { padding: .45rem; font-size: .9rem; }
        }
    </style>
</head>
<body>
<header>
    <strong><a href="/">Coopérative de tracteurs</a></strong>
    <nav>
        <a href="/">Saisie d'une intervention</a>
        <a href="/journalier">Liste journalière et pannes</a>
        <a href="/salaires">Salaires et paramètres</a>
    </nav>
</header>
<main>
    <?php $flash = getFlash(); ?>
    <?php if ($flash): ?>
        <div class="alert <?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <?= $content ?>
</main>
</body>
</html>