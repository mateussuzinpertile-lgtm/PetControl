<?php
class Pedido {
    public static function criar($conn,$cliente,$telefone,$endereco,$itens){
        if(!$itens) throw new Exception('Carrinho vazio.');
        $conn->begin_transaction();
        try{$total=0;$linhas=[];
            $busca=$conn->prepare('SELECT nome,valor,estoque FROM produtos WHERE id=? FOR UPDATE');
            foreach($itens as $id=>$qtd){$id=(int)$id;$qtd=(int)$qtd;if($qtd<1)continue;$busca->bind_param('i',$id);$busca->execute();$p=$busca->get_result()->fetch_assoc();if(!$p || $p['estoque']<$qtd)throw new Exception('Estoque insuficiente para '.($p['nome']??'um produto').'.');$subtotal=(float)$p['valor']*$qtd;$total+=$subtotal;$linhas[]=[$id,$p['nome'],$qtd,(float)$p['valor'],$subtotal];}
            $stmt=$conn->prepare("INSERT INTO pedidos(cliente_nome,telefone,endereco,total,status) VALUES(?,?,?,?,'pendente')");$stmt->bind_param('sssd',$cliente,$telefone,$endereco,$total);$stmt->execute();$pedido=$stmt->insert_id;
            $item=$conn->prepare('INSERT INTO pedido_itens(id_pedido,id_produto,nome_produto,quantidade,valor_unitario,subtotal) VALUES(?,?,?,?,?,?)');$estoque=$conn->prepare('UPDATE produtos SET estoque=estoque-? WHERE id=?');
            foreach($linhas as $l){[$id,$nome,$qtd,$valor,$sub]=$l;$item->bind_param('iisidd',$pedido,$id,$nome,$qtd,$valor,$sub);$item->execute();$estoque->bind_param('di',$qtd,$id);$estoque->execute();}
            $conn->commit();return $pedido;
        }catch(Throwable $e){$conn->rollback();throw $e;}
    }
}
