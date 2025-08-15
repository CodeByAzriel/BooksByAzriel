<?php
include 'db.php';

// Get filters
$genreFilter = isset($_GET['genre']) ? $conn->real_escape_string($_GET['genre']) : '';
$authorFilter = isset($_GET['author']) ? $conn->real_escape_string($_GET['author']) : '';

$whereClauses = ["quantity > 0"];

if ($genreFilter !== '') {
    $whereClauses[] = "genre LIKE '%$genreFilter%'";
}
if ($authorFilter !== '') {
    $whereClauses[] = "author LIKE '%$authorFilter%'";
}

$whereSQL = '';
if (count($whereClauses) > 0) {
    $whereSQL = 'WHERE ' . implode(' AND ', $whereClauses);
}

$sqlBooks = "SELECT * FROM books $whereSQL ORDER BY created_at DESC";
$resultBooks = $conn->query($sqlBooks);

// Fetch genres and authors
$sqlGenres = "SELECT DISTINCT genre FROM books WHERE genre != '' ORDER BY genre ASC";
$resultGenres = $conn->query($sqlGenres);

$sqlAuthors = "SELECT DISTINCT author FROM books WHERE author != '' ORDER BY author ASC";
$resultAuthors = $conn->query($sqlAuthors);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Browse Books | Books By Azriel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto&display=swap');

    body {
      font-family: 'Roboto', sans-serif;
      background: #fdf6f0;
      color: #3b2f2f;
      margin: 0;
    }

    main {
      max-width: 1200px;
      margin: 60px auto;
      padding: 0 20px 40px;
    }

    .search-filter {
      background: #fff8f1;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(107, 66, 38, 0.1);
      margin-bottom: 40px;
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
      justify-content: center;
    }

    .search-filter label {
      font-weight: 600;
      margin-right: 6px;
    }

    .search-filter select, .search-filter button {
      padding: 10px 14px;
      font-size: 1rem;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    .search-filter button {
      background: #c46a27;
      color: #fdf6f0;
      border: none;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .search-filter button:hover {
      background: #a75a1e;
    }

    .book-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      justify-content: center;
    }

    .book-card {
      background: #fff8f1;
      width: 220px;
      border-radius: 14px;
      box-shadow: 0 5px 14px rgba(107,66,38,0.2);
      padding: 18px;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .book-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 26px rgba(107, 66, 38, 0.4);
    }

    .book-card img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 12px;
    }

    .book-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.2rem;
      font-weight: 700;
      color: #5a3c17;
      margin-bottom: 6px;
    }

    .book-author {
      font-style: italic;
      color: #8a6d4d;
      margin-bottom: 8px;
      font-weight: 600;
    }

    .book-price {
      color: #c46a27;
      font-weight: 700;
      font-size: 1rem;
      margin-bottom: 8px;
    }

    .low-stock {
      color: #e74c3c;
      font-weight: 700;
      font-size: 0.9rem;
      margin-bottom: 10px;
    }

    .view-button {
      background: #6b4226;
      color: #fdf6f0;
      padding: 8px 16px;
      border-radius: 24px;
      font-weight: 600;
      font-size: 0.95rem;
      display: inline-block;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }

    .view-button:hover {
      background: #a75a1e;
    }

    @media (max-width: 700px) {
      .book-card {
        width: 90%;
      }

      .search-filter {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<main>
  <section class="search-filter">
    <form method="get" action="books.php">
      <label for="genre">Genre:</label>
      <select id="genre" name="genre">
        <option value="">All Genres</option>
        <?php
        if ($resultGenres && $resultGenres->num_rows > 0) {
          while ($row = $resultGenres->fetch_assoc()) {
            $selected = ($genreFilter === $row['genre']) ? 'selected' : '';
            echo "<option value=\"" . htmlspecialchars($row['genre']) . "\" $selected>" . htmlspecialchars($row['genre']) . "</option>";
          }
        }
        ?>
      </select>

      <label for="author">Author:</label>
      <select id="author" name="author">
        <option value="">All Authors</option>
        <?php
        if ($resultAuthors && $resultAuthors->num_rows > 0) {
          while ($row = $resultAuthors->fetch_assoc()) {
            $selected = ($authorFilter === $row['author']) ? 'selected' : '';
            echo "<option value=\"" . htmlspecialchars($row['author']) . "\" $selected>" . htmlspecialchars($row['author']) . "</option>";
          }
        }
        ?>
      </select>

      <button type="submit">Search</button>
    </form>
  </section>

  <section class="book-list">
    <div class="book-grid">
      <?php
      if ($resultBooks && $resultBooks->num_rows > 0) {
        while ($book = $resultBooks->fetch_assoc()) {
          echo '<div class="book-card">';
          echo '<img src="' . htmlspecialchars($book['image_url']) . '" alt="' . htmlspecialchars($book['title']) . ' cover">';
          echo '<div class="book-title">' . htmlspecialchars($book['title']) . '</div>';
          echo '<div class="book-author">by ' . htmlspecialchars($book['author']) . '</div>';
          echo '<div class="book-price">R' . number_format($book['price'], 2) . '</div>';
          if ($book['quantity'] <= 4 && $book['quantity'] > 0) {
            echo '<div class="low-stock">Only ' . (int)$book['quantity'] . ' left!</div>';
          }
          echo '<a class="view-button" href="book.php?id=' . $book['id'] . '">View Details</a>';
          echo '</div>';
        }
      } else {
        echo '<p>No books found matching your filters.</p>';
      }
      ?>
    </div>
  </section>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
