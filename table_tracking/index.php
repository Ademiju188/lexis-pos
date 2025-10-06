<?php require_once '../private/initialize.php'; ?>

<?php Mike::require_login(); ?>

<?php Role::allow('store'); ?>

<?php require_once SHARED_PATH . '/general_header.php'; ?>

<?php require_once SHARED_PATH . '/table_header.php'; ?>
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
                        <!-- <h4 class="page-title">Store</h4> -->
                    </div>
                </div>
            </div>
            <!-- end row -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-20">
                        <div class="card-body">

                            <div class="">

                                <br>
                                <div class="row">
                                    <div class="col-lg-12 layout-spacing col-md-12">
                                        <div class="statbox widget box box-shadow">
                                            <div class="widget-content widget-content-area">
                                                <h3 class="box-title">
                                                    <?php echo $siteinfo->department_name ?? '' ?> Table Tracking Activities
                                                </h3><br>

                                                <h1>
                                                    <span
                                                        style=" padding: 7px; border-right: 50px; width: 250px; font-size: 17px;  font-weight:bolder; background: #EC350C  !important;"
                                                        class="load_price text-white"></span>
                                                </h1><br>

                                                <h5>
                                                    <span
                                                        style=" padding: 7px; border-right: 50px; width: 250px; font-size: 17px; font-weight:bolder; background: #CDB714  !important;  "
                                                        class="load_total text-white"></span>
                                                </h5>
                                                <br>

                                                <h5>
                                                    <span
                                                        style=" padding: 7px; border-right: 50px; width: 250px; font-size: 17px; font-weight:bolder; background: #228F1F  !important;"
                                                        class="load_sum text-white"></span>
                                                </h5>




                                                <div class="text-center">

                                                    <h4 class="text-info">Business Day:
                                                        <?php print Mike::h(date("D F j, Y, g:i a", strtotime($date_only . " " . $time_only))) ?>
                                                    </h4>
                                                </div>

                                                <br>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <?php

                                                        $sql = "SELECT DISTINCT tracking_no,sold_by,table_no FROM temp_transactions ";

                                                        $sql .= "WHERE sent = 1 ";

                                                        $sql .= "ORDER BY id DESC ";

                                                        // print $sql;
                                                        
                                                        $result = $db->query($sql);

                                                        if ($result->num_rows >= 1) {
                                                            ?>
                                                            <form method="get" action="#">

                                                                <div class="form-group">
                                                                    <label for="table">Select Table</label>
                                                                    <select id="table" class="form-control select2" name="table">
                                                                        <option value="" selected>---Choose Table---</option>
                                                                        <?php

                                                                        while ($row = $result->fetch_assoc()):

                                                                            $user = Admin::find_by_id($row['sold_by']);
                                                                            ?>
                                                                            <option value="<?php print $row['table_no']; ?>">Table:
                                                                                <?php print $row['table_no']; ?>
                                                                            </option>
                                                                        <?php endwhile; ?>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>

                                                        </form>
                                                    </div>
                                                    
                                                    <div class="col-md-6">
                                                        <!-- Search Form -->
                                                        <form method="get" action="#" id="searchForm">
                                                            <div class="form-group">
                                                                <label for="searchTable">Search Table Number</label>
                                                                <div class="input-group">
                                                                    <input type="text" id="searchTable" class="form-control" 
                                                                           placeholder="Enter table number..." 
                                                                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                                                    <div class="input-group-append">
                                                                        <button type="submit" class="btn btn-primary">
                                                                            <i class="fa fa-search"></i> Search
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                        
                                                        <div class="form-group">
                                                            <button type="button" id="clearSearch" class="btn btn-secondary">
                                                                <i class="fa fa-times"></i> Clear Search
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>



                                                <div class="table-responsive fetch">

                                                </div>

                                                <div class="on" id="ittr"
                                                    style="position: fixed;    top: 91%; right: 10px;bottom: 0px;width: 400px;background-color: #fff;box-shadow: 1px 3px 7px 2px #a7a7a7;-webkir-box-shadow: 1px 3px 7px 2px #a7a7a7;overflow: scroll;">
                                                    <span id="timer"
                                                        style="color: #000; font-size: 16px; float: right; margin: 0 15px 0 0">
                                                        <table>
                                                            <tbody>
                                                                <tr>
                                                                    <td>
                                                                        <div
                                                                            style="background: #3c8dbc; color: #fff; padding: 7px; border-radius: 25px; -webkit-border-radius: 25px; -ms-border-radius: 25px; font-size: 14px">
                                                                            <span id='hrs'>0</span>:<span
                                                                                id='mins'>0</span>:<span
                                                                                id='secs'>0</span>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </span>
                                                    <p>&nbsp;&nbsp; <b>Order Tracking List</b> &nbsp; <a id="open_close"
                                                            href="javascript: void(0)"
                                                            style="text-decoration: none">[+]</a></p>
                                                    <p style="padding: 20px;" class="tracking_list"></p>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->


        </div> <!-- container-fluid -->

    </div> <!-- content -->

    <?php require_once SHARED_PATH . '/general_footer.php'; ?>
    <?php require_once SHARED_PATH . '/table_footer.php'; ?>

    <?php require_once SHARED_PATH . '/general_footer.php'; ?>

    <?php require_once SHARED_PATH . '/form_footer.php'; ?>


    <style>
        .table-highlight {
            background-color: #fff3cd !important;
            border: 2px solid #ffc107 !important;
            border-radius: 8px !important;
            box-shadow: 0 0 10px rgba(255, 193, 7, 0.3) !important;
        }
    </style>

    <script type="text/javascript">
        let selectedTableNo = null; // Track the selected table
        let isRequestInProgress = false; // Track if request is in progress
        let requestTimeout = null; // Track timeout for next request

        function search_receipt() {
            // Prevent multiple simultaneous requests
            if (isRequestInProgress) {
                return;
            }
            
            isRequestInProgress = true;
            var searchParam = '';
            
            // Get search parameter from URL
            const urlParams = new URLSearchParams(window.location.search);
            const searchValue = urlParams.get('search');
            if (searchValue) {
                searchParam = '?search=' + encodeURIComponent(searchValue);
            }
            
            $.get({
                url: "load_activities.php" + searchParam,
                success: function (data) {
                    $(".fetch").html(data);

                    // If a table is selected, move it to the top after content refresh
                    if (selectedTableNo) {
                        const selectedTable = $('#table' + selectedTableNo);
                        const fetchContainer = $('.fetch');

                        if (selectedTable.length > 0) {
                            selectedTable.detach();
                            fetchContainer.prepend(selectedTable);
                        }
                    }
                    
                    // Clear any existing timeout
                    if (requestTimeout) {
                        clearTimeout(requestTimeout);
                    }
                    
                    // Schedule next request after 3-4 seconds (randomized)
                    const nextInterval = 3000 + Math.random() * 1000; // 3-4 seconds
                    requestTimeout = setTimeout(function() {
                        isRequestInProgress = false;
                        search_receipt();
                    }, nextInterval);
                },
                error: function() {
                    // On error, wait longer before retrying
                    isRequestInProgress = false;
                    if (requestTimeout) {
                        clearTimeout(requestTimeout);
                    }
                    requestTimeout = setTimeout(function() {
                        search_receipt();
                    }, 5000); // Wait 5 seconds on error
                }
            })
        }

        // Initial load
        search_receipt();




        // Optimized price loading with smart intervals
        let priceTimeout = null;
        let isPriceRequestInProgress = false;

        function load_price() {
            if (isPriceRequestInProgress) return;
            
            isPriceRequestInProgress = true;
            $.get({
                url: "<?php print Mike::url_for("/dashboard/load_price.php") ?>",
                success: function (data) {
                    $(".load_price").html("Today Sales " + data);
                    
                    if (priceTimeout) clearTimeout(priceTimeout);
                    priceTimeout = setTimeout(function() {
                        isPriceRequestInProgress = false;
                        load_price();
                    }, 8000); // 8 seconds interval
                },
                error: function() {
                    isPriceRequestInProgress = false;
                    if (priceTimeout) clearTimeout(priceTimeout);
                    priceTimeout = setTimeout(function() {
                        load_price();
                    }, 10000); // 10 seconds on error
                }
            })
        }

        // Optimized total loading
        let totalTimeout = null;
        let isTotalRequestInProgress = false;

        function load_total() {
            if (isTotalRequestInProgress) return;
            
            isTotalRequestInProgress = true;
            $.get({
                url: "<?php print Mike::url_for("/table_tracking/load_total.php") ?>",
                success: function (data) {
                    $(".load_total").html("Pending Sales " + data);
                    
                    if (totalTimeout) clearTimeout(totalTimeout);
                    totalTimeout = setTimeout(function() {
                        isTotalRequestInProgress = false;
                        load_total();
                    }, 6000); // 6 seconds interval
                },
                error: function() {
                    isTotalRequestInProgress = false;
                    if (totalTimeout) clearTimeout(totalTimeout);
                    totalTimeout = setTimeout(function() {
                        load_total();
                    }, 8000); // 8 seconds on error
                }
            })
        }

        // Optimized sum loading
        let sumTimeout = null;
        let isSumRequestInProgress = false;

        function load_sum() {
            if (isSumRequestInProgress) return;
            
            isSumRequestInProgress = true;
            $.get({
                url: "<?php print Mike::url_for("/table_tracking/load_sum.php") ?>",
                success: function (data) {
                    $(".load_sum").html("Total Sales " + data);
                    
                    if (sumTimeout) clearTimeout(sumTimeout);
                    sumTimeout = setTimeout(function() {
                        isSumRequestInProgress = false;
                        load_sum();
                    }, 7000); // 7 seconds interval
                },
                error: function() {
                    isSumRequestInProgress = false;
                    if (sumTimeout) clearTimeout(sumTimeout);
                    sumTimeout = setTimeout(function() {
                        load_sum();
                    }, 9000); // 9 seconds on error
                }
            })
        }

        // Initial loads
        load_price();
        load_total();
        load_sum();

        // Optimized timer with smart intervals
        let timerTimeout = null;
        let isTimerRequestInProgress = false;

        function _initTimer() {
            if (isTimerRequestInProgress) return;
            
            isTimerRequestInProgress = true;
            $.ajax({
                url: 'timer.php',
                success: function (data) {
                    data = data.split(':');
                    $('#hrs').html(data[0]);
                    $('#mins').html(data[1]);
                    $('#secs').html(data[2]);
                    
                    if (timerTimeout) clearTimeout(timerTimeout);
                    timerTimeout = setTimeout(function() {
                        isTimerRequestInProgress = false;
                        _initTimer();
                    }, 2000); // 2 seconds interval
                },
                error: function() {
                    isTimerRequestInProgress = false;
                    if (timerTimeout) clearTimeout(timerTimeout);
                    timerTimeout = setTimeout(function() {
                        _initTimer();
                    }, 3000); // 3 seconds on error
                }
            });
        }

        $(document).ready(function () {
            _initTimer(); // Start timer

            const _table = $('#table');

            _table.on('change', function (e) {
                e.preventDefault();
                let value = $(this).val();
                console.log(value);
                if (value) {
                    selectedTableNo = value; // Store the selected table number
                    // Move the selected table to the top
                    const selectedTable = $('#table' + value);
                    const fetchContainer = $('.fetch');

                    if (selectedTable.length > 0) {
                        // Remove the selected table from its current position
                        selectedTable.detach();
                        // Insert it at the top of the container
                        fetchContainer.prepend(selectedTable);
                    }
                } else {
                    selectedTableNo = null; // Clear selection if no table is selected
                }
            });

            // Handle search form submission
            $('#searchForm').on('submit', function(e) {
                e.preventDefault();
                const searchValue = $('#searchTable').val().trim();
                if (searchValue) {
                    // Redirect with search parameter
                    window.location.href = window.location.pathname + '?search=' + encodeURIComponent(searchValue);
                } else {
                    // If search is empty, redirect without search parameter
                    window.location.href = window.location.pathname;
                }
            });

            // Handle clear search button
            $('#clearSearch').on('click', function(e) {
                e.preventDefault();
                $('#searchTable').val('');
                // Redirect without search parameter
                window.location.href = window.location.pathname;
            });

            // Auto-submit search on Enter key
            $('#searchTable').on('keypress', function(e) {
                if (e.which === 13) { // Enter key
                    $('#searchForm').submit();
                }
            });

        });

        // Optimized tracking list loading
        let trackingTimeout = null;
        let isTrackingRequestInProgress = false;

        function load_traking_list() {
            if (isTrackingRequestInProgress) return;
            
            isTrackingRequestInProgress = true;
            $.get({
                url: "tracking_list.php",
                success: function (data) {
                    $(".tracking_list").html(data);
                    
                    if (trackingTimeout) clearTimeout(trackingTimeout);
                    trackingTimeout = setTimeout(function() {
                        isTrackingRequestInProgress = false;
                        load_traking_list();
                    }, 4000); // 4 seconds interval
                },
                error: function() {
                    isTrackingRequestInProgress = false;
                    if (trackingTimeout) clearTimeout(trackingTimeout);
                    trackingTimeout = setTimeout(function() {
                        load_traking_list();
                    }, 6000); // 6 seconds on error
                }
            })
        }

        // Start tracking list loading
        load_traking_list();

        $("#open_close").click(function () {

            if ($("#ittr").hasClass("on")) {

                $("#ittr").css('top', 83);
                $("#ittr").removeClass('on');
                $("#ittr").addClass('off');

            } else if ($("#ittr").hasClass("off")) {

                $("#ittr").css({
                    top: '91%'
                });
                $("#ittr").removeClass('off');
                $("#ittr").addClass('on');

            }
        })
    </script>