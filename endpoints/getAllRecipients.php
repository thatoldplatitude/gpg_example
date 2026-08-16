<?php
require_once(__DIR__."/../classes/Key.class.php");

$recipients = Key::getRecipients();
echo json_encode($recipients);