<?php
/**
 * Gerador de imagens otimizadas para Open Graph (WhatsApp/Facebook)
 * Cria versões redimensionadas e comprimidas das imagens
 */

if (!isset($_GET['img'])) {
    http_response_code(400);
    die('Imagem não especificada');
}

$originalImage = 'uploads/' . basename($_GET['img']);

if (!file_exists($originalImage)) {
    http_response_code(404);
    die('Imagem não encontrada');
}

// Verificar tipo de imagem
$imageInfo = getimagesize($originalImage);
if ($imageInfo === false) {
    http_response_code(400);
    die('Arquivo inválido');
}

$mimeType = $imageInfo['mime'];
$width = $imageInfo[0];
$height = $imageInfo[1];

// Criar diretório de cache se não existir
$cacheDir = 'uploads/og-cache';
if (!file_exists($cacheDir)) {
    mkdir($cacheDir, 0755, true);
}

// Nome do arquivo em cache
$cacheFile = $cacheDir . '/' . pathinfo($originalImage, PATHINFO_FILENAME) . '_og.jpg';

// Se cache existe e é mais recente que original, usar cache
if (file_exists($cacheFile) && filemtime($cacheFile) >= filemtime($originalImage)) {
    header('Content-Type: image/jpeg');
    header('Cache-Control: public, max-age=31536000');
    readfile($cacheFile);
    exit;
}

// Dimensões alvo (WhatsApp recomenda 1200x630)
$targetWidth = 1200;
$targetHeight = 630;

// Calcular proporção
$ratio = min($targetWidth / $width, $targetHeight / $height);

// Se imagem é menor que o alvo, não redimensionar
if ($ratio >= 1) {
    header('Content-Type: ' . $mimeType);
    header('Cache-Control: public, max-age=31536000');
    readfile($originalImage);
    exit;
}

// Novas dimensões
$newWidth = (int)($width * $ratio);
$newHeight = (int)($height * $ratio);

// Criar imagem a partir do original
switch ($mimeType) {
    case 'image/jpeg':
        $source = imagecreatefromjpeg($originalImage);
        break;
    case 'image/png':
        $source = imagecreatefrompng($originalImage);
        break;
    case 'image/gif':
        $source = imagecreatefromgif($originalImage);
        break;
    case 'image/webp':
        $source = imagecreatefromwebp($originalImage);
        break;
    default:
        http_response_code(400);
        die('Formato de imagem não suportado');
}

if ($source === false) {
    http_response_code(500);
    die('Erro ao processar imagem');
}

// Criar nova imagem redimensionada
$destination = imagecreatetruecolor($newWidth, $newHeight);

// Preservar transparência para PNG
if ($mimeType === 'image/png') {
    imagealphablending($destination, false);
    imagesavealpha($destination, true);
    $transparent = imagecolorallocatealpha($destination, 255, 255, 255, 127);
    imagefilledrectangle($destination, 0, 0, $newWidth, $newHeight, $transparent);
}

// Redimensionar com alta qualidade
imagecopyresampled($destination, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

// Salvar no cache como JPEG com compressão otimizada (85% de qualidade)
imagejpeg($destination, $cacheFile, 85);

// Liberar memória
imagedestroy($source);
imagedestroy($destination);

// Enviar imagem otimizada
header('Content-Type: image/jpeg');
header('Cache-Control: public, max-age=31536000');
readfile($cacheFile);
exit;
