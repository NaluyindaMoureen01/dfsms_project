<?php
require_once('includes/security.php');
start_secure_session();
include('includes/config.php');
if(isset($_POST['login']))
  {
    verify_csrf();
    $now = time();
    $attempts = $_SESSION['login_attempts'] ?? [];
    $attempts = array_values(array_filter($attempts, function ($attempt) use ($now) {
        return $attempt > ($now - 300);
    }));
    if (count($attempts) >= 5) {
        http_response_code(429);
        exit('Too many login attempts. Please wait five minutes and try again.');
    }

    $adminuser = $_POST['username'];
    $password = $_POST['password'];
    
    // Prepared statement for login
    $stmt = mysqli_prepare($con, "SELECT ID, Password FROM tbladmin WHERE UserName = ?");
    mysqli_stmt_bind_param($stmt, "s", $adminuser);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $ret = mysqli_fetch_array($result);
    mysqli_stmt_close($stmt);
    
    if($ret) {
      $storedHash = $ret['Password'];
      $authenticated = false;
      
      // Try modern password_verify first
      if(password_verify($password, $storedHash)) {
        $authenticated = true;
      }
      // Fallback: check legacy MD5 hash and auto-migrate
      elseif(md5($password) === $storedHash) {
        $authenticated = true;
        // Auto-migrate to bcrypt
        $newHash = password_hash($password, PASSWORD_BCRYPT);
        $updateStmt = mysqli_prepare($con, "UPDATE tbladmin SET Password = ? WHERE ID = ?");
        mysqli_stmt_bind_param($updateStmt, "si", $newHash, $ret['ID']);
        mysqli_stmt_execute($updateStmt);
        mysqli_stmt_close($updateStmt);
      }
      
      if($authenticated) {
        session_regenerate_id(true);
        unset($_SESSION['login_attempts']);
        $_SESSION['aid'] = $ret['ID'];
        header('location:dashboard.php');
        exit();
      }
    }
    
    $attempts[] = $now;
    $_SESSION['login_attempts'] = $attempts;
    echo "<script>alert('Invalid username or password. Please try again.');</script>";
    echo "<script>window.location.href='index.php'</script>";
  }
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Login Page</title>
    <meta name="description" content="Dairy Farm Shop Management System - Login" />

    <!-- Favicon -->
    <link rel="shortcut icon" href="favicon.ico">
    <link rel="icon" href="favicon.ico" type="image/x-icon">

    <!-- Custom CSS -->
    <link href="dist/css/style.css" rel="stylesheet" type="text/css">
</head>

<body>
    
   
    <!-- HK Wrapper -->
    <div class="hk-wrapper">

        <!-- Main Content -->
        <div class="hk-pg-wrapper hk-auth-wrapper">
            <header class="d-flex justify-content-between align-items-center">
<a class="d-flex auth-brand align-items-center" href="#">
<span class="text-white font-30">Dairy Farm Shop Management System</span>
                </a>
               
            </header>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-5 pa-0">
                        <div id="owl_demo_1" class="owl-carousel dots-on-item owl-theme">
                            <div class="fadeOut item auth-cover-img overlay-wrap" style="background-image:url(dist/img/banner2.png);">
                                <div class="auth-cover-info py-xl-0 pt-100 pb-50">
                                    <div class="auth-cover-content text-center w-xxl-75 w-sm-90 w-xs-100">
                                       
                                    </div>
                                </div>
                                <div class="bg-overlay bg-trans-dark-50"></div>
                            </div>
                            <div class="fadeOut item auth-cover-img overlay-wrap" style="background-image:url(dist/img/banner1.png);">
                                <div class="auth-cover-info py-xl-0 pt-100 pb-50">
                                    <div class="auth-cover-content text-center w-xxl-75 w-sm-90 w-xs-100">
                                      
                                    </div>
                                </div>
                                <div class="bg-overlay bg-trans-dark-50"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7 pa-0">
                        <div class="auth-form-wrap py-xl-0 py-50">
     <div class="auth-form w-xxl-55 w-xl-75 w-sm-90 w-xs-100">
                                <form method="post">
                                    <?php echo csrf_field(); ?>
                                    <h1 class="display-4 mb-10">Welcome Back :)</h1>
                                 
<div class="form-group">
<input class="form-control" placeholder="Username" type="text" name="username" required="true">
</div>

<div class="form-group">
<div class="d-flex align-items-stretch">
<input class="form-control" id="password" placeholder="Password" type="password" name="password" required autocomplete="current-password">
<button class="btn btn-outline-secondary ml-10 d-flex align-items-center justify-content-center" id="togglePassword" type="button" aria-label="Show password" aria-pressed="false" title="Show password" style="width: 46px; flex: 0 0 46px; cursor: pointer;">
<svg id="passwordEye" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12"></path>
<circle cx="12" cy="12" r="3"></circle>
</svg>
</button>
</div>
</div>
                              
<button class="btn btn-warning btn-block" type="submit" name="login">Login</button>
<p class="font-14 text-center mt-15 mb-0">
<button type="button" id="loginHelpToggle" class="btn btn-link font-14 pa-0" aria-expanded="false" aria-controls="loginHelp">Forgot password?</button>
</p>
<div id="loginHelp" class="alert alert-light border mt-15 mb-0" role="region" aria-live="polite" hidden>
<strong>Reset your password</strong>
<p class="mb-5 mt-5">Contact the administrator to verify your account and request a password reset.</p>
<a href="mailto:admin@test.com?subject=DFSMS%20password%20reset">Contact the administrator</a>
</div>
     
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Main Content -->

    </div>
    <!-- /HK Wrapper -->

    <!-- jQuery -->
    <script src="vendors/jquery/dist/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>

    <!-- Slimscroll JavaScript -->
    <script src="dist/js/jquery.slimscroll.js"></script>

    <!-- Fancy Dropdown JS -->
    <script src="dist/js/dropdown-bootstrap-extended.js"></script>

    <!-- Owl JavaScript -->
    <script src="vendors/owl.carousel/dist/owl.carousel.min.js"></script>

    <!-- FeatherIcons JavaScript -->
    <script src="dist/js/feather.min.js"></script>

    <!-- Init JavaScript -->
    <script src="dist/js/init.js"></script>
    <script src="dist/js/login-data.js"></script>
    <script>
    (function () {
        var password = document.getElementById('password');
        var togglePassword = document.getElementById('togglePassword');
        var passwordEye = document.getElementById('passwordEye');
        var loginHelpToggle = document.getElementById('loginHelpToggle');
        var loginHelp = document.getElementById('loginHelp');

        togglePassword.addEventListener('click', function () {
            var showPassword = password.type === 'password';
            password.type = showPassword ? 'text' : 'password';
            togglePassword.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            togglePassword.setAttribute('aria-pressed', String(showPassword));
            togglePassword.setAttribute('title', showPassword ? 'Hide password' : 'Show password');

            passwordEye.innerHTML = showPassword
                ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20C5 20 1 12 1 12a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12A3 3 0 0 1 9.88 9.88M1 1l22 22"></path>'
                : '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12"></path><circle cx="12" cy="12" r="3"></circle>';

            password.focus();
        });

        loginHelpToggle.addEventListener('click', function () {
            var willOpen = loginHelp.hidden;
            loginHelp.hidden = !willOpen;
            loginHelpToggle.setAttribute('aria-expanded', String(willOpen));
        });
    }());
    </script>
</body>

</html>
