<?php
require_once "db.php";
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_book"])) {
    $title = trim($_POST["title"]);
    $author = trim($_POST["author"]);
    $category = trim($_POST["category"]);
    $copies = (int)$_POST["copies"];

    if ($title !== "" && $author !== "" && $copies >= 0) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, category, copies) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $title, $author, $category, $copies);
        $stmt->execute();
        $msg = "Book added with ID: " . $conn->insert_id;
    } else {
        $msg = "ERROR: Invalid book details.";
    }
}

if (isset($_GET["delete"])) {
    $bookId = (int)$_GET["delete"];

    $chk = $conn->prepare("SELECT COUNT(*) AS cnt FROM issues WHERE book_id = ? AND return_date IS NULL");
    $chk->bind_param("i", $bookId);
    $chk->execute();
    $cnt = (int)$chk->get_result()->fetch_assoc()["cnt"];

    if ($cnt > 0) {
        $msg = "Cannot delete: book is currently issued.";
    } else {
        $conn->begin_transaction();
        try {
            $delIssues = $conn->prepare("DELETE FROM issues WHERE book_id = ?");
            $delIssues->bind_param("i", $bookId);
            $delIssues->execute();

            $delBook = $conn->prepare("DELETE FROM books WHERE book_id = ?");
            $delBook->bind_param("i", $bookId);
            $delBook->execute();

            $conn->commit();
            $msg = "Book deleted.";
        } catch (Throwable $e) {
            $conn->rollback();
            $msg = "ERROR: Could not delete book.";
        }
    }
}

$q = trim($_GET["q"] ?? "");
if ($q !== "") {
    $like = "%" . $q . "%";
    $stmt = $conn->prepare("SELECT book_id, title, author, category, copies FROM books WHERE title LIKE ? OR author LIKE ? OR category LIKE ?");
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $books = $stmt->get_result();
} else {
    $books = $conn->query("SELECT book_id, title, author, category, copies FROM books ORDER BY book_id ASC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Books - LMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Books</h1>
        <nav>
            <a href="index.php">Pending Returns</a>
            <a href="books.php">Books</a>
            <a href="members.php">Members</a>
            <a href="issue.php">Issue Book</a>
            <a href="return.php">Return Book</a>
        </nav>

        <?php if ($msg !== ""): ?><p class="msg"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

        <h3>Add Book</h3>
        <form method="post">
            <input type="text" name="title" placeholder="Title" required>
            <input type="text" name="author" placeholder="Author" required>
            <input type="text" name="category" placeholder="Category">
            <input type="number" name="copies" min="0" value="1" required>
            <button type="submit" name="add_book">Add Book</button>
        </form>

        <h3>Search Books</h3>
        <form method="get">
            <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Title / Author / Category">
            <button type="submit">Search</button>
            <a href="books.php">Reset</a>
        </form>

        <h3>All Books</h3>
        <table>
            <tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Copies</th><th>Action</th></tr>
            <?php while ($row = $books->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$row["book_id"] ?></td>
                    <td><?= htmlspecialchars($row["title"]) ?></td>
                    <td><?= htmlspecialchars($row["author"]) ?></td>
                    <td><?= htmlspecialchars($row["category"]) ?></td>
                    <td><?= (int)$row["copies"] ?></td>
                    <td><a href="books.php?delete=<?= (int)$row["book_id"] ?>" onclick="return confirm('Delete this book?')">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>