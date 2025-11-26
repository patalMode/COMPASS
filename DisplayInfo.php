<?php
$conn = new mysqli("localhost", "root", "", "useraccountsdb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT city, country, activity, info FROM form";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

if ($result->num_rows > 0): ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Last Trip Submission</title>
  <link rel="stylesheet" href="Display.css">
</head>
<body>

  <header>Latest Trip Submission</header>
  <div class="container">
    <h2>Your Most Recent Trip Plan</h2>

<?php while ($row = $result->fetch_assoc()): ?>
    <div class="trip">
      <p><strong>Destination:</strong> <?= htmlspecialchars($row["city"]) ?>, <?= htmlspecialchars($row["country"]) ?></p>
      <p><strong>Activities:</strong> <?= htmlspecialchars($row["activity"]) ?></p>
      <p><strong>Requested Info:</strong> <?= htmlspecialchars($row["info"]) ?></p>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <p>No trip plans found.</p>
<?php endif; ?>

    <div class="back-btn">
      <a href="TripPlanner.php">Back to Planner</a>
    </div>
  </div>

</body>
</html>

<?php
$conn->close();
?>
