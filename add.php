<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un article</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        form { max-width: 600px; }
        label { display: block; margin-bottom: 0.5rem; }
        input, textarea { width: 100%; padding: 0.5rem; margin-bottom: 1rem; }
        button { padding: 0.6rem 1rem; background: #007bff; color: white; border: none; border-radius: 4px; }
        a { text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
<h1>Ajouter un article</h1>
<form method="post" action="save.php">
    <label for="title">Titre</label>
    <input type="text" id="title" name="title" required minlength="2">

    <label for="content">Contenu</label>
    <textarea id="content" name="content" rows="6" required minlength="5"></textarea>

    <button type="submit">Sauvegarder</button>
</form>
<p><a href="index.php">Retour au blog</a></p>
</body>
</html>