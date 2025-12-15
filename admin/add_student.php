<?php

    include('../config.php');
    session_start();
    if(isset($_SESSION['user_data'])){
        $user = $_SESSION['user_data'];
    }else{
        header('location: ../index.php');
    }
?>
<?php

if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $roll = mysqli_real_escape_string($con, $_POST['roll']);
    $department = mysqli_real_escape_string($con, $_POST['department']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $number = mysqli_real_escape_string($con, $_POST['number']);
    $filename = $_FILES['file']['name'];
    $tmp_name = $_FILES['file']['tmp_name'];
    $size = $_FILES['file']['size'];
    $image_ext = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
    $allow_type = ['jpg','png','jpeg'];

    if(in_array($image_ext, $allow_type)){
        if($size<=5000000){
            move_uploaded_file($tmp_name, "../upload/students./".$filename);
            $insert = "INSERT INTO `students`(`name`, `roll`, `department`, `status`, `email`, `address`, `number`, `file`) VALUES ('$name','$roll','$department','$status','$email','$address','$number','$filename')";
            $insquery = mysqli_query($con, $insert);
            if($insquery){
                $successfull = "data insert successfull";
            }else{
                echo $failed = "Failed!";
            }
        }else{
            echo $photo_error = "Image size should not be greater then 2MB";
        }
    }else{
        echo $photo_error = "Image file type is not allow (Only jpg, png & jpeg)";   
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Project</title>
    <link rel="stylesheet" href="../css/all.min.css">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/fontawesome.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light add_student">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
              <a class="navbar-brand text-primary" href="index.php"><i class="fas fa-tachometer-alt"></i>&nbsp;Student List</a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor01" aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarColor01">
                <ul class="navbar-nav ms-auto">
                  <li class="nav-item ms-3">
                    <a class="nav-link text-primary" href="#"><i class="fas fa-user"></i> <?= $user['0'] ?></a>
                  </li>
                  <li class="nav-item ms-3">
                    <a class="nav-link text-primary" href="register.php"><i class="fas fa-user-plus"></i> Add Admin</a>
                  </li>
                  <li class="nav-item ms-3">
                    <a class="nav-link text-primary" href="#"><i class="fas fa-user"></i> My Profile</a>
                  </li>
                  <li class="nav-item ms-3">
                    <a class="nav-link text-primary" href="index.php"><i class="fas fa-sign-out-alt"></i> Back</a>
                  </li>
                </ul>
              </div>
            </div>
        </nav>
    </div>
    <div class="container">
        <?php
        if(isset($successfull)){
        ?>
        <div class="alert alert-dismissible alert-success">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <?php 
            echo $successfull;
            ?>
        </div>
        <?php
            }else{
            echo "";
            }
        ?>
        <div class="center">
            <div class="wrap">
                <h2  class="text-center display-5">ADD STUDENT INFORMATION</h2>
                <div class="row justify-content-center text-center">
                    <div class="col-12 col-sm-12 col-md-10 col-lg-8">
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="mt-2">
                                <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter Your Full Name" maxlength="30" minlength="4" required>
                            </div>
                            <div class="mt-2">
                                <input type="number" name="roll" class="form-control form-control-lg" placeholder="Enter Your Student Number" required>
                            </div>
                            <div class="mt-2">
                                <select name="department" class="form-control form-control-lg" required>
                                    <option value="" selected disabled hidden>Select Department</option>
                                    <option value="College of Education">College of Education</option>
                                    <option value="College of Information and Communications Technology">College of Information and Communications Technology</option>
                                    <option value="College of Management and Business Technology">College of Management and Business Technology</option>
                                    <option value="College of Arts and Sciences">College of Arts and Sciences</option>
                                    <option value="College of Engineering">College of Engineering</option>
                                </select>
                            </div>
                            <div class="mt-2">
                                <select name="status" class="form-control form-control-lg" required>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                    <option value="Drop">Drop</option>
                                </select>
                            </div>
                            <div class="mt-2">
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter Your Email Address" required>
                            </div>
                            <div class="mt-2">
                                <input type="text" name="address" class="form-control form-control-lg" placeholder="Enter Your Address" required>
                            </div>
                            <div class="mt-2">
                                <input type="number" name="number" maxlength="11" minlength="11" class="form-control form-control-lg" placeholder="Enter Your Phone Number" required>
                            </div>
                            <div class="mt-2 text-start">
                                <label for="file" class="form-lebel">Select your photo</label>
                                <input type="file" name="file" id="file" class="form-control form-control-lg" required>
                            </div>
                            <div class="mt-2">
                                <input type="submit" name="submit" class="form-control btn btn-success btn-lg" value="SUBMIT">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>