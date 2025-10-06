<?php  require_once '../private/initialize.php';  ?>


<?php 


if (isset($_SESSION['serial'])) {
    // do nothing
}else{
    $_SESSION['serial'] = Kwed::random_number();
}


// print $_SESSION['serial'];

// die();

?>

<?php Kwed::require_login(); ?>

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
                                    <h4 class="page-title">SECRETS Store</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card m-b-20">
                                    <div class="card-body">

<div class="mb-4">

<h5 class="text-info">Make New Requisition (<?php print $_SESSION['serial'] ?>)</h5>

</div>    

<div class="row mb-5">
      <div class="form-group col-md-4">
    <label for="exampleInputEmail1">Search Product(Id Number / Name)</label>
    <input autofocus placeholder="Search Product" type="text" class="form-control" id="search" aria-describedby="emailHelp">
    
  </div>
</div>


<div id="result_search" class=""></div>

<div class="sent"></div>




     

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
        

                    </div> <!-- container-fluid -->

                </div> <!-- content -->

<?php require_once SHARED_PATH.'/general_footer.php'; ?>
<?php require_once SHARED_PATH.'/table_footer.php'; ?>

<script>

    function sent(track_no) {
    // var interval = null;
            $.get({
        url: "sent.php",
        data:{track_no:track_no},
        success:function(data) {
          $(".sent").html(data)
          // clearInterval(interval);
        }
      })
    }

    var track_no = "<?php print $_SESSION['serial'] ?>";

    sent(track_no);

    $( "#search" ).on( "keyup", function() {

        let val = $(this).val();

        console.log(val);

    $.get({
    url: "search.php",
    data:{val:val},
    success:function(data) {
      $("#result_search").html(data);



    }
   })        

});        
</script>