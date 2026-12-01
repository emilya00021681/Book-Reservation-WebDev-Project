<?php

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Connect to database
require_once "connection.php";

// Get search information
$search = "";
$category = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

if (isset($_GET['category'])) {
    $category = $_GET['category'];

    if ($category != "") {
        $category = str_pad($category, 3, "0", STR_PAD_LEFT);
    }
}

// Retrieve categories from database
$categorySQL = "SELECT * FROM Categories";

$categoryResult = $conn->query($categorySQL);

// Number of books to display per page
$limit = 5;

// Get current page number
$page = 1;

if (isset($_GET['page'])) {
    $page = (int)$_GET['page'];
}

// Calculate starting book
$offset = ($page - 1) * $limit;

// Prepare search term for partial matching
$searchTerm = "%" . $search . "%";

// Count matching books
$countSQL = "SELECT COUNT(*) AS total
             FROM Books
             WHERE (? = '' OR BookTitle LIKE ? OR Author LIKE ?)
             AND (? = '' OR CategoryID = ?)";

$countStmt = $conn->prepare($countSQL);

$countStmt->bind_param(
    "sssss",
    $search,
    $searchTerm,
    $searchTerm,
    $category,
    $category
);

$countStmt->execute();

$countResult = $countStmt->get_result();

$totalBooks = $countResult->fetch_assoc()['total'];

// Calculate total pages
$totalPages = ceil($totalBooks / $limit);


// SQL query to retrieve books and their categories
$sql = "SELECT Books.*, Categories.CategoryDescription
        FROM Books
        JOIN Categories
        ON Books.CategoryID = Categories.CategoryID
        WHERE (? = '' OR BookTitle LIKE ? OR Author LIKE ?)
        AND (? = '' OR Books.CategoryID = ?)
        ORDER BY BookTitle
        LIMIT ? OFFSET ?";

// Prepare SQL statement
$stmt = $conn->prepare($sql);

// Attach search information
$stmt->bind_param(
    "sssssii",
    $search,
    $searchTerm,
    $searchTerm,
    $category,
    $category,
    $limit,
    $offset
);

// Execute query
$stmt->execute();

// Get results
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>
    <title>Browse Books | TUD Bookshelf</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>

<body>

<header>

    <h1>BOOKSHELF.</h1>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="books.php">Browse Books</a>
        <a href="my-reservations.php">My Reservations</a>
        <a href="logout.php">Logout</a>
    </nav>

</header>

<main class="books-container">

    <section class="books-heading">

        <p class="subtitle">YOUR PERSONAL LIBRARY</p>

        <h2>Explore the library.</h2>

        <p>Find your next favourite read.</p>

    </section>

    <!-- Search form -->

    <form action="books.php" method="GET" class="search-form">

        <label for="search">Search by title or author</label>

        <input
            type="text"
            name="search"
            id="search"
            placeholder="Enter a book title or author"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <label for="category">Choose a category</label>

        <select name="category" id="category">

            <option value="">All Categories</option>

            <?php while ($cat = $categoryResult->fetch_assoc()) { ?>

                <option
                    value="<?php echo $cat['CategoryID']; ?>"
                    <?php if ($category == $cat['CategoryID']) echo "selected"; ?>
                >

                    <?php echo htmlspecialchars($cat['CategoryDescription']); ?>

                </option>

            <?php } ?>

        </select>

        <button type="submit">Search Books</button>

    </form>


    <!-- Display books -->

    <section class="book-results">

        <h2>Book Collection</h2>

        <?php if ($result->num_rows > 0) { ?>

            <?php while ($book = $result->fetch_assoc()) { ?>

                <div class="book-card">

                    <h3>
                        <?php echo htmlspecialchars($book['BookTitle']); ?>
                    </h3>

                    <p>
                        Author:
                        <?php echo htmlspecialchars($book['Author']); ?>
                    </p>

                    <p>
                        Category:
                        <?php echo htmlspecialchars($book['CategoryDescription']); ?>
                    </p>

                    <p>
                        Edition:
                        <?php echo $book['Edition']; ?>
                    </p>

                    <p>
                        Year:
                        <?php echo $book['Year']; ?>
                    </p>

                    <?php if ($book['Reserved'] == 'N') { ?>

<p class="available">Available</p>

<form action="reservations.php" method="POST">

    <input
        type="hidden"
        name="ISBN"
        value="<?php echo htmlspecialchars($book['ISBN']); ?>"
    >

    <button type="submit">Reserve Book</button>

</form>

<?php } else { ?>

<p class="unavailable">Already Reserved</p>

<?php } ?>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No books found. Try another search.</p>

        <?php } ?>

    </section>


    <!-- Pagination -->

    <div class="pagination">

        <?php if ($page > 1) { ?>

            <a href="?search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&page=<?php echo $page - 1; ?>">
                Previous
            </a>

        <?php } ?>

        <?php if ($totalPages > 0) { ?>

            <span>
                Page <?php echo $page; ?> of <?php echo $totalPages; ?>
            </span>

        <?php } ?>

        <?php if ($page < $totalPages) { ?>

            <a href="?search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&page=<?php echo $page + 1; ?>">
                Next
            </a>

        <?php } ?>

    </div>

</main>

</body>
</html>