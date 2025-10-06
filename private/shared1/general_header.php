<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title><?php print Kwed::h($siteinfo->company_name) ?> - Web Application</title>
    <meta content="Admin Dashboard" name="description" />
    <meta content="KWED NG" name="author" />
    <link rel="shortcut icon" href="<?php print Kwed::url_for("/assets/images/favicon.ico") ?>">

    <link rel="stylesheet" href="<?php print Kwed::url_for("/plugins/morris/morris.css") ?>">

    <link href="<?php print Kwed::url_for("/assets/css/bootstrap.min.css") ?>" rel="stylesheet" type="text/css">
    <link href="<?php print Kwed::url_for("/assets/css/metismenu.min.css") ?>" rel="stylesheet" type="text/css">
    <link href="<?php print Kwed::url_for("/assets/css/icons.css") ?>" rel="stylesheet" type="text/css">
    <link href="<?php print Kwed::url_for("/assets/css/style.css") ?>" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="<?php print Mike::url_for("/assets/select2/css/select2.min.css") ?>">
</head>
<style type="text/css">
    table {

        text-align: center;
    }

    th,
    tr,
    td {

        white-space: nowrap;
    }

    .text-danger {

        color: #e83e8c !important;
    }

    .btn-danger,
    .btn-gradient-danger {

        background-color: #e83e8c;
        border: #e83e8c;
        color: #fff;
    }
</style>


<?php require_once SHARED_PATH . '/general_sidebar.php'; ?>