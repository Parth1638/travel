<?php
// include_once("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelEase - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<?php include 'header.php'; ?>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title text-center mb-4">Create a TravelEase Account</h2>
                        <form id="registerForm" action="" method="POST">
                            <div class="mb-3">
                                <label for="firstName" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="firstName" name="firstname" required>
                                <div id="firstNameError" class="invalid-feedback"></div>
                            </div>
                            <div class="mb-3">
                                <label for="lastName" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="lastName" name="lastname" required>
                                <div id="lastNameError" class="invalid-feedback"></div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <div id="emailError" class="invalid-feedback"></div>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="psd" required>
                                <div id="passwordError" class="invalid-feedback"></div>
                            </div>
                            <div class="mb-3">
                                <label for="confirmPassword" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirmPassword" name="c_psd" required>
                                <div id="confirmPasswordError" class="invalid-feedback"></div>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="termsAgree" required>
                                <label class="form-check-label" for="termsAgree">I agree to the <a href="#" class="text-decoration-none">Terms and Conditions</a></label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" name="reg_btn">Register</button>
                        </form>
                        <hr>
                        <div class="text-center">
                            <p>Already have an account? <a href="login.php" class="text-decoration-none">Login here</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#registerForm').submit(function(e) {
            e.preventDefault();
            var isValid = true;

            // Name validation (First Name and Last Name)
            var nameRegex = /^[A-Za-z]+$/;
            
            // First Name validation
            var firstName = $('#firstName').val();
            if (!nameRegex.test(firstName)) {
                $('#firstName').addClass('is-invalid');
                $('#firstNameError').text('First name should only contain letters.');
                isValid = false;
            } else {
                $('#firstName').removeClass('is-invalid');
            }

            // Last Name validation
            var lastName = $('#lastName').val();
            if (!nameRegex.test(lastName)) {
                $('#lastName').addClass('is-invalid');
                $('#lastNameError').text('Last name should only contain letters.');
                isValid = false;
            } else {
                $('#lastName').removeClass('is-invalid');
            }

            // Email validation
            var email = $('#email').val();
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                $('#email').addClass('is-invalid');
                $('#emailError').text('Please enter a valid email address.');
                isValid = false;
            } else {
                $('#email').removeClass('is-invalid');
            }

            // Password validation
            var password = $('#password').val();
            var passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;
            if (!passwordRegex.test(password)) {
                $('#password').addClass('is-invalid');
                $('#passwordError').text('Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, one number, and one special character.');
                isValid = false;
            } else {
                $('#password').removeClass('is-invalid');
            }

            // Confirm password validation
            var confirmPassword = $('#confirmPassword').val();
            if (password !== confirmPassword) {
                $('#confirmPassword').addClass('is-invalid');
                $('#confirmPasswordError').text('Passwords do not match.');
                isValid = false;
            } else {
                $('#confirmPassword').removeClass('is-invalid');
            }

            if (isValid) {
                // If all validations pass, you can submit the form
                console.log('Form is valid. Ready to submit!');
                // Uncomment the next line to actually submit the form
                // this.submit();
                <?php
                
                try {
                    $con = @mysqli_connect("localhost", "root", "");
                    try {
                        if ($con) {
                            $con->select_db("travel");
                        }
                    } catch (Exception $e) {
                        echo "Error: Error in selecting database";
                    }
                    // $q = "create database travel";
                    // try {
                    //      if ($con->query($q)) {
                    //          echo "Database created successfully";
                    //      }
                    // } 
                    // catch (Exception $e) {
                    //      echo "Error: Error in creating database";
                    // }
                    
                } 
                catch (Exception $e) {
                    echo "Error: Error in connection";
                }
                 ?> <script> alert("working"); </script> <?php

                     
                     $first_name = $_POST['firstname'];
                     $last_name = $_POST['lastname'];
                     $email = $_POST['email'];
                     $psd = $_POST['psd'];
                     $c_psd = $_POST['c_psd'];
             
                     $insert = "INSERT INTO register (fullname, lastname, email, password, confirm_password) VALUES ('$first_name', '$last_name', '$email', '$psd', '$c_psd')";
          
                     try {
                         if ($con->query($insert)) {
                            ?> <script> alert("working"); </script> <?php
                             setcookie("success", "Data inserted successfully", time() + 5, "/");
                         }
                     } catch (Exception $e) {
                        ?> <script> alert("working"); </script> <?php

                         setcookie("error", "Error in inserting data", time() + 5, "/");
                     }
                 

                 ?>
            }
        });
    });
    </script>
</body>
</html>
<?php
    // $q = "create table if not exists register(
    //     id int primary key auto_increment,
    //     fullname char(50) not null,
    //     lastname char(50) not null,
    //     email varchar(40) unique key,
    //     password varchar(20) not null,
    //     confirm_password varchar(20) not null
    //     )";
    //     try {
    //         if ($con->query($q)) {
    //             // echo "Table created successfully";
    //         }
    //     } catch (Exception $e) {
    //         echo "Error: Error in creating table" . $e->getMessage();
    //     }
   

?>

