<?php require_once '../private/initialize.php'; ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('config_app'); ?>

<?php
if (Kwed::is_ajax_request()) {
    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = $_POST['id'];

        $stmt = Department::destroy($id);

        if ($stmt) {
            $session->message('Department Deleted successfully.');
            echo json_encode(["success" => true, "message" => "Department Deleted successfully"]);
        } else {
            $session->message('Department Deleted Failed.');
            echo json_encode(["success" => false, "message" => "Department Delete failed"]);
        }

        exit();
    }

    // Happy Hour AJAX endpoint
    if (isset($_POST['action']) && $_POST['action'] === 'happy_hour') {
        $site = (object) Site::find_by_id(1);
        $args = $_POST['site'];

        // Check if this is a deactivation (toggle OFF)
        if (isset($args['hh_status']) && $args['hh_status'] == '0') {
            // Deactivating - just set status to 0
            $args['hh_status'] = 0;
            $site->merge_attributes($args);
            $result = $site->save();

            if ($result) {
                echo json_encode(["success" => true, "message" => "Happy Hour disabled successfully"]);
            } else {
                echo json_encode(["success" => false, "message" => "Error disabling Happy Hour"]);
            }
            exit();
        }

        // Happy Hour validation (only for activation)
        if (isset($args['hh_status_toggle'])) {
            $args['hh_status'] = 1;

            if (empty($args['happy_hour'])) {
                echo json_encode(["success" => false, "message" => "Discount percentage is required"]);
                exit();
            } elseif (!is_numeric($args['happy_hour'])) {
                echo json_encode(["success" => false, "message" => "Discount must be a number"]);
                exit();
            } elseif ($args['happy_hour'] < 0 || $args['happy_hour'] > 100) {
                echo json_encode(["success" => false, "message" => "Discount must be between 0 and 100%"]);
                exit();
            }

            // Validate times
            if (empty($args['hh_start_time'])) {
                echo json_encode(["success" => false, "message" => "Start time is required"]);
                exit();
            }

            if (empty($args['hh_end_time'])) {
                echo json_encode(["success" => false, "message" => "End time is required"]);
                exit();
            }

            // Only compare times if both are present
            if (!empty($args['hh_start_time']) && !empty($args['hh_end_time'])) {
                $startTime = strtotime($args['hh_start_time']);
                $endTime = strtotime($args['hh_end_time']);

                if ($startTime >= $endTime) {
                    echo json_encode(["success" => false, "message" => "End time must be after start time"]);
                    exit();
                }
            }
        } else {
            $args['hh_status'] = 0;
        }

        // Update site settings
        $site->merge_attributes($args);
        $result = $site->save();

        if ($result) {
            echo json_encode(["success" => true, "message" => "Happy Hour settings updated successfully"]);
        } else {
            echo json_encode(["success" => false, "message" => "Error updating Happy Hour settings"]);
        }

        exit();
    }

    // Premium Hour AJAX endpoint
    if (isset($_POST['action']) && $_POST['action'] === 'premium_hour') {
        $site = (object) Site::find_by_id(1);
        $args = $_POST['site'];

        // Check if this is a deactivation (toggle OFF)
        if (isset($args['ph_status']) && $args['ph_status'] == '0') {
            // Deactivating - just set status to 0
            $args['ph_status'] = 0;
            $site->merge_attributes($args);
            $result = $site->save();

            if ($result) {
                echo json_encode(["success" => true, "message" => "Premium Hour disabled successfully"]);
            } else {
                echo json_encode(["success" => false, "message" => "Error disabling Premium Hour"]);
            }
            exit();
        }

        // Premium Hour validation (only for activation)
        if (isset($args['ph_status_toggle'])) {
            $args['ph_status'] = 1;

            if (empty($args['premium_hour'])) {
                echo json_encode(["success" => false, "message" => "Premium percentage is required"]);
                exit();
            } elseif (!is_numeric($args['premium_hour'])) {
                echo json_encode(["success" => false, "message" => "Premium must be a number"]);
                exit();
            } elseif ($args['premium_hour'] < 0 || $args['premium_hour'] > 100) {
                echo json_encode(["success" => false, "message" => "Premium must be between 0 and 100%"]);
                exit();
            }

            // Validate times
            if (empty($args['ph_start_time'])) {
                echo json_encode(["success" => false, "message" => "Start time is required"]);
                exit();
            }

            if (empty($args['ph_end_time'])) {
                echo json_encode(["success" => false, "message" => "End time is required"]);
                exit();
            }

            // Only compare times if both are present
            if (!empty($args['ph_start_time']) && !empty($args['ph_end_time'])) {
                $startTime = strtotime($args['ph_start_time']);
                $endTime = strtotime($args['ph_end_time']);

                if ($startTime >= $endTime) {
                    echo json_encode(["success" => false, "message" => "End time must be after start time"]);
                    exit();
                }
            }
        } else {
            $args['ph_status'] = 0;
        }

        // Update site settings
        $site->merge_attributes($args);
        $result = $site->save();

        if ($result) {
            echo json_encode(["success" => true, "message" => "Premium Hour settings updated successfully"]);
        } else {
            echo json_encode(["success" => false, "message" => "Error updating Premium Hour settings"]);
        }

        exit();
    }

    $userId = $logged_user->id;
    $name = trim($_POST['name']);
    $link = trim($_POST['link']);
    $host = trim($_POST['host']);
    $username = trim($_POST['username']);
    $database = trim($_POST['database']);
    $password = trim($_POST['password']) ?? '';
    $store_update = trim($_POST['store_update']);

    if (empty($name) || empty($link) || empty($host) || empty($username) || empty($database)) {
        echo json_encode(["success" => false, "message" => "All fields are required."]);
        exit();
    }

    $stmt = Department::store(
        $userId,
        $name,
        $link,
        $host,
        $username,
        $database,
        $password,
        $store_update
    );

    if ($stmt) {
        $session->message('Department added successfully.');
        echo json_encode(["success" => true, "message" => "Department added successfully!"]);
    } else {
        $session->message('Error adding department.');
        echo json_encode(["success" => false, "message" => "Error adding department."]);
    }

    exit();
}
?>


