<?php require_once '../private/initialize.php'; ?>

<?php Mike::require_login();

Mike::is_waiter();
?>

<?php require_once SHARED_PATH . '/waiter_header.php'; ?>

<?php

$site = Site::find_by_id(1);

$sub = $_GET['sub'] ?? '1';

$track_no = $_GET['t'];

$table = CustTable::find_by_tracking_no_single(['tracking_no' => $track_no, 'user' => $logged_user->username]);

if (!$table) {

    $session->message("There was a problem");
    Mike::redirect_to(Mike::url_for("/"));
}

if (isset($sub)) {

    $shop = Shop::find_by_sub_id($sub);

} else {

    $shop = Shop::find_all();

}

$sql_r = "SELECT * FROM remarks WHERE tracking_no = '" . Mike::e($table->tracking_no) . "' ";

$result_r = $db->query($sql_r);

$row_r = $result_r->fetch_assoc();

if (Mike::is_post_request()) {

    $args = $_POST;

    // print_r($args);

    if ($result_r->num_rows < 1) {




        $sql_i = "INSERT INTO remarks (tracking_no,remarks) ";

        $sql_i .= "VALUES( ";

        $sql_i .= "'" . Mike::e($table->tracking_no) . "', ";

        $sql_i .= "'" . Mike::e($args['remarks']) . "' ";

        $sql_i .= ")";

        // print $sql_i;

        $result_i = $db->query($sql_i);

        if ($result_i) {

            $session->message("Remark Added");
            Mike::redirect_to(Mike::url_for("/w/menu?t=" . Mike::h($table->tracking_no)));

        }
    } else {


        $sql_i = "UPDATE remarks SET remarks =  ";

        $sql_i .= "'" . Mike::e($args['remarks']) . "' ";

        $sql_i .= "WHERE id = '" . Mike::e($row_r['id']) . "' ";

        // print $sql_i;

        $result_i = $db->query($sql_i);

        if ($result_i) {

            $session->message("Remark Added");
            Mike::redirect_to(Mike::url_for("/w/menu?t=" . Mike::h($table->tracking_no)));

        }

    }

}


$notifier = new HappyHourNotifier(
    $siteinfo->happy_hour, 
    $siteinfo->hh_start_time, 
    $siteinfo->hh_end_time 
);

$premium_notifier = new PremiumHourNotifier(
    $siteinfo->premium_hour, 
    $siteinfo->ph_start_time, 
    $siteinfo->ph_end_time 
);

echo $notifier->getNotice();
echo $notifier->getJsAutoChecker();
echo $premium_notifier->getNotice();
echo $premium_notifier->getJsAutoChecker();

?>


<!-- ==================================== CONTENT WRAPPER ===================================== -->

<span class="fbbk"></span>

<span class="get_tracking_no" id="<?php print Mike::h($track_no) ?>"></span>

