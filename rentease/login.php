
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Ease - Login</title>
    <!-- css file link -->
    <link rel="stylesheet" href="index.css">
    <!-- Bootstrap link -->
    <link rel="stylesheet"href="css/bootstrap.min.css"></link>
    <scrip scr="js/bootstrap.bundle.min.js"></scrip>
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    
    <title>Login</title>
    
</head>
<body>
    <?php 
    include "navbar.php";
    include "login_check.php";
    ?>
    <div class="bg d-flex justify-content-center align-items-center">
        <div class="login-container">
            <h1 class="text-center mb-4" style="color:white"><i class="fas fa-sign-in-alt"></i> Login</h1>
            <form action="" method="POST">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Email address" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Enter a valid email address">
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required pattern=".{8,32}" title="Password must be between 8 and 32 characters">
                </div>
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="formCheck">
                        <label for="formCheck"><small style="color:white">Remember Me</small></label>
                    </div>
                </div>
                <div class="mb-4">
                    <button type="submit" name="submit" class="btn btn-primary btn-lg w-100">Login</button>
                    <?php
                    if($errLogin==1){
                        echo '<p style="color:red">Incorrect email or password</p>';
                    }
                    ?>
                    
                </div>
                <div class="text-center register-link">
                    <small style="color:white">Don't have an account? <a href="register.php">Register</a></small>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
