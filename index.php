<?php
// Activity Registration Information System - Datu Allyomar G. Sainudin
require_once 'config.php';

$records = $pdo->query('SELECT * FROM registrations ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Registration Information System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 6px 10px; text-align: left; }
        .error { color: #b00020; }
        footer { margin-top: 30px; font-size: 0.85em; color: #555; }
    </style>
</head>
<body>
    <h1>Activity Registration Information System</h1>
    <p><a href="create.php">Add New</a></p>

    <?php if (count($records) === 0): ?>
        <p>No records found.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Registration Number</th>
                <th>Participant Name</th>
                <th>Activity Name</th>
                <th>Event Period</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($records as $record): ?>
            <tr>
                <td><?= htmlspecialchars($record['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['registration_number'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['participant_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['activity_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['event_period'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['status'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="view.php?id=<?= (int)$record['id'] ?>">View</a> |
                    <a href="edit.php?id=<?= (int)$record['id'] ?>">Edit</a> |
                    <a href="delete.php?id=<?= (int)$record['id'] ?>">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <footer>Prepared by Datu Allyomar G. Sainudin</footer>
</body>
</html>
