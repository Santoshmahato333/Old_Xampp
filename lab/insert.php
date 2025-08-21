<?php
$conn = mysqli_connect('localhost', 'root', '', 'divyagyancollege');
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

if (!empty($_POST)) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $sql = "INSERT INTO student(`name`,`gender`,`email`,`phone`) VALUES($name,$gender,$email,$phone)";
    if (mysqli_query($conn, $sql)) {
        echo "Data insertion successful";
    } else {
        echo "Couldn't insert the data";
    }
}
?>

<form action="" method="post">
    <label for="fname">Name:</label><br>
    <input type="text" id="name" name="name"><br>
    <label for="lname">Gender:</label><br>
    <select id="gender" name="gender">
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select><br>
    <label for="email">Email ID:</label><br>
    <input type="email" id="email" name="email" required><br>
    <label for="phone">Phone Number:</label><br>
    <input type="tel" id="phone" name="phone">
    <button type="submit">Add Record</button>
</form>