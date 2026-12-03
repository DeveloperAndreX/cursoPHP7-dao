<?php

declare (strict_types=1);

class Sql extends PDO {

    private $conn;

    public function __construct(){


        $this->conn = new PDO("mysql:host=localhost;dbname=dbphp7", "root", "");

    }

    // resolver problema da versão do PHP 7 atualmente estou no 8.2

    

}






















/*
class Sql  extends PDO {

    private $dbname;
    private $host;
    private $user;
    private $senha;

    public function __construct($db, $host, $user, $pass) {
        $this->dbname = $db;
        $this->host = $host;
        $this->user = $user;
        $this->senha = $pass;

         $dsn = "mysql:dbname={$this->dbname};host={$this->host};charset=utf8";

         parent::__construct($dsn, $this->user, $this->senha);

         }

    }
 */











?>
