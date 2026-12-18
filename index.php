
<?php
include "db.php";

$result = $conn->query(
    "SELECT * FROM contacts ORDER BY id DESC"
);

function clean($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Contact Management System</h1>
    <p>Manage your contacts easily.</p>

    <div class="form-box">

        <h2>Add New Contact</h2>

        <form action="save.php" method="POST">

            <input type="text"
                   name="full_name"
                   placeholder="Full Name"
                   required>

            <input type="email"
                   name="email"
                   placeholder="Email Address"
                   required>

            <input type="text"
                   name="phone"
                   placeholder="Phone Number">

            <button type="submit">Add Contact</button>

        </form>

    </div>

    <div class="table-box">

        <h2>My Contacts</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>

            <tr>
                <td><?= clean($row['id']) ?></td>
                <td><?= clean($row['full_name']) ?></td>
                <td><?= clean($row['email']) ?></td>
                <td><?= clean($row['phone']) ?></td>

                <td>
                    <a class="edit"
                       href="edit.php?id=<?= (int)$row['id'] ?>">
                       Edit
                    </a>

                    <form action="delete.php"
                          method="POST"
                          class="delete-form">

                        <input type="hidden"
                               name="id"
                               value="<?= (int)$row['id'] ?>">

                        <button class="delete"
                                type="submit">
                            Delete
                        </button>

                    </form>
                </td>
            </tr>

            <?php endwhile; ?>

        </table>

    </div>

</div>

</body>
</html>
