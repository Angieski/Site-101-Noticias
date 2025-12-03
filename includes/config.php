<?php
/**
 * Configurações do Sistema - 101 Notícias
 */

// Limite máximo de notícias no sistema
// Quando este limite for atingido, as notícias mais antigas serão automaticamente removidas
// para manter a performance do servidor e evitar sobrecarga do banco JSON
define('MAX_NEWS_LIMIT', 250);

// Configurações de paginação
define('NEWS_PER_PAGE_ADMIN', 10);
define('NEWS_PER_PAGE_FRONTEND', 6);
define('NEWS_PER_PAGE_CATEGORY', 12);

// Configurações de upload
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Configurações de cache e performance
define('ENABLE_AUTO_CLEANUP', true); // Habilita limpeza automática ao atingir o limite
define('CLEANUP_IMAGES', true);      // Remove imagens das notícias excluídas automaticamente

// Configurações de backup
define('ENABLE_AUTO_BACKUP', true);   // Habilita backup automático antes de salvar
define('MAX_BACKUPS', 10);            // Máximo de backups a manter (30 dias)
define('BACKUP_COMPRESSION', true);   // Compactar backups antigos

// Avisos de limite no dashboard
define('WARNING_THRESHOLD', 75);     // % para mostrar aviso de uso moderado
define('CRITICAL_THRESHOLD', 90);    // % para mostrar aviso crítico

// Configurações do sistema
define('SITE_NAME', '101 Noticias');
define('ADMIN_USERNAME', '101admin');
define('ADMIN_PASSWORD', '101senha');

// Configuração de URL base
// Para localhost: '/noticiasvale/'
// Para servidor na raiz: '/'
// Para servidor em subdiretório: '/nome-do-diretorio/'
if (!defined('BASE_URL')) {
    // Auto-detectar o caminho base
    $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
    if ($scriptPath === '/' || $scriptPath === '\\') {
        define('BASE_URL', '/');
    } else {
        define('BASE_URL', rtrim($scriptPath, '/\\') . '/');
    }
}

/**
 * Função para obter configurações de forma segura
 */
function getConfig($key, $default = null) {
    return defined($key) ? constant($key) : $default;
}

/**
 * Função para obter URL completa de um arquivo
 */
function getAssetUrl($path) {
    $baseUrl = defined('BASE_URL') ? BASE_URL : '/';
    // Remove barra inicial se existir no path
    $path = ltrim($path, '/');
    return $baseUrl . $path;
}

/**
 * Verificar se o limite de notícias foi atingido
 */
function isNewsLimitReached($currentCount) {
    return $currentCount >= getConfig('MAX_NEWS_LIMIT', 100);
}

/**
 * Calcular percentual de uso do limite
 */
function getNewsUsagePercentage($currentCount) {
    $maxLimit = getConfig('MAX_NEWS_LIMIT', 100);
    return round(($currentCount / $maxLimit) * 100, 1);
}

/**
 * Verificar se deve mostrar aviso no dashboard
 */
function shouldShowWarning($currentCount) {
    $percentage = getNewsUsagePercentage($currentCount);
    return $percentage >= getConfig('WARNING_THRESHOLD', 75);
}

/**
 * Verificar se está em estado crítico
 */
function isCriticalUsage($currentCount) {
    $percentage = getNewsUsagePercentage($currentCount);
    return $percentage >= getConfig('CRITICAL_THRESHOLD', 90);
}

/**
 * Criar backup do arquivo news.json
 */
function createNewsBackup($newsFile = '../data/news.json') {
    if (!getConfig('ENABLE_AUTO_BACKUP', true)) {
        return false;
    }

    // Verificar se arquivo existe
    if (!file_exists($newsFile)) {
        return false;
    }

    // Criar diretório de backup se não existir
    $backupDir = dirname($newsFile) . '/backups';
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0777, true);
    }

    // Nome do backup com timestamp
    $timestamp = date('Y-m-d_H-i-s');
    $backupFile = $backupDir . '/news_backup_' . $timestamp . '.json';

    // Copiar arquivo
    if (copy($newsFile, $backupFile)) {
        // Limpar backups antigos
        cleanOldBackups($backupDir);
        return $backupFile;
    }

    return false;
}

/**
 * Limpar backups antigos mantendo apenas os mais recentes
 */
function cleanOldBackups($backupDir) {
    $maxBackups = getConfig('MAX_BACKUPS', 30);

    // Listar todos os backups
    $backups = glob($backupDir . '/news_backup_*.json');

    // Ordenar por data de modificação (mais recente primeiro)
    usort($backups, function($a, $b) {
        return filemtime($b) - filemtime($a);
    });

    // Remover backups excedentes
    if (count($backups) > $maxBackups) {
        $toDelete = array_slice($backups, $maxBackups);
        foreach ($toDelete as $file) {
            unlink($file);
        }
    }
}

