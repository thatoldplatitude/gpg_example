<?php
const KEYS_DIR_STR = __DIR__."/../../data/keys";
const MESSAGES_DIR_STR = __DIR__."/../../data/messages";
enum PathEnum {
  case KEYS_DIR;
  case MESSAGES_DIR;
}

enum PathEnumBacked: string {
  case KEYS_DIR = "keys";
  case MESSAGES_DIR = "messages";
  case KEY_STR = "key";
  case MSG_STR = "msg";
}

