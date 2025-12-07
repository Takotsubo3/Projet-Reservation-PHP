<?php
abstract class Bdd
{
 protected $co = null;

 protected function __construct()
 {
  if ($this->co == null) {
   $this->connect();
  }
 }

 private function connect(): void
 {
  $this->co = new PDO(
   'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_NAME'],
   $_ENV['DB_USER'],
   $_ENV['DB_PWD']
  );
 }
}
