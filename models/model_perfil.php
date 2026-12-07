<?php
class Perfil {
    public static function buscar($conn,$id){$stmt=$conn->prepare('SELECT id,usuario,nome_completo,email,telefone,foto FROM usuarios WHERE id=?');$stmt->bind_param('i',$id);$stmt->execute();return $stmt->get_result()->fetch_assoc();}
    public static function atualizar($conn,$id,$nome,$email,$telefone,$senha=null,$foto=null){
        if($senha!==null && $senha!==''){$hash=password_hash($senha,PASSWORD_DEFAULT);$stmt=$conn->prepare('UPDATE usuarios SET nome_completo=?,email=?,telefone=?,senha=? WHERE id=?');$stmt->bind_param('ssssi',$nome,$email,$telefone,$hash,$id);}
        else{$stmt=$conn->prepare('UPDATE usuarios SET nome_completo=?,email=?,telefone=? WHERE id=?');$stmt->bind_param('sssi',$nome,$email,$telefone,$id);}return $stmt->execute();
    }
}
