<?php
require_once "db.php";
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bookId = (int)$_POST["book_id"];
    $memberId = (int)$_POST["member_id"];

    $bStmt = $conn->prepare("SELECT copies FROM books WHERE book_id = ?");
    $bStmt->bind_param("i", $bookId);
    $bStmt->execute();
    $book = $bStmt->get_result()->fetch_assoc();

    $mStmt = $conn->prepare("SELECT member_id FROM members WHERE member_id = ?");
    $mStmt->bind_param("i", $memberId);
    $mStmt->execute();
    $member = $mStmt->get_result()->fetch_assoc();

    if (!$book) {
        $msg = "ERROR: Book not found";
    } elseif (!$member) {
        $msg = "ERROR: Member not found";
    } elseif ((int)$book["copies"] <= 0) {
        $msg = "ERROR: No copies available";
    } else {
        $today = date("Y-m-d");
        $due = date("Y-m-d", strtotime("+14 days"));

        $conn->begin_transaction();
        try {
            $ins = $conn->prepare("INSERT INTO issues (book_id, member_id, issue_date, due_date) VALUES (?, ?, ?, ?)");
            $ins->bind_param("iiss", $bookId, $memberId, $today, $due);
            $ins->execute();

            $upd = $conn->prepare("UPDATE books SET copies = copies - 1 WHERE book_id = ?");
            $upd->bind_param("i", $bookId);
            $upd->execute();

            $conn->commit();
            $msg = "Book issued. Issue ID: " . $conn->insert_id . " | Due date: " . $due;
        } catch (Throwable $e) {
            $conn->rollback();
            $msg = "ERROR: Issue failed.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Issue Book - LMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Issue Book</h1>
        <nav>
            <a href="index.php">Pending Returns</a>
            <a href="books.php">Books</a>
            <a href="members.php">Members</a>
            <a href="issue.php">Issue Book</a>
            <a href="return.php">Return Book</a>
        </nav>

        <?php if ($msg !== ""): ?><p class="msg"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

        <form method="post">
            <input type="number" name="book_id" placeholder="Book ID" required>
            <input type="number" name="member_id" placeholder="Member ID" required>
            <button type="submit">Issue Book</button>
        </form>
    </div>
</body>
</html>