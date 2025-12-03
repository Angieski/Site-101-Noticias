<?php
// Incluir configurações com funções de views seguras
require_once 'includes/config.php';

// Função para carregar notícias do arquivo JSON
function loadNews() {
    $newsFile = 'data/news.json';
    if (file_exists($newsFile)) {
        $content = file_get_contents($newsFile);
        return json_decode($content, true) ?: [];
    }
    return [];
}

// Função para formatar data em português
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);

    if ($time < 60) return 'Agora';
    if ($time < 3600) return floor($time/60) . ' minutos atrás';
    if ($time < 86400) return floor($time/3600) . ' horas atrás';
    if ($time < 2592000) return floor($time/86400) . ' dias atrás';

    return date('d/m/Y \à\s H:i', strtotime($datetime));
}

// Obter ID ou slug da notícia
$newsId = $_GET['id'] ?? null;
$slug = $_GET['slug'] ?? null;

if (!$newsId && !$slug) {
    header('Location: index.php');
    exit;
}

// Carregar notícias
$allNews = loadNews();
$currentNews = null;
$newsIndex = null;

// Encontrar a notícia
foreach ($allNews as $index => $news) {
    if (($newsId && $news['id'] === $newsId) || ($slug && $news['slug'] === $slug)) {
        $currentNews = $news;
        $newsIndex = $index;
        break;
    }
}

if (!$currentNews) {
    header('Location: index.php');
    exit;
}

// Incrementar views usando sistema separado e seguro
// Isso evita race conditions ao escrever no news.json principal
incrementNewsViews($currentNews['id']);

// Obter total de views para exibição
$currentNews['views'] = getNewsViews($currentNews['id']);

// Notícias relacionadas (mesma categoria, excluindo a atual)
$relatedNews = array_filter($allNews, function($news) use ($currentNews) {
    return $news['category'] === $currentNews['category'] && $news['id'] !== $currentNews['id'];
});
$relatedNews = array_slice($relatedNews, 0, 3);

// Carregar banners horizontais
function loadHorizontalBanners() {
    $bannersFile = 'data/banners.json';
    if (file_exists($bannersFile)) {
        $content = file_get_contents($bannersFile);
        $banners = json_decode($content, true) ?: [];
        // Filtrar apenas banners horizontais ativos e ordenar por ordem
        $activeBanners = array_filter($banners, function($banner) {
            return isset($banner['active']) && $banner['active'] == 1
                   && (!isset($banner['type']) || $banner['type'] === 'horizontal');
        });
        usort($activeBanners, function($a, $b) {
            return ($a['order'] ?? 999) - ($b['order'] ?? 999);
        });
        return array_values($activeBanners); // Reindexar
    }
    return [];
}

