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
    if ($user != false && $user->verify_password($password)) {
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
<html class="loading" lang="en" data-textdirection="ltr">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta name="description" content="Web Application Powered By LexisPOS">
  <meta name="keywords" content="Web Application Powered By LexisPOS">
  <meta name="author" content="KWED">
  <title>User Login | <?php print Kwed::h($siteinfo->company_name) ?></title>
  <link rel="apple-touch-icon" href="assets-old/images/favicon/apple-touch-icon-152x152.png">
  <link rel="shortcut icon" type="image/x-icon" href="assets-old/images/favicon/favicon-32x32.png">
  <!--vendor css ends-->
  <!--page level css starts-->
  <link rel="stylesheet" type="text/css" href="assets-old/css/themes/vertical-modern-menu-template/materialize.css">
  <link rel="stylesheet" type="text/css" href="assets-old/css/themes/vertical-modern-menu-template/style.css">
  <link rel="stylesheet" type="text/css" href="assets-old/css/pages/login.css">
  <!--page level css ends-->
  <!--custom style starts-->
  <link rel="stylesheet" type="text/css" href="assets-old/css/custom/custom.css">
  <!--custom css ends-->
</head>

<body
  class="vertical-layout vertical-menu-collapsible page-header-dark vertical-modern-menu 1-column login-bg blank-page"
  data-open="click" data-menu="vertical-modern-menu" data-col="1-column">

  <div class="row">
    <div class="col s6 offset-s3">

      <div class="card-alert card gradient-45deg-green-teal hide" id="log">
        <div class="card-content white-text">
          <p></p>
        </div>
        <button type="button" class="close white-text" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>

    </div>
  </div>


  <div class="row">

    <div class="col s12">
      <div class="container">

        <div id="login-page" class="row">
          <div class="col s12 m6 l4 z-depth-4 card-panel border-radius-6 login-card bg-opacity-8">

            <form class="login-form" action="<?php print Kwed::h(get_current_path()) ?>" method="POST">
              <div class="row">
                <div class="input-field col s12 center">
                  <img src="<?php print Kwed::url_for("/images/login-logo.png") ?>" alt=""
                    class="circle responsive-img valign profile-image-login">
                </div>
                <div class="input-field col s12">
                  <h5 class="ml-4">Sign in</h5>
                </div>
              </div>
              <?php echo Kwed::display_errors($errors); ?>
              <div class="row margin">
                <div class="input-field col s12">
                  <i class="material-icons prefix pt-2"></i>
                  <input required autofocus placeholder="Username" id="username" name="username" type="text"
                    value="<?php print Kwed::h($username) ?>">
                </div>
              </div>
              <div class="row margin">
                <div class="input-field col s12">
                  <i class="material-icons prefix pt-2"></i>
                  <input required placeholder="Password" id="password" name="password" type="password" value="">
                </div>
              </div>
              <div class="row">
                <div class="col s12 m12 l12 ml-2 mt-1">
                  <p>
                    <label>
                      <input type="checkbox" name="remember">
                      <span>Remember Me</span>
                    </label>
                  </p>
                </div>
              </div>
              <div class="row">
                <div class="input-field col s12">
                  <button type="submit"
                    class="btn waves-effect waves-light border-round gradient-45deg-purple-deep-orange col s12">
                    Login
                  </button>
                </div>
              </div>
              <div class="row">
                <div class="input-field col s6 m6 l6">
                  <p class="margin medium-small"><a href="#">Register Now!</a></p>
                </div>
                <div class="input-field col s6 m6 l6">
                  <p class="margin right-align medium-small">
                    <a href="#">
                      Forgot password ?
                    </a>
                  </p>
                </div>
              </div>
              <div class="progress" id="progress">
                <div class="indeterminate"></div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>

</html>