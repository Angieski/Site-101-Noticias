<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Get search query
$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($query)) {
    echo json_encode(['results' => [], 'message' => 'Digite uma palavra-chave para buscar']);
    exit;
}

if (strlen($query) < 2) {
    echo json_encode(['results' => [], 'message' => 'Digite pelo menos 2 caracteres']);
    exit;
}

// Load news data
$newsFile = __DIR__ . '/data/news.json';
if (!file_exists($newsFile)) {
    echo json_encode(['results' => [], 'message' => 'Dados de notícias não encontrados']);
    exit;
}

$newsData = json_decode(file_get_contents($newsFile), true);
if (!$newsData) {
    echo json_encode(['results' => [], 'message' => 'Erro ao carregar notícias']);
    exit;
}

// Search function
function searchNews($news, $query) {
    $results = [];
    $query = strtolower($query);
    
    foreach ($news as $article) {
        $score = 0;
        $highlights = [];
        
        // Search in title (highest priority)
        if (stripos($article['title'], $query) !== false) {
            $score += 10;
            $highlights[] = 'title';
        }
        
        // Search in excerpt (medium priority)
        if (stripos($article['excerpt'], $query) !== false) {
            $score += 5;
            $highlights[] = 'excerpt';
        }
        
        // Search in content (lower priority)
        $content = strip_tags($article['content']);
        if (stripos($content, $query) !== false) {
            $score += 2;
            $highlights[] = 'content';
        }
        
        // Search in category
        if (stripos($article['category'], $query) !== false) {
            $score += 3;
            $highlights[] = 'category';
        }
        
        // Search in author
        if (stripos($article['author'], $query) !== false) {
            $score += 1;
            $highlights[] = 'author';
        }
        
        // If found in any field, add to results
        if ($score > 0) {
            $article['search_score'] = $score;
            $article['highlights'] = $highlights;
            $article['highlighted_title'] = highlightText($article['title'], $query);
            $article['highlighted_excerpt'] = highlightText($article['excerpt'], $query);
            $results[] = $article;
        }
    }
    
    // Sort by relevance score (highest first)
    usort($results, function($a, $b) {
        return $b['search_score'] - $a['search_score'];
    });
    
    return $results;
}

// Function to highlight search terms
function highlightText($text, $query) {
    return preg_replace('/(' . preg_quote($query, '/') . ')/i', '<mark>$1</mark>', $text);
}

// Perform search
$results = searchNews($newsData, $query);

// Prepare response
$response = [
    'query' => $query,
    'total' => count($results),
    'results' => array_slice($results, 0, 10), // Limit to 10 results
    'message' => count($results) > 0 ? 
        count($results) . ' resultado(s) encontrado(s)' : 
        'Nenhuma notícia encontrada para "' . htmlspecialchars($query) . '"'
];

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>