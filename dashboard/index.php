<?php require_once '../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('dashboard');?>

<?php $siteSettings = (object) Site::find_by_id(1); ?>

<?php require_once SHARED_PATH."/general_header.php"; ?>




        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="content-page">
            <!-- Start content -->
            <div class="content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="page-title-box">
                                <h4 class="page-title"><?php echo strtoupper($siteSettings->department_name) ?> Dashboard</h4>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item active">
                                        Lexispos Application
                                    </li>
                                </ol>
                                <div class="state-information d-none d-sm-block">
                                    <div class="state-graph">
                                        <div id="header-chart-1"></div>
                                        <!-- <div class="info">Balance $ 2,317</div> -->
                                    </div>
                                    <div class="state-graph">
                                        <div id="header-chart-2"></div>
                                        <!-- <div class="info">Item Sold 1230</div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->

                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="card mini-stat" style="background:#279B0A !important">
                                <div class="card-body mini-stat-img">
                                    <div class="mini-stat-icon">
                                        <i class="mdi mdi-cube-outline float-right"></i>
                                    </div>
                                    <div class="text-white">
                                        <h6 class="text-uppercase mb-3">Sales</h6>
                                        <h6 class="mb-4" id="load_price">
                                            Loading please wait.
                                        </h6>
<!--                                         <span class="badge badge-info"> +11% </span> <span class="ml-2">From previous period</span> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card mini-stat" style="background:#D0A710 !important">
                                <div class="card-body mini-stat-img">
                                    <div class="mini-stat-icon">
                                        <i class="mdi mdi-buffer float-right"></i>
                                    </div>
                                    <div class="text-white">
                                        <h6 class="text-uppercase mb-3">Profit</h6>
                                        <h6 class="mb-4" id="load_profit">Loading please wait</h6>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card mini-stat" style="background:#E96D3A !important">
                                <div class="card-body mini-stat-img">
                                    <div class="mini-stat-icon">
                                        <i class="mdi mdi-tag-text-outline float-right"></i>
                                    </div>
                                    <div class="text-white">
                                        <h6 class="text-uppercase mb-3">Customers</h6>
                                        <h6 class="mb-4" id="load_customer">Loading please wait</h6>
                                    
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card mini-stat" style="background:#12B4D8 !important">
                                <div class="card-body mini-stat-img">
                                    <div class="mini-stat-icon">
                                        <i class="mdi mdi-briefcase-check float-right"></i>
                                    </div>
                                    <div class="text-white">
                                        <h6 class="text-uppercase mb-3">Expenses</h6>
                                        <h6 class="mb-4" id="load_expenses">Loading please wait</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->



                    <!-- end row -->
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card m-b-20">
                                <div class="card-body">
                                    <h4 class="mt-0 m-b-30 header-title">Latest Transactions</h4>

                                    <div class="table-responsive" id="load_ongoingsales">
                                        Loading please wait
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="card m-b-20">
                                <div class="card-body">
                                    <h4 class="mt-0 m-b-30 header-title">Top Selling Items</h4>

                                    <div class="table-responsive" id="load_topsellingitem">
                                        Loading please wait
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->

                    <div class="row">

                        <div class="col-md-6">
                            <div class="card m-b-20">
                                <div class="card-body">
                                    <h4 class="mt-0 header-title mb-3">Low Quantity Alert</h4>
                                    <div class="inbox-wid" id="load_reorder">
                                        Loading please wait
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-md-6">
                            <div class="card m-b-20">
                                <div class="card-body">
                                    <h4 class="mt-0 header-title mb-4">Top selling waiters</h4>

                <div class="table-responsive">

                    <table class="table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>

                        <tbody>
    <?php 


 $sql ="SELECT sold_by, SUM(total_amount) AS total_amount FROM transactions ";

 $sql .="WHERE date_only = '".mysqli_real_escape_string($db,$date_only)."' ";
 $sql .= "GROUP BY sold_by DESC ORDER BY total_amount DESC  LIMIT 10 ";
    // print $sql;
 $result = mysqli_query($db,$sql);

 while ( $row = $result->fetch_assoc()): 

    $user = Admin::find_by_id($row['sold_by']);

    ?>                            
                            <tr>
                                <td>
                                    <div class="pro-name mb-2"><?php print Kwed::f($user->username) ?></div>
                                    <div class="d-flex justify-content-between">
                                        <div class="progress progress-md w-75">
                                          <div class="progress-bar bg-success" role="progressbar" style="width: 90%" aria-valuenow="45.3" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="action text-right">
                                    <p class="v-amount mb-0"><?php print NAIRA.number_format($row['total_amount'],2) ?></p>
                                </td>
                            </tr>
