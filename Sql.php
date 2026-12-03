<?php
// temos uma classe extendida do PDO;
class Sql extends PDO {

  private $conn;
  public function __construct(){
    $this->conn = new PDO("mysql:dbname=dbphp7;host=localhost", "root", "");

  }
  

}








?>
