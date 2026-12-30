<?php
require_once "db.php";
$msg = "";
$finePerDay = 2;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $issueId = (int)$_POST["issue_id"];

    $stmt = $conn->prepare("SELECT book_id, due_date, return_date FROM issues WHERE issue_id = ?");
    $stmt->bind_param("i", $issueId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        $msg = "ERROR: Issue record not found";
    } elseif ($row["return_date"] !== null) {
        $msg = "ERROR: Book already returned";
    } else {
        $today = date("Y-m-d");
        $lateDays = (int)floor((strtotime($today) - strtotime($row["due_date"])) / 86400);
        $fine = max(0, $lateDays) * $finePerDay;
        $bookId = (int)$row["book_id"];

        $conn->begin_transaction();
        try {
            $updIssue = $conn->prepare("UPDATE issues SET return_date = ?, fine = ? WHERE issue_id = ?");
            $updIssue->bind_param("sii", $today, $fine, $issueId);
            $updIssue->execute();

            $updBook = $conn->prepare("UPDATE books SET copies = copies + 1 WHERE book_id = ?");
            $updBook->bind_param("i", $bookId);
            $updBook->execute();

            $conn->commit();
            $msg = "Book returned. Fine: Rs. " . $fine;
        } catch (Throwable $e) {
            $conn->rollback();
            $msg = "ERROR: Return failed.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Return Book - LMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Return Book</h1>
        <nav>
            <a href="index.php">Pending Returns</a>
            <a href="books.php">Books</a>
            <a href="members.php">Members</a>
            <a href="issue.php">Issue Book</a>
            <a href="return.php">Return Book</a>
        </nav>

        <?php if ($msg !== ""): ?><p class="msg"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

        <form method="post">
            <input type="number" name="issue_id" placeholder="Issue ID" required>
            <button type="submit">Return Book</button>
        </form>
    </div>
</body>
</html>