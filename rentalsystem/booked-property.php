<?php 
session_start();
isset($_SESSION["email"]);
include("navbar.php");
?>

<?php 
include("config/config.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
  font-family: Arial, sans-serif;
}

h1 {
  text-align: center;
}

h3 {
  text-align: center;
}

.card-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
}

.card {
  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
  width: 300px;
  margin: 10px;
  text-align: center;
  font-family: Arial, sans-serif;
  transition: 0.3s;
}

.card:hover {
  box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2);
  opacity: 0.8;
}

.image {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

.container {
  padding: 16px;
}

.button {
  display: block;
  width: 100%;
  padding: 10px;
  background-color: #007bff;
  color: white;
  text-align: center;
  text-decoration: none;
  border: none;
  border-radius: 5px;
  margin-top: 10px;
  transition: background-color 0.3s;
}

.button:hover {
  background-color: #0056b3;
}
</style>
</head>
<body>
<?php 
$u_email = $_SESSION['email'];
$sql3 = "SELECT * from tenant where email='$u_email'";
$result3 = mysqli_query($db, $sql3);

echo '<h1>Booked Properties</h1>';

if(mysqli_num_rows($result3) > 0) {
    while($rowss = mysqli_fetch_assoc($result3)) {
        $tenant_id = $rowss['tenant_id'];
        $sql1 = "SELECT * FROM booking where tid='$tenant_id'  and (CURRENT_TIMESTAMP - start_date < 86400)";
        $query1 = mysqli_query($db, $sql1);
        if(mysqli_num_rows($query1) > 0) {
            echo '<div class="card-container">';
            while ($ro = mysqli_fetch_assoc($query1)) {
                $prop_id = $ro['pid'];
                $sql = "SELECT * FROM add_property where property_id='$prop_id'";
                $query = mysqli_query($db, $sql);
                if(mysqli_num_rows($query) > 0) {
                    while ($rows = mysqli_fetch_assoc($query)) {
                        $property_id = $rows['property_id'];
?>

<div class="card">
<?php
$sql2 = "SELECT * FROM property_photo where property_id='$property_id'";
$query2 = mysqli_query($db, $sql2);

if(mysqli_num_rows($query2) > 0) {
    $row = mysqli_fetch_assoc($query2); 
    $photo = $row['p_photo'];
    echo '<img class="image" src="owner/'.$photo.'">';
}
?>

<div class="container">
  <h4><b><?php echo $rows['property_type']; ?></b></h4> 
  <p><?php echo $rows['city'].', '.$rows['district'] ?></p> 
  <a href="view-property.php?property_id=<?php echo $rows['property_id']; ?>" class="button">View Property</a>
</div>
</div>

<?php 
                    }
                } else {
                    echo "<h3>Searched Property not found...</h3>";
                }
            }
            echo '</div>';
        } else {
            echo '<h3><b><i>You haven\'t booked any property! Or previous Bookings have been timed out!</i></b></h3>';
        }
    }
} else {
    echo '<h3><b><i>You haven\'t booked any property! Or previous Bookings have been timed out!</i></b></h3>';
}
?>
</body>
</html>
