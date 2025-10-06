<?php

/*


This Web Application was developed by LexisPOS With KWED ON JUNE 2019.

-----------LEXISPOS CONTATCT----------

FULLNAME:   MICHAEL MUKOLU BANWUZIA (MIKI)
FACEBOOK:   https://web.facebook.com/infolexispos/
TWITTER:    https://twitter.com/miki_20061/
EMAIL:      jomaxcomputers@outlook.com
PHONE:      +2348063908486 / +2348173948669
WEBSITE:    https://www.lexispos.com/

-----------KWED'S CONTATCT----------

FULLNAME:   WILLIAMS KINGSLEY (KWED)
FACEBOOK:   https://web.facebook.com/kwedbh/
TWITTER:    https://twitter.com/Kwedbh/
INSTAGRAM:  https://www.instagram.com/kwedbh1
EMAIL:      kwedng@gmail.com / kingsleywilliamsdaniel@gmail.com / kwedng@outlook.com
PHONE:      +2348106164751 / +2349078728644
WEBSITE:    https://www.kwed.website/


-----------WARNING----------

This Web App should not been used in any form without the prior notice written to the above contacts


*/


// try {
//   require_once "./private/initialize.php";

// } catch (\Throwable $th) {
//   exit($th);
// }

require_once __DIR__ . "/private/initialize.php";

?>
<?php
$errors = [];
$username = '';
$password = '';

$user = Admin::find_by_username($logged_user->username ?? "");

$role = Role::find_by_rank();

if ($session->is_logged_in()) {


    if ($user->rank == "Waiter") {
        Kwed::redirect_to(Kwed::url_for("/w/"));
    } elseif ($user->rank == "Bar Man") {
        Kwed::redirect_to(Kwed::url_for("/b/"));
    } elseif ($user->rank == "Cocktail Bar") {
        Kwed::redirect_to(Kwed::url_for("/cb/"));
    } elseif ($user->rank == "Kitchen") {
        Kwed::redirect_to(Kwed::url_for("/k/"));
    }
    if ($role->dashboard) {
        Kwed::redirect_to(Kwed::url_for("/dashboard/"));
    } elseif ($role->waiter_sales) {
        Kwed::redirect_to(Kwed::url_for("/sales/waiter/"));
    } elseif ($role->bar_sales) {
        Kwed::redirect_to(Kwed::url_for("/sales/bar/"));
    } elseif ($role->kitchen_sales) {
        Kwed::redirect_to(Kwed::url_for("/sales/kitchen/"));
    } elseif ($role->sales_analysis) {
        Kwed::redirect_to(Kwed::url_for("/report/sales_analysis/"));
    } elseif ($role->business_expenses) {
        Kwed::redirect_to(Kwed::url_for("/report/b_expenses/"));
    } elseif ($role->voided_items) {
        Kwed::redirect_to(Kwed::url_for("/report/void/"));
    } elseif ($role->sales_by_item) {
        Kwed::redirect_to(Kwed::url_for("/report/sales_by_item/"));
    } elseif ($role->store_open_close) {
        Kwed::redirect_to(Kwed::url_for("/report/store_open_close/"));
    } elseif ($role->store_inflow) {
        Kwed::redirect_to(Kwed::url_for("/report/inflow/"));
    } elseif ($role->store_outflow) {
        Kwed::redirect_to(Kwed::url_for("/report/outflow/"));
    } elseif ($role->store_level) {
        Kwed::redirect_to(Kwed::url_for("/report/store_level/"));
    } elseif ($role->table_tracking) {
        Kwed::redirect_to(Kwed::url_for("/table_tracking/"));
    } elseif ($role->table_tracking_history) {
        Kwed::redirect_to(Kwed::url_for("/table_tracking/history/"));
    } elseif ($role->category) {
        Kwed::redirect_to(Kwed::url_for("/inventory/category/"));
    } elseif ($role->sub_category) {
        Kwed::redirect_to(Kwed::url_for("/inventory/sub_category/"));
    } elseif ($role->shop) {
        Kwed::redirect_to(Kwed::url_for("/cashier/bill/"));
    } elseif ($role->store) {
        Kwed::redirect_to(Kwed::url_for("/cashier/receipt/"));
    } elseif ($role->receive_cash) {
        Kwed::redirect_to(Kwed::url_for("/cashier/receive_cash/"));
    } elseif ($role->debtors) {
        Kwed::redirect_to(Kwed::url_for("/cashier/debtor/"));
    } elseif ($role->sub_category) {
        Kwed::redirect_to(Kwed::url_for("/inventory/sub_category/"));
    } elseif ($role->new_expenses) {
        Kwed::redirect_to(Kwed::url_for("/expenses/new"));
    } elseif ($role->all_expenses) {
        Kwed::redirect_to(Kwed::url_for("/expenses/"));
    } elseif ($role->create_user) {
        Kwed::redirect_to(Kwed::url_for("/users/new"));
    } elseif ($role->config_app) {
        Kwed::redirect_to(Kwed::url_for("/config/"));
    } elseif ($role->end_day) {
        Kwed::redirect_to(Kwed::url_for("/end_day/"));
    } else {

        Kwed::redirect_to(Kwed::url_for("/show_level"));
    }
}

