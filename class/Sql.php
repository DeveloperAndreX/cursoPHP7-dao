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
 
 class Dados_adicionais
{
    private string $version;
    private int $php_id;

    public function __construct(string $version, int $php_id)
    {
        $this->version = $version;
        $this->php_id  = $php_id;
    }
 /*
ini
;extension=intl
removido para que a function IntlDateFormatter>>FULL e SHORT funcionem perfeitamente:
Note que o Erro: Fatal error: Uncaught Error: Class "IntlDateFormatter" not found in 



*/

    public static function definedHour(): string
    {
        $date = new DateTime("now", new DateTimeZone('America/Sao_Paulo'));
        $formatador = new IntlDateFormatter(
            "pt-BR", 
            IntlDateFormatter::FULL,
            IntlDateFormatter::SHORT,
            'America/Sao_Paulo'
        );

        return $formatador->format($date);
    }

    // Método mágico chamado automaticamente no "echo $obj conforme aula.;"
    public function __toString(): string
    {
        return "<b>ID DO PHP: </b>" . $this->php_id . "<br/>" .
               "<b>VERSÃO DO PHP: </b>" . $this->version . "<br/>" .
               "<b>DATA E HORA: </b>" . self::definedHour();
    }

}

?>