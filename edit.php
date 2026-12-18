
<?php

include "db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid contact ID.");
}

$stmt = $conn->prepare(
    "SELECT * FROM contacts WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$contact = $result->fetch_assoc();

if (!$contact) {
    die("Contact not found.");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Contact</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="form-box">

        <h2>Edit Contact</h2>

        <form action="update.php" method="POST">

            <input type="hidden"
                   name="id"
                   value="<?= (int)$contact['id'] ?>">

            <input type="text"
                   name="full_name"
                   value="<?= htmlspecialchars($contact['full_name'], ENT_QUOTES, 'UTF-8') ?>"
                   required>

            <input type="email"
                   name="email"
                   value="<?= htmlspecialchars($contact['email'], ENT_QUOTES, 'UTF-8') ?>"
                   required>

            <input type="text"
                   name="phone"
                   value="<?= htmlspecialchars($contact['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <button type="submit">Update Contact</button>

        </form>

        <p><a href="index.php">Back to Contacts</a></p>

    </div>

</div>

</body>
</html>
