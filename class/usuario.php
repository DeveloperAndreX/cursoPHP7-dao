<?php
// criando nosso classe para usuarios:

class Usuario extends Sql {

    private ?int $idusuario;
    private ?string $deslogin;
    private ?string $dessenha;
    private DateTime $dtcadastro;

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

    public function setDessenha( ?string $value){

        $this->dessenha = $value;
    }

    public function getDtcadastro():mixed{

        return $this->dtcadastro;

    }

    public function setDtcadastro(DateTime $value):void {

        $this->dtcadastro = $value;
    }

    public function loadByid($id){

        $sql = new Sql();

        $results = $sql->select("SELECT * FROM tb_usuarios WHERE idusuario = :ID", array(
            ":ID" => $id
            ));
            
            if(count($results) > 0 ):
                $row = $results[0];

                $this->setIdusuario($row['idusuario']);
                $this->setDeslogin($row['deslogin']);
                $this->setDessenha($row['dessenha']);
                $this->setDtcadastro(new datetime($row['dtcadastro']));
            endif;
        
    }

    // metodo para mim listar tudo: 
    public static function  getList(){

        $sql = new Sql();

        return $sql->select("SELECT * FROM tb_usuarios ORDER BY deslogin");
    }
        

    public function __toString()
    {
        return json_encode(array(
            "Idusuario" => $this->getIdusuario(),
            "Login" => $this->getDeslogin(),
            "Senha" => $this->getDessenha(),
            "Dtcadastro" => $this->getDtcadastro()->format("d/m/Y H:i:s")
            //date_format("d/m/Y H:i:s");
            //
        ));
        
    }

}

?>
