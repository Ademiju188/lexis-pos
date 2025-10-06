   <!--  BEGIN FOOTER  -->

               <footer class="footer">
                © <?php print date("Y") ?> <a href="https://www.lexispos.com">Lexispos</a> <i class="mdi mdi-heart text-danger"></i>
            </footer>

        </div>


        <!-- ============================================================== -->
        <!-- End Right content here -->
        <!-- ============================================================== -->


    </div>
    <!-- END wrapper -->


    <!-- jQuery  -->
    <script src="<?php print Kwed::url_for("/assets/js/jquery.min.js")?>"></script>
    <script src="<?php print Kwed::url_for("/assets/js/bootstrap.bundle.min.js")?>"></script>
    <script src="<?php print Kwed::url_for("/assets/js/metisMenu.min.js")?>"></script>
    <script src="<?php print Kwed::url_for("/assets/js/jquery.slimscroll.js")?>"></script>
    <script src="<?php print Kwed::url_for("/assets/js/waves.min.js")?>"></script>

    <script src="<?php print Kwed::url_for("/plugins/jquery-sparkline/jquery.sparkline.min.js")?>"></script>

    <!--Morris Chart-->
    <script src="<?php print Kwed::url_for("/plugins/morris/morris.min.js")?>"></script>
    <script src="<?php print Kwed::url_for("/plugins/raphael/raphael-min.js")?>"></script>
    <script src="<?php print Kwed::url_for("/assets/pages/dashboard.js")?>"></script>

    <!-- App js -->
    <script src="<?php print Kwed::url_for("/assets/js/app.js")?>"></script>

</body>

</html>

   

<script type="text/javascript">

$("#loading_icon").hide();        
        
$('form').on('keyup keypress', function(e) {
  var keyCode = e.keyCode || e.which;
  if (keyCode === 13) { 
    e.preventDefault();
    return false;
  }
}); 


      $("#search_report").click(function() {

      var start = $("#start").val();
      var end = $("#end").val();

      if (start == '' || end == '') {

        alert('All fields are required');

        return;

      }

      $("#loading_icon").show();
      
      $.post({
        url: "report.php",
        data:{start:start, end:end},
        success:function(data) {
          $("#show_result").html(data);
          $("#loading_icon").hide();
        }
      })        

    })


      $("#search_sales_report").click(function() {

      var start = $("#start").val();
      var end = $("#end").val();
      var user = $("#user").val();


      if (start == '' || end == '' || user == '') {

        alert('All fields are required');

        return;

      }

      $("#loading_icon").show();
      
      $.post({
        url: "report.php",
        data:{start:start, end:end,user:user},
        success:function(data) {
          $("#show_result").html(data);
          $("#loading_icon").hide();
        }
      })        

    })      
      $("#loading_icon").show();
       

$(function() {
    $('.delete_btn').click(function() {
        return window.confirm("Are you sure?");
    });
});      
    </script>
   

   <script type="text/javascript">
    
      $("#loading_icon").hide();        

      $("#search_general_report").click(function() {

      var start = $("#start").val();
      var end = $("#end").val();
      var user = $("#user").val();


      if (start == '' || end == '' || user == '') {

        alert('All fields are required');

        return;

      };

      $("#loading_icon").show();

      $.post({
        url: "report.php",
        data:{start:start, end:end,user:user},
        success:function(data) {
          $("#show_general_report").html(data);
          $("#loading_icon").hide();
        }
      })
      })

   </script>

<?php require_once SHARED_PATH."/api_footer.php"; ?>

<script type="text/javascript">
  
$(".warn").click(function(){
    if(confirm("Are you sure you want to take this action?")){
    }
    else{
        return false;
    }
});


</script>

<?php  Database::db_disconnect($db); ?>   