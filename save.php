<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');

if ($title === '' || $content === '') {
    echo 'Le titre et le contenu sont obligatoires. <a href="add.php">Revenir</a>';
    exit;
}

$dataFile = __DIR__ . '/data.json';
$posts = [];
if (file_exists($dataFile)) {
    $json = file_get_contents($dataFile);
    $decoded = json_decode($json, true);
    if (is_array($decoded)) {
        $posts = $decoded;
    }
}

$newPost = [
    'title' => $title,
    'content' => $content,
    'date' => date('c'),
];

$posts[] = $newPost;

file_put_contents($dataFile, json_encode($posts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header('Location: index.php');
exit;
