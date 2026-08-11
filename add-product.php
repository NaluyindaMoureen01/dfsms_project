<?php
include('includes/auth.php');
// Add product Code
if(isset($_POST['submit']))
{
$catname = trim($_POST['category'] ?? '');
$company = trim($_POST['company'] ?? '');
$pname = trim($_POST['productname'] ?? '');
$pprice = $_POST['productprice'] ?? null;

if($catname === '' || $company === '' || $pname === '' || mb_strlen($pname) > 150 || !is_numeric($pprice) || $pprice <= 0) {
    echo "<script>alert('Please fill in all fields with valid data.');</script>";
    echo "<script>window.location.href='add-product.php'</script>";
    exit();
}

$lookup = mysqli_prepare($con, "SELECT (SELECT COUNT(*) FROM tblcategory WHERE CategoryName = ?) AS category_exists, (SELECT COUNT(*) FROM tblcompany WHERE CompanyName = ?) AS company_exists");
mysqli_stmt_bind_param($lookup, "ss", $catname, $company);
mysqli_stmt_execute($lookup);
$exists = mysqli_fetch_assoc(mysqli_stmt_get_result($lookup));
mysqli_stmt_close($lookup);
if (!$exists || !$exists['category_exists'] || !$exists['company_exists']) {
    http_response_code(422);
    exit('Please select a valid category and company.');
}

$stmt = mysqli_prepare($con, "INSERT INTO tblproducts(CategoryName, CompanyName, ProductName, ProductPrice, PostingDate) VALUES(?, ?, ?, ?, CURDATE())");
mysqli_stmt_bind_param($stmt, "sssd", $catname, $company, $pname, $pprice);
if(mysqli_stmt_execute($stmt)){
echo "<script>alert('Product added successfully.');</script>";   
echo "<script>window.location.href='add-product.php'</script>";
} else{
echo "<script>alert('Something went wrong. Please try again.');</script>";   
echo "<script>window.location.href='add-product.php'</script>";    
}
mysqli_stmt_close($stmt);
exit();
}

    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Add Product</title>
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
<li class="breadcrumb-item"><a href="#">Product</a></li>
<li class="breadcrumb-item active" aria-current="page">Add</li>
                </ol>
            </nav>
            <div class="container">
                <div class="hk-pg-header">
                    <h4 class="hk-pg-title"><span class="pg-title-icon"><span class="feather-icon"><i data-feather="external-link"></i></span></span>Add Product</h4>
                </div>
                <div class="row">
                    <div class="col-xl-12">
<section class="hk-sec-wrapper">
<div class="row">
<div class="col-sm">
<form class="needs-validation" method="post" novalidate>
<?php echo csrf_field(); ?>
<div class="form-row">
<div class="col-md-6 mb-10">
<label for="validationCustom03">Category</label>
 <select class="form-control custom-select" name="category" required>
<option value="">Select category</option>
<?php
$ret=mysqli_query($con,"select CategoryName from tblcategory");
while($row=mysqli_fetch_array($ret))
{?>
<option value="<?php echo htmlspecialchars($row['CategoryName'], ENT_QUOTES, 'UTF-8');?>"><?php echo htmlspecialchars($row['CategoryName'], ENT_QUOTES, 'UTF-8');?></option>
<?php } ?>
</select>
<div class="invalid-feedback">Please select a category.</div>
</div>
</div>
<div class="form-row">
<div class="col-md-6 mb-10">
<label for="validationCustom04">Company</label>
 <select class="form-control custom-select" name="company" required>
<option value="">Select Company</option>
<?php
$ret=mysqli_query($con,"select CompanyName from tblcompany");
while($row=mysqli_fetch_array($ret))
{?>
<option value="<?php echo htmlspecialchars($row['CompanyName'], ENT_QUOTES, 'UTF-8');?>"><?php echo htmlspecialchars($row['CompanyName'], ENT_QUOTES, 'UTF-8');?></option>
<?php } ?>
</select>
<div class="invalid-feedback">Please select a company.</div>
</div>
</div>
 <div class="form-row">
<div class="col-md-6 mb-10">
<label for="validationCustom05">Product Name</label>
<input type="text" class="form-control" id="validationCustom05" placeholder="Product Name" name="productname" required>
<div class="invalid-feedback">Please provide a valid product name.</div>
</div>
</div>   
<div class="form-row">
<div class="col-md-6 mb-10">
<label for="validationCustom06">Product Price</label>
<input type="number" step="0.01" min="0.01" class="form-control" id="validationCustom06" placeholder="Product Price" name="productprice" required>
<div class="invalid-feedback">Please provide a valid product price.</div>
</div>
</div>
<button class="btn btn-primary" type="submit" name="submit">Submit</button>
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
