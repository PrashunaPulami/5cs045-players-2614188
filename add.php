<?php 

require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $player_name = trim($_POST['player_name'] ?? '');
    $age = $_POST['age'] ?? '';
    $city_id = trim($_POST['city_id'] ?? '');

    if (
        $player_name === '' ||
        !in_array($city_id, [1, 2, 3, 4, 5], true) ||
        $city_id === '' ||
        !filter_var($city_id, FILTER_VALIDATE_EMAIL)
    ) {

        $error = "Please enter a valid palyer name, age and cityid.";

    } else {

        $sql = "INSERT INTO exam_players (player_name, age, city_id)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$player_name, $age, $city_id]);

        header("Location: index.php");
        exit;

    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Palyer</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Add New Player</h2>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="add.php">

        <label>Player Name:</label>

        <input type="text" name="player_name" required>

        <label>City ID :</label>

        <select name="city_id" required>

            <option value="">Select City ID</option>

            <option value='1'>1</option>

            <option value='2'>2</option>

            <option value='3'>3</option>

            <option value= '4'>4</option>

            <option value= '5'>5</option>

        </select>

        <label>Age:</label>

        <input type="number" name="age" required>

        <button type="submit">Add Player</button>

    </form>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>
