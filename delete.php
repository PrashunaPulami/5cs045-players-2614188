<?php 

require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request.");
}

$player_id = filter_input(INPUT_POST, 'player_id', FILTER_VALIDATE_INT);

if (!$player_id) {
    exit("Invalid Player  ID.");
}

$sql = "DELETE FROM exam_players WHERE player_id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$player_id]);

header("Location: index.php");
exit;

?>