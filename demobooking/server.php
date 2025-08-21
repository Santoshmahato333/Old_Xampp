<?php

require 'connection.php';

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $data = json_decode(file_get_contents('php://input'), true);

  switch ($data['action']) {
    case 'login':
      $username = $data['username'];
      $password = $data['password'];
      $user = $db->query("SELECT * FROM users WHERE username = '$username' AND password = '$password'")->fetch_assoc();
      if ($user) {
        session_start();
        $_SESSION['user_id'] = $user['id'];
        echo json_encode(['success' => true]);
      } else {
        echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
      }
      break;
    case 'signup':
      $username = $data['username'];
      $password = $data['password'];
      $email = $data['email'];
      $sql = "INSERT INTO users (username, password, email) VALUES ('$username', '$password', '$email')";
      if ($db->query($sql)) {
        echo json_encode(['success' => true]);
      } else {
        echo json_encode(['success' => false, 'message' => 'Failed to sign up.']);
      }
      break;
    case 'book':
      $house_id = $data['house_id'];
      $user_id = $_SESSION['user_id'];
      $start_date = $data['start_date'];
      $end_date = $data['end_date'];
      $sql = "INSERT INTO bookings (house_id, user_id, start_date, end_date) VALUES ('$house_id', '$user_id', '$start_date', '$end_date')";
      if ($db->query($sql)) {
        echo json_encode(['success' => true]);
      } else {
        echo json_encode(['success' => false, 'message' => 'Failed to book.']);
      }
      break;
    case 'get_houses':
      $houses = $db->query("SELECT * FROM houses")->fetch_all(MYSQLI_ASSOC);
      echo json_encode($houses);
      break;
    case 'get_user_bookings':
      $user_id = $_SESSION['user_id'];
      $bookings = $db->query("SELECT * FROM bookings WHERE user_id = '$user_id'")->fetch_all(MYSQLI_ASSOC);
      echo json_encode($bookings);
      break;
  }
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
  switch ($_GET['action']) {
    case 'logout':
      session_destroy();
      header('Location: index.php');
      break;
  }
}

header('Content-Type: application/json');
echo json_encode(['success' => true]);
?>