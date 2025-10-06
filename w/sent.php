<?php require_once '../private/initialize.php';

Mike::require_login();
Mike::is_waiter();


?>


<?php
$args = $_GET;
$j = 1;
$grandTotal = 0;

foreach (TempTransaction::order_sent(['sent' => '0', 'track_no' => $args['track_no']]) as $key):
    $product = Shop::find_by_idnumb($key->product_id);
    $find_store = Store::find_by_idnumb($product->id_number);

    $sellingPrice = $siteinfo->waiter_price ? $key->total_amount : $find_store->selling_price;

    $total = (float) $sellingPrice * (float) $key->qty_sold;
    $grandTotal += $total;
    ?>

    <tr>
        <td scope="row"><?php print $j++ ?></td>
        <td><?php print Mike::f($find_store->name) ?></td>
        <td><?php print NAIRA . Mike::f(number_format($sellingPrice, 2)) ?></td>
        <td>
            <div class="form-group">
                <div class="d-flex align-items-center">
                    <a href="javascript:void(0)" class="decrement-btn btn btn-danger border px-2 py-1 rounded"
                        data-product-id="<?php echo $find_store->id_number ?>" data-stock="<?= $find_store->stock_in; ?>"
                        data-price="<?php echo $sellingPrice ?>">
                        -
                    </a>
                    <input type="text" name="quantities[<?php echo $find_store->id_number ?>]"
                        data-product-id="<?php echo $find_store->id_number ?>" value="<?php echo $key->qty_sold ?>" min="1"
                        class="input-quantity text-center border rounded-md text-gray-800 change_qty"
                        style="width: 50px; padding: 7px;" data-price="<?php echo $sellingPrice ?>"
                        data-qty="<?php echo $key->qty_sold ?>"
                        id="<?php echo $key->id ?>" readonly />
                    <a href="javascript:void(0)" class="increment-btn btn btn-success border px-2 py-1 rounded"
                        data-product-id="<?php echo $find_store->id_number ?>" data-stock="<?= $find_store->stock_in; ?>"
                        data-price="<?php echo $sellingPrice ?>">+</a>
                </div>
            </div>
        </td>
        <td>
            <span class="item-total">
                <?php
                $total = (float) $sellingPrice * (float) $key->qty_sold;
                print NAIRA . number_format($total, 2);
                ?>
            </span>
        </td>
        <td>
            <?php if ($siteinfo->waiter_price) : ?>
            <a href="javascript:void(0)" class="text-primary h6" data-toggle="modal"
                data-target="#updatePriceModal">
                <i class="fa fa-edit"></i>
            </a>
            <?php endif; ?>
            <a id="<?php print Mike::h($key->id) ?>" href="javascript:void(0)" class="text-danger delete_btn h6">
                <i class="mdi mdi-delete "></i>
            </a>
        </td>
    </tr>
<?php endforeach ?>