if (Kwed::is_post_request()) {
    $Login_error_messages = "Login was unsuccessful";
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (Kwed::is_blank($username)) {
        $errors[] = 'Username cannot be blank..';
    }

    if (Kwed::is_blank($password)) {
        $errors[] = 'Password cannot be blank..';
    }
   
    if (empty($errors)) {
        $user = Admin::find_by_username($username);
        
        if ($user->rank == "Waiter" && (int) $siteinfo->waiter_biometric === 1) {
            $errors[] = 'Biometric login is enabled for this user.';
        }

        if ($user != false && $user->verify_password($password) && !count($errors)) {
            $session->login($user);

            $message = " logged into the application";

            Notification::postNotification($user, $message);

            if ($user->rank == "Waiter") {
                Kwed::redirect_to(Kwed::url_for("/w/"));
            } elseif ($user->rank == "Bar Man") {
                Kwed::redirect_to(Kwed::url_for("/b/"));
            } elseif ($user->rank == "Kitchen") {
                Kwed::redirect_to(Kwed::url_for("/k/"));
            } else {
                Kwed::redirect_to(Kwed::url_for("/"));
            }

        } else {
            $errors[] = $Login_error_messages;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login | <?php print Kwed::h($siteinfo->company_name) ?></title>
    <link rel="apple-touch-icon" href="assets-old/images/favicon/apple-touch-icon-152x152.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets-old/images/favicon/favicon-32x32.png">
    <link rel="stylesheet" type="text/css" href="assets-old/css/themes/vertical-modern-menu-template/materialize.css">
    <link rel="stylesheet" type="text/css" href="assets-old/css/themes/vertical-modern-menu-template/style.css">
    <link rel="stylesheet" type="text/css" href="assets-old/css/pages/login.css">
    <link rel="stylesheet" type="text/css" href="assets-old/css/custom/custom.css">
    <!-- Toastr CSS for better notifications -->
   
    <script src="<?php echo Kwed::url_for('fingerprint/assets/js/jquery-3.5.0.min.js?t=') . time() ?>"></script>
    <script src="<?php echo Kwed::url_for('fingerprint/assets/js/bootstrap.bundle.js?t=') . time() ?>"></script>
    <script src="<?php echo Kwed::url_for('fingerprint/assets/js/es6-shim.js?t=') . time() ?>"></script>
    <script src="<?php echo Kwed::url_for('fingerprint/assets/js/websdk.client.bundle.min.js?t=') . time() ?>"></script>
    <script src="<?php echo Kwed::url_for('fingerprint/assets/js/fingerprint.sdk.min.js?t=') . time() ?>"></script>
    <script src="<?php echo Kwed::url_for('fingerprint/assets/js/custom.js?t=') . time() ?>"></script>
    <!-- Toastr JS for better notifications -->
    <link rel="stylesheet" href="<?php echo Kwed::url_for('assets/toastr/toastr.min.css') ?>">
    <script src="<?php echo Kwed::url_for('assets/toastr/toastr.min.js') ?>"></script>
    <style>
        .login-bg {
            background-image: url("<?php echo Kwed::url_for('/assets-old/images/gallery/flat-bg.jpg') ?>");
            background-repeat: no-repeat;
            -webkit-background-size: cover;
            background-size: cover;
        }
        input[type=text]:not(.browser-default), input[type=password]:not(.browser-default) {
            width: 100% !important;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e0e7ff 0%, #f8fafc 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(60, 72, 88, 0.18);
            padding: 2.5rem 2rem 2rem 2rem;
            position: relative;
            z-index: 2;
        }

        .login-logo {
            display: block;
            margin: 0 auto 1.5rem auto;
            width: 90px;
            /* height: 90px;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(60, 72, 88, 0.10);
            background: #f3f4f6;
            object-fit: contain; */
        }

        .login-title {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            text-align: center;
            color: #64748b;
            font-size: 1rem;
            margin-bottom: 2rem;
        }

        .input-field {
            margin-bottom: 1.2rem;
        }

        .input-field input {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding: 0.8rem 1rem;
            font-size: 1rem;
            background: #f9fafb;
            transition: border 0.2s;
        }

        .input-field input:focus {
            background: #fff;
        }

        .login-btn {
            width: 100%;
            padding: 0.9rem;
            border-radius: 8px;
            background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%);
            color: #fff;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
            margin-top: 0.5rem;
            margin-bottom: 1.2rem;
            transition: background 0.2s;
        }

        .login-btn:hover {
            background: linear-gradient(90deg, #4f46e5 0%, #2563eb 100%);
        }

        .divider {
            margin: 2rem 0 1.5rem 0;
            border-top: 1px solid #e5e7eb;
        }

        .fingerprint-section {
            text-align: center;
            margin-top: 1.5rem;
        }

        .fingerprint-btn-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0 auto;
        }

        .fingerprint-btn {
            background: linear-gradient(135deg, #6366f1 0%, #60a5fa 100%);
            border: none;
            border-radius: 50%;
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 2rem;
            box-shadow: 0 2px 8px rgba(60, 72, 88, 0.10);
            margin-bottom: 0.5rem;
            transition: background 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }

        .fingerprint-btn:hover {
            box-shadow: 0 4px 12px rgba(60, 72, 88, 0.20);
        }

        .fingerprint-btn.pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.3);
            }

            70% {
                box-shadow: 0 0 0 12px rgba(99, 102, 241, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(99, 102, 241, 0);
            }
        }

        .fingerprint-label {
            font-size: 1rem;
            color: #6366f1;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .progress {
            margin: 1rem auto 0.5rem auto;
            width: 60%;
            display: none;
        }

        .fingerprint-status {
            /* min-height: 32px;
            margin-bottom: 0.5rem; */
        }

        .icon {
            display: inline-block;
            width: 48px;
            height: 48px;
            background-size: cover;
            margin: 0 0.5rem;
        }

        .icon-indexfinger-not-enrolled {
            background-image: url("<?php echo Kwed::url_for('/fingerprint/assets/svg/indexfinger_not_enrolled.svg') ?>");
        }

        .icon-indexfinger-enrolled {
            background-image: url("<?php echo Kwed::url_for('/fingerprint/assets/svg/indexfinger_enrolled.svg') ?>");
        }

        .capture-indexfinger {
            animation-duration: 500ms;
            animation-name: blink-index-finger;
            animation-iteration-count: infinite;
        }

        @keyframes blink-index-finger {
            from {
                background-image: url("<?php echo Kwed::url_for('/fingerprint/assets/svg/indexfinger_not_enrolled.svg') ?>");
            }

            to {
                background-image: url("<?php echo Kwed::url_for('/fingerprint/assets/svg/indexfinger-anim.svg') ?>");
            }
        }

        .login-links {
            display: flex;
            justify-content: space-between;
            margin-top: 1.2rem;
        }

        .login-links a {
            color: #6366f1;
            text-decoration: none;
            font-size: 0.98rem;
            transition: color 0.2s;
        }

        .login-links a:hover {
            color: #2563eb;
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .login-container {
                padding: 1.2rem 0.5rem;
            }
        }

        .fingerprint-btn-container button {
            margin-bottom: 0.5rem;
        }
    </style>
</head>

<body class="login-bg">
    <div class="login-container">
        <div class="row">
            <div class="input-field col s12 center">
                <img src="<?php print Kwed::url_for('/images/login-logo.png') ?>" alt="Logo" class="circle responsive-img valign profile-image-login">
            </div>
        </div>
        <div class="login-title">Sign in</div>
        <div class="login-subtitle">Welcome back! Please login to your account.</div>
        <div style="color: red;"><?php echo Kwed::display_errors($errors); ?></div>
        <form class="login-form" method="POST" action="">
            <div class="input-field">
                <input required autofocus placeholder="Username" id="username" name="username" type="text"
                    value="<?php print Kwed::h($username) ?>">
            </div>
            <div class="input-field">
                <input required placeholder="Password" id="password" name="password" type="password" value="">
            </div>
            <div class="row">
                <div class="input-field col s12">
                    <button type="submit" class="btn waves-effect waves-light border-round gradient-45deg-purple-deep-orange col s12">Login</button>
                </div>
            </div>
            <div class="login-links">
                <a href="#" class="waves-effect">Register Now!</a>
                <a href="#" class="waves-effect">Forgot password?</a>
            </div>
        </form>
        <div class="divider"></div>
        <div class="fingerprint-section">
            <div class="fingerprint-label">Or login with fingerprint</div>
            <form action="#" onsubmit="return false">
                <div id="verifyIdentityStatusField" class="fingerprint-status text-center"></div>
                <!-- Completely hidden reader selection - handled automatically -->
                <select name="readerSelect" id="verifyReaderSelect" style="display: none; position: absolute; left: -9999px;">
                    <option selected>Select Fingerprint Reader</option>
                </select>
                <div id="indexFingers" class="d-flex justify-content-center mb-2">
                    <div id="indexfinger1" style="display: none;">
                        <span class="icon icon-indexfinger-not-enrolled " title="not_enrolled"></span>
                    </div>
                </div>
                <div class="fingerprint-btn-container">
                    <button type="button" id="fingerprintBtn" class="fingerprint-btn pulse">
                        <i class="material-icons">fingerprint</i>
                    </button>
                    <button type="button" id="reverifyBtn" class="fingerprint-btn"
                        style="display: none; background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);">
                        <i class="material-icons">refresh</i>
                    </button>
                </div>
                <div class="progress" id="progress">
                    <div class="indeterminate"></div>
                </div>
            </form>
        </div>
    </div>
    <script>
        // Configure Toastr for better notifications
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "3000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };

        document.addEventListener('DOMContentLoaded', function () {
            beginIdentification();

            const fingerprintBtn = document.getElementById('fingerprintBtn');
            const reverifyBtn = document.getElementById('reverifyBtn');
            const progress = document.getElementById('progress');
            const verifyStatusField = document.getElementById('verifyIdentityStatusField');
            let isCapturing = false;

            // Check reader availability on page load
            setTimeout(() => {
                if (!readyForIdentify()) {
                    showMessage("Fingerprint reader not detected. Please connect a reader to use fingerprint login.", "error");
                    toastr.warning("Fingerprint reader not detected. Please connect a reader to use fingerprint login.", "Reader Status");
                } else {
                    showMessage("Fingerprint reader ready. Click the button to scan.", "success");
                    toastr.success("Fingerprint reader ready. Click the button to scan.", "Reader Ready");
                }
            }, 2000);

            // Override readyForIdentify for login page
            window.readyForIdentify = function () {
                const readerSelect = document.getElementById('verifyReaderSelect');
                return readerSelect && readerSelect.value !== 'Select Fingerprint Reader';
            };

            // Override the displayReader function to auto-select first reader silently
            window.displayReader = function () {
                let readersPromise = myReader.reader.getInfo();
                let selectField = document.getElementById('verifyReaderSelect');
                selectField.innerHTML = `<option>Select Fingerprint Reader</option>`;
                
                readersPromise.then(function (availableReaders) {
                    if (availableReaders.length > 0) {
                        showMessage("");
                        // Add all readers as options silently
                        for (let i = 0; i < availableReaders.length; i++) {
                            let reader = availableReaders[i];
                            selectField.innerHTML += `<option value="${reader}">${reader}</option>`;
                        }
                        // Automatically select the first reader without any visible change
                        selectField.selectedIndex = 1;
                        selectField.dispatchEvent(new Event('change'));
                    } else {
                        showMessage("No fingerprint reader detected. Please connect a reader.");
                        toastr.error("No fingerprint reader detected. Please connect a reader.", "Reader Not Found");
                    }
                }).catch(function(error) {
                    showMessage("Error detecting fingerprint reader. Please check connection.");
                    toastr.error("Error detecting fingerprint reader. Please check connection.", "Connection Error");
                });
            };

            // Override storeUserID for login page (no user ID needed for verification)
            window.storeUserID = function () {
                myReader.currentHand.id = "verification"; // Use a placeholder for verification
            };

            // Override getNextNotEnrolledID for login page
            window.getNextNotEnrolledID = function () {
                let verifyFingers = document.getElementById("indexFingers");
                let verifyFingerElement = findElementNotEnrolled(verifyFingers);

                if (verifyFingerElement !== null) {
                    return verifyFingerElement.id;
                }

                return "";
            };

            // Override storeSample to trigger verification after capture
            window.storeSample = function (sample) {
                let samples = JSON.parse(sample.samples);
                let sampleData = samples[0].Data;

                let nextElementID = getNextNotEnrolledID();

                if (nextElementID.startsWith("index") || nextElementID.startsWith("verification")) {
                    myReader.currentHand.addIndexFingerSample(sampleData);
                    showSampleCaptured();

                    // Stop capture after getting the sample
                    myReader.reader.stopCapture();
                    isCapturing = false;

                    // Show captured status
                    showMessage("Fingerprint captured! Verifying...", "success");

                    // Trigger verification after a short delay
                    setTimeout(() => {
                        performVerification();
                    }, 1000);

                    return;
                }

                if (nextElementID.startsWith("middle")) {
                    myReader.currentHand.addMiddleFingerSample(sampleData);
                    showSampleCaptured();
                    showNextNotEnrolledItem();
                }
            };

            // Handle fingerprint login
            fingerprintBtn.addEventListener('click', function () {
                // Check if reader is available
                const readerSelect = document.getElementById('verifyReaderSelect');
                if (!readyForIdentify()) {
                    showMessage("No fingerprint reader detected. Please connect a reader and try again.", "error");
                    toastr.error("No fingerprint reader detected. Please connect a reader and try again.", "Reader Not Found");
                    return;
                }

                // Prevent multiple captures
                if (isCapturing) {
                    showMessage("Already capturing fingerprint...", "error");
                    toastr.warning("Already capturing fingerprint...", "Please Wait");
                    return;
                }

                // Show progress indicator
                progress.style.display = 'block';
                fingerprintBtn.classList.remove('pulse');
                fingerprintBtn.innerHTML = '<div class="preloader-wrapper small active"><div class="spinner-layer spinner-white-only"><div class="circle-clipper left"><div class="circle"></div></div><div class="gap-patch"><div class="circle"></div></div><div class="circle-clipper right"><div class="circle"></div></div></div></div>';

                // Clear any previous status
                verifyStatusField.innerHTML = '';
                showMessage("Please scan your fingerprint...", "error");

                // Start fingerprint capture for identification
                isCapturing = true;
                captureForIdentify();
            });

            function performVerification() {
                if (!myReader.currentHand || !myReader.currentHand.index_finger || myReader.currentHand.index_finger.length === 0) {
                    showMessage("No fingerprint data captured. Please try again.", "error");
                    toastr.error("No fingerprint data captured. Please try again.", "Verification Failed");
                    showReverifyButton();
                    return;
                }

                let data = myReader.currentHand.generateFullHand();
                let successMessage = "Identification Successful!";
                let failedMessage = "Identification Failed! Please try again.";
                let payload = `data=${data}`;

                let xhttp = new XMLHttpRequest();

                xhttp.onreadystatechange = function () {
                    if (this.readyState === 4 && this.status === 200) {
                        if (this.responseText !== null && this.responseText !== "") {
                            try {
                                let response = JSON.parse(this.responseText);
                                if (response.success) {
                                    showMessage(successMessage, "success");
                                    toastr.success(successMessage, "Login Successful");

                                    // Determine redirect URL based on user role
                                    let redirectUrl = '/dashboard'; // default

                                    if (response.role) {
                                        switch (response.role) {
                                            case "Waiter":
                                                redirectUrl = "<?= Kwed::url_for('/w/') ?>";
                                                break;
                                            case "Bar Man":
                                                redirectUrl = "<?= Kwed::url_for('/b/') ?>";
                                                break;
                                            case "Cocktail Bar":
                                                redirectUrl = "<?= Kwed::url_for('/cb/') ?>";
                                                break;
                                            case "Kitchen":
                                                redirectUrl = "<?= Kwed::url_for('/k/') ?>";
                                                break;
                                            default:
                                                redirectUrl = "<?= Kwed::url_for('/dashboard/') ?>";
                                                break;
                                        }
                                    }

                                    // Redirect to appropriate dashboard
                                    setTimeout(() => {
                                        window.location.href = redirectUrl;
                                    }, 1500);
                                } else {
                                    showMessage(response.message || failedMessage);
                                    toastr.error(response.message || failedMessage, "Fingerprint Verification Failed");
                                    showReverifyButton();
                                    setTimeout(() => {
                                        window.location.reload();
                                    }, 3000);
                                }
                            } catch (e) {
                                // Handle non-JSON response (legacy format)
                                if (this.responseText === "success" || this.responseText.includes("success")) {
                                    showMessage(successMessage, "success");
                                    toastr.success(successMessage, "Login Successful");
                                    setTimeout(() => {
                                        window.location.href = '/dashboard';
                                    }, 1500);
                                } else {
                                    showMessage(failedMessage);
                                    toastr.error(failedMessage, "Fingerprint Verification Failed");
                                    showReverifyButton();
                                }
                            }
                        } else {
                            showMessage(failedMessage);
                            toastr.error(failedMessage, "Fingerprint Verification Failed");
                            showReverifyButton();
                        }
                    }
                };

                // Update the endpoint to match your backend structure
                let verifyUrl = "<?= Kwed::url_for('fingerprint/core/verify.php') ?>";
                xhttp.open("POST", verifyUrl, true);
                xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhttp.send(payload);
            }

            function showReverifyButton() {
                fingerprintBtn.style.display = 'none';
                reverifyBtn.style.display = 'flex';
                progress.style.display = 'none';
                isCapturing = false;
                
                // Clear the hand data
                if (myReader.currentHand) {
                    myReader.currentHand = null;
                }
            }

            function hideReverifyButton() {
                fingerprintBtn.style.display = 'flex';
                reverifyBtn.style.display = 'none';
            }

            function resetFingerprintButton() {
                progress.style.display = 'none';
                fingerprintBtn.innerHTML = '<i class="material-icons">fingerprint</i>';
                fingerprintBtn.classList.add('pulse');
                isCapturing = false;
                
                // Clear the hand data
                if (myReader.currentHand) {
                    myReader.currentHand = null;
                }
            }

            // Handle re-verify button click
            reverifyBtn.addEventListener('click', function () {
                hideReverifyButton();
                fingerprintBtn.click(); // Trigger the same logic as fingerprint button
            });

            // Override the showMessage function to handle login-specific messages
            window.showMessage = function (message, message_type = "error") {
                if (verifyStatusField) {
                    let types = new Map();
                    types.set("success", "my-text7 my-pri-color text-bold");
                    types.set("error", "text-danger");
                    
                    verifyStatusField.innerHTML = `<p class="my-text7 my-pri-color my-3 ${types.get(message_type)} font-weight-bold">${message}</p>`;
                    
                    // Auto-clear status messages after 5 seconds (except for important messages)
                    if (message_type === "success" && !message.includes("Identification Successful")) {
                        setTimeout(() => {
                            verifyStatusField.innerHTML = '';
                        }, 5000);
                    }
                }
            };
        });
    </script>
</body>

</html>