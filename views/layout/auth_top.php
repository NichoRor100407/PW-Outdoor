<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Basecamp Rental</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="public/css/style.css?v=<?= filemtime(BASE_PATH . '/public/css/style.css') ?>"></head><body>
<main class="auth">
  <section class="auth-hero">
    <p class="brand">Basecamp</p>
    <h1>Tenda, carrier, kompor. Pesan dari rumah, ambil di pos.</h1>
    <p>Stok alat selalu tercatat, jadi tidak ada lagi rebutan sleeping bag di hari Jumat.</p>
  </section>
  <section class="auth-panel">
    <?php require BASE_PATH . '/views/layout/flash.php'; ?>
