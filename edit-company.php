<?php
include('includes/auth.php');
// Edit Company Code
if(isset($_POST['update']))
{
$cmpid = decode_record_id($_GET['compid'] ?? '');
$cname = trim($_POST['companyname'] ?? '');
if (!$cmpid || $cname === '' || mb_strlen($cname) > 150) {
    http_response_code(422);
    exit('Please provide valid company details.');
}

$stmt = mysqli_prepare($con, "UPDATE tblcompany SET CompanyName=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "si", $cname, $cmpid);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
echo "<script>alert('Company updated successfully.');</script>";   
echo "<script>window.location.href='manage-companies.php'</script>";
exit();
}

    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Edit Company</title>
    <link href="vendors/jquery-toggles/css/toggles.css" rel="stylesheet" type="text/css">
    <link href="vendors/jquery-toggles/css/themes/toggles-light.css" rel="stylesheet" type="text/css">
    <link href="dist/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
	<div class="hk-wrapper hk-vertical-nav">
<?php include_once('includes/navbar.php');
include_once('includes/sidebar.php');
?>
        <div id="hk_nav_backdrop" class="hk-nav-backdrop"></div>
        <div class="hk-pg-wrapper">
            <nav class="hk-breadcrumb" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-light bg-transparent">
<li class="breadcrumb-item"><a href="#">Company</a></li>
<li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
            <div class="container">
                <div class="hk-pg-header">
                    <h4 class="hk-pg-title"><span class="pg-title-icon"><span class="feather-icon"><i data-feather="external-link"></i></span></span>Edit Company</h4>
                </div>
                <div class="row">
                    <div class="col-xl-12">
<section class="hk-sec-wrapper">
<div class="row">
<div class="col-sm">
<form class="needs-validation" method="post" novalidate>
<?php echo csrf_field(); ?>
 <?php
$cmpid = decode_record_id($_GET['compid'] ?? '');
if (!$cmpid) {
    http_response_code(400);
    exit('Invalid company.');
}
$stmt = mysqli_prepare($con, "SELECT * FROM tblcompany WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $cmpid);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);
while($row=mysqli_fetch_array($query))
{    
?>                                       
<div class="form-row">
<div class="col-md-6 mb-10">
<label for="validationCustom03">Company Name</label>
<input type="text" class="form-control" id="validationCustom03" value="<?php echo htmlspecialchars($row['CompanyName'], ENT_QUOTES, 'UTF-8');?>" name="companyname" required>
<div class="invalid-feedback">Please provide a valid Company name.</div>
</div>
</div>
<?php } 
mysqli_stmt_close($stmt);
?>
<button class="btn btn-primary" type="submit" name="update">Update</button>
</form>
</div>
</div>
</section>
</div>
</div>
</div>
<?php include_once('includes/footer.php');?>
        </div>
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
