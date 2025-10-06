<?php
/*This website was developed by Kwed.
Contact Info are as following.
Facebook kwedbh
Email: kwedng@gmail.com
Phone 09078728644 (Call and text Only)
Whatsapp 08106164751.
*/
 require '../../private/initialize.php';


 ?>
 <?php Mike::require_login(); ?>
<?php require_once SHARED_PATH . '/barman_kitchen_header.php'; ?>

 <div class="container-fluid"><br>
  <span class="h4">&raquo; All Message</span><br><br>
        <div class="row mb-4">
        <div class="col-2">
          <i class="fas fa-square text-success"></i> New Message
        </div>
        <div class="col-2">
          <i class="fas fa-square text-danger"></i> Read Message
        </div>        
      </div>

      <table class="table">
  <thead>
    <tr>
      <th scope="col">From</th>
      <th scope="col">Subject</th>
      <th scope="col">Date/Time</th>
    </tr>
  </thead>
  <tbody>
    <?php
      $sql ="SELECT * FROM message WHERE receiver = '".$logged_user->username."' ORDER BY id DESC "; 
      // print $sql;
      $sql_result = mysqli_query($db,$sql);
      
      while ($sql_result_row = mysqli_fetch_assoc($sql_result)): 
        $full_name = Query::get_all_transaction_name($sql_result_row['sender']);
       ?>
    <tr class="font-weight-bolder">
      <td><a class="<?php
        if($sql_result_row['message_read'] == 0){
            print "text-success";
        }else{
          print "text-danger";
        }
       ?>" href="<?php print Mike::kw_h("/b/message/view.php?id=".Mike::kw_h($sql_result_row['id'])) ?>"><?php print Mike::kw_h($full_name['first_name']) ?></a></td>
      <td><a class="<?php
        if($sql_result_row['message_read'] == 0){
            print "text-success";
        }else{
          print "text-danger";
        }
       ?>" href="<?php print Mike::kw_h("/b/message/view.php?id=".Mike::kw_h($sql_result_row['id'])) ?>"><?php print Mike::kw_h($sql_result_row['subject']) ?></a></td>
      <td><a class="<?php
        if($sql_result_row['message_read'] == 0){
            print "text-success";
        }else{
          print "text-danger";
        }
       ?>" href="<?php print Mike::kw_h("/b/message/view.php?id=".Mike::kw_h($sql_result_row['id'])) ?>"><?php print Mike::kw_h(date('h:i:s a m/d/Y',$sql_result_row['date'])) ?></a></td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</div>

 <?php require_once SHARED_PATH . '/waiter_footer.php'; ?>