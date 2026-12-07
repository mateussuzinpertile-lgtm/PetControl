<?php
session_start();require_once '../config.php';require_once '../models/model_perfil.php';
if(!isset($_SESSION['user'])){header('Location: ../views/login.php');exit;}
$usuario=$_SESSION['user'];$s=$conn->prepare('SELECT id FROM usuarios WHERE usuario=?');$s->bind_param('s',$usuario);$s->execute();$u=$s->get_result()->fetch_assoc();if(!$u){die('Usuário não encontrado.');}
if($_SERVER['REQUEST_METHOD']==='POST'){$nome=trim($_POST['nome_completo']??'');$email=trim($_POST['email']??'');$telefone=trim($_POST['telefone']??'');$senha=$_POST['senha']??'';if($nome===''){$_SESSION['erro_perfil']='Informe seu nome.';}elseif($email!==''&&!filter_var($email,FILTER_VALIDATE_EMAIL)){$_SESSION['erro_perfil']='E-mail inválido.';}else{Perfil::atualizar($conn,(int)$u['id'],$nome,$email,$telefone,$senha);$_SESSION['sucesso_perfil']='Perfil atualizado com sucesso.';}header('Location: ../views/perfil.php');exit;}
