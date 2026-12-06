<?php
interface PHP_VERSION {

    public function php_Version():string;

} 


class Sql extends PDO  {

    private $conn;

    public function __construct()
    {
        // utilizando Try Catch:
        try {
            $this->conn = new PDO("mysql:host=localhost;dbname=dbphp7;charset=utf8", "root", "");   //conexão ok!
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // teste de conexão com possiveis erros
        } catch (PDOException $e) {
            die("Erro na conexão com o banco de Dados: " . $e->getMessage());
        }
    }

    // criando os meus metodos no padrão do PHP 8.2 e PHP 8+
    
    private function setParams(PDOStatement $statement, array $parameters = [])
    {
        foreach ($parameters as $key => $value) {

            $this->setParam($statement, $key, $value);
        }
    }

    private function setParam(PDOStatement $statement, $key, $value)
    {
        $statement->bindValue($key, $value);
    }

    public function execQuery(string $rawQuery, array $params = [])
    {

        $stmt = $this->conn->prepare($rawQuery);  // do tipo string; 

        $this->setParams($stmt, $params);

        $stmt->execute();

        return $stmt;
    }

    public function select(string $rawQuery, array $params = []): array   //metodo do select pronto com as devidas correções
    {
        $stmt = $this->execQuery($rawQuery, $params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

   
}

 // tentar um metodo __toString aqui. 
 
 class Dados_adicionais extends Sql {

    protected string $dados1;
    protected string $dados2;
 

    // function Construct
        public function __construct(string $value1,string $value2)
    {
        $this->dados1 = $value1;
        $this->dados2 = $value2;
              
        
    }
        
    public static function definedHour():string{
        //definindo a data e hora:
        $date = new Datetime("now", new DateTimeZone('America/Sao_Paulo'));
        $formatador = new IntlDateFormatter(
            "pt-BR", 
            IntlDateFormatter::FULL, // COMPLETA
            IntlDateFormatter::SHORT, // CURTA
            'America/Sao_Paulo'
        );

        return $formatador->format($date);

        
        }
   
    public function __toString()
    {
        //setlocale(LC_ALL, "pt_BR", "pt_BR_utf-8", "portuguese");

        return strtoupper("<strong> Version do php: </strong>") . " " . $this->dados1 .  ucwords("<strong> ID do PHP: </strong>") . " ". $this->dados2 . "DATA E HORA" . static::definedHour() . "<br> ";


    
        /*
        echo ucfirst("versão do PHP: " . $this->dados1 . " <br>");
        echo ucfirst("id do PHP Atual: " . $this->dados2 . "<br>");
        echo ucwords("data: " . $this->dados3 . " ");
        */
    }

 }
    ?>