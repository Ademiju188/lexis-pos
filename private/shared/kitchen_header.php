<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link href="<?php print Kwed::url_for("/k/assets/font/css/all.css")?>" rel="stylesheet">
    <script defer src="<?php print Kwed::url_for("/k/assets/font/js/all.js")?>"></script>
    <link href="<?php print Kwed::url_for("/k/assets/font/css/fontawesome.css")?>" rel="stylesheet">
    <link href="<?php print Kwed::url_for("/k/assets/font/css/brands.css")?>" rel="stylesheet">
    <link href="<?php print Kwed::url_for("/k/assets/font/css/solid.css")?>" rel="stylesheet">
    <script defer src="<?php print Kwed::url_for("/k/assets/font/js/brands.js")?>"></script>
    <script defer src="<?php print Kwed::url_for("/k/assets/font/js/solid.js")?>"></script>
    <script defer src="<?php print Kwed::url_for("/k/assets/font/js/fontawesome.js")?>"></script>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php print Kwed::url_for("/k/assets/css/bootstrap.min.css") ?>">


    <title>Bar/Kitchen</title>

      <!-- Custom styles for this template -->
  <style>
    body {
  overflow-x: hidden;
  /*background-color: #D3D3D3;*/
}

#sidebar-wrapper {
  min-height: 100vh;
  margin-left: -15rem;
  -webkit-transition: margin .25s ease-out;
  -moz-transition: margin .25s ease-out;
  -o-transition: margin .25s ease-out;
  transition: margin .25s ease-out;
}

#sidebar-wrapper .sidebar-heading {
  padding: 0.875rem 1.25rem;
  font-size: 1.2rem;
}

#sidebar-wrapper .list-group {
  width: 15rem;
}

#page-content-wrapper {
  min-width: 100vw;
}

#wrapper.toggled #sidebar-wrapper {
  margin-left: 0;
}

@media (min-width: 768px) {
  #sidebar-wrapper {
    margin-left: 0;
  }

  #page-content-wrapper {
    min-width: 0;
    width: 100%;
  }

  #wrapper.toggled #sidebar-wrapper {
    margin-left: -15rem;
  }
}

  table{

      text-align: center;
  }

  th,tr{

      white-space: nowrap;
  }

  </style>

  </head>
  <body>

    <?php if ($session->is_logged_in()): ?>
      <!-- Page Content -->
<div id="page-content-wrapper">

      <nav class="navbar navbar-light border-bottom" style="background-color:#3c8dbc;
;">        
        <a href="<?php print Kwed::url_for("/") ?>"><img style="height: 30px; width: 192px; margin-top: 19px; margin-left: 10px;"
         class="logo mr-3 mt-2" src="<?php print Kwed::url_for("/images/login-logo.png") ?>" alt="<?php print Kwed::h($siteinfo->company_name)?>"></a>
              
			  <div id="menu-toggle">
			  <i class="mr-2 mr-md-0 fas fa-bars d-md-none text-white" style="font-size: 35px;"></i>
			  </div>
        <!-- <h3 class=" text-white d-none d-md-inline">Dashboard</h3>               -->
        <span class="float-right h5 text-white mr-2 mr-md-0 d-none d-md-inline"><i class="fas fa-circle text-success"></i> <?php print Kwed::h($logged_user->username) ?> &nbsp;&nbsp;&nbsp; </span>        
      </nav>
      <?php echo Kwed::display_session_message(); ?>

  <div class="d-flex" id="wrapper">

    <!-- Sidebar -->
    <div class=" border-right" id="sidebar-wrapper" style="background: #f9fafc;">
      <div class="sidebar-heading"><?php print $siteinfo->company_name; ?></div>
      <div class="list-group list-group-flush">

        <a href="<?php print Kwed::url_for("/logout.php") ?>" class="list-group-item list-group-item-action bg-light"><i class="fas fa-power-off"></i> Logout</a>

      </div>
    </div>
    <!-- /#sidebar-wrapper -->
    <?php endif; ?>

