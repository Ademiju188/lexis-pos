<?php
require_once '../private/initialize.php';
Kwed::require_login();

$id = (($_GET['id']));

if (!isset($id))
    return Kwed::redirect_to(Kwed::url_for("/users"));

$admin = (object) Admin::find_by_id($id);

if ($admin == false)
    return Kwed::redirect_to(Kwed::url_for("/users"));

?>

<?php require_once SHARED_PATH . '/general_header.php'; ?>
<style>
    .icon {
        display: inline-block;
        width: 64px;
        height: 64px;
        background-size: cover;
    }

    .icon-indexfinger-not-enrolled {
        background-image: url("<?php echo Kwed::url_for('/fingerprint/assets/svg/indexfinger_not_enrolled.svg') ?>");
    }

    .icon-indexfinger-enrolled {
        background-image: url("<?php echo Kwed::url_for('/fingerprint/assets/svg/indexfinger_enrolled.svg') ?>");
    }

    .icon-middlefinger-not-enrolled {
        background-image: url("<?php echo Kwed::url_for('/fingerprint/assets/svg/middlefinger_not_enrolled.svg') ?>");
    }

    .icon-middlefinger-enrolled {
        background-image: url("<?php echo Kwed::url_for('/fingerprint/assets/svg/middlefinger_enrolled.svg') ?>");
    }

    .capture-indexfinger {
        animation-duration: 500ms;
        animation-name: blink-index-finger;
        animation-iteration-count: infinite;
    }

    .capture-middlefinger {
        animation-duration: 500ms;
        animation-name: blink-middle-finger;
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

    @keyframes blink-middle-finger {
        from {
            background-image: url("<?php echo Kwed::url_for('/fingerprint/assets/svg/middlefinger_not_enrolled.svg') ?>");
        }

        to {
            background-image: url("<?php echo Kwed::url_for('/fingerprint/assets/svg/middlefinger-anim.svg') ?>");
        }
    }
</style>

<script src="<?php echo Kwed::url_for('fingerprint/assets/js/jquery-3.5.0.min.js?t=') . time() ?>"></script>
<script src="<?php echo Kwed::url_for('fingerprint/assets/js/bootstrap.bundle.js?t=') . time() ?>"></script>
<script src="<?php echo Kwed::url_for('fingerprint/assets/js/es6-shim.js?t=') . time() ?>"></script>
<script src="<?php echo Kwed::url_for('fingerprint/assets/js/websdk.client.bundle.min.js?t=') . time() ?>"></script>
<script src="<?php echo Kwed::url_for('fingerprint/assets/js/fingerprint.sdk.min.js?t=') . time() ?>"></script>
<script src="<?php echo Kwed::url_for('fingerprint/assets/js/custom.js?t=') . time()  ?>"></script>

<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box d-flex justify-content-between">
                        <h4 class="page-title">Enroll <?php echo $admin->full_name ?>'s Fingerprint</h4>
                        
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-20">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 ◘class="card-title">Enrollment Process</h4>
                                <a href="<?= Kwed::url_for("users") ?>" class="btn btn-sm btn-primary">Go Back</a>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <form action="#" onsubmit="return false">
                                <div id="enrollmentStatusField" class="text-center"></div>
                                <input id="userID" value="<?= $admin->id ?>" type="hidden" class="form-control" required>
                                <input id="enrollmentProcess" value="<?php echo Kwed::url_for('fingerprint/core/enroll.php'); ?>" type="hidden" class="form-control" required>
                                <div class="form-row mt-3">
                                    <div class="col mb-3 mb-md-0">
                                        <label for="enrollReaderSelect" class="my-text7 my-pri-color">Choose Fingerprint Reader</label>
                                        <select name="readerSelect" id="enrollReaderSelect" class="form-control">
                                            <option selected>Select Fingerprint Reader</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row mt-1">
                                    <div class="col">
                                        <p class="my-text7 my-pri-color mt-3">Capture Index Finger</p>
                                    </div>
                                </div>
                                <div id="indexFingers" class="d-flex ">
                                    <div id="indexfinger1" class="mb-md-0">
                                        <span class="icon icon-indexfinger-not-enrolled" title="not_enrolled"></span>
                                    </div>
                                    <div id="indexfinger2" class="mb-md-0 ml-4">
                                        <span class="icon icon-indexfinger-not-enrolled" title="not_enrolled"></span>
                                    </div>
                                    <div id="indexfinger3" class="mb-3 mb-md-0 ml-4">
                                        <span class="icon icon-indexfinger-not-enrolled" title="not_enrolled"></span>
                                    </div>
                                    <div id="indexfinger4" class="mb-3 mb-md-0 ml-4">
                                        <span class="icon icon-indexfinger-not-enrolled" title="not_enrolled"></span>
                                    </div>
                                </div>
                                <div class="form-row mt-1">
                                    <div class="col">
                                        <p class="my-text7 my-pri-color mt-5">Capture Middle Finger</p>
                                    </div>
                                </div>
                                <div id="middleFingers" class="d-flex ">
                                    <div id="middleFinger1" class="mb-md-0">
                                        <span class="icon icon-middlefinger-not-enrolled" title="not_enrolled"></span>
                                    </div>
                                    <div id="middleFinger2" class="mb-md-0 ml-4">
                                        <span class="icon icon-middlefinger-not-enrolled" title="not_enrolled"></span>
                                    </div>
                                    <div id="middleFinger3" class="mb-3 mb-md-0 ml-4">
                                        <span class="icon icon-middlefinger-not-enrolled" title="not_enrolled"></span>
                                    </div>
                                    <div id="middleFinger4" class="mb-3 mb-md-0 ml-4" value="true">
                                        <span class="icon icon-middlefinger-not-enrolled" title="not_enrolled"></span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-4 pt-4">
                                    <!-- <div class="col-4">
                                        <button class="btn btn-primary btn-block py-1" type="submit" onclick="beginCapture()">Start Capture</button>
                                    </div> -->
                                    <div>
                                        <button class="btn btn-danger me-4" id="processEnrollment" style="display: none;" type="submit" onclick="processEnrollmentServer()">Enroll</button>
                                    </div>
                                    <div>
                                        <button  class="btn btn-secondary" style="display: none;" id="clearFingerPrints"  type="button" onclick="clearCapture()">Clear</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        beginEnrollment();
    });   
</script>

<?php require_once SHARED_PATH.'/general_footer.php'; ?>