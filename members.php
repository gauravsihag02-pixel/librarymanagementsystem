<?php
require_once "db.php";
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $joinedOn = date("Y-m-d");

    if ($name !== "") {
        $stmt = $conn->prepare("INSERT INTO members (name, phone, joined_on) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $phone, $joinedOn);
        $stmt->execute();
        $msg = "Member added with ID: " . $conn->insert_id;
    } else {
        $msg = "ERROR: Name is required.";
    }
}

$members = $conn->query("SELECT member_id, name, phone, joined_on FROM members ORDER BY member_id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Members - LMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Members</h1>
        <nav>
            <a href="index.php">Pending Returns</a>
            <a href="books.php">Books</a>
            <a href="members.php">Members</a>
            <a href="issue.php">Issue Book</a>
            <a href="return.php">Return Book</a>
        </nav>

        <?php if ($msg !== ""): ?><p class="msg"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

        <h3>Add Member</h3>
        <form method="post">
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="phone" placeholder="Phone">
            <button type="submit">Add Member</button>
        </form>

        <h3>All Members</h3>
        <table>
            <tr><th>ID</th><th>Name</th><th>Phone</th><th>Joined On</th></tr>
            <?php while ($row = $members->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$row["member_id"] ?></td>
                    <td><?= htmlspecialchars($row["name"]) ?></td>
                    <td><?= htmlspecialchars($row["phone"]) ?></td>
                    <td><?= htmlspecialchars($row["joined_on"]) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>