<div class="content-wrapper" id="">
    <div class="content">
        <!-- For Components documentaion -->
        <div class="row">
            <!-- first container -->
            <!--second container-->
            <div class="col-md-5 mb-4">
                <div class="card card-default">
                    <div class="card-body" style="padding-bottom: 1rem;">
                        <h5 class="card-title mb-0">Customer: <?php

                        print Mike::h($table->table_no);

                        ?></h5>
                    </div>
                </div>

                <div class="card mt-2 checklist">
                    <div class="card-body">

                        <form class="mb-4"
                            action="<?php print Mike::h(get_current_path() . "?t=" . Mike::h($table->tracking_no)) ?>"
                            method="POST">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Remark eg. customer name</label>
                                <input required name="remarks" type="text" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp"
                                    value="<?php print Mike::h($row_r['remarks'] ?? '') ?>">
                            </div>
                            <button type="submit" class="btn btn-primary">Add</button>
                        </form>


                        <?php

                        $sql = "SELECT * FROM temp_transactions WHERE tracking_no = '" . Mike::e($table->tracking_no) . "' ";

                        $sql .= "AND sent = '1' ";

                        // print $sql;
                        
                        $result = $db->query($sql);

                        ?>

                        <?php if ($result->num_rows): ?>

                            <div class="table-responsive mb-4">

                                <div class="">
                                    <span class="float-left h4 text-danger" style="caption-side: top;">Confirmed Order
                                    </span>

                                    <span class="float-right h4 text-danger"
                                        style="font-weight: 600; font-size: 23px;">Total:<?php print NAIRA ?><span
                                            class="sum"></span></span>

                                </div>

                                <div style="clear: both;"></div>

                                <br>

                                <table class="table table-bordered mb-4 text-center">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Item</th>
                                            <th scope="col">QTY</th>
                                            <th scope="col">Amt</th>
                                            <th scope="col">Total</th>
                                            <th scope="col">&nbsp</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php

                                        $i = 1;

                                        while ($row = $result->fetch_assoc()):

                                            $product = Store::find_by_idnumb($row['product_id']);

                                            // $product = Store::find_by_idnumb($product->id_number);
                                    
                                            ?>

                                            <tr>
                                                <td scope="row"><?php print $i++; ?></td>
                                                <td><?php print Mike::f($product->name) ?></td>
                                                <td><?php print Mike::f($row['qty_sold']) ?></td>
                                                <td><?php print NAIRA . Mike::f(number_format($product->selling_price, 2)) ?>
                                                </td>
                                                <td><?php print NAIRA . Mike::h(number_format($row['total_amount'], 2)) ?></td>
                                                <td>
                                                    <?php

                                                    if ($row['seen'] == '1'): ?>
                                                        <i class="fas fa-square text-success"></i>

                                                    <?php else: ?>

                                                        <i class="fas fa-square text-danger"></i>

                                                    <?php endif; ?>

                                                    &nbsp;&nbsp;&nbsp;&nbsp;

                                                    <?php

                                                    if ($row['served'] == '1'): ?>
                                                        <i class="fas fa-square text-success"></i>

                                                    <?php else: ?>

                                                        <i class="fas fa-square text-danger"></i>

                                                    <?php endif; ?>

                                                </td>
                                            </tr>

                                        <?php endwhile; ?>

                                    </tbody>
                                </table>

                                <div class="d-flex justify-content-between">

                                    <?php

                                    $sql = "SELECT * FROM bill WHERE tracking_code = '" . Mike::e($table->tracking_no) . "' ";

                                    // print $sql;
                                
                                    $result = $db->query($sql); ?>


                                    <?php //if ($result->num_rows < 1): ?>

                                    <a href="<?php print Mike::url_for("/w/bill?tracking_no=" . Mike::h($table->tracking_no)) ?>"
                                        id="" type="button" class="btn btn-danger">Print Bill</a>

                                    <?php if ($site->payment_aggregator === 'waiter'): ?>

                                        <a href="<?php print Mike::url_for("/w/check?tracking_no=" . Mike::h($table->tracking_no)) ?>"
                                            id="" type="button" class="btn btn-success">Print Receipt</a>

                                    <?php endif ?>


                                </div>

                            </div>

                        <?php endif ?>

                        <?php //if ($result->num_rows < 1): ?>
                        <h5 class="card-title mb-4">Transaction List(s) Table <?php

                        print Mike::h($table->table_no);

                        ?></h5>

                        <main class="table-responsive">

                            <!-- <span class="float-right h4 text-danger">Total:<?php print NAIRA ?><span class="sum"></span></span> -->
                            <span class="float-right text-danger" style="font-weight: 600; font-size: 23px;">Total:
                                <?php print NAIRA ?><span class="total-amount"></span></span>
                            <table class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Qty</th>
                                        <th scope="col">Total</th>
                                        <th scope="col"><span class="mdi mdi-delete-forever mdi-18px"></span></th>
                                    </tr>
                                </thead>
                                <tbody class="sent"></tbody>

                            </table>
                        </main>
                        <div class="text-danger mb-4" style="font-weight: 600; font-size: 23px;">Total:
                            <?php print NAIRA ?><span class="total-amount"></span>
                            <!-- <span class="sum"></span> -->

                        </div>

                        <div class="modal fade" id="updatePriceModal" tabindex="-1" role="dialog"
                            aria-labelledby="updatePriceModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="updatePriceModalLabel">Update Product Price</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="priceUpdateForm">
                                            <div class="row">
                                                <div class="col-12 col-md-6">
                                                    <div class="form-group">
                                                        <label for="newPrice">New Price (<?php echo NAIRA ?>) <span id="currentPriceText"></span></label>
                                                        <input type="number" step="0.01" class="form-control" id="newPrice"
                                                            name="newPrice" required>
                                                        
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                <div class="form-group">
                                                        <label for="newQty">New QTY <span id="currentQtyText"></span></label>
                                                        <input type="number" step="0.01" class="form-control" id="newQty" name="newQty" required>
                                                    </div>
                                                </div>

                                                <input type="hidden" id="productId" name="productId">
                                                <input type="hidden" id="rowId" name="rowId">
                                                <input type="hidden" id="currentQty" name="currentQty">
                                                <input type="hidden" id="currentPrice" name="currentPrice">
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Cancel</button>
                                        <button type="button" class="btn btn-primary" id="savePriceChanges">Save
                                            Changes</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <!-- <button id="confirm_btn" type="button" class="btn btn-primary">Confirm Order</button> -->
                            <button id="submit-quantities" type="button" class="btn btn-primary">Confirm Order</button>
                            <!-- <button type="button" class="btn btn-secondary">On Hold</button> -->
                            <button type="button" class="btn btn-danger" id="clear_list">Clear List</button>
                        </div>
                        <?php //endif; ?>
                    </div>
                    <!-- modal -->

                </div>
            </div>

            <div class="col-md-7">


                <h2 class="product-heading">Product sub category</h2>
                <div class="row">
                    <!-- Frist box -->


                    <?php foreach (SubCategory::find_all(['order_by' => 'name ASC']) as $key): ?>
                        <div class="col-md-2-5 col-4">
                            <a
                                href="<?php print Mike::url_for("/w/menu?sub=" . Mike::h($key->id . "&t=" . Mike::h($track_no))) ?>">
                                <div class="card card-default bg-seconday"
                                    style="background:<?php print Mike::h($key->color); ?> ;">
                                    <div class="card-header d-block">
                                        <h2 class="text-white sub text-center"><?php print Mike::f($key->name) ?></h2>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <hr>
                <div class="form-group  d-block">
                    <input autofocus id="search_product" type="text" class="form-control rounded-0" name=""
                        placeholder="Search Product">
                </div>
                <h2 class="product-heading">Products</h2>
                <div id="result_search" class="row"></div>

                <div class="row" id="cat_result">
                    <!-- First box -->
                    <!-- First box -->

                    <?php if (count($shop) < 1): ?>

                        <h1 class="text-danger">No item found in this category</h1>

                    <?php endif ?>

                    <?php foreach ($shop as $key):

                        $sub_category = SubCategory::find_by_id($key->subcat_id);

                        $product = Store::find_by_idnumb($key->id_number);

                        ?>

                        <div class="col-xl-3 col-6 col-md-4">
                            <div class="card product card-default"
                                style="background: <?php print Mike::h($sub_category->color); ?>">
                                <div class="">
                                    <div class="d-flex justify-content-between">
                                        <span class="qty">
                                            Qty:<?php print Mike::h($key->stock_in) ?>
                                        </span>
                                        <p class="price">
                                            <?php print NAIRA . Mike::h(number_format($product->selling_price, 2)) ?>
                                        </p>
                                    </div>
                                    <div class="text-center mt-1">
                                        <?php if ($product->file != ''): ?>
                                            <!-- <img class="img-fluid w-100 mb-2" style="height: 150px;" src="<?php print Mike::url_for("/images/products/" . Mike::h($product->file)) ?>" alt=""> -->
                                        <?php endif; ?>
                                        <span
                                            class="h6 mb-2 text-white d-block"><?php print Mike::f($product->name) ?></span>
                                        <button id="<?php print Mike::h($key->id_number) ?>"
                                            class="btn btn-block btn-primary add_product">Add</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endforeach ?>
                </div>

            </div>
        </div>

    </div>

