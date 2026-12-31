<?php 

require __DIR__ . '/connect.php';

$player_id = $_GET['id'] ?? '';

if ($player_id === '' || !ctype_digit((string)$player_id) || (int)$player_id < 1) {
    exit("Invalid Player ID.");
}

$player_id = (int)$player_id;

$stmt = $pdo->prepare("SELECT * FROM exam_players WHERE player_id = ?");
$stmt->execute([$player_id]);

$exam_player = $stmt->fetch();

if (!$exam_player) {
    exit("Player not found.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $player_name = trim($_POST['player_name'] ?? '');
    $city_id = $_POST['city_id'] ?? '';

    if ($player_name === '' || !in_array($city_id, [1, 2, 3, 4, 5], true)) {

        $error = "Please enter valid Player details.";

    } else {

        $sql = "UPDATE exam_players
                SET player_name = ?, age = ?
                WHERE player_id = ?, city_id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$player_name, $age, $player_id, $city_id]);

        header("Location: index.php");
        exit;

    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Player</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Edit Player</h2>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Player Name:</label>

        <input type="text" name="player_name"
               value="<?= htmlspecialchars($_POST['player_name'] ?? $exam_player['player_name']) ?>"
               required>

        <label>city_id:</label>

        <select name="city_id" required>

            <option value= '1'
                <?= (($_POST['city_id'] ?? $student['city_id']) === '1') ? 'selected' : '' ?>>
                1
            </option>

           <option value= '2'
                <?= (($_POST['city_id'] ?? $student['city_id']) === '2') ? 'selected' : '' ?>>
                2
            </option>

            <option value= '3'
                <?= (($_POST['city_id'] ?? $student['city_id']) === '3') ? 'selected' : '' ?>>
                3
            </option>

            <option value= '4'
                <?= (($_POST['city_id'] ?? $student['city_id']) === '4') ? 'selected' : '' ?>>
                4
            </option>

            <option value= '5'
                <?= (($_POST['city_id'] ?? $student['city_id']) === '5') ? 'selected' : '' ?>>
                5
            </option>

        </select>

        <label>Age:</label>

        <input type="number" name="age"
               value="<?= htmlspecialchars($_POST['age'] ?? $exam_player['age']) ?>"
               required>

        <button type="submit">Update Player</button>

    </form>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>
