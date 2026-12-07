<?php
class Agendamento
{
    private $id;
    private $idPet;
    private $idTutor;
    private $idVeterinario;
    private $servico;
    private $dataHora;
    private $duracao;
    private $obs;

    public function __construct($id=null,$idPet=null,$idTutor=null,$idVeterinario=null,$servico=null,$dataHora=null,$duracao=null,$obs=null)
    {
        $this->id = $id;
        $this->idPet = $idPet;
        $this->idTutor = $idTutor;
        $this->idVeterinario = $idVeterinario;
        $this->servico = $servico;
        $this->dataHora = $dataHora;
        $this->duracao = $duracao;
        $this->obs = $obs;
    }

    public function getId(){
        return $this->id;
    }
    public function setId($id){
        $this->id = $id;
    }
    public function getIdPet(){
        return $this->idPet;
    }
    public function setIdPet($idPet){
        $this->idPet = $idPet;
    }
    public function getIdTutor(){
        return $this->idTutor;
    }
    public function setIdTutor($idTutor){
        $this->idTutor = $idTutor;
    }
    public function getIdVeterinario(){
        return $this->idVeterinario;
    }
    public function setIdVeterinario($idVeterinario){
        $this->idVeterinario = $idVeterinario;
    }
    public function getServico(){
        return $this->servico;
    }
    public function setServico($servico){
        $this->servico = $servico;
    }
    public function getDataHora(){
        return $this->dataHora;
    }
    public function setDataHora($dataHora){
        $this->dataHora = $dataHora;
    }
    public function getDuracao(){
        return $this->duracao;
    }
    public function setDuracao($duracao){
        $this->duracao = $duracao;
    }
    public function getObs(){
        return $this->obs;
    }
    public function setObs($obs){
        $this->obs = $obs;
    }

    public function salvar($conn){
        if($this->id){

        }else{
            $obsCodificada = self::codificarObs($this->dataHora, $this->obs);
            $stmt = $conn->prepare("INSERT INTO agendamentos (id_pet,
                                                        id_tutor,
                                                        id_veterinario,
                                                        servico,
                                                        duracao,
                                                        obs)
                                            VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("iiisis",$this->idPet,$this->idTutor,$this->idVeterinario,$this->servico,$this->duracao,$obsCodificada);
            $stmt->execute();
            $this->id = $stmt->insert_id;
        }
        return true;
    }

    public static function listar($conn){
        $stmt = $conn->prepare("SELECT * FROM agendamentos");
        $stmt->execute();
        $resultado = $stmt->get_result();

        $agendamentos = [];

        if($resultado && $resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
                $dados = self::decodificarObs($linha['obs']);
                $agendamento = new self($linha['id'],$linha['id_pet'],$linha['id_tutor'],$linha['id_veterinario'],$linha['servico'],$dados['data_hora'],$linha['duracao'],$dados['obs']);
                $agendamentos[] = $agendamento;
            }
        }

        usort($agendamentos, function($a, $b){
            return strcmp((string)$a->getDataHora(), (string)$b->getDataHora());
        });

        return $agendamentos;
    }

    public static function buscarPorId($conn, $id){
        $stmt = $conn->prepare("SELECT * FROM agendamentos WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $agendamentos = [];

        if($resultado && $resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
                $dados = self::decodificarObs($linha['obs']);
                $agendamento = new self($linha['id'],$linha['id_pet'],$linha['id_tutor'],$linha['id_veterinario'],$linha['servico'],$dados['data_hora'],$linha['duracao'],$dados['obs']);
                $agendamentos[] = $agendamento;
            }
        }

        return $agendamentos;
    }

    public function alterar($conn){
        $obsCodificada = self::codificarObs($this->dataHora, $this->obs);
        $stmt = $conn->prepare("UPDATE agendamentos SET id_pet = ?,
                                                    id_tutor = ?,
                                                    id_veterinario = ?,
                                                    servico = ?,
                                                    duracao = ?,
                                                    obs = ?
                                WHERE id = ?");
        $stmt->bind_param("iiisisi",$this->idPet,$this->idTutor,$this->idVeterinario,$this->servico,$this->duracao,$obsCodificada,$this->id);
        $stmt->execute();

        return true;
    }

    public function excluir($conn){
        $stmt = $conn->prepare("DELETE FROM agendamentos WHERE id = ?");
        $stmt->bind_param("i",$this->id);
        $stmt->execute();

        return true;
    }

    // A tabela agendamentos não tem coluna de data/hora, então ela é guardada
    // no começo do campo obs, no formato "@2026-12-03 09:00:00" + quebra de linha.
    private static function codificarObs($dataHora, $obs){
        return '@'.$dataHora."\n".$obs;
    }

    private static function decodificarObs($texto){
        if(preg_match('/^@(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\R?(.*)$/s', (string)$texto, $m)){
            return ['data_hora' => $m[1], 'obs' => $m[2]];
        }
        return ['data_hora' => null, 'obs' => $texto];
    }
}
?>
