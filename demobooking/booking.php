<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/css/booking.css">
  <title>Book a House</title>
</head>
<body>
  <h1>Book a House</h1>
  <form action="server.php" method="post">
    <label for="house_id">House ID:</label>
    <input type="number" id="house_id" name="house_id" required>
    <label for="start_date">Start Date:</label>
    <input type="date" id="start_date" name="start_date" required>
    <label for="end_date">End Date:</label>
    <input type="date" id="end_date" name="end_date" required>
    <button type="submit">Book</button>
  </form>
</body>
</html>