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

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // posso criar aqui o meu Create, O meu Delete, e o meu Update para inserir os dados no Banco. 
    // Foi necessario, a correção com IA do google, pois ha coisas obsoletas do PHP 7 que Mudaram apartir do 8.0
}

 // tentar um metodo __toString aqui. 
 class Dados_adicionais extends Sql {

    protected string $dados1;
    protected string $dados2;
    protected string $dados3;

    // getters and setters
        public function __construct(string $data,string $data2,string $data3)
    {
        $this->dados1 = $data;
        $this->dados2 = $data2;
        $this->dados3 = $data3;
        
    }
   
    public function __toString()
    {
        $array = [];
        array_push($array, $this->dados1, $this->dados2, $this->dados3);
        if($array === gettype($array) &&  $array == ""):
            ksort($array);

            foreach($array as $row => $value){
                echo " chave: " . $row;
                echo " value: " . $value;
                break;
            }
        endif;
        
        /*
        echo ucfirst("versão do PHP: " . $this->dados1 . " <br>");
        echo ucfirst("id do PHP Atual: " . $this->dados2 . "<br>");
        echo ucwords("data: " . $this->dados3 . " ");
        */
    }

 }
    ?>