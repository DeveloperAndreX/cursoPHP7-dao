<?php



class Sql extends PDO {

    private $conn;

    public function __construct(){


        $this->conn = new PDO("mysql:host=localhost;dbname=dbphp7", "root", "");

    }

    private function setParams($statement, $parameters = array())
        {
            foreach($parameters as $key => $value){

            $statement->bindParam($key, $value);

        }
    }
    private function setParam($statement, $key, $value)
    {
        $this->setParams($key, $value);
    }

    public function Query($rawQuery, $params = array())
    {
        $stmt = $this->conn->prepare($rawQuery);

        //fazendo assiciação dos nossos parametros:

        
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
