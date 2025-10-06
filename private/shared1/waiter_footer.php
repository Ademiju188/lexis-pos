<footer class="footer mt-auto">
  <div class="copyright bg-white">
    <p>
      &copy; <span id="copy-year"></span> 2021 <a class="text-primary" href="javascript;" target="_blank">LexisPos</a>.
    </p>
  </div>
  <!-- Card Offcanvas -->
</footer>

</div>
</div>

<!-- JAVASCRIPT DEPENDENCIES -->
<script src="<?php print Kwed::url_for("/w/assets/plugins/jquery/jquery.min.js")?>"></script>

<script src="<?php print Kwed::url_for("/w/assets/plugins/bootstrap/js/bootstrap.bundle.min.js")?>"></script>

<script src="<?php print Kwed::url_for("/w/assets/plugins/slimscrollbar/jquery.slimscroll.min.js")?>"></script>
<script src="<?php print Kwed::url_for("/w/assets/plugins/toaster/toastr.min.js")?>"></script>
<script src="<?php print Kwed::url_for("/w/assets/js/hotkeys.min.js")?>"></script>

<script src="<?php print Kwed::url_for("/w/assets/js/mono.js")?>"></script>

<script src="<?php print Kwed::url_for("/w/assets/js/bootstrap-notify.js")?>"></script>
<script src="<?php print Kwed::url_for("/w/assets/js/custom.js")?>"></script>

<!-- JS for Demo -->
<script src="<?php print Kwed::url_for("/w/assets/options/optionswitcher.js")?>"></script>

<!-- COREJS -->
<!-- vuejs framework -->
<script src="<?php print Kwed::url_for("/w/assets/js/core/vue.js")?>"></script>
<!-- vuelidate -->
<script src="<?php print Kwed::url_for("/w/assets/js/core/vuelidate.min.js")?>"></script>
<!-- validators -->
<script src="<?php print Kwed::url_for("/w/assets/js/core/validators.min.js")?>"></script>
<!-- app -->
<script src="<?php print Kwed::url_for("/w/assets/js/core/app.js")?>"></script>


<script type="text/javascript">
	
	$('form').on('keyup keypress', function(e) {
  var keyCode = e.keyCode || e.which;
  if (keyCode === 13) { 
    e.preventDefault();
    return false;
  }
}); 

</script>
</body>

</html>


<?php require_once SHARED_PATH."/api_footer.php"; ?>

<?php  Database::db_disconnect($db); ?>  