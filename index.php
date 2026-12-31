<?php 

require __DIR__ . '/connect.php';

$search = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM exam_players";

if ($search !== '') {
    $sql .= " WHERE player_name LIKE ? OR age LIKE ?";
}

$sql .= " ORDER BY player_id DESC";

$stmt = $pdo->prepare($sql);

if ($search !== '') {
    $stmt->execute([
        "%$search%",
        "%$search%"
    ]);
} else {
    $stmt->execute();
}

$exam_players = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Player Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Player Management System</h1>

    <a href="add.php" class="add-btn">Add New Player</a>

    <form method="GET" action="index.php">

        <input
            type="text"
            name="search"
            placeholder="Search by Player name or age..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <button type="submit">Search</button>

        <a href="index.php">Reset</a>

    </form>

    <table>

        <tr>
            <th>player_id</th>
            <th>player_name</th>
            <th>age</th>
            <th>city_id</th>
        </tr>

        <?php if (count($exam_players) > 0): ?>

            <?php foreach ($exam_players as $exam_player): ?>

            <tr>

                <td>
                    <?= (int)$exam_player['player_id'] ?>
                </td>

                <td>
                    <?= htmlspecialchars($exam_player['player_name']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($exam_player['age']) ?>
                </td>


                <td>
                    <?= htmlspecialchars($exam_player['city_id']) ?>
                </td>

                <td>

                    <a href="edit.php?id=<?= (int)$exam_player['player_id'] ?>"
                       class="edit-btn">Edit</a>

                    <form method="POST" action="delete.php"
                          class="inline-form"
                          onsubmit="return confirm('Are you sure?')">

                        <input type="hidden" name="player_id"
                               value="<?= (int)$exam_player['player_id'] ?>">

                        <button type="submit" class="delete-btn">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="4">No player found.</td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>


