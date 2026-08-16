<?php
require_once(dirname(__DIR__)."/classes/Key.class.php");
$paths = Key::getKeyPaths();
echo json_encode($paths);