</div>
<!-- Footer -->

<?php require_once SHARED_PATH . '/waiter_footer.php'; ?>

<script type="text/javascript">
    $(document).ready(function () {
        const NAIRA = "<?php echo NAIRA ?>";
        const track_no = $(".get_tracking_no").attr('id');

        // Initialize modal handlers
        function initializeModalHandlers() {
            $(document).off('click', '[data-target="#updatePriceModal"]').on('click', '[data-target="#updatePriceModal"]', function () {
                var row = $(this).closest('tr');
                var productId = row.find('.input-quantity').data('product-id');
                var currentPrice = row.find('.input-quantity').data('price');
                var currentQty = row.find('.input-quantity').data('qty');
                var rowId = row.find('.input-quantity').attr('id');
                $('#currentPriceText').text(currentPrice);
                $('#currentQtyText').text(currentQty);
                $('#productId').val(productId);
                $('#rowId').val(rowId);
                $('#currentPrice').val(currentPrice);
                $('#currentQty').val(currentQty);
            });

            $('#savePriceChanges').off('click').on('click', function () {
                var newPrice = $('#newPrice').val() || $('#currentPrice').val();
                var newQty = $('#newQty').val() || $('#currentQty').val();
                var productId = $('#productId').val();
                var rowId = $('#rowId').val();

                if (newPrice && productId && newQty) {
                    $.post({
                        url: "<?php print Mike::url_for('/w/update_price.php') ?>",
                        data: {
                            product_id: productId,
                            new_price: newPrice,
                            new_qty: newQty,
                            row_id: rowId
                        },
                        success: function (response) {
                            $('#' + rowId).closest('tr').find('td:nth-child(3)').text(NAIRA + parseFloat(newPrice).toFixed(2));
                            var qty = $('#' + rowId).val();
                            var newTotal = parseFloat(newPrice) * parseFloat(qty);
                            $('#' + rowId).closest('tr').find('.item-total').text(NAIRA + newTotal.toFixed(2));
                            $('#updatePriceModal').modal('hide');
                            window.location.reload();
                        },
                        error: function (xhr, status, error) {
                            alert('Error updating price: ' + error);
                        }
                    });
                } else {
                    alert('Please enter a valid price');
                }
            });
        }

        // Update grand total
        function updateGrandTotal() {
            var grandTotal = 0;
            $('.item-total').each(function () {
                var itemTotalText = $(this).text().replace(NAIRA, '').replace(/,/g, '');
                grandTotal += parseFloat(itemTotalText) || 0;
            });
            $('.total-amount').text(grandTotal.toFixed(2));
        }

        // Sent function
        function sent(track_no) {
            $.get({
                url: "<?php print Mike::url_for("/w/sent.php") ?>",
                data: { track_no: track_no },
                success: function (data) {
                    $(".sent").html(data);
                    initializeModalHandlers();
                    updateGrandTotal(); 
                }
            });
        }

        // Sum function
        function sum(track_no) {
            $.get({
                url: "<?php print Mike::url_for("/w/sum.php") ?>",
                data: { track_no: track_no },
                success: function (data) {
                    $(".sum").html(data);
                }
            });
        }

        // Add product
        $(".add_product").click(function () {
            var id = $(this).attr('id');
            $.post({
                url: "<?php print Mike::url_for("/w/add.php") ?>",
                data: { id: id, track_no: track_no },
                success: function (data) {
                    $(".fbbk").html(data);
                }
            });
        });

        // Clear list
        $("#clear_list").click(function () {
            $.post({
                url: "<?php print Mike::url_for("/w/clear.php") ?>",
                data: { track_no: track_no },
                success: function (data) {
                    $(".fbbk").html(data);
                }
            });
        });

        // Confirm order
        $("#confirm_btn").click(function () {
            $(this).addClass("d-none");
            $.post({
                url: "<?php print Mike::url_for("/w/confirm.php") ?>",
                data: { track_no: track_no },
                success: function (data) {
                    $(".fbbk").html(data);
                }
            });
        });

        // Search functionality
        $("#result_search").hide();
        let searchTimer;
        $("#search_product").on("keyup", function () {
            clearTimeout(searchTimer);
            var search_product = $(this).val();

            if (search_product.length >= 2) {
                searchTimer = setTimeout(() => {
                    $.get({
                        url: "search.php",
                        data: { search_product: search_product },
                        success: function (data) {
                            $('#result_search').show();
                            $("#result_search").html(data);
                            $("#cat_result").hide();
                        }
                    });
                }, 300);
            } else {
                $("#result_search").hide();
                $("#cat_result").show();
            }
        });

        // Initialize on page load
        initializeModalHandlers();
        sent(track_no);
        sum(track_no);
    });
</script>



