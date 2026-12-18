
<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
        die("Invalid contact ID.");
    }

    $stmt = $conn->prepare(
        "DELETE FROM contacts WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Delete failed.";
    }

    $stmt->close();
}

$conn->close();

?>