<script type="text/javascript">
    $(document).ready(function () {
        const NAIRA = "<?php echo NAIRA ?>";
        const track_no = "<?php echo $args['track_no'] ?? '' ?>";
        const STORAGE_KEY = 'pending_changes_' + track_no;
        
        // Load pending changes from localStorage
        let pendingChanges = JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};

        // Format number function
        function formatNumber(number) {
            return new Intl.NumberFormat('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }).format(number);
        }

        // Calculate total function
        function calculateTotal() {
            let total = 0;
            $('.item-total').each(function () {
                const amount = parseFloat($(this).text().replace(NAIRA, '').replace(/,/g, ''));
                total += amount;
            });
            if ($('.total-amount').length) {
                $('.total-amount').text(formatNumber(total.toFixed(2)));
            }
        }

        // Update item total display
        function updateItemTotal(input) {
            const $input = $(input);
            const price = parseFloat($input.data('price'));
            const quantity = parseInt($input.val()) || 0;
            const total = price * quantity;
            $input.closest('tr').find('.item-total').text(NAIRA + ' ' + formatNumber(total.toFixed(2)));
        }

        // Save changes to localStorage
        function saveChanges() {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(pendingChanges));
        }

        // Initialize quantities from localStorage or DOM
        $('.input-quantity').each(function () {
            const $input = $(this);
            const id = $input.attr('id');
            
            if (pendingChanges[id] !== undefined) {
                $input.val(pendingChanges[id]);
                updateItemTotal($input);
            } else {
                pendingChanges[id] = $input.val();
            }
        });
        calculateTotal();
        saveChanges();

        // Submit all changes to server
        function submitChanges() {
            const currentChanges = [];
            $('.input-quantity').each(function () {
                currentChanges.push({
                    id: $(this).attr('id'),
                    price: $(this).data('price'),
                    qty: $(this).val()
                });
            });


            $(".fbbk").html('<div class="alert alert-info">Saving changes...</div>');

            $.post("<?php print Mike::url_for("/w/batch_update.php") ?>",
                {
                    track_no: track_no,
                    changes: currentChanges
                },
                function (response) {
                    if (response.redirect) {
                        // Clear localStorage on successful submission
                        localStorage.removeItem(STORAGE_KEY);
                        
                        switch (response.docket) {
                            case 1:
                                window.location = "<?php print Mike::url_for('/w/print_docket.php?tracking_no=') ?>" + response.tracking_no;
                                break;
                            case 2:
                                window.location = "<?php print Mike::url_for('/w/print_docket2.php?tracking_no=') ?>" + response.tracking_no;
                                break;
                            case 3:
                                window.location = "<?php print Mike::url_for('/w/print_docket3.php?tracking_no=') ?>" + response.tracking_no;
                                break;
                            default:
                                window.location = "<?php print Mike::url_for('/w') ?>";
                        }
                    }
                    if (response.error) {
                        $(".fbbk").html('<div class="alert alert-danger">' + response.error + '</div>');
                    } else {
                        $(".fbbk").html('<div class="alert alert-success">Changes saved successfully</div>');
                        pendingChanges = { ...currentChanges };
                        calculateTotal();
                    }
                },
                'json'
            ).fail(function (error) {
                console.error(error)
                $(".fbbk").html('<div class="alert alert-danger">Server communication error</div>');
            });
        }

        // Increment button handler
        $('.increment-btn').on('click', function () {
            const $button = $(this);
            const productId = $button.data('product-id');
            const $input = $('.input-quantity[data-product-id="' + productId + '"]');
            const currentStock = parseInt($button.data('stock'));
            const currentValue = parseInt($input.val()) || 0;

            if (currentValue >= currentStock) {
                alert('Cannot exceed available stock of ' + currentStock);
                return;
            }

            const newValue = currentValue + 1;
            $input.val(newValue);
            updateItemTotal($input);
            calculateTotal();

            // Update pending changes
            pendingChanges[$input.attr('id')] = newValue;
            saveChanges();
        });

        // Decrement button handler
        $('.decrement-btn').on('click', function () {
            const $button = $(this);
            const productId = $button.data('product-id');
            const $input = $('.input-quantity[data-product-id="' + productId + '"]');
            const currentValue = parseInt($input.val()) || 0;

            if (currentValue <= 1) {
                return;
            }

            const newValue = currentValue - 1;
            $input.val(newValue);
            updateItemTotal($input);
            calculateTotal();

            // Update pending changes
            pendingChanges[$input.attr('id')] = newValue;
            saveChanges();
        });

        // Submit button handler
        $('#submit-quantities').on('click', submitChanges);

        // Delete button handler
        $(".delete_btn").on('click', function () {
            const id = $(this).attr('id');
            $.post("<?php print Mike::url_for("/w/delete.php") ?>",
                { id: id },
                function (data) {
                    $(".fbbk").html(data);
                    // Remove from pending changes
                    delete pendingChanges[id];
                    saveChanges();
                }
            );
        });
    });
</script>