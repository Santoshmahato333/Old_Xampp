
<?php

$conn=mysqli_connect('localhost','root','','crud');

if(!$conn){
    die("connection failed" .mysqli_connect_error());
}
$id=$_GET['uid'];

$sql= "SELECT * FROM users WHERE uid='$id'";
$result =mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>

<h1>update values</h1>
<div class="design">
<form action="edit.php" method="post" enctype="multipart/form-data">

<label for="name">Name:</label>
<input type="name" name="name" value="<?php echo $row['name']?>" required><br><br>
<label for="email">Email:</label>
<input type="email" name="email" value="<?php echo $row['email']?>" required><br><br>
<label for="password">Password:</label>
<input type="password" name="password" value="<?php echo $row['password']?>" required><br><br>
<label for="age">Age:</label>
<input type="age" name="age" value="<?php echo $row['age']?>" required><br><br>
<label>Gender:</label>
<label> <input type="radio" name="gender" value="male" <?php if($row['gender']=='male') echo 'checked'?>>Male</label>
<label> <input type="radio" name="gender" value="female" <?php if($row['gender']=='female') echo 'checked'?>>Female</label><br>
<label for="phone">Phone:</label>
<input type="phone" name="phone" value="<?php echo $row['phone']?>" required><br><br>
<div>
<select name="country" id="countries">
        <option>select countries</option>
        <option value="nepal">Nepal</option>
        <option value="india">India</option>
        <option value="china">China</option>
        <option value="USA">USA</option>
</select>
</div>
<label for="images">profile picture</label>
<input type="file" name="image" multiple><br> <br>
<input type="hidden" name="id" value="<?php echo $id; ?>"> 
<button type="submit">Update record</button>
</form>