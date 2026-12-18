
<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (!$id || $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid information.");
    }

    $sql = "UPDATE contacts
            SET full_name = ?, email = ?, phone = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssi",
        $name,
        $email,
        $phone,
        $id
    );

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Update failed.";
    }

    $stmt->close();
}

$conn->close();

?>
