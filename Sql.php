<?php
// resolvendo problemas de compatibilidade com o PHP 8.2


class Sql extends PDO {

    private $conn;

    public function __construct(){


        $this->conn = new PDO("mysql:host=localhost;dbname=dbphp7", "root", "");

    }

    private function setParams($statement, $parameters = [])
        {
            foreach($parameters as $key => $value){

            $statement->bindParam($key, $value);

        }
    }

    private function setParam($statement, $key, $value)
    {
        $this->setParams($key, $value);
    }

    public function execQuery($rawQuery, $params = [])
    {
        //fazendo assiciação dos nossos parametros:

        $stmt = $this->conn->prepare($rawQuery);

        $this->setParams($stmt, $params); // referencio o metodo sem o statement. direto, sem colocar na variavel.

        $stmt->execute();

        return $stmt;

    }

     public function select(object $rawQuery, $params = array())
        {
          //precisamos ter a variavel do $stmt, pois ele e um objeto, e o metodo esta no objeto ("fetchAll()");
            
            $stmt = $this->execQuery($rawQuery, $params);

            $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

 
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
