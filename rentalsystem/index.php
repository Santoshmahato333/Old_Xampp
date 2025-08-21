<?php 
session_start();
include("navbar.php");
?>

<style>
body, html {
  height: 100%;
  margin: 0;
}

.bg {
  background-image: url("images/bannerhouse.jpg");
  height: 100%; 
  background-position: bottom;
  background-repeat: no-repeat;
  background-size: cover;
}

.container {
  text-align: center;
  margin: 20px auto;
}

.search-input {
  width: 80%;
  padding: 10px;
  border: 1px solid #4dd0e1;
  box-shadow: 0 0 0 1px #4dd0e1;
  border-radius: 5px;
}

.search-button {
  padding: 10px 20px;
  background-color: #4dd0e1;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  margin-left: 5px;
}

.search-button:hover {
  opacity: 0.7;
}

.fa {
  padding: 20px;
  font-size: 30px;
  text-align: left;
  text-decoration: none;
  margin: 5px 2px;
}

.fa:hover {
  opacity: 0.7;
}

.fa-facebook {
  background: #3B5998;
  color: white;
}

.fa-linkedin {
  background: #007bb5;
  color: white;
}
</style>

<div class="bg"></div>
<br>
<div class="container">
  <form method="POST" action="search-property.php">
    <input class="search-input" type="text" placeholder="Enter location to search house." name="search_property" aria-label="Search">
    <button type="submit" class="search-button">Search</button>
  </form>
</div>
<br><br>

<?php 
include("property-list.php");
?>
<br><br>
