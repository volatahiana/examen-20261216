<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Coopérative</title>
<style>
body{font-family:system-ui,sans-serif;max-width:960px;margin:2rem auto;padding:0 1rem;color:#222}
nav{display:flex;gap:1rem;margin:1rem 0 2rem}
table{width:100%;border-collapse:collapse;margin:1rem 0}
th,td{padding:.5rem;border-bottom:1px solid #ddd;text-align:left}
th{background:#222E76;color:#fff}
a{color:#222E76}
label{display:inline-block;margin:.35rem}
input{font:inherit;padding:.3rem}
button{font:inherit;padding:.35rem .7rem}
section{margin:2rem 0}
.flash{padding:.7rem;margin:1rem 0;border-radius:4px}
.flash.success{background:#e5f5e9}
.flash.error{background:#fde8e8}
.flash.info{background:#e8f0fe}
</style>
</head>
<body>
<?php if (is_array($flash) && isset($flash['type'], $flash['message'])): ?>
<p class="flash <?= htmlspecialchars($flash['type']) ?>" role="status">
  <?= htmlspecialchars($flash['message']) ?>
</p>
<?php endif; ?>
<nav aria-label="Navigation principale">
  <a href="/journalier">Journal</a>
  <a href="/interventions/nouvelle">Nouvelle intervention</a>
  <a href="/salaires">Salaires</a>
</nav>
<?= $content ?></body>
</html>
