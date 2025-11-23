<?php



require_once __DIR__ . '/../../config/database.php';
; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filmId = (int)($_POST['film_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);

    if ($filmId <= 0 || $rating < 1 || $rating > 5) {
        die('Érvénytelen értékelés.');
    }

    
    $stmt = $pdo->prepare('INSERT INTO ratings (film_id, rating) VALUES (?, ?)');
    $stmt->execute([$filmId, $rating]);

    
    $stmt = $pdo->prepare(
        'UPDATE films 
         SET rating_avg = (SELECT AVG(rating) FROM ratings WHERE film_id = ?) 
         WHERE film_id = ?'
    );
    $stmt->execute([$filmId, $filmId]);

    header('Location: film.php?id=' . $filmId);
    exit;
}


?>