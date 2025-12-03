<?php
// API para obter uma notícia específica
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Incluir configurações
require_once '../includes/config.php';

// Função para carregar notícias do arquivo JSON
function loadNews() {
    $newsFile = '../data/news.json';
    if (file_exists($newsFile)) {
        $content = file_get_contents($newsFile);
        return json_decode($content, true) ?: [];
    }
    return [];
}

// Função para formatar URL da imagem
function getImageUrl($filename, $baseUrl) {
    if (!empty($filename)) {
        return $baseUrl . '/uploads/' . $filename;
    }
    return null;
}

// Obter URL base do site
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$baseUrl = $protocol . '://' . $_SERVER['HTTP_HOST'] . dirname(dirname($_SERVER['REQUEST_URI']));

// Verificar se o ID foi fornecido
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'ID da notícia é obrigatório',
        'usage' => 'Use: /api/news-single.php?id=ID_DA_NOTICIA'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // Carregar todas as notícias
    $allNews = loadNews();

    // Encontrar a notícia específica
    $targetNews = null;
    foreach ($allNews as $news) {
        if ($news['id'] === $id) {
            $targetNews = $news;
            break;
        }
    }

    if (!$targetNews) {
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'message' => 'Notícia não encontrada'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Formatar dados para API
    $formattedNews = [
        'id' => $targetNews['id'],
        'title' => $targetNews['title'],
        'content' => $targetNews['content'],
        'excerpt' => $targetNews['excerpt'],
        'category' => $targetNews['category'],
        'author' => $targetNews['author'],
        'featured' => (bool)($targetNews['featured'] ?? false),
        'views' => (int)getNewsViews($targetNews['id']),
        'created_at' => $targetNews['created_at'],
        'updated_at' => $targetNews['updated_at'],
        'slug' => $targetNews['slug'],
        'url' => $baseUrl . '/news.php?id=' . $targetNews['id'],
        'images' => []
    ];

    // Adicionar informações das imagens
    if (!empty($targetNews['images']) && is_array($targetNews['images'])) {
        foreach ($targetNews['images'] as $image) {
            $formattedNews['images'][] = [
                'filename' => $image['filename'],
                'original_name' => $image['original_name'],
                'url' => getImageUrl($image['filename'], $baseUrl),
                'size' => (int)($image['size'] ?? 0),
                'type' => $image['type']
            ];
        }
    }

    // Resposta da API
    $response = [
        'status' => 'success',
        'data' => $formattedNews,
        'meta' => [
            'site_name' => '101 Noticias',
            'site_url' => $baseUrl,
            'api_version' => '1.0',
            'timestamp' => date('c')
        ]
    ];

    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro interno do servidor',
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
?>