<?php 
session_start();
if(!isset($_SESSION["email"])){
  header("location:index.php");
}
include('navbar.php');
include('tenant-engine.php');
?>
<style>
body {
  font-family: Arial, sans-serif;
  background-color: #f4f4f4;
  text-align: center;
}

.card {
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  width: 300px;
  margin: 20px auto;
  text-align: center;
  background-color: white;
  border-radius: 5px;
  padding: 16px;
}

button {
  border: none;
  outline: none;
  display: inline-block;
  padding: 10px;
  color: white;
  background-color: #000;
  cursor: pointer;
  width: 100%;
  font-size: 18px;
  border-radius: 5px;
}

button:hover {
  opacity: 0.7;
}

.form-group {
  text-align: left;
  margin: 10px 0;
}

.modal {
  display: none;
  position: fixed;
  z-index: 1;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0,0,0,0.4);
}

.modal-content {
  background-color: #fefefe;
  margin: 15% auto;
  padding: 20px;
  border: 1px solid #888;
  width: 300px;
}

.close {
  color: #aaa;
  float: right;
  font-size: 28px;
}

.close:hover,
.close:focus {
  color: black;
  text-decoration: none;
  cursor: pointer;
}
</style>

<center><h3>Tenant Profile</h3></center>
<div class="container">
<?php 
include("config/config.php");
$u_email = $_SESSION["email"];

$sql = "SELECT * FROM tenant WHERE email='$u_email'";
$result = mysqli_query($db, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($rows = mysqli_fetch_assoc($result)) {
?>

<div class="card">
  <img src="images/avatar.png" alt="Avatar" style="height:200px; width: 100%">
  <h1><?php echo $rows['full_name']; ?></h1>
  <p class="title"><?php echo $rows['email']; ?></p>
  <p><b>Phone No.: </b><?php echo $rows['phone_no']; ?></p>
  <p><b>Address: </b><?php echo $rows['address']; ?></p>
  <p><b>Id Type: </b><?php echo $rows['id_type']; ?></p>
  <p><img src="<?php echo $rows['id_photo']; ?>" height="100px"></p>

  <p><button onclick="document.getElementById('myModal').style.display='block'">Update Profile</button></p>

  <div class="modal" id="myModal">
    <div class="modal-content">
      <span class="close" onclick="document.getElementById('myModal').style.display='none'">&times;</span>
      <h4>Update Profile</h4>
      <form method="POST">
        <div class="form-group">
          <label for="full_name">Full Name:</label>
          <input type="hidden" value="<?php echo $rows['tenant_id']; ?>" name="tenant_id">
          <input type="text" id="full_name" value="<?php echo $rows['full_name']; ?>" name="full_name" required>
        </div>
        <div class="form-group">
          <label for="email">Email:</label>
          <input type="email" id="email" value="<?php echo $rows['email']; ?>" name="email" readonly>
        </div>
        <div class="form-group">
          <label for="phone_no">Phone No.:</label>
          <input type="text" id="phone_no" value="<?php echo $rows['phone_no']; ?>" name="phone_no" required>
        </div>
        <div class="form-group">
          <label for="address">Address:</label>
          <input type="text" id="address" value="<?php echo $rows['address']; ?>" name="address" required>
        </div>
        <div class="form-group">
          <label for="id_type">Type of ID:</label>
          <input type="text" value="<?php echo $rows['id_type']; ?>" name="id_type" readonly>
        </div>
        <div class="form-group">
          <label>Your Id:</label><br>
          <img src="<?php echo $rows['id_photo']; ?>" id="output_image" height="100px" readonly>
        </div>
        <hr>
        <center><button id="submit" name="tenant_update">Update</button></center><br>
      </form>
    </div>
  </div>
</div>

<?php 
    }
} 
?>

</div>

<script>
  // Close the modal when clicking anywhere outside of it
  window.onclick = function(event) {
    const modal = document.getElementById('myModal');
    if (event.target == modal) {
      modal.style.display = "none";
    }
  }
</script>

</body>
</html>
