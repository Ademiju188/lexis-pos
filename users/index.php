<?php require_once '../private/initialize.php'; ?>

<?php Kwed::require_login(); ?>

<?php Role::allow('all_expenses'); ?>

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
                        <h4 class="page-title">All Users
                        </h4>
                    </div>
                </div>
            </div>
            <!-- end row -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-20">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="datatable-buttons"
                                    class="table table-striped table-bordered dt-responsive nowrap"
                                     style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                   >
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Username</th>
                                            <th>Position</th>
                                            <th>Status</th>
                                            <th class="invisible"></th>
                                            <th class="invisible"></th>
                                            <th class="invisible"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1;
                                        foreach (Admin::find_all(['order_by' => 'rank ASC']) as $key): ?>
                                            <tr>
                                                <td>
                                                    <?php print $i++; ?>
                                                </td>
                                                <td width="20%">
                                                    <div class="d-flex align-items-center">
                                                        <img class="img-fluid mr-3" width="50" src="<?php print Kwed::url_for("/images/profile/" . $key->file) ?>" alt="">
                                                        <p style="te"><?php print Kwed::h($key->full_name) ?></p>
                                                    </div>
                                                </td>
                                                <td>
                                                    <?php print Kwed::h($key->username) ?>
                                                </td>
                                                <td>
                                                    <?php print Kwed::h($key->rank) ?>
                                                    <?php
                                                    if ($key->rank == "Waiter") {
                                                        print "<br>";
                                                        $sql = "SELECT * FROM customers_table WHERE assigned_to = '" . $key->username . "' ";
                                                        $result1 = mysqli_query($db, $sql);
                                                        while ($result = mysqli_fetch_assoc($result1)) {
                                                            print "&nbsp;" . $result['table_no'] . ",";
                                                        }
                                                        print "<br>";
                                                        print "<a href='" . Kwed::url_for('/users/assign?id=' . Kwed::h($key->id)) . "'>Assign Table</a>";
                                                        print "&nbsp;&nbsp;&nbsp;&nbsp;";
                                                        print "<a class='clear_table' href='" . Kwed::url_for('/users/clear.php?id=' . Kwed::h($key->id)) . "'>Clear Table</a>";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php print $key->status == 1 ? "Activated User" : "Deactivated User"; ?>
                                                <td>
                                                    <a href="<?php print Kwed::url_for("/users/edit?id=" . Kwed::h($key->id)) ?>"
                                                        class="btn btn-success btn-sm">Edit</a>
                                                </td>
                                                <td>
                                                    <a href="<?php print Kwed::url_for("/users/fingerprint-enroll?id=" . Kwed::h($key->id)) ?>"
                                                        class="btn btn-secondary btn-sm">Enroll</a>
                                                </td>
                                                <td>
                                                    <a href="<?php print Kwed::url_for("/users/delete?id=" . Kwed::h($key->id)) ?>"
                                                        class="btn btn-danger delete_btn btn-sm">Delete</a>
                                                </td>
                                            </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once SHARED_PATH . '/general_footer.php'; ?>
    <?php require_once SHARED_PATH . '/table_footer.php'; ?>

    <script type="text/javascript">
        $(".clear_table").click(function () {
            if (confirm("Are you sure you want to clear this user table?")) {
            }
            else {
                return false;
            }
        });

        $(".activate").click(function () {
            if (confirm("Are you sure you want to take this action?")) {
            }
            else {
                return false;
            }
        });          
    </script>