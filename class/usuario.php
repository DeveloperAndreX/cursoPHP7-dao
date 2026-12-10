<?php
// criando nosso classe para usuarios:

class Usuario extends Sql {

    private ?int $idusuario;
    private ?string $deslogin;
    private ?string $dessenha;
    private DateTime $dtcadastro;
    private ?string $idade;

    // getters and setters: 
    public function getIdusuario():?int{
        return $this->idusuario;
    }

    public function setIdusuario(?int $value){
        $this->idusuario = $value; 

    }

    public function getDeslogin():?string{

        return $this->deslogin;

    }

    public function setDeslogin(?string $value){

        $this->deslogin = $value;
    }

    public function getDessenha():?string{

        return $this->dessenha;
   
    }

    public function setIdade(?string $value){

        $this->idade = $value;

    }

    public function getIdade(): ?string{

        return $this->idade;
    }

    public function setDessenha( ?string $value){

        $this->dessenha = $value;
    }

    public function getDtcadastro():mixed{

        return $this->dtcadastro;

    }

    public function setDtcadastro(DateTime $value):void {

        $this->dtcadastro = $value;
    }

    

    public function loadByid( string $id){

        $sql = new Sql();

        $results = $sql->select("SELECT * FROM tb_usuarios WHERE idusuario = :ID", array(
            ":ID" => $id
            ));

            if(count($results) > 0 ):

                $this->setData($results[0]);

            endif;
        
    }

    // metodo para mim listar tudo: 
    public static function  getList(){

        $sql = new Sql();

        return $sql->select("SELECT * FROM tb_usuarios ORDER BY idusuario");
    }
    // metodo que busca um usuario:

    public static function search(string $login){
        
        $sql = new Sql();
        // devemos substituir %. $login . $login por "%{$login}%"  Cuidado, pois no Curso de PHP 7 e utilizado isso.
        // ERRO: 
        return $sql->select("SELECT * FROM tb_usuarios WHERE deslogin LIKE :SEARCH ORDER BY deslogin", array(
            // aqui dentro vamos passar um array:
            ':SEARCH' =>"%{$login}%"
        ));
    }
    // Esse metodo aqui, obtem os dados do usuario Autenticado
    // passar o login e a senha corretos para carregar os dados usuario:

    public function login(?string $login, ?string $password){

             $sql = new Sql();

        $results = $sql->select("SELECT * FROM tb_usuarios WHERE deslogin = :LOGIN AND dessenha = :PASSWORD", array(
            "LOGIN" => $login,
            "PASSWORD" => $password
            ));

            if(count($results) > 0 ):
               
               $this->setData($results[0]);
            else:
                // caso não tenha, vamos estourar um erro, uma Exception:
                throw new Exception("Login ou Senha Invalidos!");
            endif;

    }

    public function setData($data){

                $this->setIdusuario($data['idusuario']);
                $this->setDeslogin($data['deslogin']);
                $this->setDessenha($data['dessenha']);
                $this->setIdade($data['idade']);
                $this->setDtcadastro(new datetime($data['dtcadastro']));

            
    }

    //function insert:
    public function insert(){
        
            $sql = new Sql();

            $results = $sql->select("CALL sp_usuarios_insert(:LOGIN, :PASSWORD)", array(

                'LOGIN'=>$this->getDeslogin(),
                'PASSWORD'=> $this->getDessenha()
            ));

            if(count($results) > 0):

                $this->setData($results[0]);
            endif;
            
    }

    // nota: esse metodo construtor, vou deixar setado como vazio, pois toda vez que chamamos a classe Usuario() ele pede algo;
    public function __construct(?string $login = "", ?string $password = "")
    {
        $this->setDeslogin($login);
        $this->setDessenha($password);
        
    }

    public function update(?string $login, ?string $password):void
    
    {
        $this->getDeslogin($login);
        $this->getDessenha($password);    
            
        $sql = new Sql();

        $sql->execQuery("UPDATE tb_usuarios SET deslogin = :LOGIN, dessenha = :PASSWORD WHERE idusuario = :ID ", array(
            ':LOGIN' => $this->getDeslogin(),
            ':PASSOWRD' => $this->getDessenha(),
            'ID' => $this->getId()
        ));

    }
    // metodo pra atualizar somente a idade pois retorna NULL
    
    public  function updateOnlyIdade(?string $idade):void{

    $this->getIdade($idade);

    $sql = new Sql();

    $sql->execQuery("UPDATE tb_usuarios SET idade = :IDADE WHERE idade = NULL", array(

        ':IDADE' => $this->getIdade()
    ));
        
    }


    public function __toString()
    {
        return json_encode(array(
            "Idusuario" => $this->getIdusuario(),
            "Login" => $this->getDeslogin(),
            "Senha" => $this->getDessenha(),
            "Idade" => $this->getIdade(),
            "Dtcadastro" => $this->getDtcadastro()->format("d/m/Y H:i:s")
            //date_format("d/m/Y H:i:s");
            //
        ));
        
    }

}

?>
