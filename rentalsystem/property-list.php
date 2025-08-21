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
            background-color: #f8f9fa;
            padding: 20px;
        }

        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin: 10px;
            text-align: center;
            border-radius: 8px;
            background-color: white;
            transition: all 0.3s;
            display: inline-block;
            width: calc(25% - 20px);
            vertical-align: top;
        }

        .card:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            opacity: 0.9;
        }

        .container {
            padding: 20px;
            display: flex;
            flex-wrap: wrap;
        }

        .image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }

        .btn {
            display: inline-block;
            width: 100%;
            padding: 10px 0.5px;
            text-align: center;
            color: white;
            background-color: darkblue;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        h4, p {
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="container">
    <?php 
    $sql = "SELECT * FROM add_property";
    $query = mysqli_query($db, $sql);

    if (mysqli_num_rows($query) > 0) {
        while ($rows = mysqli_fetch_assoc($query)) {
            $property_id = $rows['property_id'];
    ?>
            <div class="card">
                <?php
                $sql2 = "SELECT * FROM property_photo WHERE property_id='$property_id'";
                $query2 = mysqli_query($db, $sql2);

                if (mysqli_num_rows($query2) > 0) {
                    $row = mysqli_fetch_assoc($query2); 
                    $photo = $row['p_photo'];
                    echo '<img class="image" src="owner/' . $photo . '" alt="Property Image">';
                }
                ?>

                <h4><b><?php echo $rows['property_type']; ?></b></h4> 
                <p><?php echo $rows['city'] . ', ' . $rows['district']; ?></p> 
                <p><?php echo '<a href="view-property.php?property_id='.$rows['property_id'].'"  class="btn btn-lg btn-primary btn-block">View Property </a><br>'; ?></p><br>
            </div>
    <?php 
        }
    }
    ?>
</div>

</body>
</html>
