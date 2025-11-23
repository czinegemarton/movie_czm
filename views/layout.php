<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Film Nyilvántartó</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #460000ff;}
        .button { padding: 10px 40px; background-color: #7f0000ff; color: white; text-decoration: none; border-radius: 5px; }
        .button:hover { background-color: #790000ff; }
        form input, form select, form textarea { padding: 5px; margin: 7px 1; width: 250px; }
    </style>    
</head>
<body>
    <nav>
        <a href="index.php" class="button">Filmek</a>
        <a href="index.php?action=create" class="button">Új Film Hozzáadása</a>
    </nav>
    <hr>
    <?= $content ?? '' ?>
</body>
</html>