<?php


$site = (object) Site::find_by_id(1);

if (!$site) {

    $session->message("There was a problem");

    Kwed::redirect_to(Kwed::url_for("/config/"));
}

if (Kwed::is_post_request()) {

    // $site = new Site();

    $args = $_POST['site'];

    if (isset($args['vat']) && !is_numeric($args['vat'])) {
        $session->message('The vat value must be numeric.');
        Kwed::redirect_to(Kwed::url_for("/config/"));
    }

    if (isset($args['service_charge']) && !is_numeric($args['service_charge'])) {
        $session->message('The service charge value must be numeric.');
        Kwed::redirect_to(Kwed::url_for("/config/"));
    }

    if (!isset($args['vat_toggle']))
        $args['vat'] = 0;
    if (!isset($args['service_toggle']))
        $args['service_charge'] = 0;
    if (!isset($args['consumer_tax_toggle']))
        $args['consumer_tax'] = 0;
    if (!isset($args['waiter_price'])) {
        $args['waiter_price'] = 0;
    } else {
        $args['waiter_price'] = 1;
    }

    if (!isset($args['barcode'])) {
        $args['barcode'] = 0;

    } else {
        $args['barcode'] = 1;
    }

    if (!isset($args['waiter_biometric'])) {
        $args['waiter_biometric'] = 0;
    } else {
        $args['waiter_biometric'] = 1;
    }

    

    // Happy Hour validation
    /*
    if (isset($args['hh_status_toggle'])) {
        $args['hh_status'] = 1;

        if (empty($args['happy_hour'])) {
            $session->message('Discount percentage is required');
            Kwed::redirect_to(Kwed::url_for("/config/"));
        } elseif (!is_numeric($args['happy_hour'])) {
            $session->message('Discount must be a number');
            Kwed::redirect_to(Kwed::url_for("/config/"));

        } elseif ($args['happy_hour'] < 0 || $args['happy_hour'] > 100) {
            $session->message('Discount must be between 0 and 100%');
            Kwed::redirect_to(Kwed::url_for("/config/"));
        }

        // Validate times
        if (empty($args['hh_start_time'])) {
            $session->message('Start time is required');
            Kwed::redirect_to(Kwed::url_for("/config/"));
        }

        if (empty($args['hh_end_time'])) {
            $session->message('End time is required');
            Kwed::redirect_to(Kwed::url_for("/config/"));
        }

        // Only compare times if both are present
        if (!empty($args['hh_start_time']) && !empty($args['hh_end_time'])) {
            $startTime = strtotime($args['hh_start_time']);
            $endTime = strtotime($args['hh_end_time']);

            if ($startTime >= $endTime) {
                $session->message('End time must be after start time');
                Kwed::redirect_to(Kwed::url_for("/config/"));
            }
        }
    } else {
        $args['hh_status'] = 0;
    }

    // Premium Hour validation
    if (isset($args['ph_status_toggle'])) {
        $args['ph_status'] = 1;

        if (empty($args['premium_hour'])) {
            $session->message('Premium percentage is required');
            Kwed::redirect_to(Kwed::url_for("/config/"));
        } elseif (!is_numeric($args['premium_hour'])) {
            $session->message('Premium must be a number');
            Kwed::redirect_to(Kwed::url_for("/config/"));

        } elseif ($args['premium_hour'] < 0 || $args['premium_hour'] > 100) {
            $session->message('Premium must be between 0 and 100%');
            Kwed::redirect_to(Kwed::url_for("/config/"));
        }

        // Validate times
        if (empty($args['ph_start_time'])) {
            $session->message('Start time is required');
            Kwed::redirect_to(Kwed::url_for("/config/"));
        }

        if (empty($args['ph_end_time'])) {
            $session->message('End time is required');
            Kwed::redirect_to(Kwed::url_for("/config/"));
        }

        // Only compare times if both are present
        if (!empty($args['ph_start_time']) && !empty($args['ph_end_time'])) {
            $startTime = strtotime($args['ph_start_time']);
            $endTime = strtotime($args['ph_end_time']);

            if ($startTime >= $endTime) {
                $session->message('End time must be after start time');
                Kwed::redirect_to(Kwed::url_for("/config/"));
            }
        }
    } else {
        $args['ph_status'] = 0;
    }*/

    
    // Check if a file was uploaded
    if (!empty($_FILES['file']['name']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        // =============  File Upload Code  ===========================================
        $target_dir = "../images/logos/";
        
        $target_file = $target_dir . basename($_FILES["file"]["name"]);
        $uploadOk = 1;
        $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $newFileName = Kwed::h($logged_user->username) . Kwed::random_number() . ".$ext";

        // Check if file already exists
        if (file_exists($target_file)) {
            $uploadOk = 0;
        }

        // Check file size -- Maximum 3MB
        if ($_FILES["file"]["size"] > 3000000) {
            $session->message("Sorry, your file is too large, Maximum size is 3MB.");
            Kwed::redirect_to(Kwed::url_for("/config/"));
            $uploadOk = 0;
        }

        // Allow certain file formats
        if ($ext != "jpg" && $ext != "jpeg" && $ext != "png" && $ext != "gif") {
            $session->message("Sorry, only jpeg, jpg, png & gif images are allowed.");
            Kwed::redirect_to(Kwed::url_for("/config/"));
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            $session->message("Sorry, your file was not uploaded.");
            Kwed::redirect_to(Kwed::url_for("/config/"));
        } else {
            if (move_uploaded_file($_FILES["file"]["tmp_name"], "../images/logos/" . $newFileName)) {

                $args['logo'] = $newFileName;

                $site->merge_attributes($args);

                $result = $site->save();

                if ($result) {
                    $session->message('Site Updated successfully.');
                    Kwed::redirect_to(Kwed::url_for("/config/"));
                }
            } else {
                $session->message('Sorry, there was an error uploading your file.');
                Kwed::redirect_to(Kwed::url_for("/config/"));
            }
        }
    } else {
        // No file uploaded, just update other settings
        $args['logo'] = $site->logo;
        $arrr = $site->merge_attributes($args);
        
        $result = $site->save();
        
        if ($result) {
            $session->message('Site Updated successfully.');
            Kwed::redirect_to(Kwed::url_for("/config/"));
        }
    }
} else {

    // Display the form

}

?>
<?php require_once SHARED_PATH . '/general_header.php'; ?>
<?php require_once SHARED_PATH . '/table_header.php'; ?>


<!-- Left Sidebar End -->
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<style>
    /* Toggle Switch Style */
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.3s;
        border-radius: 24px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.3s;
        border-radius: 50%;
    }

    input:checked+.slider {
        background-color: #4CAF50;
    }

    input:checked+.slider:before {
        transform: translateX(26px);
    }

    .toggle-container {
        display: flex;
        align-items: center;
    }

    .toggle-container label {
        margin-left: 10px;
        /* font-size: 16px; */
    }

    .input-field {
        display: none;
        margin-top: 5px;
        width: 100%;
        max-width: 200px;
        padding: 5px;
        font-size: 14px;
    }
