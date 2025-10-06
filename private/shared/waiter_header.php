<!DOCTYPE html>
<html lang="en" dir="ltr">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title><?php print Kwed::h($company_name) ?></title>

    <!-- GOOGLE FONTS -->

    <link href="<?php print Kwed::url_for("/w/assets/font/css/all.css") ?>" rel="stylesheet">

    <link href="<?php print Kwed::url_for("/w/assets/plugins/material/css/materialdesignicons.min.css") ?>"
        rel="stylesheet" />

    <!-- PLUGINS CSS STYLE -->
    <link href="<?php print Kwed::url_for("/w/assets/plugins/nprogress/nprogress.css") ?>" rel="stylesheet" />

    <!-- MONO CSS -->
    <link id="main-css-href" rel="stylesheet" href="<?php print Kwed::url_for("/w/assets/css/mono.css") ?>" />

    <!-- CSS for Demo -->
    <link rel="stylesheet" href="<?php print Kwed::url_for("/w/assets/options/optionswitch.css") ?>" />
    <link href="<?php print Kwed::url_for("/w/assets/plugins/toaster/toastr.min.css") ?>" rel="stylesheet" />
    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="<?php print Kwed::url_for("/w/assets/css/custom.css") ?>" />

    <!-- FAVICON -->
    <link href="<?php print Kwed::url_for("/w/assets/img/favicon.png") ?>" rel="shortcut icon" />

    <script src="<?php print Kwed::url_for("/w/assets/plugins/nprogress/nprogress.js") ?>"></script>

    <style type="text/css">
        input[type=number] {
            -moz-appearance: textfield;
        }


        table {

            text-align: center;
        }

        th,
        tr {

            white-space: nowrap;
        }
    </style>

    <style>
        .happy-hour-alert {
            position: fixed;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            animation: pulse 2s infinite;
            font-weight: bold;
            box-shadow: 0 0 15px rgba(0, 200, 0, 0.5);
            text-align: center;
            /* padding: 15px 30px; */
            border-radius: 8px;
            /* font-size: 1.2rem; */
            background: #28a745;
            color: white;
            border: none;
            white-space: nowrap;
        }

        .premium-hour-alert {
            position: fixed;
            top: 60px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            animation: pulse 2s infinite;
            font-weight: bold;
            box-shadow: 0 0 15px rgba(0, 200, 0, 0.5);
            text-align: center;
            /* padding: 15px 30px; */
            border-radius: 8px;
            /* font-size: 1.2rem; */
            background: #28a745;
            color: white;
            border: none;
            white-space: nowrap;
        }

        @keyframes pulse {
            0% {
                transform: translateX(-50%) scale(1);
            }

            50% {
                transform: translateX(-50%) scale(1.03);
            }

            100% {
                transform: translateX(-50%) scale(1);
            }
        }
    </style>
</head>

<body class="navbar-fixed sidebar-fixed-offcanvas sidebar-fixed sidebar-collapse cashier cashier" id="body">


    <!-- siteUrl -->
    <input type="hidden" name="" value="" id="siteUrl">

    <!-- ====================================
    ——— WRAPPER
    ===================================== -->
    <div class="wrapper">

        <!-- ====================================
          ——— LEFT SIDEBAR WITH OUT FOOTER
        ===================================== -->
        <aside class="left-sidebar sidebar-dark" id="left-sidebar">
            <div id="sidebar" class="sidebar sidebar-with-footer">
                <!-- Aplication Brand -->

                <div class="sidebar-footer">
                    <div class="sidebar-footer-content">
                        <ul class="d-flex">
                            <li>
                                <a href="user-account-settings.html" data-toggle="tooltip" title="Profile settings"><i
                                        class="mdi mdi-settings"></i></a>
                            </li>
                            <li>
                                <a href="#" data-toggle="tooltip" title="No chat messages"><i
                                        class="mdi mdi-chat-processing"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </aside>

        <!-- ====================================
      ——— PAGE WRAPPER
      ===================================== -->
        <div class="page-wrapper" id="home">
            <!-- Header -->
            <header class="main-header mb-5" id="header">
                <nav class="navbar navbar-expand-lg navbar-primary" id="navbar">
                    <!-- Sidebar toggle button -->

                    <div class="page-title container">
                        <a class="text-white" href="<?php print Kwed::url_for("/") ?>"><img class="img-fluid"
                                style="width: 80px; height:80px;"
                                src="<?php print Kwed::url_for("/images/logos/" . $siteinfo->logo) ?>" alt=""></a>
                    </div>

                    <div class="navbar-right ">


                        <ul class="nav navbar-nav">
                            <!-- Offcanvas -->
                            <!-- User Account -->
                            <li class="dropdown user-menu">
                                <button class="dropdown-toggle nav-link" data-toggle="dropdown">
                                    <img src="<?php print Kwed::url_for("/images/profile/" . $logged_user->file) ?>"
                                        class="user-image rounded-circle" alt="User Image" />
                                    <span
                                        class="d-none d-lg-inline-block"><?php print Kwed::f($logged_user->username) ?></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    <li class="dropdown-footer">
                                        <a class="font-weight-bolder text-center"
                                            href="<?php print Kwed::url_for("/users/edit?id=" . $logged_user->id) ?>">
                                            Profile </a>
                                    </li>


                                    <li class="dropdown-footer">
                                        <a class="dropdown-link-item" href="<?php print Kwed::url_for("/logout") ?>"> <i
                                                class="mdi mdi-logout"></i> Log Out </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>


            </header>
            <div class="d-flex justify-content-center">
                <div id="happy-hour-alert"></div>
                <div id="premium-hour-alert"></div>
            </div>

            <div class="container"><?php echo Kwed::display_session_message(); ?></div>