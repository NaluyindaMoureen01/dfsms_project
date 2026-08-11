<?php
include('includes/auth.php');
// Edit Category Code
if(isset($_POST['update']))
{
$cid = decode_record_id($_GET['catid'] ?? '');
$catname = trim($_POST['category'] ?? '');
$catcode = trim($_POST['categorycode'] ?? '');
if (!$cid || $catname === '' || $catcode === '' || mb_strlen($catname) > 200 || mb_strlen($catcode) > 50) {
    http_response_code(422);
    exit('Please provide valid category details.');
}

$stmt = mysqli_prepare($con, "UPDATE tblcategory SET CategoryName=?, CategoryCode=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "ssi", $catname, $catcode, $cid);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
echo "<script>alert('Category updated successfully.');</script>";   
echo "<script>window.location.href='manage-categories.php'</script>";
exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Edit Category</title>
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
<li class="breadcrumb-item"><a href="#">Category</a></li>
<li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
            <div class="container">
                <div class="hk-pg-header">
                    <h4 class="hk-pg-title"><span class="pg-title-icon"><span class="feather-icon"><i data-feather="external-link"></i></span></span>Edit Category</h4>
                </div>
                <div class="row">
                    <div class="col-xl-12">
<section class="hk-sec-wrapper">
<div class="row">
<div class="col-sm">
<form class="needs-validation" method="post" novalidate>
<?php echo csrf_field(); ?>
<?php
$cid = decode_record_id($_GET['catid'] ?? '');
if (!$cid) {
    http_response_code(400);
    exit('Invalid category.');
}
$stmt = mysqli_prepare($con, "SELECT * FROM tblcategory WHERE ID = ?");
mysqli_stmt_bind_param($stmt, "i", $cid);
mysqli_stmt_execute($stmt);
$ret = mysqli_stmt_get_result($stmt);
while ($row=mysqli_fetch_array($ret)) {
?>                                       
<div class="form-row">
<div class="col-md-6 mb-10">
<label for="validationCustom03">Category</label>
<input type="text" class="form-control" id="validationCustom03" value="<?php echo htmlspecialchars($row['CategoryName'], ENT_QUOTES, 'UTF-8');?>" name="category" required>
<div class="invalid-feedback">Please provide a valid category name.</div>
</div>
</div>
<div class="form-row">
<div class="col-md-6 mb-10">
<label for="validationCustom04">Category Code</label>
<input type="text" class="form-control" id="validationCustom04" value="<?php echo htmlspecialchars($row['CategoryCode'], ENT_QUOTES, 'UTF-8');?>" name="categorycode" required>
<div class="invalid-feedback">Please provide a valid category code.</div>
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
