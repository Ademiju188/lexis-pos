<?php require_once '../private/initialize.php';

Mike::require_login();
Mike::is_waiter();

?>

<?php
$args = $_GET;
$j = 1;

foreach (TempTransaction::order_sent(['sent' => '0', 'track_no' => $args['track_no']]) as $key):
  $product = Shop::find_by_idnumb($key->product_id);
  $find_store = Store::find_by_idnumb($product->id_number);
  ?>

  <tr>
    <td scope="row"><?php print $j++ ?></td>
    <td><?php print Mike::f($find_store->name) ?></td>
    <td><?php print NAIRA . Mike::f(number_format($find_store->selling_price, 2)) ?></td>
    <td>
      <div class="form-group">
        <div class="d-flex align-items-center">
          <a href="javascript:void(0)" class="decrement-btn btn btn-danger border px-2 py-1 rounded"
            data-product-id="<?php echo $find_store->id_number ?>" data-stock="<?= $find_store->stock_in; ?>"
            data-price="<?php echo $find_store->selling_price ?>">
            -
          </a>
          <input type="text" name="quantities[<?php echo $find_store->id_number ?>]"
            data-product-id="<?php echo $find_store->id_number ?>" value="<?php echo $key->qty_sold ?>" min="1"
            class="input-quantity text-center border rounded-md text-gray-800 change_qty"
            style="width: 50px; padding: 7px;" data-price="<?php echo $find_store->selling_price ?>"
            id="<?php echo $key->id ?>" readonly />
          <a href="javascript:void(0)" class="increment-btn btn btn-success border px-2 py-1 rounded"
            data-product-id="<?php echo $find_store->id_number ?>" data-stock="<?= $find_store->stock_in; ?>"
            data-price="<?php echo $find_store->selling_price ?>">+</a>
        </div>
      </div>
    </td>
    <td>
      <span class="item-total">
        <?php
        $total = (float) $find_store->selling_price * (float) $key->qty_sold;
        print NAIRA . number_format($total, 2);
        ?>
      </span>
    </td>
    <td>
      <a id="<?php print Mike::h($key->id) ?>" href="javascript:void(0)"
        class="text-danger mdi mdi-delete delete_btn"></a>
    </td>
  </tr>

<?php endforeach ?>

<script type="text/javascript">
  $(document).ready(function () {
    const NAIRA = "<?php echo NAIRA ?>";
    const track_no = "<?php echo $args['track_no'] ?? '' ?>";

    function formatNumber(number) {
      return new Intl.NumberFormat('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      }).format(number);
    }

    function calculateTotal() {
      let total = 0;
      $('.item-total').each(function () {
        const amount = parseFloat($(this).text().replace(NAIRA, '').replace(/,/g, ''));
        total += amount;
      });
      if ($('.total-amount').length) {
        $('.total-amount').text('NGN ' + formatNumber(total.toFixed(2)));
      }
    }

    function updateItemTotal(input) {
      const $input = $(input);
      const price = parseFloat($input.data('price'));
      const quantity = parseInt($input.val()) || 0;
      const total = price * quantity;
      $input.closest('tr').find('.item-total').text(NAIRA + ' ' + formatNumber(total.toFixed(2)));
    }

    function updateQuantityOnServer(id, val) {
      $.post("<?php print Mike::url_for("/w/update.php") ?>",
        {
          id: id,
          track_no: track_no,
          val: val
        },
        function (response) {
          if (response.error) {
            alert(response.error);
            location.reload(); // Refresh on error
          } else {
            calculateTotal();
            // Call sent and sum functions
            sent(response.track_no);
            sum(response.track_no);
          }
        },
        'json' // Expect JSON response
      ).fail(function (response) {
        alert('Server communication error');
        // location.reload();
      });
    }

    // Update your sent and sum functions to handle the track_no parameter:
    function sent(track_no) {
      $.get({
        url: "<?php print Mike::url_for("/w/sent.php") ?>",
        data: { track_no: track_no },
        success: function (data) {
          $(".sent").html(data);
        }
      });
    }

    function sum(track_no) {
      $.get({
        url: "<?php print Mike::url_for("/w/sum.php") ?>",
        data: { track_no: track_no },
        success: function (data) {
          $("#sum").html(data);
        }
      });
    }

    // Event listener for increment buttons
    $('.increment-btn').on('click', function () {
      const $button = $(this);
      const productId = $button.data('product-id');
      const $input = $('.input-quantity[data-product-id="' + productId + '"]');
      const currentStock = parseInt($button.data('stock'));
      const currentValue = parseInt($input.val()) || 0;

      // Prevent going over available stock
      if (currentValue >= currentStock) {
        alert('Cannot exceed available stock of ' + currentStock);
        return;
      }

      const newValue = currentValue + 1;
      $input.val(newValue);
      updateItemTotal($input);
      calculateTotal();
      updateQuantityOnServer(productId, newValue);
    });

    // Event listener for decrement buttons
    $('.decrement-btn').on('click', function () {
      const $button = $(this);
      const productId = $button.data('product-id');
      const $input = $('.input-quantity[data-product-id="' + productId + '"]');
      const currentValue = parseInt($input.val()) || 0;

      // Prevent going below 1
      if (currentValue <= 1) {
        // alert('Quantity cannot be less than 1');
        return;
      }

      const newValue = currentValue - 1;
      $input.val(newValue);
      updateItemTotal($input);
      calculateTotal();
      updateQuantityOnServer(productId, newValue);
    });
    // Delete button handler
    $(".delete_btn").on('click', function () {
      const id = $(this).attr('id');
      $.post("<?php print Mike::url_for("/w/delete.php") ?>",
        { id: id },
        function (data) {
          $(".fbbk").html(data);
        }
      );
    });

    calculateTotal();
  });
</script>