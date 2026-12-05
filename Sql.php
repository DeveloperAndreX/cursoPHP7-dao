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
    
    private function setParams($statement, array $parameters = [])
    {
        foreach ($parameters as $key => $value) {

            $this->setParam($statement, $key, $value);
        }
    }

    private function setParam($statement, $key, $value)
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

        $php_version_using = PHP_VERSION . " " . " CURRENT ID: " . PHP_VERSION_ID . "<br/>";


        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // posso criar aqui o meu Create, O meu Delete, e o meu Update para inserir os dados no Banco. 
    // Foi necessario, a correção com IA do google, pois ha coisas obsoletas do PHP 7 que Mudaram apartir do 8.0
}

 // tentar um metodo __toString aqui. 
 class Dados_adicionais extends Sql {

    protected array $values;

    public function setPHP_info(){
        
    $array = ['ID_PHP: ' => PHP_VERSION,
              'ID_VERSAO_DO_PHP: ' .  PHP_VERSION_ID ];
    $this->values = $array;
    $data = json_encode($this->values);

    return $data;

    /*
        foreach($this->values as $key => $value){

        echo " " . $key . "<br>";
        echo " " . $value . "<br>";
        echo "<hr>";

        }
    */
    }
}


?>