</style>
<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Config Settings
                        </h4>
                    </div>
                </div>
            </div>
            <!-- end row -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-20">
                        <div class="card-body">
                            <?php echo Kwed::display_errors($site->errors); ?>
                            <form class="needs-validation" action="<?php print Kwed::h(get_current_path()) ?>"
                                method="POST" enctype="multipart/form-data">
                                <div class="form-row">
                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Application name</label>
                                        <input value="<?php print Kwed::h($site->company_name) ?>"
                                            name="site[company_name]" type="text" class="form-control"
                                            id="validationCustom01" required>
                                        <div class="invalid-feedback">
                                            Please enter a site name!
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustomUsername">Phone</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="inputGroupPrepend">+234</span>
                                            </div>
                                            <input value="<?php print Kwed::h($site->phone) ?>" name="site[phone]"
                                                type="number" class="form-control" id="validationCustomUsername"
                                                placeholder="Phone" aria-describedby="inputGroupPrepend" required>
                                            <div class="invalid-feedback">
                                                Please enter a valid phone number.
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Address </label>
                                        <input value="<?php print Kwed::h($site->company_address) ?>"
                                            name="site[company_address]" type="text" class="form-control"
                                            id="validationCustom01">
                                        <div class="invalid-feedback">
                                            Please enter Company Address
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Send SMS </label>
                                        <select class="form-control" name="site[send_sms]">
                                            <option <?= $site->send_sms == '1' ? 'selected' : '' ?> value="1">Yes</option>
                                            <option <?= $site->send_sms == '0' ? 'selected' : '' ?> value="0">No</option>
                                        </select>
                                        <div class="invalid-feedback">
                                            Please select a selling point
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Docket Type </label>
                                        <select class="form-control" name="site[docket]">
                                            <option value="0" <?php if ($site->docket == "0") {
                                                print "selected";
                                            } ?>>None</option>
                                            <option value="1" <?php if ($site->docket == "1") {
                                                print "selected";
                                            } ?>>Docket (No seen & serve)</option>
                                            <option value="2" <?php if ($site->docket == "2") {
                                                print "selected";
                                            } ?>>Docket (Seen & serve)</option>
                                            <option value="3" <?php if ($site->docket == "3") {
                                                print "selected";
                                            } ?>>Eatery (Just receipt)</option>

                                        </select>
                                        <div class="invalid-feedback">
                                            Please select a selling point
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Selling Point </label>
                                        <select class="form-control" name="site[selling_point]">

                                            <option <?php if ($site->selling_point == 'shop') {
                                                print "selected";
                                            } ?> value="shop">Shop</option>
                                            <option <?php if ($site->selling_point == 'store') {
                                                print "selected";
                                            } ?>   value="store">Store</option>

                                        </select>
                                        <div class="invalid-feedback">
                                            Please select a selling point
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Payment Aggregator</label>
                                        <select class="form-control" name="site[payment_aggregator]">
                                            <option <?php if ($site->payment_aggregator == 'waiter') {
                                                print "selected";
                                            } ?> value="waiter">Waiter</option>
                                            <option <?php if ($site->payment_aggregator == 'cashier') {
                                                print "selected";
                                            } ?> value="cashier">Cashier</option>
                                        </select>
                                        <div class="invalid-feedback">
                                            Please select a Payment Aggregator
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-4">
                                        <div class="toggle-container">
                                            <label for="vatToggle">VAT (%)</label>
                                            <label class="switch">
                                                <input type="checkbox" id="vatToggle" name="site[vat_toggle]" <?php echo (int) $site->vat ? 'checked' : '' ?>>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                        <input type="text" id="vatInput" value="<?= $site->vat ?>" name="site[vat]"
                                            class="form-control"
                                            style="display: <?php echo (int) $site->vat ? 'block' : 'none' ?>;"
                                            placeholder="Enter VAT amount">
                                    </div>


                                    <div class="col-md-4 mb-4">
                                        <div class="toggle-container">
                                            <label for="serviceToggle">Service Charge</label>
                                            <label class="switch">
                                                <input type="checkbox" id="serviceToggle" name="site[service_toggle]"
                                                    <?php echo (int) $site->service_charge ? 'checked' : '' ?>>
                                                <span class="slider"></span>
                                            </label>
                                            <div></div>
                                        </div>
                                        <div class="row" id="serviceInput"
                                            style="display: <?php echo (int) $site->service_charge ? 'flex' : 'none' ?>;">
                                            <div class="col-md-6 col-12">
                                                <input type="text" value="<?= $site->service_charge ?>"
                                                    name="site[service_charge]" class="form-control"
                                                    placeholder="Enter Service Charge">
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <select class="form-control" name="site[service_charge_type]" id="">
                                                    <option value="percentage"
                                                        <?= $site->service_charge_type === 'percentage' ? 'selected' : '' ?>>Percentage</option>
                                                    <option value="amount" <?= $site->service_charge_type === 'amount' ? 'selected' : '' ?>>Amount</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-4">
                                        <div class="toggle-container">
                                            <label for="consumerTaxToggle">Consumer Tax (%)</label>
                                            <label class="switch">
                                                <input type="checkbox" id="consumerTaxToggle"
                                                    name="site[consumer_tax_toggle]" <?php echo (int) $site->consumer_tax ? 'checked' : '' ?>>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                        <input type="text" id="consumer_tax_id" value="<?= $site->consumer_tax ?>"
                                            name="site[consumer_tax]" class="form-control"
                                            style="display: <?php echo (int) $site->consumer_tax ? 'block' : 'none' ?>;"
                                            placeholder="Enter Consumer Tax">
                                    </div>

                                    <div class="col-md-4 mb-4">
                                        <label for="validationCustom01">Department Name</label>
                                        <input value="<?php print Kwed::h($site->department_name) ?>"
                                            name="site[department_name]" type="text" class="form-control"
                                            id="validationCustom01" required>
                                        <div class="invalid-feedback">
                                            Please enter a site name!
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-4">
                                        <div class="form-group">
                                            <label for="exampleFormControlFile1">Company Logo (Leave empty if not
                                                available.)</label>
                                            <input name="file" type="file" class="form-control-file"
                                                id="exampleFormControlFile1">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label for="consumerTaxToggle">Allow Barcode</label>
                                        <div class="toggle-container">
                                            <br />
                                            <label class="switch">
                                                <input type="checkbox" name="site[barcode]" id="barcode"
                                                    value="<?php echo $site->barcode ?>" <?php echo (int) $site->barcode ? 'checked' : '' ?>>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-4">
                                        <label
                                            for="WaiterPriceToggle"><?= !$site->waiter_price ? 'Enable' : 'Disable' ?>
                                            Waiter Price</label>
                                        <div class="toggle-container">
                                            <label class="switch">
                                                <input type="checkbox" id="WaiterPriceToggle" name="site[waiter_price]"
                                                    <?php echo (int) $site->waiter_price ? 'checked' : '' ?>>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-4">
                                        <label
                                            for="WaiterBiometricToggle"><?= !$site->waiter_biometric ? 'Enable' : 'Disable' ?>
                                            Waiter Biometric Login</label>
                                        <div class="toggle-container">
                                            <label class="switch">
                                                <input type="checkbox" id="WaiterBiometricToggle" name="site[waiter_biometric]"
                                                    <?php echo (int) $site->waiter_biometric ? 'checked' : '' ?>>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-gradient-danger mb-4 mt-3" type="submit">Update</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>


            <div class="row">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">
                        <div class="card-header bg-white">
                            <div class="d-flex justify-content-between">
                                <h6 class="card-title">Departments</h6>
                                <div>
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                                        <i class="fa fa-plus-circle"></i> Add
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="datatable" class="table table-striped table-bordered dt-responsive nowrap"
                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                        <tr>
                                            <th width="3%">#</th>
                                            <th>Department</th>
                                            <th>Link</th>
                                            <th>Store Update</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (Department::get() as $key => $department): ?>
                                            <tr>
                                                <td><?= ++$key; ?></td>
                                                <td><?= $department['name']; ?></td>
                                                <td><a target="_blank"
                                                        href="<?= $department['link']; ?>"><?= $department['link']; ?></a>
                                                </td>
                                                <td>
                                                    <?php $store_update = (int) $department['store_update'] ?>

                                                    <span
                                                        class="badge text-white bg-<?= $store_update ? 'success' : 'primary' ?>">
                                                        <?= $store_update ? 'Active' : 'Not-Active'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-danger"
                                                        onclick="deleteDepartment('<?= $department['id'] ?>')">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">
                        <div class="card-header bg-white">
                            <div class="d-flex justify-content-between">
                                <h6 class="card-title">Happy Hour</h6>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="<?php print Kwed::h(get_current_path()) ?>" method="POST"
                                enctype="multipart/form-data">
                                <label for="happyHourToggle"><?= !$site->hh_status ? 'Enable' : 'Disable' ?> Happy Hour
                                    Discount</label>
                                <div class="toggle-container">
                                    <label class="switch">
                                        <input type="checkbox" id="happyHourToggle" name="site[hh_status_toggle]" <?php echo (int) $site->hh_status ? 'checked' : '' ?>>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div id="happyHourField"
                                    style="display: <?php echo (int) $site->hh_status ? 'block' : 'none' ?>;">
                                    <div class="row">
                                        <div class="col-12 col-md-4 col-lg-4">
                                            <div class="form-group">
                                                <label for="happy_hour" class="form-label">Happy Hour Discount
                                                    (%)</label>
                                                <input type="text" id="happy_hour" name="site[happy_hour]"
                                                    value="<?= $site->happy_hour ?>" class="form-control"
                                                    placeholder="Enter Dept. Name" required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4 col-lg-4">
                                            <div class="form-group">
                                                <label for="hh_start_time" class="form-label">Start Time</label>
                                                <input type="time" id="hh_start_time" name="site[hh_start_time]"
                                                    value="<?= $site->hh_start_time ?>" class="form-control"
                                                    placeholder="Enter Start Time" required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4 col-lg-4">
                                            <div class="form-group">
                                                <label for="hh_end_time" class="form-label">End Time</label>
                                                <input type="time" id="hh_end_time" name="site[hh_end_time]"
                                                    value="<?= $site->hh_end_time ?>" class="form-control"
                                                    placeholder="Enter End Time" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="">
                                        <button type="submit" class="btn btn-primary">Save changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-6"></div>
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">
                        <div class="card-header bg-white">
                            <div class="d-flex justify-content-between">
                                <h6 class="card-title">Premium Hour</h6>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="<?php print Kwed::h(get_current_path()) ?>" method="POST"
                                enctype="multipart/form-data">
                                <label for="premiumHourToggle"><?= !$site->ph_status ? 'Enable' : 'Disable' ?> Premium Hour
                                    </label>
                                <div class="toggle-container">
                                    <label class="switch">
                                        <input type="checkbox" id="premiumHourToggle" name="site[ph_status_toggle]" <?php echo (int) $site->ph_status ? 'checked' : '' ?>>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div id="premiumHourField"
                                    style="display: <?php echo (int) $site->ph_status ? 'block' : 'none' ?>;">
                                    <div class="row">
                                        <div class="col-12 col-md-4 col-lg-4">
                                            <div class="form-group">
                                                <label for="premium_hour" class="form-label">Premium Hour 
                                                    (%)</label>
                                                <input type="text" id="premium_hour" name="site[premium_hour]"
                                                    value="<?= $site->premium_hour ?>" class="form-control"
                                                    placeholder="Enter Premium %" required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4 col-lg-4">
                                            <div class="form-group">
                                                <label for="ph_start_time" class="form-label">Start Time</label>
                                                <input type="time" id="ph_start_time" name="site[ph_start_time]"
                                                    value="<?= $site->ph_start_time ?>" class="form-control"
                                                    placeholder="Enter Start Time" required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4 col-lg-4">
                                            <div class="form-group">
                                                <label for="ph_end_time" class="form-label">End Time</label>
                                                <input type="time" id="ph_end_time" name="site[ph_end_time]"
                                                    value="<?= $site->ph_end_time ?>" class="form-control"
                                                    placeholder="Enter End Time" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="">
                                        <button type="submit" class="btn btn-primary">Save changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add New Department</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="dept_name" class="form-label">Department Name</label>
                                    <input type="text" id="dept_name" class="form-control"
                                        placeholder="Enter Dept. Name" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="dept_link" class="form-label">Department Link</label>
                                <input type="url" id="dept_link" class="form-control" placeholder="Enter Dept. Link"
                                    required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="db_host" class="form-label">DB Host</label>
                                    <input type="text" id="db_host" class="form-control" placeholder="Enter DB Host"
                                        value="localhost" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="db_username" class="form-label">DB Username</label>
                                    <input type="text" id="db_username" class="form-control"
                                        placeholder="Enter DB Username" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="db_name" class="form-label">DB Name</label>
                                    <input type="text" id="db_name" class="form-control" placeholder="Enter DB Name"
                                        required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="db_pass" class="form-label">DB Password</label>
                                    <input type="text" id="db_pass" class="form-control"
                                        placeholder="Enter DB Password">
                                </div>
                            </div>
                        </div>
                        <label for="consumerTaxToggle">Allow Store Update</label>
                        <div class="toggle-container">
                            <br />
                            <label class="switch">
                                <input type="checkbox" name="store_update" id="store_update">
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer mx-auto">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="submitDept">Save changes</button>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- container-fluid -->
</div> <!-- content -->

