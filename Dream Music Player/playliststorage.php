<?php
include_once('storage.php');

class PlayListStorage extends Storage {
  public function __construct() {
    parent::__construct(new JsonIO('js/playlists.json'));
  }
}