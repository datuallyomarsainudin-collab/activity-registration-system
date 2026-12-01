<?php
// Activity Registration Information System - Datu Allyomar G. Sainudin
require_once 'config.php';

$errors = [];
$fields = ['registration_number', 'participant_name', 'activity_name', 'event_period', 'status'];

// Read the ID from the hidden input on POST, or from the link on GET.
$rawId = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM registrations WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

if ($record && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $field) {
        $record[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
    }

    // Required fields (trimmed, so spaces only are rejected).
    if ($record['registration_number'] === '') {
        $errors[] = 'Registration Number is required.';
    } elseif (mb_strlen($record['registration_number']) > 30) {
        $errors[] = 'Registration Number must be at most 30 characters.';
    }
    if ($record['participant_name'] === '') {
        $errors[] = 'Participant Name is required.';
    } elseif (mb_strlen($record['participant_name']) > 100) {
        $errors[] = 'Participant Name must be at most 100 characters.';
    }
    if ($record['activity_name'] === '') {
        $errors[] = 'Activity Name is required.';
    } elseif (mb_strlen($record['activity_name']) > 100) {
        $errors[] = 'Activity Name must be at most 100 characters.';
    }
    if ($record['event_period'] === '') {
        $errors[] = 'Event Period is required.';
    } elseif (mb_strlen($record['event_period']) > 50) {
        $errors[] = 'Event Period must be at most 50 characters.';
    }
    if ($record['status'] === '') {
        $errors[] = 'Status is required.';
    }

    // Status must be exactly one of the two allowed values.
    $allowedStatuses = ['Registered', 'Withdrawn'];
    if ($record['status'] !== '' && !in_array($record['status'], $allowedStatuses, true)) {
        $errors[] = 'Status must be either Registered or Withdrawn.';
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare('UPDATE registrations SET
            registration_number = :registration_number,
            participant_name = :participant_name,
            activity_name = :activity_name,
            event_period = :event_period,
            status = :status
            WHERE id = :id');
        $stmt->execute([
            ':registration_number' => $record['registration_number'],
            ':participant_name' => $record['participant_name'],
            ':activity_name' => $record['activity_name'],
            ':event_period' => $record['event_period'],
            ':status' => $record['status'],
            ':id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Registration</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 6px 10px; text-align: left; }
        .error { color: #b00020; }
        footer { margin-top: 30px; font-size: 0.85em; color: #555; }
    </style>
</head>
<body>
<?php if (!$record): ?>
    <h1>Record not found</h1>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h1>Edit Registration</h1>
    <p>ID: <?= (int)$record['id'] ?></p>

    <?php if (count($errors) > 0): ?>
        <ul class="error">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" novalidate>
        <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">
        <label for="registration_number">Registration Number</label><br>
        <input type="text" id="registration_number" name="registration_number" maxlength="30" value="<?= htmlspecialchars($record['registration_number'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="participant_name">Participant Name</label><br>
        <input type="text" id="participant_name" name="participant_name" maxlength="100" value="<?= htmlspecialchars($record['participant_name'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="activity_name">Activity Name</label><br>
        <input type="text" id="activity_name" name="activity_name" maxlength="100" value="<?= htmlspecialchars($record['activity_name'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="event_period">Event Period</label><br>
        <input type="text" id="event_period" name="event_period" maxlength="50" value="<?= htmlspecialchars($record['event_period'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="status">Status</label><br>
        <select id="status" name="status" required>
            <option value="">-- Select --</option>
            <option value="Registered"<?= $record['status'] === 'Registered' ? ' selected' : '' ?>>Registered</option>
            <option value="Withdrawn"<?= $record['status'] === 'Withdrawn' ? ' selected' : '' ?>>Withdrawn</option>
        </select><br><br>
        <button type="submit">Save Changes</button>
        <a href="index.php">Cancel</a>
    </form>
<?php endif; ?>

    <footer>Prepared by Datu Allyomar G. Sainudin</footer>
</body>
</html>
