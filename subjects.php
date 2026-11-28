<?php
$data = json_decode(file_get_contents(__DIR__ . '/subjects.json'), true);

if ($data === null) {
    die('Invalid JSON file: ' . json_last_error_msg());
}

// Return only subjects matching the requested unit count.
if (isset($_GET['units'])) {
    $filtered = [];

    foreach ($data['subjects'] as $s) {
        if ($s['units'] == $_GET['units']) {
            $filtered[] = $s;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($filtered, JSON_PRETTY_PRINT);
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Subjects</title>
</head>
<body>
    <h2>Subjects</h2>

    <table border="1" cellpadding="8">
        <tr>
            <th>Code</th>
            <th>Title</th>
            <th>Units</th>
            <th>Day</th>
            <th>Time</th>
        </tr>

        <?php foreach ($data['subjects'] as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['code']) ?></td>
            <td><?= htmlspecialchars($s['title']) ?></td>
            <td><?= $s['units'] ?></td>
            <td><?= htmlspecialchars($s['schedule']['day']) ?></td>
            <td><?= htmlspecialchars($s['schedule']['time']) ?></td>
        </tr>
        <?php $total += $s['units']; endforeach; ?>
    </table>

    <p>Total Units: <?= $total ?></p>
</body>
</html>
