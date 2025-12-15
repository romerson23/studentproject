<?php
    include('../config.php');
    session_start();

    if(isset($_SESSION['user_data'])){
        $user = $_SESSION['user_data'];
    }else{
        header('location: ../index.php');
        exit;
    }
?>

<?php
    if(isset($_POST['submit'])){
        $name  = mysqli_real_escape_string($con, $_POST['name']);
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $role  = mysqli_real_escape_string($con, $_POST['role']);

        $password  = mysqli_real_escape_string($con, $_POST['password']);
        $Cpassword = mysqli_real_escape_string($con, $_POST['Cpassword']);

        $filename = $_FILES['photo']['name'];
        $tmp_name = $_FILES['photo']['tmp_name'];
        $size     = $_FILES['photo']['size'];

        $image_ext  = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $allow_type = ['jpg','png','jpeg'];

        // STRONG PASSWORD CHECK
        if (
            strlen($password) >= 8 &&
            preg_match('/[A-Z]/', $password) &&
            preg_match('/[a-z]/', $password) &&
            preg_match('/[0-9]/', $password) &&
            preg_match('/[\W]/', $password)
        ) {

            if($password === $Cpassword){

                // CHECK EMAIL
                $check = mysqli_query($con, "SELECT id FROM users WHERE email='$email'");
                if(mysqli_num_rows($check)){
                    $email_exit = "Email already in use";
                }else{

                    if(in_array($image_ext, $allow_type)){

                        if($size <= 2000000){

                            move_uploaded_file($tmp_name, "../upload/users./".$filename);

                            // INSERT (PLAIN PASSWORD)
                            $insert = "INSERT INTO users
                            (name, email, role, password, c_password, photo)
                            VALUES
                            ('$name', '$email', '$role', '$password', '$Cpassword', '$filename')";

                            if(mysqli_query($con, $insert)){
                                $successfull = "Data insert successful";
                            }else{
                                $failed = "Failed to insert data";
                            }

                        }else{
                            $photo_error = "Image size should not be greater than 2MB";
                        }

                    }else{
                        $photo_error = "Invalid image type (jpg, png, jpeg only)";
                    }
                }

            }else{
                $pass_match = "Passwords do not match";
            }

        }else{
            $pass_lenght = "Password must be at least 8 characters and include uppercase, lowercase, number, and special character";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Project</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="bg-light">

<div class="container-fluid">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand text-primary" href="index.php">
                <i class="fas fa-tachometer-alt"></i> Student List
            </a>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item ms-3">
                    <span class="nav-link text-primary">
                        <i class="fas fa-user"></i> <?= $user[0] ?>
                    </span>
                </li>
                <li class="nav-item ms-3">
                    <a class="nav-link text-primary" href="register.php">
                        <i class="fas fa-user-plus"></i> Add Admin
                    </a>
                </li>
                <li class="nav-item ms-3">
                    <a class="nav-link text-primary" href="index.php">
                        <i class="fas fa-sign-out-alt"></i> Back
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</div>

<div class="container mt-4">

<?php if(isset($successfull)){ ?>
    <div class="alert alert-success"><?= $successfull ?></div>
<?php } ?>

<div class="row justify-content-center">
<div class="col-md-8">

<h2 class="text-center mb-4">ADMIN REGISTRATION FORM</h2>

<form method="post" enctype="multipart/form-data">

    <div class="mb-2">
        <input type="text" name="name" class="form-control form-control-lg"
               placeholder="Full Name" required>
    </div>

    <div class="mb-2">
        <input type="email" name="email" class="form-control form-control-lg"
               placeholder="Email Address" required>
        <?php if(isset($email_exit)) echo "<small class='text-danger'>$email_exit</small>"; ?>
    </div>

    <div class="mb-2">
        <select name="role" class="form-control form-control-lg" required>
            <option value="" selected disabled hidden>Select Role</option>
            <option value="Admin">Admin</option>
            <option value="Student">Student</option>
        </select>
    </div>

    <div class="mb-2">
        <input type="password" id="password" name="password"
               class="form-control form-control-lg"
               placeholder="Password" required>

        <small id="passwordWarning" class="text-danger d-none">
            Password must be at least 8 characters and include uppercase, lowercase, number, and special character.
        </small>
    </div>

    <div class="mb-2">
        <input type="password" id="confirmPassword" name="Cpassword"
               class="form-control form-control-lg"
               placeholder="Confirm Password" required>
        <?php if(isset($pass_match)) echo "<small class='text-danger'>$pass_match</small>"; ?>
    </div>

    <div class="mb-2">
        <input type="file" name="photo" class="form-control form-control-lg" required>
        <?php if(isset($photo_error)) echo "<small class='text-danger'>$photo_error</small>"; ?>
    </div>

    <div class="mb-2">
        <input type="submit" id="submitBtn" name="submit"
               class="btn btn-success btn-lg w-100"
               value="SUBMIT" disabled>
    </div>

</form>

</div>
</div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>

<script>
const passwordInput = document.getElementById('password');
const confirmInput  = document.getElementById('confirmPassword');
const submitBtn     = document.getElementById('submitBtn');
const warningLabel  = document.getElementById('passwordWarning');

function validatePassword() {
    const password = passwordInput.value;
    const confirm  = confirmInput.value;

    const strongPassword =
        password.length >= 8 &&
        /[A-Z]/.test(password) &&
        /[a-z]/.test(password) &&
        /[0-9]/.test(password) &&
        /[\W]/.test(password);

    if (!strongPassword && password.length > 0) {
        warningLabel.classList.remove('d-none');
    } else {
        warningLabel.classList.add('d-none');
    }

    submitBtn.disabled = !(strongPassword && password === confirm);
}

passwordInput.addEventListener('keyup', validatePassword);
confirmInput.addEventListener('keyup', validatePassword);
</script>

</body>
</html>
