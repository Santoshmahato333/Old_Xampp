<?php 
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
   <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?sensor=false&libraries=places"></script>
   <style>
     #mapid { height: 180px; }
     .container { width: 100%; margin: 0 auto; }
     .row { display: flex; flex-wrap: wrap; }
     .col { flex: 1; padding: 10px; }
     .carousel-inner { position: relative; width: 100%; overflow: hidden; }
     .carousel-item { display: none; position: relative; width: 100%; }
     .carousel-item.active { display: block; }
     .carousel-control { position: absolute; top: 50%; transform: translateY(-50%); cursor: pointer; }
     .left.carousel-control { left: 0; }
     .right.carousel-control { right: 0; }
     .btn { padding: 10px 20px; cursor: pointer; }
     .btn-success { background-color: green; color: white; }
     .btn-primary { background-color: blue; color: white; }
     .btn-secondary { background-color: grey; color: white; }
     h2, h3, h4 { margin: 10px 0; }
     table { width: 100%; }
     th, td { padding: 5px; }
     .review-box { display: none; }
     .review-box.open { display: block; }
   </style>
</head>
<body>

<?php 
include('config/config.php');
include('navbar.php');
include('review-engine.php');
include('booking-engine.php');
?>

<?php

$property_id=$_GET['property_id'];
$sql="SELECT *, 
case when exists (select (current_timestamp - booking.start_date) as `bookedtime` from booking where pid = $property_id and (CURRENT_TIMESTAMP - start_date) < 86400 )
then 'yes'
else 'no'
end as booked,
case when exists (select (current_timestamp - booking.start_date) as `bookedtime` from booking where pid = $property_id and (CURRENT_TIMESTAMP - start_date) < 86400 ) then (select tid from booking where pid = $property_id and (CURRENT_TIMESTAMP - start_date) < 86400) else 'no' end as tid,
(select case when exists (select * from booking where ".((isset($_SESSION['tid'])) ? "booking.tid = " . $_SESSION['tid'] : '1')." and (CURRENT_TIMESTAMP - start_date) < 86400 and pid <> $property_id ) then 'yes' else 'no' end ) as booked_other 
from add_property where property_id='$property_id'";
$query=mysqli_query($db,$sql);