<script>
    document.getElementById("vatToggle").addEventListener("change", function () {
        document.getElementById("vatInput").style.display = this.checked ? "block" : "none";
    });

    document.getElementById("serviceToggle").addEventListener("change", function () {
        document.getElementById("serviceInput").style.display = this.checked ? "flex" : "none";
    });

    document.getElementById("consumerTaxToggle").addEventListener("change", function () {
        document.getElementById("consumer_tax_id").style.display = this.checked ? "flex" : "none";
    });

    // Happy Hour Toggle with AJAX
    document.getElementById("happyHourToggle").addEventListener("change", function () {
        var happyHourField = document.getElementById("happyHourField");
        var formData = new FormData();

        if (this.checked) {
            happyHourField.style.display = "block";
        } else {
            happyHourField.style.display = "none";
            // Add the toggle to form data when disabling
            formData.append('action', 'happy_hour');
            formData.append('site[hh_status_toggle]', '1');
            formData.append('site[hh_status]', '0');
        }

        // Submit via AJAX only when disabling
        if (!this.checked) {
            $.ajax({
                type: "POST",
                url: "<?php echo get_current_path(); ?>",
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    try {
                        var result = JSON.parse(response);
                        if (result.success) {
                            window.location.reload();
                        } else {
                            alert(result.message);
                        }
                    } catch (e) {
                        window.location.reload();
                    }
                },
                error: function () {
                    alert("Error updating Happy Hour settings");
                }
            });
        }
    });

    // Premium Hour Toggle with AJAX
    document.getElementById("premiumHourToggle").addEventListener("change", function () {
        var premiumHourField = document.getElementById("premiumHourField");
        var formData = new FormData();

        if (this.checked) {
            premiumHourField.style.display = "block";
        } else {
            premiumHourField.style.display = "none";
            // Add the toggle to form data when disabling
            formData.append('action', 'premium_hour');
            formData.append('site[ph_status_toggle]', '1');
            formData.append('site[ph_status]', '0');
        }

        // Submit via AJAX only when disabling
        if (!this.checked) {
            $.ajax({
                type: "POST",
                url: "<?php echo get_current_path(); ?>",
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    try {
                        var result = JSON.parse(response);
                        if (result.success) {
                            window.location.reload();
                        } else {
                            alert(result.message);
                        }
                    } catch (e) {
                        window.location.reload();
                    }
                },
                error: function () {
                    alert("Error updating Premium Hour settings");
                }
            });
        }
    });

    // Happy Hour form submit with AJAX
    document.querySelectorAll('form[action*="config"]').forEach(function(form) {
        if (form.querySelector('#happyHourToggle')) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                formData.append('action', 'happy_hour');
                
                $.ajax({
                    type: "POST",
                    url: "<?php echo get_current_path(); ?>",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        try {
                            var result = JSON.parse(response);
                            if (result.success) {
                                window.location.reload();
                            } else {
                                alert(result.message);
                            }
                        } catch (e) {
                            window.location.reload();
                        }
                    },
                    error: function () {
                        alert("Error updating Happy Hour settings");
                    }
                });
            });
        }
    });

    // Premium Hour form submit with AJAX
    document.querySelectorAll('form[action*="config"]').forEach(function(form) {
        if (form.querySelector('#premiumHourToggle')) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                formData.append('action', 'premium_hour');
                
                $.ajax({
                    type: "POST",
                    url: "<?php echo get_current_path(); ?>",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        try {
                            var result = JSON.parse(response);
                            if (result.success) {
                                window.location.reload();
                            } else {
                                alert(result.message);
                            }
                        } catch (e) {
                            window.location.reload();
                        }
                    },
                    error: function () {
                        alert("Error updating Premium Hour settings");
                    }
                });
            });
        }
    });
