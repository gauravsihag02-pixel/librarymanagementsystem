<?php
require_once "db.php";

$totalBooks = (int)$conn->query("SELECT COUNT(*) AS c FROM books")->fetch_assoc()["c"];
$totalCopies = (int)($conn->query("SELECT COALESCE(SUM(copies), 0) AS c FROM books")->fetch_assoc()["c"]);
$totalMembers = (int)$conn->query("SELECT COUNT(*) AS c FROM members")->fetch_assoc()["c"];
$pendingCount = (int)$conn->query("SELECT COUNT(*) AS c FROM issues WHERE return_date IS NULL")->fetch_assoc()["c"];

$sql = "
    SELECT i.issue_id, b.title, m.name, i.issue_date, i.due_date
    FROM issues i
    JOIN books b ON b.book_id = i.book_id
    JOIN members m ON m.member_id = i.member_id
    WHERE i.return_date IS NULL
    ORDER BY i.due_date ASC
";
$pending = $conn->query($sql);
$today = date("Y-m-d");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Library Management System</h1>
        <nav>
            <a href="index.php" class="active">Dashboard</a>
            <a href="books.php">Books</a>
            <a href="members.php">Members</a>
            <a href="issue.php">Issue Book</a>
            <a href="return.php">Return Book</a>
        </nav>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="label">Total Titles</div>
                <div class="value"><?= $totalBooks ?></div>
            </div>
            <div class="stat-card green">
                <div class="label">Available Copies</div>
                <div class="value"><?= $totalCopies ?></div>
            </div>
            <div class="stat-card purple">
                <div class="label">Total Members</div>
                <div class="value"><?= $totalMembers ?></div>
            </div>
            <div class="stat-card orange">
                <div class="label">Pending Returns</div>
                <div class="value"><?= $pendingCount ?></div>
            </div>
        </div>

        <h2>Pending Returns</h2>
        <table>
            <tr>
                <th>Issue ID</th>
                <th>Title</th>
                <th>Member</th>
                <th>Issued</th>
                <th>Due</th>
                <th>Status</th>
            </tr>
            <?php if ($pending && $pending->num_rows > 0): ?>
                <?php while ($row = $pending->fetch_assoc()): ?>
                    <?php $isLate = $today > $row["due_date"]; ?>
                    <tr>
                        <td>#<?= (int)$row["issue_id"] ?></td>
                        <td><?= htmlspecialchars($row["title"]) ?></td>
                        <td><?= htmlspecialchars($row["name"]) ?></td>
                        <td><?= htmlspecialchars($row["issue_date"]) ?></td>
                        <td><?= htmlspecialchars($row["due_date"]) ?></td>
                        <td>
                            <?php if ($isLate): ?>
                                <span class="badge badge-late">Overdue</span>
                            <?php else: ?>
                                <span class="badge badge-ok">On Time</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No pending returns.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>