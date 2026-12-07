<?php
session_start();if(!isset($_SESSION['user'])){header('Location: login.php');exit;}
require_once '../config.php';require_once '../models/model_dashboard.php';$dados=Dashboard::resumo($conn);include 'header.php';
$labels=array_keys($dados['pets_por_dia']);$pets=array_values($dados['pets_por_dia']);$receita=array_values($dados['receita_por_dia']);
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
<div class="d-flex justify-content-between align-items-center flex-wrap border-bottom pb-2 mb-3"><h1 class="h2">Bem-vindo, <?=htmlspecialchars($_SESSION['user'])?>!</h1><span class="text-muted">Resumo de <?=date('m/Y')?></span></div>
<p class="text-muted">Indicadores calculados a partir dos registros do banco de dados.</p>
<div class="row g-3 mb-4">
<?php foreach([['Pets cadastrados',$dados['pets'],'bi-heart-pulse'],['Tutores cadastrados',$dados['tutores'],'bi-people'],['Produtos',$dados['produtos'],'bi-box-seam'],['Consultas no mês',$dados['consultas'],'bi-clipboard2-pulse'],['Agendamentos registrados',$dados['agendamentos'],'bi-calendar-check'],['Estoque baixo',$dados['estoque_baixo'],'bi-exclamation-triangle'],['Pedidos no mês',$dados['pedidos'],'bi-bag-check'],['Faturamento do mês','R$ '.number_format($dados['faturamento'],2,',','.'),'bi-currency-dollar']] as $k):?><div class="col-6 col-xl-3"><div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small"><?=$k[0]?></div><div class="fs-3 fw-bold"><?=$k[1]?></div><i class="bi <?=$k[2]?> text-secondary"></i></div></div></div><?php endforeach;?>
</div>
<div class="row g-3"><div class="col-12 col-xl-6"><div class="card shadow-sm"><div class="card-body"><h5>Pets atendidos por dia</h5><canvas id="petsChart"></canvas></div></div></div><div class="col-12 col-xl-6"><div class="card shadow-sm"><div class="card-body"><h5>Faturamento por dia</h5><canvas id="receitaChart"></canvas><?php if(!$dados['pedidos']):?><small class="text-muted">O faturamento será preenchido conforme os pedidos forem registrados.</small><?php endif;?></div></div></div></div>
<div class="mt-4"><a href="relatorios.php" class="btn btn-outline-primary"> <i class="bi bi-file-earmark-bar-graph"></i> Abrir relatórios</a></div>
</main>
<script>const dias=<?=json_encode($labels)?>;new Chart(document.getElementById('petsChart'),{type:'bar',data:{labels:dias,datasets:[{label:'Pets atendidos',data:<?=json_encode($pets)?>,backgroundColor:'rgba(54,162,235,.35)',borderColor:'rgb(54,162,235)',borderWidth:1}]},options:{responsive:true,scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});new Chart(document.getElementById('receitaChart'),{type:'line',data:{labels:dias,datasets:[{label:'Receita (R$)',data:<?=json_encode($receita)?>,borderColor:'green',backgroundColor:'rgba(25,135,84,.18)',fill:true,tension:.3}]},options:{responsive:true,scales:{y:{beginAtZero:true}}}});</script>
<?php include 'footer.php';?>