</script>
<?php require_once SHARED_PATH . '/general_footer.php'; ?>
<script>
    $(document).ready(function () {
        $("#submitDept").click(function () {
            var name = $("#dept_name").val();
            var link = $("#dept_link").val();
            var host = $("#db_host").val();
            var username = $("#db_username").val();
            var database = $("#db_name").val();
            var password = $("#db_pass").val();
            var store_update = $("#store_update").is(':checked') ? 1 : 0;

            if (name === "" || link === "" || host === "" || username === "" || database === "") {
                alert("All fields are required!");
                return;
            }

            $.ajax({
                type: "POST",
                url: "<?php echo get_current_path(); ?>",
                data: {
                    name: name,
                    link: link,
                    host: host,
                    username: username,
                    database: database,
                    password: password,
                    store_update: store_update
                },
                dataType: "json",
                success: function (response) {
                    if (response.success) {
                        window.location.reload();
                    } else {
                        alert(response.message);
                    }
                }
            });
        });
    });


    function deleteDepartment(id) {
        if (confirm("Are you sure?")) {
            $.ajax({
                type: "POST",
                url: "<?= get_current_path() ?>",
                data: {
                    id: id,
                    action: 'delete'
                },
                dataType: "json",
                success: function (response) {
                    window.location.reload();
                }
            });
        }
    }
</script>