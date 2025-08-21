<?php 
$conn = mysqli_connect('localhost', 'root', '', 'facebook');
if (!$conn) {
    echo "Database connection failed: " . mysqli_connect_error();
}

if (!empty($_POST) && isset($_POST['new_account'])) {
    $f_name = $_POST['fname'];
    $l_name = $_POST['lname'];
    $fullname = $f_name . " " . $l_name;
    $email = $_POST['email'];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email";
    } else if (preg_match("/^[0-9]{10}$/", $email)) {
        echo "Invalid phone";
    } else {
        echo "Not match";
    }
    $password = md5($_POST['password']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];

    $insertQuery = "INSERT INTO users (first_name, last_name, email, password, gender, dob) VALUES ('$f_name', '$l_name', '$email', '$password', '$gender', '$dob')";
    $result = mysqli_query($conn, $insertQuery);

    if ($result) {
        echo "Record added successfully";
    } else {
        echo "User not added, there is some error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facebook</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: auto;
            overflow: hidden;
        }

        .main-header {
            background-color: #4267B2;
            color: #fff;
            padding-top: 30px;
            min-height: 70px;
            border-bottom: #2980b9 3px solid;
        }

        .main-header h1 {
            text-align: center;
            text-transform: uppercase;
            margin: 0;
            font-size: 36px;
        }

        .main-header p {
            text-align: center;
            font-size: 18px;
        }

        .main-content {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .main-content .left-section,
        .main-content .right-section {
            width: 48%;
        }

        .left-section {
            text-align: center;
        }

        .left-section h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .right-section {
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn {
            display: inline-block;
            background-color: #4267B2;
            color: #fff;
            padding: 10px 20px;
            text-align: center;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #365899;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            width: 500px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
        }

        .modal-header h1 {
            margin: 0;
            font-size: 24px;
        }

        .modal-body {
            padding: 20px 0;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }

        .btn-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <header class="main-header">
        <div class="container">
            <h1>Facebook</h1>
            <p>Facebook helps you connect and share with the people in your life.</p>
        </div>
    </header>
    <div class="container main-content">
        <div class="left-section">
            <h1>Facebook</h1>
            <p>Facebook helps you connect and share with the people in your life.</p>
        </div>
        <div class="right-section">
            <form action="" method="post">
                <div class="form-group">
                    <label for="username">Name Or Email</label>
                    <input type="text" name="username" id="username" class="form-control">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
                <div class="form-group">
                    <button class="btn">Login</button>
                </div>
            </form>
            <button type="button" class="btn" onclick="openModal()">Create New Account</button>
        </div>
    </div>
    <div class="modal" id="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h1>Sign Up</h1>
                <button type="button" class="btn-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form action="" method="post">
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" name="fname" class="form-control">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" name="lname" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Mobile or email</label>
                        <input type="text" name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label for="day">Day</label>
                                <select name="day" id="day" class="form-control">
                                    <option value="">Day</option>
                                    <?php
                                    for ($i = 1; $i <= 31; $i++) {
                                        echo "<option value='$i'>$i</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label for="month">Month</label>
                                <select name="month" id="month" class="form-control">
                                    <option value="">Month</option>
                                    <?php
                                    for ($i = 1; $i <= 12; $i++) {
                                        echo "<option value='$i'>$i</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label for="year">Year</label>
                                <select name="year" id="year" class="form-control">
                                    <option value="">Year</option>
                                    <?php
                                    for ($i = 2021; $i >= 1905; $i--) {
                                        echo "<option value='$i'>$i</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select name="gender" id="gender" class="form-control">
                            <option value="">---Select Gender---</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button class="btn" type="submit" name="new_account">Signup</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>
    <script>
        function openModal() {
            document.getElementById('modal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('modal').style.display = 'none';
        }
    </script>
</body>

</html>
