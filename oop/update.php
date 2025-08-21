<?php 
    include('query.php');
    $query= new DBquery();
    
    if(!empty($_POST)){
        $query->update("users",$_POST,$_GET['id']);    
    }


?>
    
<h1>update page</h1>
<form action="" method="post" enctype="multipart/form-data">
    <label for="name">Name</label>
    <input type="name" name="name"  required><br><br>
    <label for="email">Email:</label>
    <input type="email" name="email"  required><br><br>
    <label for="password">Password</label>
    <input type="password" name="password" required><br><br>
    <label>Gender:</label>
    <label> <input type="radio" name="gender" value="male">Male</label>
    <label><input type="radio" name="gender" value="female">Female</label><br><br>
    <label for="phone">Phone</label>
    <input type="number" name="phone"  required><br><br>
    <label for="images">Images</label>
    <input type="file" name="images" multiple><br><br>
    <button submit="submit">Add record</button>
</form>