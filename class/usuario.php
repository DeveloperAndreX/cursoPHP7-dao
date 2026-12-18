<?php

class Usuario extends Sql {


    // 1. Inicializando as propriedades com = null para evitar erro no PHP 8.2
    private ?int $idusuario = null;
    private ?string $deslogin = null;
    private ?string $dessenha = null;
    private ?DateTime $dtcadastro = null;
    private ?string $idade = null;

    // getters and setters:

    public function getIdusuario(): ?int {
        return $this->idusuario;
    }

    public function setIdusuario(?int $value): void {
        $this->idusuario = $value; 
    }

    public function getDeslogin(): ?string {
        return $this->deslogin;
    }

    public function setDeslogin(?string $value): void {
        $this->deslogin = $value;
    }

    public function getDessenha(): ?string {
        return $this->dessenha;
    }

    public function setDessenha(?string $value): void {
        $this->dessenha = $value;
    }

    public function getIdade(): ?string {
        return $this->idade;
    }

    public function setIdade(?string $value): void {
        $this->idade = $value;
    }

    public function getDtcadastro(): ?DateTime {
        return $this->dtcadastro;
    }

    public function setDtcadastro(?DateTime $value): void {
        $this->dtcadastro = $value;
    }

    public function loadByid(string $id): void {
        $sql = new Sql();

        $results = $sql->select("SELECT * FROM tb_usuarios WHERE idusuario = :ID", array(
            ":ID" => $id
        ));

        if (count($results) > 0):
            $this->setData($results[0]);
        endif;
    }

    public static function getList(): array {
        $sql = new Sql();
        return $sql->select("SELECT * FROM tb_usuarios ORDER BY idusuario");
    }

    public static function search(string $login): array {
        $sql = new Sql();
        return $sql->select("SELECT * FROM tb_usuarios WHERE deslogin LIKE :SEARCH ORDER BY deslogin", array(
            ':SEARCH' => "%{$login}%"
        ));
    }

    public function login(?string $login, ?string $password): void {
        $sql = new Sql();

        $results = $sql->select("SELECT * FROM tb_usuarios WHERE deslogin = :LOGIN AND dessenha = :PASSWORD", array(
            ":LOGIN" => $login,
            ":PASSWORD" => $password
        ));

        if (count($results) > 0):
            $this->setData($results[0]);
        else:
            throw new Exception("Login ou Senha Invalidos!");
        endif;
    }

    public function setData(array $data): void {
        $this->setIdusuario($data['idusuario']);
        $this->setDeslogin($data['deslogin']);
        $this->setDessenha($data['dessenha']);
        $this->setIdade($data['idade']);
        $this->setDtcadastro(new DateTime($data['dtcadastro']));
    }

    public function insert(): void {
        $sql = new Sql();

        $results = $sql->select("CALL sp_usuarios_insert(:LOGIN, :PASSWORD, :IDADE)", array(
            ':LOGIN' => $this->getDeslogin(),
            ':PASSWORD' => $this->getDessenha(),
            ':IDADE' => $this->getIdade()
        ));

        if (count($results) > 0):
            $this->setData($results[0]);
        endif;
    }

    public function __construct(?string $login = "", ?string $password = "", ?string $idade = NULL) {
        $this->setDeslogin($login);
        $this->setDessenha($password);
        $this->setIdade($idade);
    }

    // 2. Usando setDeslogin e setDessenha para gravar os novos valores
    public function update(?string $login, ?string $password): void {
        $this->setDeslogin($login);
        $this->setDessenha($password);    
            
        $sql = new Sql();

        $sql->execQuery("UPDATE tb_usuarios SET deslogin = :LOGIN, dessenha = :PASSWORD WHERE idusuario = :ID", array(
            ':LOGIN' => $this->getDeslogin(),
            ':PASSWORD' => $this->getDessenha(),
            ':ID' => $this->getIdusuario()
        ));
    }

    public function delete(): void
{
    $sql = new Sql();

    $sql->execQuery(
        'DELETE FROM tb_usuarios WHERE idusuario = :ID',
        [
            ':ID' => $this->getIdusuario(),
        ]
    );

    $this->setIdusuario(0);
    $this->setDeslogin('');
    $this->setDessenha('');
    $this->setDtcadastro(new DateTime());
}
    // 3. Usando setIdade e IS NULL no SQL
    
    
    public function updateOnlyIdade(?string $idade): void {
        $this->setIdade($idade);

        $sql = new Sql();

        $sql->execQuery("UPDATE tb_usuarios SET idade = :IDADE WHERE idade IS NULL", array(
            ':IDADE' => $this->getIdade()
        ));
    }

    public function __toString(): string {
        return json_encode(array(
            "Idusuario" => $this->getIdusuario(),
            "Login" => $this->getDeslogin(),
            "Senha" => $this->getDessenha(),
            "Idade" => $this->getIdade(),
            "Dtcadastro" => $this->getDtcadastro() ? $this->getDtcadastro()->format("d/m/Y H:i:s") : null
        ));
    }
}
?>
