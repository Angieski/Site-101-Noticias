<?php
session_start();
header('Content-Type: application/json');

// Verificar se está logado
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Não autorizado']);
    exit;
}

// Carregar funções de configuração e backup
require_once '../includes/config.php';

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

$id = $_POST['id'] ?? null;

if ($id === null) {
    echo json_encode(['success' => false, 'message' => 'ID da notícia não fornecido']);
    exit;
}

try {
    // Carregar notícias existentes
    $newsFile = '../data/news.json';
    
    if (!file_exists($newsFile)) {
        echo json_encode(['success' => false, 'message' => 'Arquivo de notícias não encontrado']);
        exit;
    }
    
    $content = file_get_contents($newsFile);
    $news = json_decode($content, true) ?: [];
    
    // Verificar se o ID existe
    if (!isset($news[$id])) {
        echo json_encode(['success' => false, 'message' => 'Notícia não encontrada']);
        exit;
    }
    
    // Obter a notícia antes de excluir para acessar as imagens
    $newsToDelete = $news[$id];
    
    // Excluir imagens associadas da pasta uploads
    if (!empty($newsToDelete['images'])) {
        foreach ($newsToDelete['images'] as $image) {
            $imagePath = '../uploads/' . $image['filename'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    }
    
    // Remover a notícia
    array_splice($news, $id, 1);
    
    // Salvar o arquivo atualizado com backup automático
    if (saveNewsWithBackup($news, $newsFile)) {
        echo json_encode(['success' => true, 'message' => 'Notícia excluída com sucesso']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao salvar alterações']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro interno: ' . $e->getMessage()]);
}
?>