<?php
include 'db.php';

session_start(); // Ensure user is logged in
$user_id = $_SESSION['user_id']; // Retrieve user ID from session

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']); // New password, if provided

    $errors = [];

    // Validate inputs
    if (empty($firstname) || empty($lastname) || empty($email)) {
        $errors[] = "All fields are required.";
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format.";
        }

        if (strlen($firstname) > 50 || strlen($lastname) > 50) {
            $errors[] = "Firstname and lastname should be under 50 characters.";
        }

        if (empty($errors)) {
            // Check if email is already used by another user
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $email, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $errors[] = "Email is already in use by another account.";
            } else {
                // Prepare update query
                if (!empty($password)) {
                    // Hash the new password
                    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $conn->prepare("UPDATE users SET firstname = ?, lastname = ?, email = ?, password = ? WHERE id = ?");
                    $stmt->bind_param("ssssi", $firstname, $lastname, $email, $hashedPassword, $user_id);
                } else {
                    $stmt = $conn->prepare("UPDATE users SET firstname = ?, lastname = ?, email = ? WHERE id = ?");
                    $stmt->bind_param("sssi", $firstname, $lastname, $email, $user_id);
                }

                if ($stmt->execute()) {
                    echo "Profile updated successfully";
                    // Optionally, redirect to another page or refresh the current page
                } else {
                    $errors[] = "Error: " . $conn->error;
                }

                $stmt->close();
            }
        }
    }

    // Return errors or success status
    if (!empty($errors)) {
        echo json_encode(['errors' => $errors]);
    }
}
?>
