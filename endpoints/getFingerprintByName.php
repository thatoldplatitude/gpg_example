<?php
require_once(__DIR__."/../classes/Key.class.php");
if(PHP_SAPI == 'cli'){
  $name = $argv[1] ?? die("Need name\n");
} else {
  $name = $_GET["name"] ?? die("Need name query param.\n");
}

$fbn = Key::getFingerprintByName($name);
echo json_encode($fbn);