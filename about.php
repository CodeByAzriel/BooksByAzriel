<?php include 'db.php'; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>About - Books By Azriel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto&display=swap');

    body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      background-color: #fdf6f0;
      color: #3b2f2f;
    }

    main {
      max-width: 850px;
      margin: 60px auto;
      background: #fff8f1;
      padding: 40px;
      border-radius: 14px;
      box-shadow: 0 5px 20px rgba(107,66,38,0.15);
    }

    h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.6rem;
      color: #6b4226;
      margin-bottom: 25px;
      text-align: center;
    }

    p {
      font-size: 1.15rem;
      line-height: 1.8;
      margin-bottom: 20px;
    }

    strong {
      color: #c46a27;
    }

    a {
      color: #6b4226;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    a:hover {
      color: #c46a27;
    }

    @media (max-width: 768px) {
      main {
        margin: 40px 20px;
        padding: 30px 20px;
      }

      h1 {
        font-size: 2.2rem;
      }
    }
  </style>
</head>
<body>

<main>
  <h1>About This Project</h1>
  <p>Hello! I’m Ria Azriel Bhugwandeen, a software engineering student passionate about building useful and elegant web applications.</p>
  <p><strong>Books By Azriel</strong> is a portfolio project designed to showcase my skills in PHP, MySQL, JS, HTML, and CSS by creating a fully functional online bookstore.</p>
  <p>This website is <em>not</em> a real store, but rather a demonstration of my development capabilities, including database design, session handling, and responsive layout building.</p>
  <p>Feel free to browse the collection, explore features like search, filtering, cart functionality, and experience a site crafted with love for books and code.</p>
  <p>Thank you for visiting!</p>
</main>

<?php include 'footer.php'; ?>
</body>
</html>
