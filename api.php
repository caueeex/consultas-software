<?php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

switch ($action) {
    case 'cadastrar_evento':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipo = isset($_POST['tipo']) ? $_POST['tipo'] : '';
            $paciente_id = isset($_POST['paciente_id']) ? intval($_POST['paciente_id']) : 0;
            $sala_id = isset($_POST['sala_id']) ? intval($_POST['sala_id']) : 0;
            $data_evento = isset($_POST['data_evento']) ? $_POST['data_evento'] : date('Y-m-d');
            $horario = isset($_POST['horario']) ? $_POST['horario'] : '';
            $observacoes = isset($_POST['observacoes']) ? $_POST['observacoes'] : '';
            
            if (empty($tipo) || $paciente_id <= 0 || $sala_id <= 0 || empty($horario)) {
                echo json_encode(['success' => false, 'message' => 'Todos os campos obrigatórios devem ser preenchidos.']);
                exit;
            }
            
            $result = cadastrarEvento($tipo, $paciente_id, $sala_id, $data_evento, $horario, $observacoes);
            
            if ($result['success']) {
                echo json_encode(['success' => true, 'message' => 'Evento cadastrado com sucesso!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erro ao cadastrar evento: ' . $result['error']]);
            }
        }
        break;
        
    case 'buscar_pacientes':
        $pacientes = getPacientes();
        echo json_encode(['success' => true, 'pacientes' => $pacientes]);
        break;
        
    case 'buscar_salas':
        $salas = getSalas();
        echo json_encode(['success' => true, 'salas' => $salas]);
        break;
        
    case 'buscar_eventos':
        $data = isset($_GET['data']) ? $_GET['data'] : date('Y-m-d');
        $tipo = isset($_GET['tipo']) ? $_GET['tipo'] : null;
        $busca = isset($_GET['busca']) ? $_GET['busca'] : null;
        
        $eventos = getEventosFiltrados($data, $tipo, $busca);
        
        // Formatar eventos para o frontend
        $eventosFormatados = [];
        foreach ($eventos as $evento) {
            $cor = getCorPorTipo($evento['tipo']);
            $tipoFormatado = formatarTipoEvento($evento['tipo']);
            $horarioFormatado = formatarHorario($evento['horario']);
            
            $eventosFormatados[] = [
                'id' => $evento['id'],
                'tipo' => $evento['tipo'],
                'tipoFormatado' => $tipoFormatado,
                'horario' => $horarioFormatado,
                'paciente' => $evento['paciente_nome'],
                'sala' => $evento['sala_nome'],
                'observacoes' => $evento['observacoes'],
                'cor' => $cor
            ];
        }
        
        echo json_encode(['success' => true, 'eventos' => $eventosFormatados]);
        break;
        
    case 'buscar_evento':
        if (isset($_GET['id'])) {
            $evento_id = intval($_GET['id']);
            $evento = getEventoPorId($evento_id);
            
            if ($evento) {
                echo json_encode(['success' => true, 'evento' => $evento]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Evento não encontrado.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'ID do evento não fornecido.']);
        }
        break;
        
    case 'editar_evento':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $evento_id = isset($_POST['evento_id']) ? intval($_POST['evento_id']) : 0;
            $tipo = isset($_POST['tipo']) ? $_POST['tipo'] : '';
            $paciente_id = isset($_POST['paciente_id']) ? intval($_POST['paciente_id']) : 0;
            $sala_id = isset($_POST['sala_id']) ? intval($_POST['sala_id']) : 0;
            $data_evento = isset($_POST['data_evento']) ? $_POST['data_evento'] : date('Y-m-d');
            $horario = isset($_POST['horario']) ? $_POST['horario'] : '';
            $observacoes = isset($_POST['observacoes']) ? $_POST['observacoes'] : '';
            
            if ($evento_id <= 0 || empty($tipo) || $paciente_id <= 0 || $sala_id <= 0 || empty($horario)) {
                echo json_encode(['success' => false, 'message' => 'Todos os campos obrigatórios devem ser preenchidos.']);
                exit;
            }
            
            $result = atualizarEvento($evento_id, $tipo, $paciente_id, $sala_id, $data_evento, $horario, $observacoes);
            
            if ($result['success']) {
                echo json_encode(['success' => true, 'message' => 'Evento atualizado com sucesso!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erro ao atualizar evento: ' . $result['error']]);
            }
        }
        break;
        
    case 'excluir_evento':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $evento_id = isset($_POST['evento_id']) ? intval($_POST['evento_id']) : 0;
            
            if ($evento_id <= 0) {
                echo json_encode(['success' => false, 'message' => 'ID do evento inválido.']);
                exit;
            }
            
            $result = excluirEvento($evento_id);
            
            if ($result['success']) {
                echo json_encode(['success' => true, 'message' => 'Evento excluído com sucesso!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erro ao excluir evento: ' . $result['error']]);
            }
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Ação não reconhecida.']);
        break;
}
?>