$horizontalBanners = loadHorizontalBanners();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo htmlspecialchars($currentNews['title']); ?> - 101 Noticias</title>
    <meta name="description" content="<?php echo htmlspecialchars($currentNews['excerpt']); ?>">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:locale" content="pt_BR">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($currentNews['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($currentNews['excerpt']); ?>">
    <?php if (!empty($currentNews['images'])):
        // Sempre forçar HTTPS para WhatsApp
        $protocol = 'https';
        $host = $_SERVER['HTTP_HOST'];

        // Detectar diretório base automaticamente
        $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
        $baseDir = ($scriptDir === '/' || $scriptDir === '\\') ? '' : $scriptDir;

        // Usar imagem otimizada para Open Graph (reduz tamanho para WhatsApp)
        $ogImagePath = $baseDir . '/og-image.php?img=' . urlencode($currentNews['images'][0]['filename']);
        $imageUrl = $protocol . '://' . $host . $ogImagePath;

        // URL da imagem original para fallback
        $imagePath = $baseDir . '/uploads/' . $currentNews['images'][0]['filename'];
        $imageUrlOriginal = $protocol . '://' . $host . $imagePath;

        // Obter informações da imagem original
        $imageFile = 'uploads/' . $currentNews['images'][0]['filename'];
        $imageSize = 0;
        $originalWidth = 1200;
        $originalHeight = 630;

        if (file_exists($imageFile)) {
            $imageInfo = @getimagesize($imageFile);
            if ($imageInfo !== false) {
                $originalWidth = $imageInfo[0];
                $originalHeight = $imageInfo[1];
            }
            $imageSize = filesize($imageFile);
        }

        // Calcular dimensões otimizadas (máximo 1200x630)
        $ratio = min(1200 / $originalWidth, 630 / $originalHeight);
        if ($ratio < 1) {
            $imageWidth = (int)($originalWidth * $ratio);
            $imageHeight = (int)($originalHeight * $ratio);
        } else {
            $imageWidth = $originalWidth;
            $imageHeight = $originalHeight;
        }

        // Tipo MIME sempre JPEG para imagem otimizada
        $imageMimeType = 'image/jpeg';
    ?>
    <meta property="og:image" content="<?php echo $imageUrl; ?>">
    <meta property="og:image:secure_url" content="<?php echo $imageUrl; ?>">
    <meta property="og:image:type" content="<?php echo $imageMimeType; ?>">
    <meta property="og:image:width" content="<?php echo $imageWidth; ?>">
    <meta property="og:image:height" content="<?php echo $imageHeight; ?>">
    <meta property="og:image:alt" content="<?php echo htmlspecialchars($currentNews['title']); ?>">
    <!-- DEBUG: OG Image URL (optimized) = <?php echo $imageUrl; ?> -->
    <!-- DEBUG: Original image size = <?php echo round($imageSize / 1024, 2); ?> KB -->
    <!-- DEBUG: Original dimensions = <?php echo $originalWidth; ?>x<?php echo $originalHeight; ?> -->
    <!-- DEBUG: Optimized dimensions = <?php echo $imageWidth; ?>x<?php echo $imageHeight; ?> -->
    <?php endif; ?>
    <meta property="og:site_name" content="101 Notícias">
    <meta property="article:published_time" content="<?php echo date('c', strtotime($currentNews['created_at'])); ?>">
    <meta property="article:author" content="<?php echo htmlspecialchars($currentNews['author']); ?>">
    <meta property="article:section" content="<?php echo htmlspecialchars($currentNews['category']); ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($currentNews['title']); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($currentNews['excerpt']); ?>">
    <?php if (!empty($currentNews['images'])): ?>
    <meta name="twitter:image" content="<?php echo $imageUrl; ?>">
    <meta name="twitter:image:alt" content="<?php echo htmlspecialchars($currentNews['title']); ?>">
    <?php endif; ?>

    <link rel="icon" type="image/png" href="img/apenaslogo.png">
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Cookie Consent System -->
    <link rel="stylesheet" href="cookie-consent.css?v=<?php echo time(); ?>">
    <style>
        /* News Detail Styles */
        .news-header {
            background: #f8fafc;
            padding: 2rem 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
            color: #6b7280;
        }

        .breadcrumb a {
            color: #2563eb;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .news-category {
            display: inline-block;
            background: #2563eb;
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 1rem;
        }

        .news-title {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
            color: #1a1a1a;
        }

        .news-excerpt {
            font-size: 1.25rem;
            color: #4b5563;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .news-meta {
            display: flex;
            align-items: center;
            gap: 2rem;
            font-size: 0.875rem;
            color: #6b7280;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .news-content {
            max-width: 800px;
            margin: 3rem auto;
            padding: 0 20px;
        }

        .image-gallery {
            margin: 2rem 0;
        }

        .image-carousel {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .carousel-container {
            position: relative;
            width: 100%;
            height: 400px;
            overflow: hidden;
        }

        .carousel-track {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .carousel-slide {
            flex: 0 0 100%;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f3f4f6;
        }

        .carousel-slide img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            background: #fff;
        }

        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.25rem;
            transition: all 0.3s ease;
        }

        .carousel-nav:hover {
            background: rgba(0, 0, 0, 0.7);
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-prev {
            left: 20px;
        }

        .carousel-next {
            right: 20px;
        }

        .carousel-indicators {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 0.5rem;
        }

        .carousel-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .carousel-indicator.active {
            background: white;
        }

        .article-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #374151;
        }

        .article-content h1,
        .article-content h2,
        .article-content h3 {
            color: #1a1a1a;
            margin: 2rem 0 1rem;
        }

        .article-content p {
            margin-bottom: 1.5rem;
        }

        .article-content ul,
        .article-content ol {
            margin: 1.5rem 0;
            padding-left: 2rem;
        }

        .article-content li {
            margin-bottom: 0.5rem;
        }

        .article-content blockquote {
            border-left: 4px solid #2563eb;
            padding-left: 1.5rem;
            margin: 2rem 0;
            font-style: italic;
            color: #4b5563;
        }

        .social-share {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 2rem 0;
            border-top: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
            margin: 3rem 0;
        }

        .share-label {
            font-weight: 600;
            color: #374151;
        }

        .share-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .share-btn:hover {
            transform: scale(1.1);
        }

        .share-facebook { background: #1877f2; }
        .share-twitter { background: #1da1f2; }
        .share-whatsapp { background: #25d366; }

        .related-news {
            background: #f8fafc;
            padding: 3rem 0;
            margin-top: 4rem;
        }

        .related-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Dark theme support */
        .dark-theme .news-header {
            background: #1f2937;
            border-bottom: 1px solid #374151;
        }

        .dark-theme .news-title,
        .dark-theme .related-title,
        .dark-theme .article-content h1,
        .dark-theme .article-content h2,
        .dark-theme .article-content h3 {
            color: #f9fafb;
        }

        .dark-theme .news-excerpt,
        .dark-theme .article-content {
            color: #d1d5db;
        }

        .dark-theme .related-news {
            background: #111827;
        }

        .dark-theme .breadcrumb {
            color: #9ca3af;
        }

        .dark-theme .news-meta {
            color: #9ca3af;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .news-title {
                font-size: 2rem;
            }

            .news-excerpt {
                font-size: 1.1rem;
            }

            .news-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .carousel-container {
                height: 250px;
            }

            .carousel-nav {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .carousel-prev {
                left: 10px;
            }

            .carousel-next {
                right: 10px;
            }

            .social-share {
                flex-wrap: wrap;
            }
        }
        
        /* Critical mobile fixes - inline to ensure they load */
        @media (max-width: 768px) {
            html, body {
                overflow-x: hidden !important;
                width: 100% !important;
                max-width: 100vw !important;
            }
            * {
                max-width: 100vw !important;
                box-sizing: border-box !important;
            }
            .container {
                max-width: 100vw !important;
                padding: 0 15px !important;
                margin: 0 auto !important;
                overflow-x: hidden !important;
            }
            .footer-logo-img {
                height: 45px !important;
                max-width: calc(100vw - 30px) !important;
                width: auto !important;
            }
            img {
                max-width: 100% !important;
                height: auto !important;
            }
            .nav-wrapper, .hero-content, .weather-grid, .megasena-card,
            .content-grid, .news-grid, .footer-content, .article-content,
            .news-header, .carousel-container {
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <a href="index.php">
                        <img src="img/logoblack.png" alt="101 Notícias" class="logo-light">
                        <img src="img/logowhite.png" alt="101 Notícias" class="logo-dark">
                    </a>
                </div>
                <nav class="navigation">
                    <ul class="nav-links">
                        <li><a href="index.php" class="nav-link">Início</a></li>
                        <li><a href="category.php?cat=Política" class="nav-link">Política</a></li>
                        <li><a href="category.php?cat=Economia" class="nav-link">Economia</a></li>
                        <li><a href="category.php?cat=Esportes" class="nav-link">Esportes</a></li>
                        <li><a href="category.php?cat=Tecnologia" class="nav-link">Tecnologia</a></li>
                        <li><a href="category.php?cat=Cultura" class="nav-link">Cultura</a></li>
                        <li><a href="category.php?cat=Região" class="nav-link">Região</a></li>
                        <li><a href="category.php?cat=Acidentes" class="nav-link">Acidentes</a></li>
                        <li><a href="category.php?cat=Geral" class="nav-link">Geral</a></li>
                    </ul>
                </nav>
                <div class="header-actions">
                    <button class="search-btn"><i class="fas fa-search"></i></button>
                    <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                </div>
            </div>
        </div>
    </header>

    <!-- Banner Horizontal (Topo) -->
    <?php
    $position = 0;
    $allHorizontalBanners = $horizontalBanners;
    include 'includes/horizontal-banner.php';
    ?>

    <!-- News Header -->
    <section class="news-header">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.php">Início</a>
                <i class="fas fa-chevron-right"></i>
                <span><?php echo htmlspecialchars($currentNews['category']); ?></span>
                <i class="fas fa-chevron-right"></i>
                <span>Notícia</span>
            </div>
            
            <span class="news-category"><?php echo htmlspecialchars($currentNews['category']); ?></span>
            <h1 class="news-title"><?php echo htmlspecialchars($currentNews['title']); ?></h1>
            <p class="news-excerpt"><?php echo htmlspecialchars($currentNews['excerpt']); ?></p>
            
            <div class="news-meta">
                <div class="meta-item">
                    <i class="fas fa-user"></i>
                    <span>Por <?php echo htmlspecialchars($currentNews['author']); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span><?php echo timeAgo($currentNews['created_at']); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-eye"></i>
                    <span><?php echo number_format($currentNews['views'] ?? 0); ?> visualizações</span>
                </div>
            </div>
        </div>
    </section>

    <!-- News Content -->
    <article class="news-content">
        <!-- Image Gallery -->
        <?php if (!empty($currentNews['images'])): ?>
            <div class="image-gallery">
                <?php if (count($currentNews['images']) === 1): ?>
                    <!-- Single Image -->
                    <div class="single-image">
                        <img src="uploads/<?php echo htmlspecialchars($currentNews['images'][0]['filename']); ?>" 
                             alt="<?php echo htmlspecialchars($currentNews['title']); ?>"
                             style="width: 100%; height: 400px; object-fit: contain; background: #f3f4f6; border-radius: 16px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);">
                    </div>
                <?php else: ?>
                    <!-- Image Carousel -->
                    <div class="image-carousel" id="imageCarousel">
                        <div class="carousel-container">
                            <div class="carousel-track" id="carouselTrack">
                                <?php foreach ($currentNews['images'] as $index => $image): ?>
                                    <div class="carousel-slide">
                                        <img src="uploads/<?php echo htmlspecialchars($image['filename']); ?>" 
                                             alt="<?php echo htmlspecialchars($currentNews['title']); ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <button class="carousel-nav carousel-prev" onclick="changeSlide(-1)">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="carousel-nav carousel-next" onclick="changeSlide(1)">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                        
                        <div class="carousel-indicators">
                            <?php foreach ($currentNews['images'] as $index => $image): ?>
                                <button class="carousel-indicator <?php echo $index === 0 ? 'active' : ''; ?>" 
                                        onclick="goToSlide(<?php echo $index; ?>)"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Article Content -->
        <div class="article-content">
            <?php echo $currentNews['content']; ?>
        </div>

        <!-- Social Share -->
        <div class="social-share">
            <span class="share-label">Compartilhar:</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>"
               target="_blank" class="share-btn share-facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($currentNews['title']); ?>"
               target="_blank" class="share-btn share-twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <button onclick="shareWhatsApp()" class="share-btn share-whatsapp" style="border: none; cursor: pointer;">
                <i class="fab fa-whatsapp"></i>
            </button>
        </div>
    </article>

    <!-- Related News -->
    <?php if (!empty($relatedNews)): ?>
        <section class="related-news">
            <div class="container">
                <h2 class="related-title">Notícias Relacionadas</h2>
                <div class="related-grid">
                    <?php foreach ($relatedNews as $related): ?>
                        <article class="news-card" onclick="location.href='news.php?id=<?php echo $related['id']; ?>'">
                            <div class="card-image">
                                <?php if (!empty($related['images'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($related['images'][0]['filename']); ?>" 
                                         alt="<?php echo htmlspecialchars($related['title']); ?>"
                                         style="width: 100%; height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="image-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-content">
                                <span class="category"><?php echo htmlspecialchars($related['category']); ?></span>
                                <h3 class="card-title"><?php echo htmlspecialchars($related['title']); ?></h3>
                                <p class="card-excerpt"><?php echo htmlspecialchars($related['excerpt']); ?></p>
                                <div class="card-meta">
                                    <span class="author"><?php echo htmlspecialchars($related['author']); ?></span>
                                    <span class="date"><?php echo timeAgo($related['created_at']); ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Banner Horizontal (Antes do Footer) -->
    <?php
    $position = 3; // Posição 3 para a página de notícias
    $allHorizontalBanners = $horizontalBanners;
    include 'includes/horizontal-banner.php';
    ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="img/0 5.png" alt="101 Notícias" class="footer-logo-img">
                        <p>Seu portal de notícias confiável</p>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Seções</h4>
                    <ul>
                        <li><a href="category.php?cat=Política">Política</a></li>
                        <li><a href="category.php?cat=Economia">Economia</a></li>
                        <li><a href="category.php?cat=Esportes">Esportes</a></li>
                        <li><a href="category.php?cat=Tecnologia">Tecnologia</a></li>
                        <li><a href="category.php?cat=Região">Região</a></li>
                        <li><a href="category.php?cat=Acidentes">Acidentes</a></li>
                        <li><a href="category.php?cat=Geral">Geral</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Redes Sociais</h4>
                    <div class="footer-social-links">
                        <a href="https://www.facebook.com/profile.php?id=61579229639628&mibextid=wwXIfr&rdid=AO8MNwwo4bpV3nvb&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F14KKAh5NMnd%2F%3Fmibextid%3DwwXIfr" class="social-link facebook"><i class="fab fa-facebook"></i> Facebook</a>
                        <a href="https://www.instagram.com/101.noticias" class="social-link instagram"><i class="fab fa-instagram"></i> Instagram</a>
                        <a href="https://whatsapp.com/channel/0029VbAkf6fCcW4zIAZd4B1W" class="social-link whatsapp" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                        <!--<a href="#" class="social-link twitter"><i class="fab fa-twitter"></i> Twitter</a>-->
                        <!--<a href="#" class="social-link youtube"><i class="fab fa-youtube"></i> YouTube</a>-->
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="termos-uso.php">Termos de uso</a></li>
                        <li><a href="politica-privacidade.php">Política de privacidade</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 101 Noticias. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="script.js?v=<?php echo time(); ?>"></script>
    <script>
        // Image Carousel Functionality
        let currentSlide = 0;
        let autoAdvanceTimer = null;
        let lastInteraction = Date.now();
        const slides = document.querySelectorAll('.carousel-slide');
        const indicators = document.querySelectorAll('.carousel-indicator');
        const track = document.getElementById('carouselTrack');

        function updateCarousel() {
            if (track) {
                const translateX = -currentSlide * 100;
                track.style.transform = `translateX(${translateX}%)`;
            }
            
            // Update indicators
            indicators.forEach((indicator, index) => {
                indicator.classList.toggle('active', index === currentSlide);
            });
        }

        function changeSlide(direction) {
            if (slides.length <= 1) return;
            
            lastInteraction = Date.now();
            resetAutoAdvance();
            
            currentSlide += direction;
            
            if (currentSlide >= slides.length) currentSlide = 0;
            if (currentSlide < 0) currentSlide = slides.length - 1;
            
            updateCarousel();
        }

        function goToSlide(n) {
            if (slides.length <= 1) return;
            
            lastInteraction = Date.now();
            resetAutoAdvance();
            
            currentSlide = n;
            updateCarousel();
        }

        function autoAdvance() {
            // Only auto-advance if no user interaction for 10 seconds
            if (Date.now() - lastInteraction > 10000) {
                currentSlide++;
                if (currentSlide >= slides.length) currentSlide = 0;
                updateCarousel();
            }
        }

        function resetAutoAdvance() {
            if (autoAdvanceTimer) {
                clearInterval(autoAdvanceTimer);
            }
            
            if (slides.length > 1) {
                autoAdvanceTimer = setInterval(autoAdvance, 2000); // Check every 2 seconds
            }
        }

        // Initialize carousel
        if (slides.length > 1) {
            updateCarousel();
            resetAutoAdvance();
            
            // Pause auto-advance on hover
            const carousel = document.getElementById('imageCarousel');
            if (carousel) {
                carousel.addEventListener('mouseenter', () => {
                    lastInteraction = Date.now();
                });
                
                carousel.addEventListener('mouseleave', () => {
                    lastInteraction = Date.now() - 5000; // Resume auto-advance sooner after mouse leaves
                });
            }
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (slides.length > 1) {
                if (e.key === 'ArrowLeft') changeSlide(-1);
                if (e.key === 'ArrowRight') changeSlide(1);
            }
        });

        // Touch support for mobile
        let startX = null;
        let currentX = null;
        let isDragging = false;

        if (track) {
            track.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
                isDragging = true;
                lastInteraction = Date.now();
            });

            track.addEventListener('touchmove', (e) => {
                if (!isDragging || !startX) return;
                e.preventDefault();
                currentX = e.touches[0].clientX;
            });

            track.addEventListener('touchend', (e) => {
                if (!isDragging || !startX || !currentX) return;
                
                const diffX = startX - currentX;
                const threshold = 50;
                
                if (Math.abs(diffX) > threshold) {
                    if (diffX > 0) {
                        changeSlide(1); // Swipe left - next slide
                    } else {
                        changeSlide(-1); // Swipe right - previous slide
                    }
                }
                
                startX = null;
                currentX = null;
                isDragging = false;
            });
        }
    </script>
    <script>
        // WhatsApp Share Function
        function shareWhatsApp() {
            const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
            const pageUrl = '<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>';
            const pageTitle = '<?php echo addslashes($currentNews['title']); ?>';

            if (isMobile) {
                // No mobile, envia título + URL
                const shareText = pageTitle + ' - ' + pageUrl;
                window.open('https://wa.me/?text=' + encodeURIComponent(shareText), '_blank');
            } else {
                // No desktop, copia título + URL para área de transferência
                const shareText = pageTitle + ' - ' + pageUrl;
                navigator.clipboard.writeText(shareText).then(() => {
                    // Mostrar notificação de sucesso
                    const notification = document.createElement('div');
                    notification.textContent = 'Link copiado! Cole no WhatsApp';
                    notification.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #25d366; color: white; padding: 15px 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); z-index: 10000; font-size: 14px; font-weight: 600;';
                    document.body.appendChild(notification);

                    // Remover notificação após 3 segundos
                    setTimeout(() => {
                        notification.style.transition = 'opacity 0.3s';
                        notification.style.opacity = '0';
                        setTimeout(() => notification.remove(), 300);
                    }, 3000);
                }).catch(() => {
                    // Fallback: abrir WhatsApp Web se clipboard falhar
                    const shareText = pageTitle + ' - ' + pageUrl;
                    window.open('https://web.whatsapp.com/send?text=' + encodeURIComponent(shareText), '_blank');
                });
            }
        }
    </script>
    <script>
        // Force mobile fixes via JavaScript as backup
        function forceMobileFixes() {
            if (window.innerWidth <= 768) {
                // Force body and html properties
                document.documentElement.style.overflowX = 'hidden';
                document.body.style.overflowX = 'hidden';
                document.body.style.width = '100%';
                document.body.style.maxWidth = '100vw';
                
                // Fix footer logo
                const footerLogo = document.querySelector('.footer-logo-img');
                if (footerLogo) {
                    footerLogo.style.maxWidth = 'calc(100vw - 30px)';
                    footerLogo.style.height = '45px';
                    footerLogo.style.width = 'auto';
                }
                
                // Fix container elements
                const containers = document.querySelectorAll('.container, .nav-wrapper, .hero-content, .weather-grid, .megasena-card, .content-grid, .news-grid, .footer-content, .article-content, .news-header, .carousel-container');
                containers.forEach(el => {
                    el.style.maxWidth = '100vw';
                    el.style.overflowX = 'hidden';
                });
                
                // Fix all images
                const images = document.querySelectorAll('img');
                images.forEach(img => {
                    img.style.maxWidth = '100%';
                    img.style.height = 'auto';
                });
            }
        }
        
        // Run on load and resize
        document.addEventListener('DOMContentLoaded', forceMobileFixes);
        window.addEventListener('resize', forceMobileFixes);
        window.addEventListener('orientationchange', function() {
            setTimeout(forceMobileFixes, 100);
        });
        
        // Run immediately as well
        forceMobileFixes();
    </script>

    <!-- Cookie Consent System -->
    <script src="cookie-consent.js?v=<?php echo time(); ?>"></script>
</body>
</html>