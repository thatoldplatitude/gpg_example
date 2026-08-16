<?php
require_once(__DIR__."/enums/Path.enum.php");

class Key {
  const TYPE_FIELD_IDX = 1;
  const VALIDITY_FIELD_IDX = 2;
  const KEYID_FIELD_IDX = 5;
  const UID_FIELD_IDX = 10;
  const FPR_FIELD_IDX = 10;
  const UID_CONDITION = "$1==\"uid\" && $2!=\"e\"";
  const PUB_UID_CONDITION = "($1==\"pub\" || $1==\"uid\") && $2!=\"e\"";
  const FPR_CONDITION = "$1==\"fpr\" { print $10; }";
  const AWK_CONDITION = "awk -F: '(($1==\"pub\" || $1==\"uid\") && $2!=\"e\") { if ($1==\"pub\") { print $1\":\"$5 } else if($1==\"uid\") {print $1\":\"$10}} '";

  const PROJ_DIR = __DIR__;
  const KEYS_DIR = self::PROJ_DIR."/../data/keys";
  const MESSAGES_DIR = self::PROJ_DIR."/../data/messages";
  const TEST_KEY_FILE = self::KEYS_DIR."/lt_key";

  public function __construct(){

  }

  /**
   * @return array Returns an array of UIDs of keys in your keyring. Use this to chose recipients for encrypting messages.
   */
  public static function getRecipients(){
    exec("gpg --list-keys --with-colons | awk -F: '".self::UID_CONDITION." {print $10;}'",$ret,$retv);  
    return $ret;
  }

  
  public static function getFingerprintByName($uid) {
    exec("gpg --list-keys --with-colons \"${uid}\" | awk -F: '".self::FPR_CONDITION."'", $fRet);
    return $fRet;
  }

  /**
   * @param string Filename you wish to save as.
   * @param string The public key you wish to save.
   * 
   * This should be called when a public key has been pasted into a textbox on the frontend, those
   * contents will be passed to this function. 
   */
  public static function savePublicKey($fn, $data) {
    try {
      $path = Key::KEYS_DIR . "/${fn}";
      
      $file = fopen($path,"w");
      fwrite($file,$data);
      fclose($file);
      return [
        "status"=>"siiiick",
        "filePath"=>$path
      ];
    } catch (Exception $e) {
      return [
        "err"=> $e,
        "status"=>"oops"
      ];
    }

  }

   /**
   * @param PathEnum Type of file, decides where the file will be saved. Right now, either keys or messages.
   * @param string Filename you wish to save as.
   * @param string The public key you wish to save.
   * 
   * This should be called when a public key has been pasted into a textbox on the frontend, those
   * contents will be passed to this function. 
   */
  public static function saveFile(PathEnum $type, $fn, $data) {
    try {
      $base = $type == PathEnum::KEYS_DIR ? realpath(KEYS_DIR_STR) : realpath(MESSAGES_DIR_STR);
      $fileNameAppendage = ($type == PathEnum::KEYS_DIR) ? PathEnumBacked::KEY_STR->value : PathEnumBacked::MSG_STR->value;
      $path = $base . "/${fn}_${fileNameAppendage}";
      
      $file = fopen($path,"w");
      fwrite($file,$data);
      fclose($file);
      return [
        "status"=>"siiiick",
        "filePath"=>$path
      ];
    } catch (Exception $e) {
      return [
        "err"=> $e,
        "status"=>"oops"
      ];
    }

  }

  /**
   * @param string filename of the public key.
   */
  public static function getKeyFromFile($fn) {
    $file = fopen($fn,"r");
    $data = stream_get_contents($file);
    fclose($file);
    return $data;
  }

  /**
   * @param string filename of the public key you want to import.
   */
  public static function importKey($fn) {
    exec("gpg --import ${fn}",$r,$rc);
    return ["R"=>$r, "RC"=> $rc];
  }

  /**
   * @param array $recipients recipients who should be able to decrypt the message.
   * @param string $fileName fileName for the message to be saved as. The encrypted version will have the same name but end in '.asc'
   * @param string $message message to encrypt.
   */
  public static function encryptMessage(array $recipients, string $fileName, string $message) {
    if(sizeof($recipients) == 0) {
      throw new Exception("Gonna need at least 1 recipient idiot.");
    }

    $savedFileData = Key::saveFile(PathEnum::MESSAGES_DIR, $fileName, $message);

    $command = "gpg --encrypt --armor";
    for ($i=0; $i < sizeof($recipients); $i++) { 
      $command = $command . " -r {$recipients[$i]}";
    }

    $command = $command . " {$savedFileData["filePath"]}";

    return "Running command: ${command}";
  }

  /**
   * @return array Returns array of key file locations
   */
  public static function getKeyPaths() {
    $return =[];
    $path = realpath(KEYS_DIR_STR);
    $files = scandir($path);
    print_r($files);
    foreach ($files as $file) {
      if($file == '.' || $file == '..') {
        continue;
      }
      $return[] = $path."/${file}";
    }
    return $return;
  }
}
