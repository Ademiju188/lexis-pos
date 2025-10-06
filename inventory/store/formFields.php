<div class="form-row">

    <!-- <input value="<?php print Kwed::h($new_id_number) ?>" name="store[id_number]" type="hidden"  class="form-control" id="validationCustom01"> -->

    <div class="col-md-4 mb-4">
        <label for="validationCustom01">Product Name</label>
        <input value="<?php print Kwed::h($store->name) ?>" name="store[name]" type="text" class="form-control"
            id="validationCustom01" required>
        <div class="invalid-feedback">
            Please enter a product name!
        </div>
    </div>

    <?php if (!isset($id)): ?>
        <div class="col-md-4 mb-4">
            <label for="validationCustom01">Stock In</label>
            <input value="<?php print Kwed::h($store->stock_in) ?>" name="store[stock_in]" type="number"  step="0.01"
                class="form-control" id="validationCustom01" required>
            <div class="invalid-feedback">
                Please enter a valid stock in!
            </div>
        </div>
    <?php endif ?>

    <div class="col-md-4 mb-4">
        <label for="validationCustom01">Re Order</label>
        <input value="<?php print Kwed::h($store->re_order) ?>" name="store[re_order]" type="number"  step="0.01"
            class="form-control" id="validationCustom01" required>
        <div class="invalid-feedback">
            Please enter a valid re order level!
        </div>
    </div>



    <?php // if (!isset($id)): ?>

    <div class="col-md-4 mb-4">
        <label for="validationCustom01">Cost Price</label>
        <input value="<?php print Kwed::h($store->cost_price) ?>" name="store[cost_price]" type="number" 
            class="form-control" id="validationCustom01" required>
        <div class="invalid-feedback">
            Please enter a valid cost price!
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <label for="validationCustom01">Selling Price</label>
        <input value="<?php print Kwed::h($store->selling_price) ?>" name="store[selling_price]" type="number"
            class="form-control" id="validationCustom01" required>
        <div class="invalid-feedback">
            Please enter a valid selling price!
        </div>
    </div>
    
    <?php if ($siteinfo->barcode): ?>
        <div class="col-md-4 mb-4">
        <label for="validationCustom01">Barcode number (Leave blank if not available)</label>
        <input value="<?php print Mike::h($store->id_number) ?>" name="store[id_number]" type="number"
            class="form-control" id="validationCustom01">
        <div class="invalid-feedback">
            Please enter a unique product code!
        </div>
        </div>
    <?php endif; ?>
        <!-- <div class="col-md-4 mb-4">
                                            <label for="validationCustom01">Expire Date</label>
                                            <input value="<?php print Kwed::h($store->expires_at) ?>" name="store[expires_at]" type="date" class="form-control" id="validationCustom01" >
                                            <div class="invalid-feedback">
                                                Please enter a valid expire date!
                                            </div>
                                        </div>   -->
    </div>


    <?php // endif ?>


    <div class="form-group">
        <label for="exampleFormControlFile1">Product Image (Leave blank if not available)</label>
        <input name="file" type="file" class="form-control-file" id="exampleFormControlFile1">
    </div>