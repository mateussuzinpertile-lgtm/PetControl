<?php
session_start();require_once '../config.php';require_once '../models/model_pedido.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: ../views/ecommerce.php');exit;}
try{$id=Pedido::criar($conn,trim($_POST['cliente_nome']??''),trim($_POST['telefone']??''),trim($_POST['endereco']??''),$_SESSION['carrinho']??[]);$_SESSION['carrinho']=[];$_SESSION['pedido_sucesso']=$id;header('Location: ../views/ecommerce.php?pedido='.$id);exit;}catch(Throwable $e){$_SESSION['pedido_erro']=$e->getMessage();header('Location: ../views/ecommerce.php?carrinho=1');exit;}
