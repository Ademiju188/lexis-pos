<?php
/*This website was developed by Kwed.
Contact Info are as following.
Facebook kwedbh
Email: kwedng@gmail.com
Phone 09078728644 (Call and text Only)
Whatsapp 08106164751.
*/
require '../private/initialize.php';

?>
<?php Mike::require_login(); ?>

<?php Mike::is_kitchen(); ?>
<?php require_once SHARED_PATH . '/kitchen_header.php'; ?>

<div class="container-fluid bg-">

    <br>

    <?php foreach (Broadcast::find_by_receiver($date_only, "Kitchen") as $key):

        $user = Admin::find_by_id($key->user_id);

        ?>

        <div class="alert alert-success" role="alert">
            <h6 class="text-success font-weight-bolder">Sent By: <?php print Mike::h(strtoupper($user->username)) ?></h6>

            <p><?php print nl2br($key->message) ?></p>
        </div>
    <?php endforeach; ?>

    <br>

    <h3 class="text-center">Kitchen</h3><br><br>

    <div class="row mb-5">
        <div class="col-sm">
            <h5>ORDER LIST (DOCKET) </h5>
        </div>
        <div class="col-sm">
            <a href="<?php print Mike::url_for("/sales/kitchen/") ?>" class="btn btn-warning text-capitalize"
                style="font-size: 10px;">Served Items Reports</a>
        </div>
        <div class="col-sm">
            <a href="<?php print Mike::url_for("/report/void/") ?>" class="btn btn-danger text-capitalize"
                style="font-size: 10px;">Voided item Authentication report</a>
        </div>
    </div>

    <div class="">
        <div class="mb-5">
            <p class="text-danger">Note: Alway click 'Item Receive' button to notify your waiter as received</p>
        </div>
        <div class="float" style="font-size: 16px;">
            <div class="row">
                <div class="col-sm">
                    <i class="fas fa-square text-warning"></i> NOT SERVED
                </div>
                <div class="col-sm">
                    <i class="fas fa-square text-success"></i> SERVED
                </div>
            </div>
        </div>
    </div>

    <br><br><br><br><br>
    <div class="" style="clear: both;">
        <div class="card mb-5">
            <div class="card-body">
                <span id="fdbk"></span>
                <i class="fas fa-plus mb-5"></i> Auth Item
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col" class="text-center">&nbsp;</th>
                                <th scope="col" class="text-center">Waiter/Waitress</th>
                                <th scope="col" class="text-center">Item Name</th>
                                <th scope="col" class="text-center">Table No</th>
                                <th scope="col" class="text-center">Quantity</th>

                            </tr>
                        </thead>
                        <tbody class="auth_product">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div class="card mb-5">
            <div class="card-body">
                <span id="fdbk"></span>
                <i class="fas fa-plus mb-5"></i> New Orders

                <div class="table-responsive">

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col" class="text-center">Status</th>
                                <th scope="col" class="text-center">Waiter/Waitress</th>
                                <th scope="col" class="text-center">Table No</th>
                                <th scope="col" class="text-center">Item</th>
                                <th scope="col" class="text-center">Quantity</th>
                                <th scope="col" class="text-center">Time</th>
                            </tr>
                        </thead>
                        <tbody class="new_order">
                        </tbody>
                </div>
                </table>
            </div>
        </div>

        <div class="card mb-5">
            <div class="card-body">
                <i class="fas fa-plus mb-5"></i> Not Served
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col" class="text-center">Status</th>
                                <th scope="col" class="text-center">Waiter/Waitress</th>
                                <th scope="col" class="text-center">Table No</th>
                                <th scope="col" class="text-center">Item</th>
                                <th scope="col" class="text-center">Quantity</th>
                                <th scope="col" class="text-center">Time</th>
                            </tr>
                        </thead>
                        <tbody class="not_serve"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card" style="background-color: #fff8dc;">
            <div class="card-body">
                <i class="fas fa-plus mb-5"></i> Served
                <div class="table-responsive">
                    <!-- <h1 class="sssss">j</h1> -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col" class="text-center">Waiter/Waitress</th>
                                <th scope="col" class="text-center">Table No</th>
                                <th scope="col" class="text-center">Item</th>
                                <th scope="col" class="text-center">Quantity</th>
                                <th scope="col" class="text-center">Time</th>
                            </tr>
                        </thead>
                        <tbody class="show_all"></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>
</div>

<?php require_once SHARED_PATH . '/kitchen_footer.php'; ?>
<script type="text/javascript">
    function load_not_seen() {
        // let interval = null;
        $.get({
            url: "new_order.php",
            success: function (data) {
                setInterval(function () {
                    load_not_seen();
                }, 2500)
                $(".new_order").html(data)
                // clearInterval(interval);
            }
        })
    }
    load_not_seen();


    function load_not_served() {
        // let interval = null;
        $.get({
            url: "new_served.php",
            success: function (data) {
                setInterval(function () {
                    load_not_served();
                }, 2500)
                $(".not_serve").html(data)
                // clearInterval(interval);
            }
        })
    }

    load_not_served();


    function show_all_served() {
        // let interval = null;
        $.get({
            url: "show_served.php",
            success: function (data) {
                setInterval(function () {
                    show_all_served();
                }, 2500)
                $(".show_all").html(data)
                // clearInterval(interval);
            }
        })
    }
    show_all_served();

    function load_auth() {
        let interval = null;
        $.get({
            url: "auth_product.php",
            success: function (data) {
                setInterval(function () {
                    load_auth();
                }, 2500)
                $(".auth_product").html(data)
                clearInterval(interval);
            }
        })
    }
    load_auth();
</script>