if(mysqli_num_rows($query)>0)
{
  while($rows=mysqli_fetch_assoc($query))
  {
    $sql2="SELECT * FROM property_photo where property_id='$property_id'";
    $query2=mysqli_query($db,$sql2);
    $rowcount=mysqli_num_rows($query2);
?>

<div class="container">
  <div class="row">
    <div class="col">
      <div id="myCarousel" class="carousel">
        <div class="carousel-inner">
          <?php
          for($i=1;$i<=$rowcount;$i++)
          {
              $row=mysqli_fetch_array($query2);
              $photo=$row['p_photo']; 
          ?>
          <div class="carousel-item <?= ($i==1) ? 'active' : '' ?>">
            <img src="owner/<?php echo $photo ?>" alt="Slide <?php echo $i ?>" style="width:100%; max-height: 600px; min-height: 600px;">
          </div>
          <?php 
          }
          ?>
        </div>
        <a class="carousel-control left" href="#myCarousel" data-slide="prev">&lsaquo;</a>
        <a class="carousel-control right" href="#myCarousel" data-slide="next">&rsaquo;</a>
      </div>
    </div>

    <div class="col">
      <h2 class="text-center"><?php echo $rows['property_type'] ?></h2>
      <div class="row">
        <div class="col">
          <table>
            <tr>
              <td><h3>Country:</h3></td>
              <td><h4><?php echo $rows['country']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Province:</h3></td>
              <td><h4><?php echo $rows['province']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Zone:</h3></td>
              <td><h4><?php echo $rows['zone']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>District:</h3></td>
              <td><h4><?php echo $rows['district']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>City:</h3></td>
              <td><h4><?php echo $rows['city']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>VDC/Municipality:</h3></td>
              <td><h4><?php echo $rows['vdc_municipality']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Ward No.:</h3></td>
              <td><h4><?php echo $rows['ward_no']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Tole:</h3></td>
              <td><h4><?php echo $rows['tole']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Contact No.:</h3></td>
              <td><h4><?php echo $rows['contact_no']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Estimated Price:</h3></td>
              <td><h4>Rs.<?php echo $rows['estimated_price']; ?></h4></td>
            </tr>
          </table>
        </div>
        <div class="col">
          <table>
            <tr>
              <td><h3>Total Rooms:</h3></td>
              <td><h4><?php echo $rows['total_rooms']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Bedrooms:</h3></td>
              <td><h4><?php echo $rows['bedroom']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Living Room:</h3></td>
              <td><h4><?php echo $rows['living_room']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Kitchen:</h3></td>
              <td><h4><?php echo $rows['kitchen']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Bathroom:</h3></td>
              <td><h4><?php echo $rows['bathroom']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Booked:</h3></td>
              <td><h4><?php echo $rows['booked']; ?></h4></td>
            </tr>
            <tr>
              <td><h3>Description:</h3></td>
              <td><h4><?php echo $rows['description']; ?></h4></td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>

  <?php if(isset($_SESSION["email"]) && !empty($_SESSION['email'])): ?>
  <form method="POST">
    <div class="row">
      <div class="col">
        <?php
        $booked = $rows['booked'];
        if ($booked == 'no') {
            if ($rows['booked_other'] == 'no') {      
        ?>
          <input type="hidden" name="property_id" value="<?php echo $rows['property_id']; ?>">
          <input type="submit" class="btn btn-success" <?=(!isset($_SESSION['tid'])) ? 'onclick="alert(\'You need to login first!\'); event.preventDefault();"' : ''?> name="book_property" value="Book Property">
        <?php
            } else {
        ?>
          <input type="submit" class="btn btn-secondary" value="Book Property" onclick="alert('You have already booked another property!\n\n You can only book one property at a time, you can cancel the previous booking and continue! '); event.preventDefault();">
        <?php 
            }
        } else {
            if ($rows['tid'] != 'no') {
                if ($rows['tid'] == $_SESSION['tid']) {
        ?>
          <input type="submit" class="btn btn-primary" style="background-color: red;" name="cancel_booking" onclick="if (!confirm('\n Are you sure you want to cancel this booking?')) {event.preventDefault();}" value="Cancel Booking">
        <?php 
                } else {
        ?>
          <input type="submit" class="btn btn-secondary" value="Book Property" onclick="alert('Sorry, you cannot book this property, it is already booked by someone else'); event.preventDefault();">
        <?php 
                }
            }
        } 
        ?>
      </div>
    </div>
  </form>
  <?php endif; ?>
</div>

<div class="container">
  <div class="row">
    <div class="col">
      <h2 class="text-center">Google Maps</h2>
      <div id="mapid"></div>
    </div>
  </div>
</div>

<div class="container">
  <div class="row">
    <div class="col">
      <h3>Feedback and Review</h3>
      <button onclick="toggleReviewBox()">Click here to write a review</button>
    </div>
  </div>
  <div class="row review-box">
    <div class="col">
      <form action="" method="post">
        <div>
          <label>Rate your experience</label><br>
          <input type="radio" name="rating" value="1">1
          <input type="radio" name="rating" value="2">2
          <input type="radio" name="rating" value="3">3
          <input type="radio" name="rating" value="4">4
          <input type="radio" name="rating" value="5">5
        </div>
        <div>
          <label>Describe your experience:</label>
          <textarea name="feedback" rows="5" cols="30" required></textarea>
        </div>
        <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">
        <div>
          <input type="submit" class="btn btn-primary" name="review" value="Submit Review">
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function toggleReviewBox() {
  document.querySelector('.review-box').classList.toggle('open');
}
</script>

<?php 
  }
}
?>

</body>
</html>
