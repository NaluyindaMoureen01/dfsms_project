<?php
include('includes/auth.php');
//code for Cart
if(!empty($_GET["action"]) && $_SERVER['REQUEST_METHOD'] === 'POST') {
switch($_GET["action"]) {

//code for adding product in cart
    case "add":
        if(!empty($_POST["quantity"])) {
            $pid = intval($_GET["pid"]);
            $stmt = mysqli_prepare($con, "SELECT * FROM tblproducts WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $pid);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
              while($productByCode=mysqli_fetch_array($result)){
            $itemArray = array($productByCode["id"]=>array('catname'=>$productByCode["CategoryName"], 'compname'=>$productByCode["CompanyName"], 'quantity'=>intval($_POST["quantity"]), 'pname'=>$productByCode["ProductName"], 'price'=>$productByCode["ProductPrice"],'code'=>$productByCode["id"]));
            if(!empty($_SESSION["cart_item"])) {
                if(in_array($productByCode["id"],array_keys($_SESSION["cart_item"]))) {
                    foreach($_SESSION["cart_item"] as $k => $v) {
                            if($productByCode["id"] == $k) {
                                if(empty($_SESSION["cart_item"][$k]["quantity"])) {
                                    $_SESSION["cart_item"][$k]["quantity"] = 0;
                                }
                                $_SESSION["cart_item"][$k]["quantity"] += intval($_POST["quantity"]);
                            }
                    }
                } else {
                    $_SESSION["cart_item"] = array_merge($_SESSION["cart_item"],$itemArray);
                }
            }  else {
                $_SESSION["cart_item"] = $itemArray;
            }
        }
            mysqli_stmt_close($stmt);
    }
    break;

}
}

if (isset($_POST['cart_action'])) {
    $cartAction = (string) $_POST['cart_action'];
    if ($cartAction === 'empty') {
        unset($_SESSION['cart_item']);
    } elseif (strpos($cartAction, 'remove:') === 0) {
        $code = filter_var(substr($cartAction, 7), FILTER_VALIDATE_INT);
        if ($code && isset($_SESSION['cart_item'][$code])) {
            unset($_SESSION['cart_item'][$code]);
            if (empty($_SESSION['cart_item'])) {
                unset($_SESSION['cart_item']);
            }
        }
    }
    header('Location: search-product.php');
    exit();
}

//Code for Checkout
if(isset($_POST['checkout'])){
// Generate unique invoice number
do {
    $invoiceno = mt_rand(100000000, 999999999);
    $checkStmt = mysqli_prepare($con, "SELECT id FROM tblorders WHERE InvoiceNumber = ? LIMIT 1");
    mysqli_stmt_bind_param($checkStmt, "i", $invoiceno);
    mysqli_stmt_execute($checkStmt);
    $checkResult = mysqli_stmt_get_result($checkStmt);
    $exists = mysqli_num_rows($checkResult) > 0;
    mysqli_stmt_close($checkStmt);
} while($exists);

$cart = $_SESSION['cart_item'] ?? [];
$cname = trim($_POST['customername'] ?? '');
$cmobileno = trim($_POST['mobileno'] ?? '');
$pmode = $_POST['paymentmode'] ?? '';

// Validate inputs
if(empty($cart) || $cname === '' || mb_strlen($cname) > 150 || !preg_match('/^[0-9+() -]{7,20}$/', $cmobileno) || !in_array($pmode, ['cash', 'card'], true)) {
    echo '<script>alert("Please fill in all customer details correctly.")</script>';
} else {
    mysqli_begin_transaction($con);
    $insertStmt = mysqli_prepare($con, "INSERT INTO tblorders(ProductId, Quantity, InvoiceNumber, CustomerName, CustomerContactNo, PaymentMode) VALUES(?, ?, ?, ?, ?, ?)");
    $checkoutSucceeded = (bool) $insertStmt;
    foreach($cart as $item){
        $pdid = (int) ($item['code'] ?? 0);
        $qty = (int) ($item['quantity'] ?? 0);
        if (!$checkoutSucceeded || $pdid < 1 || $qty < 1 || $qty > 10000) {
            $checkoutSucceeded = false;
            break;
        }
        mysqli_stmt_bind_param($insertStmt, "iiisss", $pdid, $qty, $invoiceno, $cname, $cmobileno, $pmode);
        if (!mysqli_stmt_execute($insertStmt)) {
            $checkoutSucceeded = false;
            break;
        }
    }
    if ($insertStmt) {
        mysqli_stmt_close($insertStmt);
    }
    if (!$checkoutSucceeded) {
        mysqli_rollback($con);
        error_log('Checkout failed: ' . mysqli_error($con));
        echo '<script>alert("Checkout could not be completed. No invoice was saved.")</script>';
    } else {
        mysqli_commit($con);
    echo '<script>alert("Invoice generated successfully. Invoice number is '.$invoiceno.'")</script>';  
    unset($_SESSION["cart_item"]);
    unset($_SESSION['productid']);
    $_SESSION['invoice']=$invoiceno;
    echo "<script>window.location.href='invoice.php'</script>";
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
    <title>Search Product</title>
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
<li class="breadcrumb-item"><a href="#">Search</a></li>
<li class="breadcrumb-item active" aria-current="page">Product</li>
                </ol>
            </nav>
            <div class="container">
                <div class="hk-pg-header">
                    <h4 class="hk-pg-title"><span class="pg-title-icon"><span class="feather-icon"><i data-feather="external-link"></i></span></span>Search Product</h4>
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
<label for="validationCustom03">Product Name</label>
<input type="text" class="form-control" id="validationCustom03" placeholder="Product Name" name="productname" required>
<div class="invalid-feedback">Please provide a valid product name.</div>
</div>
</div>
<button class="btn btn-primary" type="submit" name="search">search</button>
</form>
</div>
</div>
</section>
<!--code for search result -->
<?php if(isset($_POST['search'])){?>
 <section class="hk-sec-wrapper">
     
                            <div class="row">
                                <div class="col-sm">
                                    <div class="table-wrap">
                                        <table id="datable_1" class="table table-hover w-100 display pb-30">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Category</th>
                                                    <th>Company</th>
                                                    <th>Product</th>
                                                    <th>Pricing</th>
                                                    <th>Quantity</th>
                                                    <th>Action</th>
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
<?php
$pname = trim($_POST['productname']);
$searchTerm = "%".$pname."%";
$stmt = mysqli_prepare($con, "SELECT * FROM tblproducts WHERE ProductName LIKE ?");
mysqli_stmt_bind_param($stmt, "s", $searchTerm);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);
$cnt=1;
while($row=mysqli_fetch_array($query))
{    
?>
<form method="post" action="search-product.php?action=add&pid=<?php echo intval($row["id"]); ?>">                                                  
<?php echo csrf_field(); ?>
<tr>
<td><?php echo $cnt;?></td>
<td><?php echo htmlspecialchars($row['CategoryName'], ENT_QUOTES, 'UTF-8');?></td>
<td><?php echo htmlspecialchars($row['CompanyName'], ENT_QUOTES, 'UTF-8');?></td>
<td><?php echo htmlspecialchars($row['ProductName'], ENT_QUOTES, 'UTF-8');?></td>
<td><?php echo htmlspecialchars($row['ProductPrice'], ENT_QUOTES, 'UTF-8');?></td>
<td><input type="number" class="product-quantity" name="quantity" value="1" min="1" size="2" /></td>
<td>
<input type="submit" value="Add to Cart" class="btnAddAction" />
</td>
</tr>
</form>
<?php 
$cnt++;
} 
mysqli_stmt_close($stmt);
?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
</section>
<?php } ?>                        


<form class="needs-validation" method="post" novalidate>
<?php echo csrf_field(); ?>

<!--- Shopping Cart ---->
<section class="hk-sec-wrapper">
     
                            <div class="row">
                                <div class="col-sm">
                                    <div class="table-wrap">
<h4>Shopping Cart</h4>
<hr />

<button id="btnEmpty" class="btn btn-link pa-0" type="submit" name="cart_action" value="empty" onclick="return confirm('Empty the shopping cart?');">Empty Cart</button>
<?php
if(isset($_SESSION["cart_item"])){
    $total_quantity = 0;
    $total_price = 0;
?>  
  <table id="datable_1" class="table table-hover w-100 display pb-30" border="1">
<tbody>
<tr>
<th >Product Name</th>
<th>Category</th>
<th>Company</th>
<th width="5%">Quantity</th>
<th width="10%">Unit Price</th>
<th width="10%">Price</th>
<th width="5%">Remove</th>
</tr>   
<?php 
 $productid=array();      
    foreach ($_SESSION["cart_item"] as $item){
        $item_price = $item["quantity"]*$item["price"];
        array_push($productid,$item['code']);

        ?>
           <input type="hidden" value="<?php echo intval($item['quantity']); ?>" name="quantity[<?php echo intval($item['code']); ?>]">
                <tr>
                <td><?php echo htmlspecialchars($item["pname"], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($item["catname"], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($item["compname"], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo intval($item["quantity"]); ?></td>
                <td><?php echo htmlspecialchars($item["price"], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo number_format($item_price,2); ?></td>
                <td><button type="submit" name="cart_action" value="remove:<?php echo intval($item["code"]); ?>" class="btn btn-link pa-0 btnRemoveAction" formaction="search-product.php"><img src="dist/img/icon-delete.png" alt="Remove Item" /></button></td>
                </tr>
                <?php
                $total_quantity += $item["quantity"];
                $total_price += ($item["price"]*$item["quantity"]);
        }
        $_SESSION['productid']=$productid;
        ?>

<tr>
<td colspan="3" align="right">Total:</td>
<td colspan="2"><?php echo $total_quantity; ?></td>
<td colspan="2"><strong><?php echo number_format($total_price, 2); ?></strong></td>
</tr>
</tbody>
</table>  

<div class="form-row">
<div class="col-md-6 mb-10">
<label for="validationCustom07">Customer Name</label>
<input type="text" class="form-control" id="validationCustom07" placeholder="Customer Name" name="customername" required>
<div class="invalid-feedback">Please provide a valid customer name.</div>
</div>
<div class="col-md-6 mb-10">
<label for="validationCustom08">Customer Mobile Number</label>
<input type="text" class="form-control" id="validationCustom08" placeholder="Mobile Number" name="mobileno" required>
<div class="invalid-feedback">Please provide a valid mobile number.</div>
</div>
</div>

<div class="form-row">
<div class="col-md-6 mb-10">
    <label for="validationCustom09">Payment Mode</label>
<div class="custom-control custom-radio mb-10">
<input type="radio" class="custom-control-input" id="customControlValidation2" name="paymentmode" value="cash" required>
<label class="custom-control-label" for="customControlValidation2">Cash</label>
</div>
<div class="custom-control custom-radio mb-10">
<input type="radio" class="custom-control-input" id="customControlValidation3" name="paymentmode" value="card" required>
<label class="custom-control-label" for="customControlValidation3">Card</label>
</div>
</div>
<div class="col-md-6 mb-10">
<button class="btn btn-primary" type="submit" name="checkout">Checkout</button>
</div>
</div>
</form>

  <?php
} else {
?>
<div style="color:red" align="center">Your Cart is Empty</div>
<?php 
}
?>
</div>
</div></div></section>



    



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
    <style type="text/css">
        #btnEmpty {
    background-color: #ffffff;
    border: #d00000 1px solid;
    padding: 5px 10px;
    color: #d00000;
    float: right;
    text-decoration: none;
    border-radius: 3px;
    margin: 10px 0px;
}

    </style>

</body>
</html>
