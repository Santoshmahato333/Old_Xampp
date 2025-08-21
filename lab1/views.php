<?php
$conn = mysqli_connect('localhost', 'root', '', 'lab1');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $path = "uploads/";

    // Create the "uploads" directory if it doesn't exist
    if (!file_exists($path)) {
        mkdir($path, 0755, true);
    }

    $id = $_POST['id']; // Assuming you have an 'id' field in your form

    // Loop through each uploaded file
    for ($i = 0; $i < count($_FILES["images"]["name"]); $i++) {
        $tmp_name = $_FILES["images"]["tmp_name"][$i];
        $name = $_FILES["images"]["name"][$i];

        $targetFile = $path . $name;

        // Move the uploaded file to the "uploads" directory
        if (move_uploaded_file($tmp_name, $targetFile)) {
            // Insert image information into the database
            $imgQuery = "INSERT INTO gallery (user_id, image) VALUES ('$id', '$name')";
            $result = mysqli_query($conn, $imgQuery);

            if ($result) {
                echo "File $name has been uploaded and inserted into the database successfully.<br>";
            } else {
                echo "Error inserting data for $name into the database: " . mysqli_error($conn) . "<br>";
            }
        } else {
            echo "Error uploading $name.<br>";
        }
    }
}
?>

<form action="" method="POST" enctype="multipart/form-data">
    <input type="text" name="id" placeholder="User ID"> 
    <input type="file" name="images[]" multiple><br><br>
    <input type="submit" value="Upload and Insert">
</form>
