<?php

require_once '../private/initialize.php'; 

foreach (Notification::find_by_date($date_only,$date_only,['limit' => 15]) as $key): ?>
<li class="feed-item">
    <div class="feed-item-list">
        <span class="date"><?php print date("D M, Y, g:i a",strtotime($key->date_only." ".$key->time_only)) ?></span>
        <span class="activity-text"><?php print $key->note ?></span>
    </div>
</li>
<?php endforeach ?>