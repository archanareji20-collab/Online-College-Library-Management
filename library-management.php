<?php
// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "college_library";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Display Books
function displayBooks($conn) {
    $sql = "SELECT * FROM books";
    $result = $conn->query($sql);
    echo "<h2>Book List</h2>";
    echo "<table border='1'><tr><th>ID</th><th>Title</th><th>Author</th><th>Available</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['book_id']}</td>
                <td>{$row['title']}</td>
                <td>{$row['author']}</td>
                <td>{$row['available']}</td>
              </tr>";
    }
    echo "</table>";
}

// Search Book
if (isset($_POST['search'])) {
    $search = $_POST['search'];
    $sql = "SELECT * FROM books WHERE title LIKE '%$search%' OR author LIKE '%$search%'";
    $result = $conn->query($sql);
    echo "<h2>Search Results</h2>";
    echo "<table border='1'><tr><th>ID</th><th>Title</th><th>Author</th><th>Available</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['book_id']}</td>
                <td>{$row['title']}</td>
                <td>{$row['author']}</td>
                <td>{$row['available']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    displayBooks($conn);
}

// Issue Book
if (isset($_POST['issue_book_id']) && isset($_POST['student_id'])) {
    $book_id = $_POST['issue_book_id'];
    $student_id = $_POST['student_id'];
    // Check if book available
    $sql = "SELECT available FROM books WHERE book_id='$book_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    if ($row['available'] > 0) {
        // Issue the book
        $conn->query("INSERT INTO issued_books (book_id, student_id, issued_date) VALUES ('$book_id', '$student_id', NOW())");
        $conn->query("UPDATE books SET available = available - 1 WHERE book_id = '$book_id'");
        echo "<p>Book issued successfully!</p>";
    } else {
        echo "<p>Book not available.</p>";
    }
}
?>

<!-- HTML Form for Search and Issue -->
<form method="post">
    <label>Search Book:</label>
    <input type="text" name="search" />
    <input type="submit" value="Search" />
</form>
<br>
<form method="post">
    <label>Issue Book ID:</label>
    <input type="number" name="issue_book_id" required />
    <label>Student ID:</label>
    <input type="number" name="student_id" required />
    <input type="submit" value="Issue Book" />
</form>