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
            data-product-id="{{ $find_store->id }}" data-price="{{ $find_store->selling_price }}">-</a>
          <input type="text" type="text" name="quantities[{{ $find_store->id }}]" value="1" min="1"
            class="quantity-input text-center border rounded-md text-gray-800" style="width: 50px; padding: 7px;" data-product-id="{{ $find_store->id }}"
            data-price="{{ $find_store->selling_price }}" readonly>
          <a href="javascript:void(0)" class="increment-btn btn btn-success border px-2 py-1 rounded"
            data-product-id="{{ $find_store->id }}" data-price="{{ $find_store->selling_price }}">+</a>
        </div>
      </div>
    </td>
    <td>
      <span><?php

      $total = (float) $find_store->selling_price * (float) $key->qty_sold;

      print NAIRA . number_format($total, 2)


        ?></span>
    </td>
    <td>
      <a id="<?php print Mike::h($key->id) ?>" href="javascript:void(0)"
        class="text-danger mdi mdi-delete delete_btn"></a>
    </td>
  </tr>

<?php endforeach ?>
<script type="text/javascript">
  document.addEventListener('DOMContentLoaded', () => {
    const quantityInputs = document.querySelectorAll('.quantity-input');
    const incrementButtons = document.querySelectorAll('.increment-btn');
    const decrementButtons = document.querySelectorAll('.decrement-btn');
    const totalElement = document.querySelector('div.flex.justify-between.text-lg.font-semibold.text-gray-800 p:last-child');

    // Function to calculate the total
    const calculateTotal = () => {
      let total = 0;
      quantityInputs.forEach(input => {
        const price = parseFloat(input.dataset.price);
        const quantity = parseInt(input.value, 10) || 0;
        total += price * quantity;
      });
      totalElement.textContent = `NGN ${formatNumber(total.toFixed(2))}`;
    };

    // Event listener for increment buttons
    incrementButtons.forEach(button => {
      button.addEventListener('click', () => {
        const productId = button.dataset.productId;
        const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
        input.value = parseInt(input.value, 10) + 1;
        calculateTotal();
      });
    });

    // Event listener for decrement buttons
    decrementButtons.forEach(button => {
      button.addEventListener('click', () => {
        const productId = button.dataset.productId;
        const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
        if (parseInt(input.value, 10) > 1) {
          input.value = parseInt(input.value, 10) - 1;
          calculateTotal();
        }
      });
    });

    function formatNumber(number) {
      return new Intl.NumberFormat('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      }).format(number);
    }

    // Update total on page load
    calculateTotal();
  });
</script>
<script type="text/javascript">


  $(".change_qty").change(function () {

    var val = $(this).val();

    var id = $(this).attr('id');

    // alert(id);

    $.post({
      url: "<?php print Mike::url_for("/w/update.php") ?>",

      data: { id: id, track_no: track_no, val: val },

      success: function (data) {
        $(".fbbk").html(data)
        clearInterval(interval);
      }
    })

  })

  $(".delete_btn").click(function () {
    var id = $(this).attr('id');
    $.post({
      url: "<?php print Mike::url_for("/w/delete.php") ?>",

      data: { id: id },

      success: function (data) {
        $(".fbbk").html(data)
      }
    })

  })

</script>