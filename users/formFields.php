<div class="form-row">
    <div class="col-md-6 mb-4">
        <label for="validationCustom01">Fullname </label>
        <input value="<?php print Kwed::h($admin->full_name) ?>" name="admin[full_name]" type="text" class="form-control" id="validationCustom01"  required>
        <div class="invalid-feedback">
            Please enter a full name!
        </div>
    </div>
<?php if ($logged_user->rank  == "Admin" || $logged_user->rank  == "Superadmin"): ?>    
    <div class="col-md-6 mb-4">
        <label for="validationCustomUsername">Username</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text" id="inputGroupPrepend">@</span>
            </div>
            <input value="<?php print Kwed::h($admin->username) ?>" name="admin[username]" type="text" class="form-control" id="validationCustomUsername" placeholder="Username" aria-describedby="inputGroupPrepend" required>
            <div class="invalid-feedback">
                Please choose a username.
            </div>
        </div>
    </div>
<?php endif ?>    
</div>
<div class="form-row">
    <div class="col-md-6 mb-4">
        <label for="validationCustom03">Password</label>
        <input name="admin[password]" type="password" class="form-control" id="validationCustom03" >
        <div class="invalid-feedback">
            Please enter a password.
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <label for="validationCustom04">Confirm Pasword</label>
        <input name="admin[confirm_password]" type="password" class="form-control" id="validationCustom04">
        <div class="invalid-feedback">
            Please confirm your password.
        </div>
    </div>
</div>

<?php if ($logged_user->rank  == "Admin" || $logged_user->rank  == "Superadmin"): ?>
<div class="form-row">
    <div class="col-md-6">
        <div id="select" class="form-group mb-4">
            <label>Rank</label>
            <select name="admin[rank]" class="custom-select" required>
              <option value="">Choose</option>
              
    <?php foreach (Admin::RANK as $key): ?>
    
    <option value="<?php print $key ?>"

        <?php if ($key == $admin->rank): ?>
            
            selected

        <?php endif ?>

    ><?php print $key ?></option>

    <?php endforeach ?>                                                  

            </select>
            <div class="valid-feedback">Rank Selected</div>
            <div class="invalid-feedback">
                Please Select the field
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div id="select" class="form-group mb-4">
            <label>Status</label>
            <select name="admin[status]" class="custom-select" required>
              <option value="1"

              <?php if ($admin->status == 1 ): ?>
                  
                  selected

              <?php endif ?>


              >Enable</option>
              <option value="0"

              <?php if ($admin->status == 0 ): ?>
                  
                  selected
                  
              <?php endif ?>                                                  

              >Disable</option>
            </select>
            <div class="valid-feedback">Status Selected</div>
            <div class="invalid-feedback">
                Please Select the field
            </div>
        </div>
    </div> 
<?php endif; ?>    
    
  <div class="form-group">
    <label for="exampleFormControlFile1">Profile Picture (Leave empty if not available.)</label>
    <input name="file" type="file" class="form-control-file" id="exampleFormControlFile1">
  </div>

<!--     <label  for="upload_passport" class="btn btn-success">Upload Passport</label>

    <input id="upload_passport" type="file" name="files" class="d-none"> -->


</div> 