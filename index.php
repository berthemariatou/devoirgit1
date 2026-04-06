<?php
$dataFile = __DIR__ . '/data.json';
$posts = [];
if (file_exists($dataFile)) {
    $json = file_get_contents($dataFile);
    $posts = json_decode($json, true);
    if (!is_array($posts)) {
        $posts = [];
    }
}

usort($posts, function ($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog simple PHP (JSON)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        .post { border: 1px solid #cccccc; padding: 1rem; margin-bottom: 1rem; border-radius: 4px; }
        .post h2 { margin: 0 0 .5rem; }
        .post small { color: #666666; }
        header a { text-decoration: none; color: #ffffff; background: #007bff; padding: .5rem 1rem; border-radius: 4px; }
    </style>
</head>
<body>
<header>
    <h1>Mon blog simple</h1>
    <p><a href="add.php">Ajouter un nouvel article</a></p>
</header>

<?php if (count($posts) === 0): ?>
    <p>Aucun article pour le moment.</p>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <div class="post">
            <h2><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <small>Publié le <?php echo date('d/m/Y H:i', strtotime($post['date'])); ?></small>
            <p><?php echo nl2br(htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8')); ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
