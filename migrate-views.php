<?php
/**
 * Script de migração de views do news.json para views.json
 * Execute este script UMA VEZ para migrar os dados existentes
 */

require_once 'includes/config.php';

echo "=== Migração de Views ===\n\n";

// Carregar notícias
$newsFile = 'data/news.json';
if (!file_exists($newsFile)) {
    die("Erro: arquivo news.json não encontrado\n");
}

$newsContent = file_get_contents($newsFile);
$allNews = json_decode($newsContent, true);

if (!is_array($allNews)) {
    die("Erro: news.json inválido\n");
}

// Coletar views
$views = [];
$totalViews = 0;
$newsCount = 0;

foreach ($allNews as $news) {
    if (isset($news['id']) && isset($news['views']) && $news['views'] > 0) {
        $views[$news['id']] = (int)$news['views'];
        $totalViews += $news['views'];
        $newsCount++;
    }
}

echo "Encontradas {$newsCount} notícias com views\n";
echo "Total de views: {$totalViews}\n\n";

// Salvar em views.json
$viewsFile = 'data/views.json';
$existingViews = [];

if (file_exists($viewsFile)) {
    $existingContent = file_get_contents($viewsFile);
    $existingViews = json_decode($existingContent, true) ?: [];
    echo "Views.json já existe com " . count($existingViews) . " entradas\n";
}

// Mesclar views (manter o maior valor se houver conflito)
foreach ($views as $id => $count) {
    if (!isset($existingViews[$id]) || $existingViews[$id] < $count) {
        $existingViews[$id] = $count;
    }
}

// Salvar com file locking
if (writeJsonSafe($viewsFile, $existingViews)) {
    echo "\n✓ Migração concluída com sucesso!\n";
    echo "Total de entradas em views.json: " . count($existingViews) . "\n";

    echo "\nAVISO: As views foram migradas para views.json\n";
    echo "O sistema agora usa este arquivo separado para evitar race conditions.\n";
    echo "Você pode executar este script novamente caso adicione notícias antigas.\n";
} else {
    echo "\n✗ Erro ao salvar views.json\n";
}

echo "\n=== Fim da migração ===\n";
?>