/**
 * Restaurar backup mais recente
 */
function restoreLatestBackup($newsFile = '../data/news.json') {
    $backupDir = dirname($newsFile) . '/backups';

    // Listar todos os backups
    $backups = glob($backupDir . '/news_backup_*.json');

    if (empty($backups)) {
        return false;
    }

    // Ordenar por data de modificação (mais recente primeiro)
    usort($backups, function($a, $b) {
        return filemtime($b) - filemtime($a);
    });

    // Restaurar o mais recente
    $latestBackup = $backups[0];

    if (copy($latestBackup, $newsFile)) {
        return $latestBackup;
    }

    return false;
}

/**
 * Validar integridade do arquivo JSON
 */
function validateJsonFile($file) {
    if (!file_exists($file)) {
        return false;
    }

    $content = file_get_contents($file);
    $data = json_decode($content, true);

    // Verificar se é um array válido
    if (!is_array($data)) {
        return false;
    }

    // Verificar se não está vazio (pelo menos deve ter estrutura básica)
    return true;
}

/**
 * Salvar news.json com backup automático e validação
 */
function saveNewsWithBackup($news, $newsFile = '../data/news.json') {
    // Criar backup antes de salvar
    if (file_exists($newsFile)) {
        createNewsBackup($newsFile);
    }

    // Salvar novo conteúdo COM LOCK_EX para evitar race conditions
    $jsonContent = json_encode($news, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    if (file_put_contents($newsFile, $jsonContent, LOCK_EX)) {
        // Validar arquivo salvo
        if (validateJsonFile($newsFile)) {
            return true;
        } else {
            // Se arquivo salvo está corrompido, restaurar backup
            restoreLatestBackup($newsFile);
            return false;
        }
    }

    return false;
}

/**
 * Incrementar views de uma notícia de forma segura
 * Usa arquivo separado para evitar race conditions no news.json principal
 */
function incrementNewsViews($newsId) {
    $viewsFile = __DIR__ . '/../data/views.json';
    $maxRetries = 3;
    $retryDelay = 10000; // 10ms em microsegundos

    for ($attempt = 0; $attempt < $maxRetries; $attempt++) {
        // Abrir arquivo para leitura/escrita com lock exclusivo
        $fp = fopen($viewsFile, 'c+');

        if ($fp === false) {
            if ($attempt < $maxRetries - 1) {
                usleep($retryDelay);
                continue;
            }
            return false;
        }

        // Tentar obter lock exclusivo com timeout
        if (flock($fp, LOCK_EX)) {
            // Ler conteúdo atual
            $content = stream_get_contents($fp);
            $views = $content ? json_decode($content, true) : [];

            if (!is_array($views)) {
                $views = [];
            }

            // Incrementar view
            $views[$newsId] = ($views[$newsId] ?? 0) + 1;

            // Voltar ao início do arquivo e truncar
            rewind($fp);
            ftruncate($fp, 0);

            // Escrever novo conteúdo
            fwrite($fp, json_encode($views, JSON_PRETTY_PRINT));

            // Liberar lock
            flock($fp, LOCK_UN);
            fclose($fp);

            return $views[$newsId];
        }

        fclose($fp);

        // Se não conseguiu lock, espera e tenta novamente
        if ($attempt < $maxRetries - 1) {
            usleep($retryDelay);
        }
    }

    return false;
}

/**
 * Obter views de uma notícia
 */
function getNewsViews($newsId) {
    $viewsFile = __DIR__ . '/../data/views.json';

    if (!file_exists($viewsFile)) {
        return 0;
    }

    $content = file_get_contents($viewsFile);
    $views = $content ? json_decode($content, true) : [];

    if (!is_array($views)) {
        return 0;
    }

    return $views[$newsId] ?? 0;
}

/**
 * Obter todas as views
 */
function getAllNewsViews() {
    $viewsFile = __DIR__ . '/../data/views.json';

    if (!file_exists($viewsFile)) {
        return [];
    }

    $content = file_get_contents($viewsFile);
    $views = $content ? json_decode($content, true) : [];

    return is_array($views) ? $views : [];
}

/**
 * Escrever JSON de forma segura com file locking
 */
function writeJsonSafe($file, $data, $prettyPrint = true) {
    $flags = LOCK_EX;
    $options = JSON_UNESCAPED_UNICODE;

    if ($prettyPrint) {
        $options |= JSON_PRETTY_PRINT;
    }

    $jsonContent = json_encode($data, $options);

    return file_put_contents($file, $jsonContent, $flags) !== false;
}
?>