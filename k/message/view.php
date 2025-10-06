<?php
/*This website was developed by Kwed.
Contact Info are as following.
Facebook kwedbh
Email: kwedng@gmail.com
Phone 09078728644 (Call and text Only)
Whatsapp 08106164751.
*/
 require '../../private/initialize.php';

$id = $_GET['id'];

 ?>
 <?php Mike::require_login(); ?>
<?php require_once SHARED_PATH . '/barman_kitchen_header.php'; ?>

 <div class="container-fluid"><br>

<?php 
  $sql ="SELECT * FROM message WHERE id = '".$id."' AND receiver = '".$logged_user->username."' ";
  $sql_message = mysqli_query($db,$sql);
  $sql_message_row = mysqli_fetch_assoc($sql_message);

  if ($sql_message_row['receiver'] != $logged_user->username) {
    Mike::kw_redirect_to(Mike::url_for("/"));
  }

  Query::update_view($id);

 ?>

 <?php 

if (Mike::kw_is_post_request()) {
  $reply_message = $_POST['reply_message'];
  $from = $logged_user->username;
  $to = $sql_message_row['sender'];
  $subject = "RE: ".$sql_message_row['subject'];

  $result = Query::send_new_mail($subject, $reply_message, $to);

  if ($result === TRUE) {
    $full_name = Query::get_all_transaction_name($username);
    $session->message("Your message has been sent to ".Mike::kw_h($full_name['first_name']));
    Mike::kw_redirect_to(Mike::url_for("/"));
  }
}



  ?>

<ul class="list-group">
  <li class="list-group-item">Subject: <span class="font-weight-bolder"><?php
  print Mike::kw_h($sql_message_row['subject']) ?></span></li>

  <li class="list-group-item">
    <span class="font-weight-bolder"><?php
  print strip_tags(nl2br($sql_message_row['message']),"<br>" )?></span>

  </li>

    <li class="list-group-item">From: <span class="font-weight-bolder"><?php
  $full_name = Query::get_all_transaction_name($sql_message_row['sender']);
  print Mike::kw_h($full_name['first_name']) ?>
 <span class="font-weight-light">on</span>
  <?php
  print Mike::kw_h(date('h:i:s a m/d/Y',$sql_message_row['date'])) ?>
</span></li>
</ul>

<br>
<a class="h6" href="#" id="reply">Reply <?php print Mike::kw_h($full_name['first_name']) ?></a>
<form id="reply_form" action="<?php print Mike::kw_h(get_current_path()."?id=".Mike::kw_h($id)) ?>" method="POST">
  <div class="form-group">
    <label for="receiver_name">Reciever Name</label>
    <input type="text" class="form-control rounded-0" id="receiver_name" value="<?php print Mike::kw_h($full_name['first_name']) ?>" disabled>
  </div>

  <div class="form-group">
    <label for="reply_message">Message</label>
    <textarea name="reply_message" class="form-control rounded-0" id="reply_message" rows="6"></textarea>
  </div>
  <button class="btn btn-danger rounded-0" type="submit">Reply</button>
</form>

</div>

 <?php require_once SHARED_PATH . '/waiter_footer.php'; ?>

 <script type="text/javascript">
  $("#reply_form").hide();
   $("#reply").click(function(e) {
     e.preventDefault();
     $("#reply_form").fadeIn().show();
   })

 </script>