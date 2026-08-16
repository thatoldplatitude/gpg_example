<?php
require_once(__DIR__."/../classes/Key.class.php");

$fileName = isset($_POST["fileName"]) ? $_POST["fileName"] : die("Need a filename idiot.");
$pkStr =    isset($_POST["keyTextArea"]) ? $_POST["keyTextArea"] : die("Need a public key idiot idiot!.");

$return["saveKeyRes"] = Key::saveFile(PathEnum::KEYS_DIR,$fileName, $pkStr);
$return["import"] = Key::importKey($return["saveKeyRes"]["filePath"]);

echo json_encode($return);
