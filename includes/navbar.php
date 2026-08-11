     <nav class="navbar navbar-expand-xl navbar-light fixed-top hk-navbar">
            <a id="navbar_toggle_btn" class="navbar-toggle-btn nav-link-hover" href="javascript:void(0);"><i class="ion ion-ios-menu"></i></a>
            <a class="navbar-brand" href="dashboard.php">DFSMS
            </a>
            <ul class="navbar-nav hk-navbar-content">

                <li class="nav-item dropdown dropdown-authentication">
                    <a class="nav-link dropdown-toggle no-caret" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="media">
                            <div class="media-img-wrap">
                                <div class="avatar">
                                    <img src="dist/img/user.png" alt="user" class="avatar-img rounded-circle">
                                </div>
                                <span class="badge badge-success badge-indicator"></span>
                            </div>
<?php 
//Getting admin name using prepared statement
$adminid = $_SESSION['aid'];
$stmt_nav = mysqli_prepare($con, "SELECT AdminName FROM tbladmin WHERE id = ?");
mysqli_stmt_bind_param($stmt_nav, "i", $adminid);
mysqli_stmt_execute($stmt_nav);
$result_nav = mysqli_stmt_get_result($stmt_nav);
$row_nav = mysqli_fetch_array($result_nav);
mysqli_stmt_close($stmt_nav);
?>                            
                            <div class="media-body">
                                <span><?php echo htmlspecialchars($row_nav['AdminName'], ENT_QUOTES, 'UTF-8');?><i class="zmdi zmdi-chevron-down"></i></span>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" data-dropdown-in="flipInX" data-dropdown-out="flipOutX">
                        <a class="dropdown-item" href="profile.php"><i class="dropdown-icon zmdi zmdi-account"></i><span>Profile</span></a>
                        <a class="dropdown-item" href="change-password.php"><i class="dropdown-icon zmdi zmdi-settings"></i><span>Settings</span></a>
                        <div class="dropdown-divider"></div>
                        <div class="sub-dropdown-menu show-on-hover">
                            <a href="#" class="dropdown-toggle dropdown-item no-caret"><i class="zmdi zmdi-check text-success"></i>Online</a>
                      
                        </div>
                        <div class="dropdown-divider"></div>
                        <form method="post" action="logout.php" class="mb-0">
                            <?php echo csrf_field(); ?>
                            <button class="dropdown-item" type="submit"><i class="dropdown-icon zmdi zmdi-power"></i><span>Log out</span></button>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>
