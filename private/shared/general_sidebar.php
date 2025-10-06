<body>


    <!-- Begin page -->
    <div id="wrapper">

        <!-- Top Bar Start -->
        <div class="topbar">

            <!-- LOGO -->
            <div class="topbar-left">
                <a href="<?php print Mike::url_for("/") ?>" class="logo">
                    <span>
                        <img style="width: 90px; height:90px;"
                            src="<?php print Mike::url_for("/images/logos/" . $siteinfo->logo) ?>" alt="" height="18">
                    </span>
                    <i>
                        <img src="<?php print Mike::url_for("/images/logos/" . $siteinfo->logo) ?>" alt="" height="22">
                    </i>
                </a>
            </div>

            <nav class="navbar-custom">

                <div class="container"><?php echo Mike::display_session_message(); ?></div>

                <ul class="navbar-right d-flex list-inline float-right mb-0">

                    <li class="dropdown notification-list">
                        <div class="dropdown notification-list nav-pro-img">
                            <a class="dropdown-toggle nav-link arrow-none waves-effect nav-user" data-toggle="dropdown"
                                href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                <img src="<?php print Mike::url_for("/images/profile/" . $logged_user->file) ?>"
                                    alt="user" class="rounded-circle">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                                <!-- item-->
                                <a class="dropdown-item" href="#"><i class="mdi mdi-account-circle m-r-5"></i>
                                    <?php print strtoupper($logged_user->username) ?></a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-primary" href="<?php print Mike::url_for("/logout") ?>"><i
                                        class="mdi mdi-power text-primary"></i> Logout</a>
                            </div>
                        </div>
                    </li>

                </ul>
                <ul class="list-inline menu-left mb-0">
                    <li class="float-left">
                        <button class="button-menu-mobile open-left waves-effect">
                            <i class="mdi mdi-menu"></i>
                        </button>
                    </li>
                </ul>

            </nav>

        </div>

        <div class="left side-menu">
            <div class="slimscroll-menu" id="remove-scroll">

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->
                    <ul class="metismenu" id="side-menu">
                        <?php if (Role::check('dashboard')): ?>
                            <!-- <li class="menu-title">Main</li> -->
                            <li>

                            <li>
                                <a href="<?php print Mike::url_for("/report/general_report/") ?>" class="waves-effect">
                                    <i class="mdi mdi-view-dashboard"></i><span
                                        class="badge badge-primary badge-pill float-right"></span>
                                    <span> GENERAL REPORT </span>
                                </a>
                            </li>

                            <?php if ($siteinfo->barcode): ?>
                                <li>
                                    <a href="/barcode/" class="waves-effect">
                                        <i class="mdi mdi-clipboard-outline"></i><span
                                            class="badge badge-primary badge-pill float-right"></span>
                                        <span>Barcodes</span>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-chart-line"></i><span>
                                        DEPARTMENTS
                                        <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span>
                                    </span></a>
                                <ul class="submenu">
                                    <?php
                                    $sql = "SELECT * FROM departments ORDER BY id DESC";
                                    $departments = $db->query($sql);
                                    foreach ($departments as $department):
                                        ?>
                                        <li><a target="_blank"
                                                href="<?= $department['link'] ?>"><?= strtoupper($department['name']) ?></a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                            <li>
                                <a href="<?php print Mike::url_for("/") ?>" class="waves-effect">
                                    <i class="mdi mdi-view-dashboard"></i><span
                                        class="badge badge-primary badge-pill float-right"></span>
                                    <span> Dashboard </span>
                                </a>
                            </li>
                            <li class="menu-title">Reporting Section</li>
                            <li>
                                <a href="javascript:void(0);" class="waves-effect"><i class="ti-shopping-cart"></i><span>
                                        Sales Board
                                        <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span>
                                    </span></a>
                                <ul class="submenu">
                                    <?php if (Role::check('waiter_sales')): ?>
                                        <li><a href="<?php print Mike::url_for("/sales/waiter/") ?>">Waiter</a></li>
                                    <?php endif; ?>

                                    <?php if (Role::check('bar_sales')): ?>
                                        <li><a href="<?php print Mike::url_for("/sales/bar/") ?>">Bar</a></li>
                                    <?php endif; ?>

                                    <?php if (Role::check('kitchen_sales')): ?>
                                        <li><a href="<?php print Mike::url_for("/sales/kitchen/") ?>">Kitchen</a></li>
                                    <?php endif; ?>
                                </ul>
                            </li>

                            <li>
                                <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-buffer"></i> <span>
                                        Report <span class="float-right menu-arrow"><i
                                                class="mdi mdi-chevron-right"></i></span> </span> </a>
                                <ul class="submenu">
                                    <?php if (Role::check('sales_analysis')): ?>
                                        <li><a href="<?php print Mike::url_for("/report/sales_analysis/") ?>">Sales Analysis</a>
                                        </li>
                                        <li><a href="<?php print Mike::url_for("/report/debtor/") ?>">Debtors</a></li>

                                        <li><a href="<?php print Mike::url_for("/report/complementary/") ?>">Complementary</a>
                                        </li>
                                        <li><a href="<?php print Mike::url_for("/report/discount/") ?>">Discount</a></li>

                                        <li><a href="<?php print Mike::url_for("/report/vat-service-charge/") ?>">VAT & Service
                                                Charge</a></li>

                                        <li><a href="<?php print Mike::url_for("/report/activity/") ?>">Activities</a></li>

                                    <?php endif; ?>
                                    <?php if (Role::check('business_expenses')): ?>
                                        <li><a href="<?php print Mike::url_for("/report/b_expenses/") ?>">Business Expenses</a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (Role::check('voided_items')): ?>
                                        <li><a href="<?php print Mike::url_for("/report/auth/") ?>">Auth Items</a></li>
                                        <li><a href="<?php print Mike::url_for("/report/void/") ?>">Voided Items</a></li>
                                        <li><a href="<?php print Mike::url_for("/report/transfer/") ?>">Transfered Item</a></li>
                                    <?php endif; ?>

                                    <?php if (Role::check('sales_by_item')): ?>
                                        <li><a href="<?php print Mike::url_for("/report/sales_by_item/") ?>">Sales By Item</a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (Role::check('store_inflow')): ?>
                                        <li><a href="<?php print Mike::url_for("/report/inflow/") ?>">Store Inflow</a></li>
                                    <?php endif ?>

                                    <?php if (Role::check('store_outflow')): ?>
                                        <li><a href="<?php print Mike::url_for("/report/outflow/") ?>">Store Outflow</a></li>
                                        <li><a href="<?php print Mike::url_for("/report/delete/") ?>">Store Delete</a></li>
                                    <?php endif ?>

                                    <?php if (Role::check('store_level')): ?>
                                        <li><a href="<?php print Mike::url_for("/report/store_level/") ?>">Store Level</a></li>
                                    <?php endif ?>


                                </ul>
                            </li>





                            <li class="menu-title">Inventory</li>

                            <li>
                                <a href="javascript:void(0);" class="waves-effect"><i
                                        class="mdi mdi-clipboard-outline"></i><span>
                                        Inventory <span class="float-right menu-arrow"><i
                                                class="mdi mdi-chevron-right"></i></span>
                                    </span></a>
                                <ul class="submenu">
                                    <?php if (Role::check('category')): ?>
                                        <li><a href="<?php print Mike::url_for("/inventory/category/") ?>">Category</a></li>
                                    <?php endif ?>

                                    <?php if (Role::check('sub_category')): ?>
                                        <li><a href="<?php print Mike::url_for("/inventory/sub_category/") ?>">Sub Category</a>
                                        </li>
                                    <?php endif ?>

                                    <?php if (Role::check('shop')): ?>
                                        <li><a href="<?php print Mike::url_for("/inventory/shop/") ?>">Shop</a></li>
                                    <?php endif ?>

                                    <?php if (Role::check('store')): ?>
                                        <li><a href="<?php print Mike::url_for("/inventory/store/") ?>">Store</a></li>
                                    <?php endif; ?>

                                </ul>
                            </li>



                            <li>
                                <a href="<?php print Mike::url_for("/broadcast/") ?>" class="waves-effect"><i
                                        class="mdi mdi-calendar-check"></i><span> Broadcast </span></a>
                            </li>
                        <?php endif; ?>

                        <li class="menu-title">Tracking Activities</li>

                        <li>
                            <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-chart-line"></i><span>
                                    Tracking <span class="float-right menu-arrow"><i
                                            class="mdi mdi-chevron-right"></i></span> </span></a>
                            <ul class="submenu">
                                <?php if (Role::check('table_tracking')): ?>
                                    <li><a href="<?php print Mike::url_for("/table_tracking/") ?>">Table Tracking</a></li>
                                <?php endif ?>

                                <?php if (Role::check('table_tracking_history')): ?>
                                    <li><a href="<?php print Mike::url_for("/table_tracking/history/") ?>">Table History</a>
                                    </li>
                                <?php endif ?>
                            </ul>
                        </li>

                        <li class="menu-title">Cashier Section</li>

                        <li>
                            <a href="javascript:void(0);" class="waves-effect"><i
                                    class="mdi mdi-format-list-bulleted-type"></i><span>
                                    Cashier <span class="float-right menu-arrow"><i
                                            class="mdi mdi-chevron-right"></i></span> </span></a>
                            <ul class="submenu">

                                <li><a href="<?php print Kwed::url_for("/cashier/new_bill/") ?>">New Bill</a></li>

                                <!-- <li><a href="<?php //print Kwed::url_for("/cashier/new_receipt/")
                                ?>">New Receipt</a></li> -->

                                <li><a href="<?php print Kwed::url_for("/cashier/payment/") ?>">Make Payment</a></li>

                                <?php if (Role::check('bill')): ?>
                                    <li><a href="<?php print Kwed::url_for("/cashier/bill/") ?>">Recall Bills</a></li>
                                <?php endif ?>

                                <?php if (Role::check('bill')): ?>
                                    <li><a href="<?php print Kwed::url_for("/cashier/reprint_bill/") ?>">Reprint Bill</a>
                                    </li>
                                <?php endif ?>

                                <?php if (Role::check('receipt')): ?>
                                    <li><a href="<?php print Kwed::url_for("/cashier/receipt/") ?>">Receipts</a></li>

                                <?php endif ?>

                                <?php if (Role::check('receive_cash')): ?>
                                    <li><a href="<?php print Kwed::url_for("/cashier/receive_cash/") ?>">Receive Cash</a>
                                    </li>
                                <?php endif ?>

                                <?php if (Role::check('debtors')): ?>
                                    <li><a href="<?php print Kwed::url_for("/cashier/debtor/") ?>">Debtors</a></li>
                                <?php endif ?>
                            </ul>
                        </li>

                        <?php if (Role::check('new_expenses')): ?>

                            <li>
                                <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-album"></i> <span>
                                        Expenses <span class="float-right menu-arrow"><i
                                                class="mdi mdi-chevron-right"></i></span></span> </a>
                                <ul class="submenu">
                                    <li><a href="<?php print Mike::url_for("/expenses/new") ?>">New Expenses</a></li>
                                    <li><a href="<?php print Mike::url_for("/expenses/") ?>">All Expenses</a></li>
                                </ul>
                            </li>
                        <?php endif; ?>








                        <li class="menu-title">Authentication Section</li>

                        <?php if (Role::check('create_user')): ?>

                            <li>
                                <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-google-maps"></i><span>
                                        Users <span class="float-right menu-arrow"><i
                                                class="mdi mdi-chevron-right"></i></span> </span></a>
                                <ul class="submenu">
                                    <li><a href="<?php print Mike::url_for("/users/new") ?>"> New User</a></li>
                                    <li><a href="<?php print Mike::url_for("/users/") ?>"> All User</a></li>
                                    <li><a href="<?php print Mike::url_for("/users/roles/") ?>"> Roles & Priviledges</a>
                                    </li>
                                </ul>
                            </li>

                        <?php endif ?>

                        <li class="menu-title">Configuration</li>

                        <li>
                            <a href="javascript:void(0);" class="waves-effect"><i
                                    class="mdi mdi-account-location"></i><span> Config
                                    App <span class="float-right menu-arrow"><i
                                            class="mdi mdi-chevron-right"></i></span> </span></a>
                            <ul class="submenu">
                                <?php if (Role::check('end_day')): ?>
                                    <li><a href="<?php print Mike::url_for("/dashboard/endday") ?>">End Day</a></li>
                                <?php endif; ?>

                                <?php if (Role::check('config_app')): ?>
                                    <li><a href="<?php print Mike::url_for("/config/") ?>">Config App</a></li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    </ul>

                </div>
                <!-- Sidebar -->
                <div class="clearfix"></div>

            </div>
            <!-- Sidebar -left -->

        </div>
        <!-- Left Sidebar End -->