<?php
// Configuração de conexão com o banco de dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gestao_consultorio');

// Função para estabelecer conexão
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            die("Erro de conexão: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8mb4");
        return $conn;
    } catch (Exception $e) {
        die("Erro ao conectar ao banco de dados: " . $e->getMessage());
    }
}

// Função para obter eventos do banco de dados
function getEventos($data = null) {
    $conn = getDBConnection();
    
    if ($data === null) {
        $data = date('Y-m-d');
    }
    
    $stmt = $conn->prepare("
        SELECT 
            e.id,
            e.tipo,
            e.horario,
            e.observacoes,
            e.status,
            p.nome AS paciente_nome,
            s.nome AS sala_nome
        FROM eventos e
        INNER JOIN pacientes p ON e.paciente_id = p.id
        INNER JOIN salas s ON e.sala_id = s.id
        WHERE e.data_evento = ?
        ORDER BY e.horario ASC
    ");
    
    $stmt->bind_param("s", $data);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $eventos = [];
    while ($row = $result->fetch_assoc()) {
        $eventos[] = $row;
    }
    
    $stmt->close();
    $conn->close();
    
    return $eventos;
}

// Função para obter cor baseada no tipo de evento
function getCorPorTipo($tipo) {
    $cores = [
        'atendimento' => '#4CAF50', // Verde
        'supervisao' => '#2196F3',   // Azul
        'reuniao' => '#FFC107'       // Amarelo
    ];
    
    return $cores[$tipo] ?? '#757575'; // Cinza como padrão
}

// Função para formatar nome do tipo
function formatarTipoEvento($tipo) {
    $tipos = [
        'atendimento' => 'Atendimento',
        'supervisao' => 'Supervisão',
        'reuniao' => 'Reunião'
    ];
    
    return $tipos[$tipo] ?? ucfirst($tipo);
}

// Função para formatar horário
function formatarHorario($horario) {
    $horarioObj = DateTime::createFromFormat('H:i:s', $horario);
    if ($horarioObj) {
        return $horarioObj->format('H\hi');
    }
    return $horario;
}

// Função para obter todos os pacientes
function getPacientes() {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        SELECT id, nome 
        FROM pacientes 
        WHERE ativo = 1 
        ORDER BY nome ASC
    ");
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $pacientes = [];
    while ($row = $result->fetch_assoc()) {
        $pacientes[] = $row;
    }
    
    $stmt->close();
    $conn->close();
    
    return $pacientes;
}

// Função para obter todas as salas
function getSalas() {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        SELECT id, nome 
        FROM salas 
        WHERE ativo = 1 
        ORDER BY nome ASC
    ");
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $salas = [];
    while ($row = $result->fetch_assoc()) {
        $salas[] = $row;
    }
    
    $stmt->close();
    $conn->close();
    
    return $salas;
}

// Função para cadastrar novo evento
function cadastrarEvento($tipo, $paciente_id, $sala_id, $data_evento, $horario, $observacoes = '') {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        INSERT INTO eventos (tipo, paciente_id, sala_id, data_evento, horario, observacoes, status)
        VALUES (?, ?, ?, ?, ?, ?, 'agendado')
    ");
    
    $stmt->bind_param("siisss", $tipo, $paciente_id, $sala_id, $data_evento, $horario, $observacoes);
    
    if ($stmt->execute()) {
        $id = $conn->insert_id;
        $stmt->close();
        $conn->close();
        return ['success' => true, 'id' => $id];
    } else {
        $error = $stmt->error;
        $stmt->close();
        $conn->close();
        return ['success' => false, 'error' => $error];
    }
}

// Função para obter eventos com filtros e busca
function getEventosFiltrados($data = null, $tipo = null, $busca = null) {
    $conn = getDBConnection();
    
    if ($data === null) {
        $data = date('Y-m-d');
    }
    
    $where = "WHERE e.data_evento = ?";
    $params = [$data];
    $types = "s";
    
    if ($tipo !== null && $tipo !== '') {
        $where .= " AND e.tipo = ?";
        $params[] = $tipo;
        $types .= "s";
    }
    
    if ($busca !== null && $busca !== '') {
        $where .= " AND (p.nome LIKE ? OR s.nome LIKE ? OR e.observacoes LIKE ?)";
        $buscaParam = "%{$busca}%";
        $params[] = $buscaParam;
        $params[] = $buscaParam;
        $params[] = $buscaParam;
        $types .= "sss";
    }
    
    $sql = "
        SELECT 
            e.id,
            e.tipo,
            e.horario,
            e.observacoes,
            e.status,
            p.nome AS paciente_nome,
            s.nome AS sala_nome
        FROM eventos e
        INNER JOIN pacientes p ON e.paciente_id = p.id
        INNER JOIN salas s ON e.sala_id = s.id
        {$where}
        ORDER BY e.horario ASC
    ";
    
    $stmt = $conn->prepare($sql);
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $eventos = [];
    while ($row = $result->fetch_assoc()) {
        $eventos[] = $row;
    }
    
    $stmt->close();
    $conn->close();
    
    return $eventos;
}

// Função para obter um evento específico por ID
function getEventoPorId($evento_id) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        SELECT 
            e.id,
            e.tipo,
            e.horario,
            e.data_evento,
            e.observacoes,
            e.status,
            e.paciente_id,
            e.sala_id,
            p.nome AS paciente_nome,
            s.nome AS sala_nome
        FROM eventos e
        INNER JOIN pacientes p ON e.paciente_id = p.id
        INNER JOIN salas s ON e.sala_id = s.id
        WHERE e.id = ?
    ");
    
    $stmt->bind_param("i", $evento_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $evento = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    
    return $evento;
}

// Função para atualizar um evento
function atualizarEvento($evento_id, $tipo, $paciente_id, $sala_id, $data_evento, $horario, $observacoes = '') {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        UPDATE eventos 
        SET tipo = ?, paciente_id = ?, sala_id = ?, data_evento = ?, horario = ?, observacoes = ?
        WHERE id = ?
    ");
    
    $stmt->bind_param("siisssi", $tipo, $paciente_id, $sala_id, $data_evento, $horario, $observacoes, $evento_id);
    
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return ['success' => true];
    } else {
        $error = $stmt->error;
        $stmt->close();
        $conn->close();
        return ['success' => false, 'error' => $error];
    }
}

// Função para excluir um evento
function excluirEvento($evento_id) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("DELETE FROM eventos WHERE id = ?");
    
    $stmt->bind_param("i", $evento_id);
    
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return ['success' => true];
    } else {
        $error = $stmt->error;
        $stmt->close();
        $conn->close();
        return ['success' => false, 'error' => $error];
    }
}
?>
