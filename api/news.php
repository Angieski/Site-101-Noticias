<?php
// API para fornecer notícias em formato JSON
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

// Função para gerar URL da notícia
function getNewsUrl($id, $slug, $baseUrl) {
    return $baseUrl . '/news.php?id=' . $id;
}

// Obter URL base do site
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$baseUrl = $protocol . '://' . $_SERVER['HTTP_HOST'] . dirname(dirname($_SERVER['REQUEST_URI']));

// Parâmetros da API
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$category = isset($_GET['category']) ? $_GET['category'] : null;
$featured = isset($_GET['featured']) ? (bool)$_GET['featured'] : null;

try {
    // Carregar todas as notícias
    $allNews = loadNews();

    // Filtrar por categoria se especificado
    if ($category && $category !== 'Todas') {
        $allNews = array_filter($allNews, function($news) use ($category) {
            return $news['category'] === $category;
        });
    }

    // Filtrar por featured se especificado
    if ($featured !== null) {
        $allNews = array_filter($allNews, function($news) use ($featured) {
            return (bool)($news['featured'] ?? false) === $featured;
        });
    }

    // Aplicar paginação
    $totalNews = count($allNews);
    $allNews = array_slice($allNews, $offset, $limit);

    // Formatar dados para API
    $apiNews = array_map(function($news) use ($baseUrl) {
        $formattedNews = [
            'id' => $news['id'],
            'title' => $news['title'],
            'content' => $news['content'],
            'excerpt' => $news['excerpt'],
            'category' => $news['category'],
            'author' => $news['author'],
            'featured' => (bool)($news['featured'] ?? false),
            'views' => (int)getNewsViews($news['id']),
            'created_at' => $news['created_at'],
            'updated_at' => $news['updated_at'],
            'slug' => $news['slug'],
            'url' => getNewsUrl($news['id'], $news['slug'], $baseUrl),
            'images' => []
        ];

        // Adicionar informações das imagens
        if (!empty($news['images']) && is_array($news['images'])) {
            foreach ($news['images'] as $image) {
                $formattedNews['images'][] = [
                    'filename' => $image['filename'],
                    'original_name' => $image['original_name'],
                    'url' => getImageUrl($image['filename'], $baseUrl),
                    'size' => (int)($image['size'] ?? 0),
                    'type' => $image['type']
                ];
            }
        }

        return $formattedNews;
    }, $allNews);

    // Resposta da API
    $response = [
        'status' => 'success',
        'data' => [
            'news' => array_values($apiNews),
            'pagination' => [
                'total' => $totalNews,
                'limit' => $limit,
                'offset' => $offset,
                'current_page' => floor($offset / $limit) + 1,
                'total_pages' => ceil($totalNews / $limit)
            ]
        ],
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