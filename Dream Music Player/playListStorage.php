<?php
include_once('storage.php');

class PlayListStorage extends Storage {
  public function __construct() {
    parent::__construct(new JsonIO('js/playlists.json'));
  }

  public function add($record): string {
    $id = 0;
    if (count($this->contents)) {
       $id = end($this->contents)['id'] + 1;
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