<?php endwhile; ?>                            
                        </tbody>
                    </table>

                                    <!-- <div class="text-center">
                                        <a href="#" class="btn btn-sm btn-primary">Load More</a>
                                    </div> -->
                                </div>
                            </div>

                        </div>
                        
                        
                        <div class="col-12">
                            <div class="card m-b-20">
                                <div class="card-body">
                                    <h4 class="mt-0 header-title mb-4">Activities</h4>

                                    <ol class="activity-feed mb-0" id="load_notification">

                                    Loading please wait
                                    </ol>

                                    <!-- <div class="text-center">
                                        <a href="#" class="btn btn-sm btn-primary">Load More</a>
                                    </div> -->
                                </div>
                            </div>

                        </div>
                    </div>                    

                </div>
                <!-- container-fluid -->

            </div>
            <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>


<script>

      function load_price() {
            $.post({
        url: "<?php print Kwed::url_for("/dashboard/load_price.php") ?>",
        success:function(data) {
          $("#load_price").text(data)          
        }
      })
    }


       $(function() {
      setInterval(function() {
       load_price();
      },1500)
    })

      function load_profit() {
            $.post({
        url: "<?php print Kwed::url_for("/dashboard/load_profit.php") ?>",
        success:function(data) {
          $("#load_profit").text(data)          
        }
      })
    }


       $(function() {
      setInterval(function() {
       load_profit();
      },1500)
    }) 
    
      function load_customer() {
            $.post({
        url: "<?php print Kwed::url_for("/dashboard/load_customer.php") ?>",
        success:function(data) {
          $("#load_customer").text(data)          
        }
      })
    }


       $(function() {
      setInterval(function() {
       load_customer();
      },1500)
    })  
    
      function load_expenses() {
            $.post({
        url: "<?php print Kwed::url_for("/dashboard/load_expenses.php") ?>",
        success:function(data) {
          $("#load_expenses").text(data)          
        }
      })
    }


       $(function() {
      setInterval(function() {
       load_expenses();
      },1500)
    }) 
    
    function load_reorder() {
        $.post({
    url: "<?php print Kwed::url_for("/dashboard/load_reorder.php") ?>",
    success:function(data) {
        $("#load_reorder").html(data)          
    }
    })
}


    $(function() {
    setInterval(function() {
    load_reorder();
    },1500)
})  

    function load_notification() {
        $.post({
    url: "<?php print Kwed::url_for("/dashboard/load_notification.php") ?>",
    success:function(data) {
        $("#load_notification").html(data)          
    }
    })
}


    $(function() {
    setInterval(function() {
    load_notification();
    },1500)
})  


    function load_ongoingsales() {
        $.post({
    url: "<?php print Kwed::url_for("/dashboard/load_ongoingsales.php") ?>",
    success:function(data) {
        $("#load_ongoingsales").html(data)          
    }
    })
}


    $(function() {
    setInterval(function() {
    load_ongoingsales();
    },1500)
}) 


    function load_topsellingitem() {
        $.post({
    url: "<?php print Kwed::url_for("/dashboard/load_topsellingitem.php") ?>",
    success:function(data) {
        $("#load_topsellingitem").html(data)          
    }
    })
}


    $(function() {
    setInterval(function() {
    load_topsellingitem();
    },1500)
}) 



</script>