<?php
require('top.inc.php');
$con=mysqli_connect("localhost","root","","ecom");
?>

<div class="content pb-0" >
	<div class="orders">
	   <div class="row">
		  <div class="col-xl-12">
			 <div class="card">
				<div class="card-body">
				   <h4 class="box-title"><i class="fa fa-tachometer"></i> My Dashboard</h4><br>
				   <!--Counter-->
				   <div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-3">
                        <i class="fa fa-th fa-4x"></i>
                    </div>
                    <div class="col-xs-9 text-right">
                  <div class='huge'>
                  <?php
                       $query = "SELECT id FROM product ORDER BY id";
					   $query_run = mysqli_query($con, $query);

					   $row = mysqli_num_rows($query_run);
					   echo'<h2>'.$row.'</h2>'
                       ?>
                  </div>
                        <div class="under-number">Products</div>
                    </div>
                </div>
            </div>
            <a href="product.php">
                <div class="panel-footer">
                    <span class="pull-left blue">View Details</span>
                    <span class="pull-right blue"><i class="fa fa-arrow-circle-right"></i></span>
                    <div class="clearfix"></div>
                </div>
            </a>
        </div>
    </div>
    <!-- ********************************************************************************************************* -->
    <div class="col-lg-3 col-md-6">
        <div class="panel panel-gray">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-3">
                        <i class="fa fa-list fa-4x"></i>
                    </div>
                    <div class="col-xs-9 text-right">
                     <div class='huge'>
                     <?php
                       $query = "SELECT id FROM order_detail ORDER BY id";
					   $query_run = mysqli_query($con, $query);

					   $row = mysqli_num_rows($query_run);
					   echo'<h2>'.$row.'</h2>'
                       ?>
                     </div>
                      <div class="under-number">Order</div>
                    </div>
                </div>
            </div>
            <a href="order_master.php">
                <div class="panel-footer">
                    <span class="pull-left gray">View Details</span>
                    <span class="pull-right gray"><i class="fa fa-arrow-circle-right"></i></span>
                    <div class="clearfix"></div>
                </div>
            </a>
        </div>    
    </div>



<!-- ********************************************************************************************************* -->
<div class="col-lg-3 col-md-6">
        <div class="panel panel-yellow">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-3">
                        <i class="fa fa-users fa-4x"></i>
                    </div>
                    <div class="col-xs-9 text-right">
                    <div class='huge'>
                        <?php
                       $query = "SELECT id FROM users ORDER BY id";
					   $query_run = mysqli_query($con, $query);

					   $row = mysqli_num_rows($query_run);
					   echo'<h2>'.$row.'</h2>'
                       ?>
					</div>
                        <div class="under-number"> Users</div>
                    </div>
                </div>
            </div>
            <a href="users.php">
                <div class="panel-footer">
                    <span class="pull-left yellow">View Details</span>
                    <span class="pull-right yellow"><i class="fa fa-arrow-circle-right"></i></span>
                    <div class="clearfix"></div>
                </div>
            </a>
        </div>
    </div>

    <!-- ********************************************************************************************************* -->
    <div class="col-lg-3 col-md-6">
        <div class="panel panel-red">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-3">
                        <i class="fa fa-th-large fa-4x"></i>
                    </div>
                    <div class="col-xs-9 text-right">
                        <div class='huge'>
                        <?php
                       $query = "SELECT id FROM categories ORDER BY id";
					   $query_run = mysqli_query($con, $query);

					   $row = mysqli_num_rows($query_run);
					   echo'<h2>'.$row.'</h2>';
                         
                       ?>
						</div>
                         <div class="under-number">Categories</div>
                    </div>
                </div>
            </div>
            <a href="categories.php">
                <div class="panel-footer">
                    <span class="pull-left red">View Details</span>
                    <span class="pull-right red"><i class="fa fa-arrow-circle-right"></i></span>
                    <div class="clearfix"></div>
                </div>
            </a>
        </div>
    </div>
<!-- ********************************************************************************************************* -->
    <div class="col-lg-3 col-md-6">
        <div class="panel panel-green">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-3">
                        <i class="fa fa-comment fa-4x"></i>
                    </div>
                    <div class="col-xs-9 text-right">
                     <div class='huge'>
                     <?php
                       $query = "SELECT id FROM contact_us ORDER BY id";
					   $query_run = mysqli_query($con, $query);

					   $row = mysqli_num_rows($query_run);
					   echo'<h2>'.$row.'</h2>'
                       ?>
                     </div>
                      <div class="under-number">Contact Us</div>
                    </div>
                </div>
            </div>
            <a href="contact_us.php">
                <div class="panel-footer">
                    <span class="pull-left green">View Details</span>
                    <span class="pull-right green"><i class="fa fa-arrow-circle-right"></i></span>
                    <div class="clearfix"></div>
                </div>
            </a>
        </div>    
    </div>
<!-- ********************************************************************************************************* -->



<div class="col-lg-3 col-md-6">
        <div class="panel panel-black">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-3">
                        <i class="fa fa-bell fa-4x"></i>
                    </div>
                    <div class="col-xs-9 text-right">
                        <div class='huge'>
                        <?php
                       $query = "SELECT id FROM subscribe ORDER BY id";
					   $query_run = mysqli_query($con, $query);

					   $row = mysqli_num_rows($query_run);
					   echo'<h2>'.$row.'</h2>';
                         
                       ?>
						</div>
                         <div class="under-number">Subscriber</div>
                    </div>
                </div>
            </div>
            <a href="subscribe.php">
                <div class="panel-footer">
                    <span class="pull-left black">View Details</span>
                    <span class="pull-right black"><i class="fa fa-arrow-circle-right"></i></span>
                    <div class="clearfix"></div>
                </div>
            </a>
        </div>
    </div>


<!-- ********************************************************************************************************* -->

  
</div>



				   <!--Counter End-->
				</div>
			</div>
		  </div>
	   </div>
	</div>
</div>
<?php
require('footer.inc.php');
?>

