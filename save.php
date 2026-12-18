
<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter a valid name and email.");
    }

    $sql = "INSERT INTO contacts
            (full_name, email, phone)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("sss", $name, $email, $phone);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error saving contact.";
    }

    $stmt->close();
}

$conn->close();

?>
