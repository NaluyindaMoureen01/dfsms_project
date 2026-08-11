<?php
include('includes/auth.php');
// Change password code
if(isset($_POST['submit']))
{
$adminid = (int) $_SESSION['aid'];
$cpassword = (string) ($_POST['currentpassword'] ?? '');
$newpassword = (string) ($_POST['newpassword'] ?? '');
$confirmpassword = (string) ($_POST['confirmpassword'] ?? '');

// Validate input
if(strlen($newpassword) < 8 || $newpassword !== $confirmpassword) {
    echo "<script>alert('Passwords must match and contain at least 8 characters.');</script>";
    echo "<script>window.location.href='change-password.php'</script>";
    exit();
}

// Fetch current password hash
$stmt = mysqli_prepare($con, "SELECT Password FROM tbladmin WHERE ID = ?");
mysqli_stmt_bind_param($stmt, "i", $adminid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_array($result);
mysqli_stmt_close($stmt);

if($row) {
    $storedHash = $row['Password'];
    $verified = false;
    
    // Try modern verify first
    if(password_verify($cpassword, $storedHash)) {
        $verified = true;
    }
    // Fallback: legacy MD5
    elseif(md5($cpassword) === $storedHash) {
        $verified = true;
    }
    
    if($verified) {
        $newHash = password_hash($newpassword, PASSWORD_BCRYPT);
        $updateStmt = mysqli_prepare($con, "UPDATE tbladmin SET Password = ? WHERE ID = ?");
        mysqli_stmt_bind_param($updateStmt, "si", $newHash, $adminid);
        mysqli_stmt_execute($updateStmt);
        mysqli_stmt_close($updateStmt);
        session_regenerate_id(true);
        echo "<script>alert('Password changed successfully.');</script>";   
        echo "<script>window.location.href='change-password.php'</script>";
        exit();
    } else {
        echo "<script>alert('Your current password is wrong');</script>";   
        echo "<script>window.location.href='change-password.php'</script>";
        exit();
    }
}
}

    ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Change Password</title>
    <link href="vendors/jquery-toggles/css/toggles.css" rel="stylesheet" type="text/css">
    <link href="vendors/jquery-toggles/css/themes/toggles-light.css" rel="stylesheet" type="text/css">
    <link href="dist/css/style.css" rel="stylesheet" type="text/css">
<script type="text/javascript">
function checkpass()
{
if(document.changepassword.newpassword.value!=document.changepassword.confirmpassword.value)
{
alert('New Password and Confirm Password field does not match');
document.changepassword.confirmpassword.focus();
return false;
}
return true;
}   
</script>    
</head>
<body>
	<!-- HK Wrapper -->
	<div class="hk-wrapper hk-vertical-nav">

<!-- Top Navbar -->
<?php include_once('includes/navbar.php');
include_once('includes/sidebar.php');
?>
       


        <div id="hk_nav_backdrop" class="hk-nav-backdrop"></div>
        <!-- /Vertical Nav -->



        <!-- Main Content -->
        <div class="hk-pg-wrapper">
            <!-- Breadcrumb -->
            <nav class="hk-breadcrumb" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-light bg-transparent">
<li class="breadcrumb-item"><a href="#">Change Password</a></li>
<li class="breadcrumb-item active" aria-current="page">Admin</li>
                </ol>
            </nav>
            <!-- /Breadcrumb -->

            <!-- Container -->
            <div class="container">
                <!-- Title -->
                <div class="hk-pg-header">
                    <h4 class="hk-pg-title"><span class="pg-title-icon"><span class="feather-icon"><i data-feather="external-link"></i></span></span>Admin Change Password</h4>
                </div>
                <!-- /Title -->

                <!-- Row -->
                <div class="row">
                    <div class="col-xl-12">
<section class="hk-sec-wrapper">

<div class="row">
<div class="col-sm">
<form class="needs-validation" method="post" name="changepassword" novalidate onsubmit="return checkpass();">
<?php echo csrf_field(); ?>
                                       
<div class="form-row">
<div class="col-md-6 mb-10">
<label for="currentpassword">Current Password</label>
<input type="password" class="form-control" id="currentpassword" placeholder="Current Passsword" name="currentpassword" required>
<div class="invalid-feedback">Please provide  current password.</div>
</div>
</div>

<div class="form-row">
<div class="col-md-6 mb-10">
<label for="newpassword">New Password</label>
<input type="password" class="form-control" id="newpassword" placeholder="New Password" name="newpassword" required minlength="8" autocomplete="new-password">
<div class="invalid-feedback">Please provide  new password (min 6 characters).</div>
</div>
</div>

<div class="form-row">
<div class="col-md-6 mb-10">
<label for="confirmpassword">Confirm Password</label>
<input type="password" class="form-control" id="confirmpassword" placeholder="Confirm Password" name="confirmpassword" required minlength="8" autocomplete="new-password">
<div class="invalid-feedback">Please provide  confirm password.</div>
</div>
</div>
                                 
<button class="btn btn-primary" type="submit" name="submit">Change</button>
</form>
</div>
</div>
</section>
                     
</div>
</div>
</div>


            <!-- Footer -->
<?php include_once('includes/footer.php');?>
            <!-- /Footer -->

        </div>
        <!-- /Main Content -->

    </div>

    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="vendors/jasny-bootstrap/dist/js/jasny-bootstrap.min.js"></script>
    <script src="dist/js/jquery.slimscroll.js"></script>
    <script src="dist/js/dropdown-bootstrap-extended.js"></script>
    <script src="dist/js/feather.min.js"></script>
    <script src="vendors/jquery-toggles/toggles.min.js"></script>
    <script src="dist/js/toggle-data.js"></script>
    <script src="dist/js/init.js"></script>
    <script src="dist/js/validation-data.js"></script>

</body>
</html>
