<?php
include_once('storage.php');

class UserStorage extends Storage {
  public function __construct() {
    parent::__construct(new JsonIO('js/users.json'));
  }

  public function add($record): string {
    $id = "userid";
    if (count($this->contents)) {
       $id .= substr(end($this->contents)['id'], 6) + 1;
    } else {
        $id .=  1;
    }
    if (is_array($record)) {
      $record['id'] = $id;
    }
    else if (is_object($record)) {
      $record->id = $id;
    }
    $this->contents[$id] = $record;
    return $id;
  }
}
