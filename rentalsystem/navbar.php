<!DOCTYPE html>
<html lang="en">
<head>
  <title>RentHouse</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: darkblue;
      padding: 10px 20px;
    }

    .navbar img {
      height: 50px;
    }

    .nav {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
    }

    .nav-item {
      margin: 0 15px;
    }

    .nav-link {
      text-decoration: none;
      color: #fff;
      padding: 8px 12px;
      transition: background-color 0.3s;
    }

    .nav-link:hover {
      background-color: darkorchid;
      border-radius: 4px;
    }
  </style>
</head>
<body>

<nav class="navbar">
  <a href="index.php">
    <img src="images/logo.png" alt="logo">
  </a>

  <ul class="nav">
    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
    <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
    <li class="nav-item"><a class="nav-link" href="#">Contact Us</a></li>
    <?php if (isset($_SESSION["email"]) && !empty($_SESSION['email'])) { ?>
      <li class="nav-item"><a class="nav-link" href="profile.php">My Profile</a></li>
      <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      <li class="nav-item"><a class="nav-link" href="booked-property.php">booked property</a></li>
    <?php } else { ?>
      <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
      <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
      
    <?php } ?>
  </ul>
</nav>

</body>
</html>
