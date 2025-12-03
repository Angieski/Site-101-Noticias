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

// Avisos de limite no dashboard
define('WARNING_THRESHOLD', 75);     // % para mostrar aviso de uso moderado
define('CRITICAL_THRESHOLD', 90);    // % para mostrar aviso crítico

// Configurações do sistema
define('SITE_NAME', '101 Noticias');
define('ADMIN_USERNAME', '101admin');
define('ADMIN_PASSWORD', '101senha');

/**
 * Função para obter configurações de forma segura
 */
function getConfig($key, $default = null) {
    return defined($key) ? constant($key) : $default;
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
?>