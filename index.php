<?php
require_once __DIR__ . '/api.php';

$keyword = $_GET['search'] ?? '';
$result = fetchGames($keyword, 12);
$games = $result['data']['results'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Game - RAWG REST Client</title>
    <style>
        body { font-family: Arial, sans-serif; background: #121212; color: #f1f1f1; margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: auto; }
        h1 { text-align: center; color: #00d8ff; }
        .search-box { display: flex; justify-content: center; gap: 10px; margin-bottom: 25px; }
        input[type="text"] { padding: 10px; width: 320px; border-radius: 6px; border: none; }
        button { padding: 10px 18px; border: none; border-radius: 6px; background: #00d8ff; color: #121212; font-weight: bold; cursor: pointer; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .card { background: #1e1e1e; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.4); }
        .card img { width: 100%; height: 150px; object-fit: cover; background: #333; }
        .card-body { padding: 15px; }
        .card-title { font-size: 16px; font-weight: bold; margin: 0 0 8px; }
        .meta { font-size: 13px; color: #bbb; margin: 4px 0; }
        .alert { background: #b00020; padding: 12px; border-radius: 6px; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <h1>Katalog Video Game (RAWG API)</h1>

    <form class="search-box" method="GET">
        <input type="text" name="search" placeholder="Cari judul game (misal: GTA, Zelda)..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit">Cari Game</button>
    </form>

    <?php if ($result['status_code'] !== 200): ?>
        <div class="alert">
            Gagal mengambil data dari RAWG API (HTTP Status: <?= htmlspecialchars((string)$result['status_code']) ?>). Pastikan API Key sudah benar.
        </div>
    <?php elseif (empty($games)): ?>
        <p style="text-align:center;">Game tidak ditemukan.</p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($games as $game): ?>
                <div class="card">
                    <img src="<?= htmlspecialchars($game['background_image'] ?? '') ?>" alt="<?= htmlspecialchars($game['name'] ?? 'Game') ?>">
                    <div class="card-body">
                        <div class="card-title"><?= htmlspecialchars($game['name'] ?? '-') ?></div>
                        <div class="meta">Rilis: <?= htmlspecialchars($game['released'] ?? '-') ?></div>
                        <div class="meta">Rating: <?= htmlspecialchars((string)($game['rating'] ?? '-')) ?> / 5</div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<p style="text-align:center; color:#888; margin-top:30px;">Dikembangkan oleh Kelompok 5 - Tugas Besar CI/CD</p>
</div>
</body>
</html>
