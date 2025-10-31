<?php
require_once 'config.php';

$data_selecionada = isset($_GET['data']) ? $_GET['data'] : date('Y-m-d');
$tipo_filtro = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$busca_termo = isset($_GET['busca']) ? $_GET['busca'] : '';

$eventos = getEventosFiltrados($data_selecionada, $tipo_filtro !== '' ? $tipo_filtro : null, $busca_termo !== '' ? $busca_termo : null);
$pacientes = getPacientes();
$salas = getSalas();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Software para Consultas</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <h1 class="header-title">SOFTWARE PARA CONSULTAS</h1>
            <div class="header-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
        </div>
    </header>

    <!-- Barra de Ações -->
    <div class="action-bar">
        <div class="search-input-wrapper">
            <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" class="search-input" id="inputBusca" placeholder="Pesquisar" value="<?php echo htmlspecialchars($busca_termo); ?>">
        </div>
        <button class="btn-action btn-nova-sessao" id="btnNovaSessao">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Sessão
        </button>
        <button class="btn-action btn-filtro" id="btnFiltro">
            <img src="./assets/img/filtro.png" alt="Filtro" width="20" height="20">
        </button>
        <select class="filter-select-hidden" id="selectFiltro" style="display: none;">
            <option value="">Todos os tipos</option>
            <option value="atendimento" <?php echo $tipo_filtro === 'atendimento' ? 'selected' : ''; ?>>Atendimento</option>
            <option value="supervisao" <?php echo $tipo_filtro === 'supervisao' ? 'selected' : ''; ?>>Supervisão</option>
            <option value="reuniao" <?php echo $tipo_filtro === 'reuniao' ? 'selected' : ''; ?>>Reunião</option>
        </select>
    </div>

    <!-- Conteúdo Principal -->
    <main class="main-content">
        <div class="eventos-grid">
            <?php if (empty($eventos)): ?>
                <div class="no-events">
                    <p>Nenhum evento agendado para esta data.</p>
                </div>
            <?php else: ?>
                <?php foreach ($eventos as $evento): 
                    $cor = getCorPorTipo($evento['tipo']);
                    $tipoFormatado = formatarTipoEvento($evento['tipo']);
                    $horarioFormatado = formatarHorario($evento['horario']);
                ?>
                    <div class="evento-card" data-event-id="<?php echo $evento['id']; ?>">
                        <div class="evento-header">
                            <span class="evento-dot" style="background-color: <?php echo $cor; ?>"></span>
                            <div class="evento-menu-wrapper">
                                <button class="evento-menu" data-event-id="<?php echo $evento['id']; ?>">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="5" r="1"></circle>
                                        <circle cx="12" cy="12" r="1"></circle>
                                        <circle cx="12" cy="19" r="1"></circle>
                                    </svg>
                                </button>
                                <div class="evento-dropdown" id="dropdown-<?php echo $evento['id']; ?>">
                                    <a href="#" class="dropdown-item" data-action="editar" data-event-id="<?php echo $evento['id']; ?>">Editar</a>
                                    <a href="#" class="dropdown-item" data-action="excluir" data-event-id="<?php echo $evento['id']; ?>">Excluir</a>
                                    <a href="#" class="dropdown-item" data-action="visualizar" data-event-id="<?php echo $evento['id']; ?>">Ver Detalhes</a>
                                </div>
                            </div>
                        </div>
                        <div class="evento-content">
                            <h3 class="evento-tipo"><?php echo htmlspecialchars($tipoFormatado); ?></h3>
                            <p class="evento-info">
                                <strong>Horário:</strong> <?php echo htmlspecialchars($horarioFormatado); ?>
                            </p>
                            <p class="evento-info">
                                <strong>Paciente:</strong> <?php echo htmlspecialchars($evento['paciente_nome']); ?>
                            </p>
                            <p class="evento-info">
                                <strong>Local:</strong> <?php echo htmlspecialchars($evento['sala_nome']); ?>
                            </p>
                            <?php if (!empty($evento['observacoes'])): ?>
                                <p class="evento-observacoes">
                                    <?php echo htmlspecialchars($evento['observacoes']); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Modal de Nova Sessão -->
    <div class="modal" id="modalNovaSessao" style="display: none;">
        <div class="modal-content modal-large">
            <div class="modal-header">
                <h2>Nova Sessão</h2>
                <button class="modal-close" id="btnFecharModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formNovaSessao">
                    <div class="form-group">
                        <label for="tipo">Tipo de Sessão *</label>
                        <select id="tipo" name="tipo" class="form-control" required>
                            <option value="">Selecione o tipo</option>
                            <option value="atendimento">Atendimento</option>
                            <option value="supervisao">Supervisão</option>
                            <option value="reuniao">Reunião</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="paciente_id">Paciente *</label>
                        <select id="paciente_id" name="paciente_id" class="form-control" required>
                            <option value="">Selecione o paciente</option>
                            <?php foreach ($pacientes as $paciente): ?>
                                <option value="<?php echo $paciente['id']; ?>"><?php echo htmlspecialchars($paciente['nome']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="data_evento">Data *</label>
                            <input type="date" id="data_evento" name="data_evento" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="horario">Horário *</label>
                            <input type="time" id="horario" name="horario" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="sala_id">Sala *</label>
                        <select id="sala_id" name="sala_id" class="form-control" required>
                            <option value="">Selecione a sala</option>
                            <?php foreach ($salas as $sala): ?>
                                <option value="<?php echo $sala['id']; ?>"><?php echo htmlspecialchars($sala['nome']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="observacoes">Observações</label>
                        <textarea id="observacoes" name="observacoes" class="form-control" rows="3" placeholder="Observações sobre a sessão (opcional)"></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn-cancel" id="btnCancelar">Cancelar</button>
                        <button type="submit" class="btn-submit">Salvar Sessão</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Edição de Sessão -->
    <div class="modal" id="modalEditarSessao" style="display: none;">
        <div class="modal-content modal-large">
            <div class="modal-header">
                <h2>Editar Sessão</h2>
                <button class="modal-close" id="btnFecharModalEditar">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formEditarSessao">
                    <input type="hidden" id="evento_id_editar" name="evento_id">
                    <div class="form-group">
                        <label for="tipo_editar">Tipo de Sessão *</label>
                        <select id="tipo_editar" name="tipo" class="form-control" required>
                            <option value="">Selecione o tipo</option>
                            <option value="atendimento">Atendimento</option>
                            <option value="supervisao">Supervisão</option>
                            <option value="reuniao">Reunião</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="paciente_id_editar">Paciente *</label>
                        <select id="paciente_id_editar" name="paciente_id" class="form-control" required>
                            <option value="">Selecione o paciente</option>
                            <?php foreach ($pacientes as $paciente): ?>
                                <option value="<?php echo $paciente['id']; ?>"><?php echo htmlspecialchars($paciente['nome']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="data_evento_editar">Data *</label>
                            <input type="date" id="data_evento_editar" name="data_evento" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="horario_editar">Horário *</label>
                            <input type="time" id="horario_editar" name="horario" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="sala_id_editar">Sala *</label>
                        <select id="sala_id_editar" name="sala_id" class="form-control" required>
                            <option value="">Selecione a sala</option>
                            <?php foreach ($salas as $sala): ?>
                                <option value="<?php echo $sala['id']; ?>"><?php echo htmlspecialchars($sala['nome']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="observacoes_editar">Observações</label>
                        <textarea id="observacoes_editar" name="observacoes" class="form-control" rows="3" placeholder="Observações sobre a sessão (opcional)"></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn-cancel" id="btnCancelarEditar">Cancelar</button>
                        <button type="submit" class="btn-submit">Atualizar Sessão</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; <?php echo date('Y'); ?> Software para Consultas. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script src="./assets/js/script.js"></script>
</body>
</html>
