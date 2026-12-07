<?php
    session_start();

    include_once '../config.php';
    include_once('header.php');

    $resultadoPets = $conn->query("SELECT * FROM pets");
    $resultadoTutores = $conn->query("SELECT * FROM tutores");
    $resultadoVeterinarios = $conn->query("SELECT * FROM veterinarios");
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
    <div class="row mb-5">
        <!-- Componente do Calendário -->
        <div id="calendar"></div>
    </div>
</main>


<!-- MODAL: Formulário de Agendamento -->
<div class="modal fade" id="modalAgendamento" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-calendar-plus"></i> Agendar Atendimento</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="../controllers/controller_agendamento.php" method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pet *</label>
                            <select name="pet" class="form-select" required>
                                <option value="">Selecione...</option>
                                <?php while($pets = $resultadoPets->fetch_assoc()){ ?>
                                    <option value="<?php echo $pets['id']; ?>"><?php echo $pets['nome']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tutor *</label>
                            <select name="tutor" class="form-select" required>
                                <option value="">Selecione...</option>
                                <?php while($tutores = $resultadoTutores->fetch_assoc()){ ?>
                                    <option value="<?php echo $tutores['id']; ?>"><?php echo $tutores['nome']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Veterinário *</label>
                        <select name="veterinario" class="form-select" required>
                            <option value="">Selecione...</option>
                            <?php while($veterinarios = $resultadoVeterinarios->fetch_assoc()){ ?>
                                <option value="<?php echo $veterinarios['id']; ?>"><?php echo $veterinarios['nome']; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Serviço *</label>
                        <select name="servico" class="form-select" required>
                            <option value="">Selecione...</option>
                            <option value="Banho & Tosa">Banho & Tosa</option>
                            <option value="Apenas Banho">Apenas Banho</option>
                            <option value="Tosa Higiênica">Tosa Higiênica</option>
                            <option value="Consulta Veterinária">Consulta Veterinária</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label">Data e Hora de Início *</label>
                            <input type="datetime-local" id="data_hora" name="data_hora" class="form-control" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label">Duração (minutos)</label>
                            <select name="duracao" class="form-select">
                                <option value="30">30 min</option>
                                <option value="60" selected>1 hora</option>
                                <option value="90">1h 30min</option>
                                <option value="120">2 horas</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Observações</label>
                        <textarea name="observacoes" class="form-control" rows="2" placeholder="Alergias, temperamento, etc."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Agendar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<!-- Scripts do Calendário -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'pt-br',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        buttonText: {
            today:    'Hoje',
            month:    'Mês',
            week:     'Semana',
            day:      'Dia'
        },
        // Busca os agendamentos do arquivo PHP
        events: '../controllers/buscar_eventos.php',
        
        // Permite abrir a modal preenchendo a data ao clicar em um dia vago
        dateClick: function(info) {
            var modal = new bootstrap.Modal(document.getElementById('modalAgendamento'));
            
            // Ajusta o formato da data para o input datetime-local
            var dataSelecionada = info.dateStr;
            if(!dataSelecionada.includes('T')) {
                dataSelecionada += 'T09:00'; // Define horário padrão de 09:00 se clicar no mês
            }
            document.getElementById('data_hora').value = dataSelecionada.substring(0, 16);
            
            modal.show();
        },

        // Exibe detalhes ao clicar em um agendamento existente
        eventClick: function(info) {
            info.jsEvent.preventDefault();

            window.location.href = '../controllers/controller_agendamento.php?id=' + info.event.id;
        }
    });

    calendar.render();
});
</script>
<?php
    include_once('footer.php');
?>