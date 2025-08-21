<?php 
session_start();
if(!isset($_SESSION["email"])){
  header("location:../index.php");
}
include("../navbar.php");
?>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
    <div class="container">
        <ul class="nav">
            <li class="active"><a href="#home">Property Lists</a></li>
            <li><a href="#menu1">Owners Details</a></li>
            <li><a href="#menu2">Tenant Details</a></li>
            <li><a href="#menu3">Booked Property</a></li>
        </ul>
        
        <div class="tab-content">
            <div id="home" class="tab active">
                <h3>Property Lists</h3>
                <input type="text" id="myInput" onkeyup="myFunction()" placeholder="Search...">
                <div class="table-container">
                    <table id="myTable">
                        <tr class="header">
                            <th>Id.</th>
                            <th>Country</th>
                            <th>Province/State</th>
                            <th>District</th>
                            <th>City</th>
                            <th>Property Type</th>
                            <th>Estimated Price</th>
                            <th>Description</th>
                            <th>Photos</th>
                        </tr>
                        <?php 
                        include("../config/config.php");
                        $sql = "SELECT * from add_property";
                        $result = mysqli_query($db, $sql);
                        while ($rows = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td><?php echo $rows['property_id'] ?></td>
                            <td><?php echo $rows['country'] ?></td>
                            <td><?php echo $rows['province'] ?></td>
                            <td><?php echo $rows['district'] ?></td>
                            <td><?php echo $rows['city'] ?></td>
                            <td><?php echo $rows['property_type'] ?></td>
                            <td>Rs.<?php echo $rows['estimated_price'] ?></td>
                            <td><?php echo $rows['description'] ?></td>
                            <td>
                                <?php 
                                $sql2 = "SELECT * from property_photo where property_id='{$rows['property_id']}'";
                                $query = mysqli_query($db, $sql2);
                                while ($row = mysqli_fetch_assoc($query)) { ?>
                                    <img src="../owner/<?php echo $row['p_photo'] ?>" width="50px">
                                <?php }
                                ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </table> 
                </div>
            </div>

            <div id="menu1" class="tab">
                <h3>Owner Details</h3>
                <input type="text" id="myInput2" onkeyup="myFunction2()" placeholder="Search...">
                <table id="myTable2">
                    <tr class="header">
                        <th>Id.</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone No.</th>
                        <th>Address</th>
                    </tr>
                    <?php 
                    $sql = "SELECT * from owner";
                    $result = mysqli_query($db, $sql);
                    while ($rows = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $rows['owner_id'] ?></td>
                        <td><?php echo $rows['full_name'] ?></td>
                        <td><?php echo $rows['email'] ?></td>
                        <td><?php echo $rows['phone_no'] ?></td>
                        <td><?php echo $rows['address'] ?></td>
                    </tr>
                    <?php } ?>
                </table>   
            </div>

            <div id="menu2" class="tab">
                <h3>Tenant Details</h3>
                <input type="text" id="myInput3" onkeyup="myFunction3()" placeholder="Search...">
                <table id="myTable3">
                    <tr class="header">
                        <th>Id</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone No.</th>
                        <th>Address</th>
                    </tr>
                    <?php 
                    $sql = "SELECT * from tenant";
                    $result = mysqli_query($db, $sql);
                    while ($rows = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $rows['tenant_id'] ?></td>
                        <td><?php echo $rows['full_name'] ?></td>
                        <td><?php echo $rows['email'] ?></td>
                        <td><?php echo $rows['phone_no'] ?></td>
                        <td><?php echo $rows['address'] ?></td>
                    </tr>
                    <?php } ?>
                </table> 
            </div>

            <div id="menu3" class="tab">
                <h3>Booked Property</h3>
                <input type="text" id="myInput4" onkeyup="myFunction4()" placeholder="Search...">
                <table id="myTable4">
                    <tr class="header">
                        <th>Booked Id</th>
                        <th>Booked By</th>
                        <th>Property Owner</th>
                    </tr>
                    <?php 
                    $count = 1;
                    $sql = "SELECT booking.bid, tenant.full_name as booked_by, owner.full_name as owner FROM booking JOIN tenant ON tenant.tenant_id = booking.tid JOIN add_property ON add_property.property_id = booking.pid JOIN owner ON owner.owner_id = add_property.owner_id";
                    $result = mysqli_query($db, $sql);
                    while ($ro = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $count++ ?></td>
                        <td><?php echo $ro['booked_by'] ?></td>
                        <td><?php echo $ro['owner'] ?></td>
                    </tr>
                    <?php } ?>
                </table> 
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
