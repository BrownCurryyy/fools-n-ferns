<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
  <title>Survey Responses</title>
</head>
<body>
  <h2>Survey Responses</h2>
  <?php
    $conn = new mysqli("localhost", "root", "", "fools_and_ferns");
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM responses";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      echo "<table border='1' cellpadding='10' cellspacing='0'>";
      echo "<tr><th>Name</th><th>Address</th><th>Phone</th><th>Favorite</th></tr>";

      while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['address']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['favorite']}</td>
              </tr>";
      }

      echo "</table>";
    } else {
      echo "No responses yet.";
    }

    $conn->close();
  ?>
</body>
</html>
