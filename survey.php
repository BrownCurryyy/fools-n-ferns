<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Fools & Ferns - Survey</title>
  <link rel="stylesheet" href="survey_styles.css">
</head>
<body>
  <header>
    <h1>Fools & Ferns</h1>
    <p class="tagline">Playful blooms, secret whispers.</p>
  </header>

  <main>
    <h2 class="title">Tell us about you 🌼</h2>

    <form action="submit.php" method="post" class="bubble-form">
      <label>Name:</label>
      <input type="text" name="name" required>

      <label>Address:</label>
      <input type="text" name="address" required>

      <label>Phone Number:</label>
      <input type="text" name="phone" required>

      <label>Your Favorite Finds:</label>
      <input type="text" name="favorite" required>

      <input type="submit" value="Send It 📬" class="btn">
    </form>

    <button onclick="window.location.href='home.html'" class="btn">← Back to Home</button>
  </main>

  <footer>
    <p>© 2025 Fools & Ferns. All rights reserved.</p>
  </footer>
</body>
</html>