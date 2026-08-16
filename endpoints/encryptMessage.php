<?php

require_once(__DIR__."/../classes/Key.class.php");
$return['status'] = "chill so far";
$fileName = isset($_POST["fileName"]) ? $_POST["fileName"] : die("Need a filename idiot.");
$msg =    isset($_POST["message"]) ? $_POST["message"] : die("Need a message idiot!.");
$recipients = isset($_POST["recipients"]) ? json_decode($_POST["recipients"]) : die("Oh just gonna send it to no one?");
try {
  $return["encryptRes"] = Key::encryptMessage($recipients,$fileName,$msg);
} catch (Exception $e) {
  $return['status'] = "Not chill anymore";
  $return['error'] = $e;
} finally {
  echo json_encode($return);
}



