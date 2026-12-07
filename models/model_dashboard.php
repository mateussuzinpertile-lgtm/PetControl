<?php
class Dashboard {
    public static function resumo($conn) {
        $dados = ['pets'=>0,'tutores'=>0,'produtos'=>0,'consultas'=>0,'agendamentos'=>0,'estoque_baixo'=>0,'pedidos'=>0,'faturamento'=>0.0];
        $consultas = [
            'pets'=>'SELECT COUNT(*) total FROM pets',
            'tutores'=>'SELECT COUNT(*) total FROM tutores',
            'produtos'=>'SELECT COUNT(*) total FROM produtos',
            'consultas'=>'SELECT COUNT(DISTINCT id_pet) total FROM consultas WHERE MONTH(data_consulta)=MONTH(CURRENT_DATE()) AND YEAR(data_consulta)=YEAR(CURRENT_DATE())',
            'agendamentos'=>'SELECT COUNT(*) total FROM agendamentos',
            'estoque_baixo'=>'SELECT COUNT(*) total FROM produtos WHERE estoque <= 5'
        ];
        foreach ($consultas as $chave=>$sql) { $r=$conn->query($sql); if($r) $dados[$chave]=(int)$r->fetch_assoc()['total']; }
        if ($conn->query("SHOW TABLES LIKE 'pedidos'")->num_rows) {
            $r=$conn->query("SELECT COUNT(*) pedidos, COALESCE(SUM(total),0) faturamento FROM pedidos WHERE status <> 'cancelado' AND MONTH(criado_em)=MONTH(CURRENT_DATE()) AND YEAR(criado_em)=YEAR(CURRENT_DATE())");
            if($r){$v=$r->fetch_assoc();$dados['pedidos']=(int)$v['pedidos'];$dados['faturamento']=(float)$v['faturamento'];}
        }
        $dados['pets_por_dia']=array_fill(1,(int)date('t'),0);
        $r=$conn->query("SELECT DAY(data_consulta) dia, COUNT(DISTINCT id_pet) total FROM consultas WHERE MONTH(data_consulta)=MONTH(CURRENT_DATE()) AND YEAR(data_consulta)=YEAR(CURRENT_DATE()) GROUP BY DAY(data_consulta)");
        if($r) while($v=$r->fetch_assoc()) $dados['pets_por_dia'][(int)$v['dia']]=(int)$v['total'];
        $dados['receita_por_dia']=array_fill(1,(int)date('t'),0.0);
        if($conn->query("SHOW TABLES LIKE 'pedidos'")->num_rows){$r=$conn->query("SELECT DAY(criado_em) dia,SUM(total) total FROM pedidos WHERE status <> 'cancelado' AND MONTH(criado_em)=MONTH(CURRENT_DATE()) AND YEAR(criado_em)=YEAR(CURRENT_DATE()) GROUP BY DAY(criado_em)");if($r)while($v=$r->fetch_assoc())$dados['receita_por_dia'][(int)$v['dia']]=(float)$v['total'];}
        $dados['agendamentos_por_dia']=array_fill(1,(int)date('t'),0);
        return $dados;
    }
}
