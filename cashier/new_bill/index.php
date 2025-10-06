<?php  require_once '../../private/initialize.php';  ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('receive_cash');?>

<?php require_once SHARED_PATH.'/general_header.php'; ?>

<?php require_once SHARED_PATH.'/table_header.php'; ?>
            <!-- Left Sidebar End -->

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
                                    <h4 class="page-title">Pending Bills
</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">
     
<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>#</th>                      
                                    <th>Table NO</th>
                                    <th>Tracking NO</th>
                                    <th>Amount</th>
                                    <th>User</th>
                                    <th>Date</th>
                                    <th class="invisible"></th>
                                </tr>
                            </thead>
                            <tbody>



                                        </tbody>
                                    </table>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>
<?php require_once SHARED_PATH.'/table_footer.php'; ?>

<script type="text/javascript">

      function search_receipt() {
    var interval = null;
            $.post({
        url: "fetch.php",
        success:function(data) {
          $("tbody").html(data)
          clearInterval(interval);
        }
      })
    }


search_receipt();


       $(function() {
      setInterval(function() {
       search_receipt();
      },10000)
      clearInterval(interval);
    })


</script>
