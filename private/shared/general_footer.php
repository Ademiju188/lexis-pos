   <!--  BEGIN FOOTER  -->

   <footer class="footer">
     © <?php print date("Y")?> <a href="https://www.lexispos.com">Lexispos</a> <i class="mdi mdi-heart text-danger"></i>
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
   <script src="<?php print Mike::url_for("/assets/select2/js/select2.min.js")?>"></script>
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
    data: {
      start: start,
      end: end
    },
    success: function(data) {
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
    data: {
      start: start,
      end: end,
      user: user
    },
    success: function(data) {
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
    data: {
      start: start,
      end: end,
      user: user
    },
    success: function(data) {
      $("#show_general_report").html(data);
      $("#loading_icon").hide();
    }
  })
})
   </script>

   <?php require_once SHARED_PATH . "/api_footer.php";?>

   <script type="text/javascript">
$(document).ready(function() {
    // Use event delegation for dynamically shown/hidden elements
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        var deleteUrl = $(this).data('delete-url');
        
        // Show confirmation dialog
        if (confirm('Are you sure you want to delete this item?')) {
            window.location.href = deleteUrl;
        }
    });

    // If using DataTables with buttons extension, make sure to reattach events after draw
    $('#yourTableId').on('draw.dt', function() {
        // This ensures events work after table redraws (like when columns are shown/hidden)
        $('.delete-btn').off('click').on('click', function(e) {
            e.preventDefault();
            var deleteUrl = $(this).data('delete-url');
            
            if (confirm('Are you sure you want to delete this item?')) {
                window.location.href = deleteUrl;
            }
        });
    });
});
   </script>

<?php Database::db_disconnect($db);?>