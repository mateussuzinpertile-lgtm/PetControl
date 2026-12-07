<?php
class Relatorio {
    public static function geral($conn,$inicio,$fim) {
        $inicio=$inicio ?: date('Y-m-01'); $fim=$fim ?: date('Y-m-d');
        $dados=['inicio'=>$inicio,'fim'=>$fim,'consultas'=>[],'produtos'=>[],'pedidos'=>[],'totais'=>['consultas'=>0,'tutores'=>0,'pets'=>0,'pedidos'=>0,'faturamento'=>0]];
        $stmt=$conn->prepare("SELECT c.id,c.data_consulta,c.descricao,p.nome pet,t.nome tutor FROM consultas c LEFT JOIN pets p ON p.id=c.id_pet LEFT JOIN tutores t ON t.id=c.id_tutor WHERE DATE(c.data_consulta) BETWEEN ? AND ? ORDER BY c.data_consulta DESC");
        if($stmt){$stmt->bind_param('ss',$inicio,$fim);$stmt->execute();$dados['consultas']=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);}
        $dados['totais']['consultas']=count($dados['consultas']);
        $r=$conn->query('SELECT COUNT(*) total FROM tutores');if($r)$dados['totais']['tutores']=(int)$r->fetch_assoc()['total'];
        $r=$conn->query('SELECT COUNT(*) total FROM pets');if($r)$dados['totais']['pets']=(int)$r->fetch_assoc()['total'];
        $r=$conn->query('SELECT id,nome,estoque,valor FROM produtos ORDER BY estoque ASC,nome');if($r)$dados['produtos']=$r->fetch_all(MYSQLI_ASSOC);
        if($conn->query("SHOW TABLES LIKE 'pedidos'")->num_rows){$stmt=$conn->prepare("SELECT id,cliente_nome,total,status,criado_em FROM pedidos WHERE DATE(criado_em) BETWEEN ? AND ? ORDER BY criado_em DESC");$stmt->bind_param('ss',$inicio,$fim);$stmt->execute();$dados['pedidos']=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$r=$conn->prepare("SELECT COUNT(*) qtd,COALESCE(SUM(total),0) soma FROM pedidos WHERE DATE(criado_em) BETWEEN ? AND ? AND status <> 'cancelado'");$r->bind_param('ss',$inicio,$fim);$r->execute();$v=$r->get_result()->fetch_assoc();$dados['totais']['pedidos']=(int)$v['qtd'];$dados['totais']['faturamento']=(float)$v['soma'];}
        return $dados;
    }
}
