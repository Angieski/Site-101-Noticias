<?php
// Incluir configurações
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

// Função para carregar banners verticais
function loadVerticalBanners() {
    $bannersFile = 'data/banners.json';
    if (file_exists($bannersFile)) {
        $content = file_get_contents($bannersFile);
        $banners = json_decode($content, true) ?: [];
        // Filtrar apenas banners verticais ativos e ordenar por ordem
        $activeBanners = array_filter($banners, function($banner) {
            return isset($banner['active']) && $banner['active'] == 1
                   && isset($banner['type']) && $banner['type'] === 'vertical';
        });
        usort($activeBanners, function($a, $b) {
            return ($a['order'] ?? 999) - ($b['order'] ?? 999);
        });
        return $activeBanners;
    }
    return [];
}

// Carregar notícias
$allNews = loadNews();

// Carregar banners verticais
$verticalBanners = loadVerticalBanners();

// Carregar banners horizontais por posição específica
function loadHorizontalBannersByPosition($position) {
    $bannersFile = 'data/banners.json';
    if (file_exists($bannersFile)) {
        $content = file_get_contents($bannersFile);
        $banners = json_decode($content, true) ?: [];
        // Filtrar apenas banners horizontais ativos da posição específica
        $activeBanners = array_filter($banners, function($banner) use ($position) {
            return isset($banner['active']) && $banner['active'] == 1
                   && (!isset($banner['type']) || $banner['type'] === 'horizontal')
                   && (isset($banner['position']) && $banner['position'] == $position);
        });
        usort($activeBanners, function($a, $b) {
            return ($a['order'] ?? 999) - ($b['order'] ?? 999);
        });
        return array_values($activeBanners); // Reindexar
    }
    return [];
}

// Carregar banners horizontais para cada posição
$horizontalBannerTopo = loadHorizontalBannersByPosition(0);    // Posição 0 = Topo
$horizontalBannerMeio = loadHorizontalBannersByPosition(1);    // Posição 1 = Meio
$horizontalBannerBaixo = loadHorizontalBannersByPosition(2);   // Posição 2 = Baixo
$featuredNews = array_filter($allNews, function($news) {
    return $news['featured'] ?? false;
});
$featuredNews = array_slice($featuredNews, 0, 5); // Múltiplas notícias em destaque

// Notícias para trending (últimas 3, excluindo as em destaque)
$trendingNews = array_slice($allNews, 0, 10);
if (!empty($featuredNews)) {
    // Remove todas as notícias em destaque da lista trending
    $featuredIds = array_column($featuredNews, 'id');
    $trendingNews = array_filter($trendingNews, function($news) use ($featuredIds) {
        return !in_array($news['id'], $featuredIds);
    });
}
$trendingNews = array_slice($trendingNews, 0, 3);

// Notícias regulares para o grid (máximo 8)
$regularNews = array_slice($allNews, 0, 8);

// Notícias da Região (1 destacada + 4 menores = 5 total)
$regionalNews = array_filter($allNews, function($news) {
    return isset($news['category']) && $news['category'] === 'Região';
});
$regionalNews = array_slice($regionalNews, 0, 5);

// Função para formatar data em português
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'Agora';
    if ($time < 3600) return floor($time/60) . 'min';
    if ($time < 86400) return floor($time/3600) . 'h';
    if ($time < 2592000) return floor($time/86400) . 'd';
    
    return date('d/m/Y', strtotime($datetime));
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>101 Noticias - Portal de Notícias</title>
    <meta name="description" content="Seu portal de notícias confiável com informações sobre política, economia, esportes, tecnologia e muito mais.">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/noticiasvale/'; ?>">
    <meta property="og:title" content="101 Notícias - Portal de Notícias">
    <meta property="og:description" content="Seu portal de notícias confiável com informações sobre política, economia, esportes, tecnologia e muito mais.">
    <?php if (!empty($featuredNews) && !empty($featuredNews[0]['images'])): ?>
    <meta property="og:image" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/noticiasvale/uploads/' . htmlspecialchars($featuredNews[0]['images'][0]['filename']); ?>">
    <?php else: ?>
    <meta property="og:image" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/noticiasvale/img/logoblack.png'; ?>">
    <?php endif; ?>
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="101 Notícias">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/noticiasvale/'; ?>">
    <meta name="twitter:title" content="101 Notícias - Portal de Notícias">
    <meta name="twitter:description" content="Seu portal de notícias confiável com informações sobre política, economia, esportes, tecnologia e muito mais.">
    <?php if (!empty($featuredNews) && !empty($featuredNews[0]['images'])): ?>
    <meta name="twitter:image" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/noticiasvale/uploads/' . htmlspecialchars($featuredNews[0]['images'][0]['filename']); ?>">
    <?php else: ?>
    <meta name="twitter:image" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/noticiasvale/img/logoblack.png'; ?>">
    <?php endif; ?>

    <link rel="icon" type="image/png" href="img/apenaslogo.png">
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Cookie Consent System -->
    <link rel="stylesheet" href="cookie-consent.css?v=<?php echo time(); ?>">
    <style>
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
            .content-grid, .news-grid, .footer-content {
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }
        }
        
        /* Featured story image fix */
        .featured-story .story-image {
            height: 300px !important;
            border-radius: 12px !important;
            overflow: hidden !important;
            background: none !important;
            display: block !important;
            padding: 0 !important;
            margin: 0 !important;
            line-height: 0 !important;
        }
        
        .featured-story .story-image img {
            object-fit: cover !important;
            width: 100% !important;
            height: 100% !important;
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            vertical-align: top !important;
        }
        
        /* Featured navigation buttons */
        .featured-nav-btn {
            box-shadow: 0 4px 12px rgba(108, 67, 231, 0.3) !important;
        }

        .featured-nav-btn:hover {
            background: rgba(108, 67, 231, 1) !important;
            box-shadow: 0 6px 20px rgba(108, 67, 231, 0.5) !important;
        }

        .featured-nav-btn:active {
            transform: none !important;
        }
        
        /* Featured indicators */
        .featured-indicator:hover {
            background: #6C43E7 !important;
            transform: scale(1.1) !important;
        }
        
        /* Trending stories spacing */
        @media (min-width: 769px) {
            .trending-stories {
                margin-left: 3rem !important;
            }
        }
        
        /* Desktop specific - ensure buttons are visible */
        @media (min-width: 769px) {
            .hero-content {
                overflow: visible !important;
            }
            
            .featured-story {
                overflow: visible !important;
            }
        }
        
        @media (max-width: 768px) {
            /* Fix para evitar que botões se movam - altura mínima fixa */
            .featured-story {
                min-height: 550px !important;
                position: relative !important;
            }

            .featured-item {
                min-height: 500px !important;
            }

            .featured-nav-btn {
                width: 35px !important;
                height: 35px !important;
                font-size: 14px !important;
                position: absolute !important;
                top: 150px !important;
                transform: none !important;
                z-index: 999 !important;
            }

            .featured-nav-btn.prev {
                left: 10px !important;
                right: auto !important;
            }

            .featured-nav-btn.next {
                right: 10px !important;
                left: auto !important;
            }

            /* Fix para categoria não ser cortada */
            .featured-story .story-content {
                padding-top: 1rem !important;
            }

            .featured-story .category {
                display: inline-block !important;
                max-width: 100% !important;
                overflow: visible !important;
                text-overflow: clip !important;
                white-space: normal !important;
                word-wrap: break-word !important;
                padding: 0.5rem 1rem !important;
                font-size: 0.85rem !important;
                line-height: 1.2 !important;
            }

            .featured-story .story-title {
                margin-top: 1rem !important;
                font-size: 1.4rem !important;
                line-height: 1.3 !important;
            }

            .featured-story .story-excerpt {
                font-size: 0.95rem !important;
                line-height: 1.5 !important;
            }

            /* Don't override display property set by JavaScript */
            .featured-item[style*="display: none"] {
                display: none !important;
            }

            .featured-item[style*="display: block"] {
                display: block !important;
            }

            .trending-stories {
                margin-left: 0 !important;
                margin-top: 2rem !important;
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
                        <li><a href="index.php" class="nav-link active">Início</a></li>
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

    <!-- Banner Horizontal 1 (Topo) -->
    <?php
    $position = 0;
    $allHorizontalBanners = $horizontalBannerTopo;
    include 'includes/horizontal-banner.php';
    ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="featured-story" style="position: relative;">
                    <?php if (!empty($featuredNews)): ?>
                        <?php if (count($featuredNews) > 1): ?>
                            <button class="featured-nav-btn prev" onclick="prevFeatured()" style="position: absolute; left: -50px; top: 50%; transform: translateY(-50%); background: rgba(108, 67, 231, 0.9); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; z-index: 10; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: all 0.3s ease;">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="featured-nav-btn next" onclick="nextFeatured()" style="position: absolute; right: -50px; top: 50%; transform: translateY(-50%); background: rgba(108, 67, 231, 0.9); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; z-index: 10; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: all 0.3s ease;">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        <?php endif; ?>
                        
                        <?php foreach ($featuredNews as $index => $featured): ?>
                            <div class="featured-item" data-index="<?php echo $index; ?>" style="display: <?php echo $index === 0 ? 'block' : 'none'; ?>;">
                                <div class="story-image" onclick="location.href='news.php?id=<?php echo $featured['id']; ?>'" style="cursor: pointer;">
                                    <?php if (!empty($featured['images'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($featured['images'][0]['filename']); ?>" 
                                             alt="<?php echo htmlspecialchars($featured['title']); ?>">
                                    <?php else: ?>
                                        <div class="image-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="story-content" onclick="location.href='news.php?id=<?php echo $featured['id']; ?>'" style="cursor: pointer;">
                                    <span class="category"><?php echo htmlspecialchars($featured['category']); ?></span>
                                    <h2 class="story-title"><?php echo htmlspecialchars($featured['title']); ?></h2>
                                    <p class="story-excerpt"><?php echo htmlspecialchars($featured['excerpt']); ?></p>
                                    <div class="story-meta">
                                        <span class="author">Por <?php echo htmlspecialchars($featured['author']); ?></span>
                                        <span class="date"><?php echo timeAgo($featured['created_at']); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <?php if (count($featuredNews) > 1): ?>
                            <div class="featured-indicators" style="display: flex; justify-content: center; gap: 8px; margin-top: 20px;">
                                <?php for ($i = 0; $i < count($featuredNews); $i++): ?>
                                    <button class="featured-indicator" data-index="<?php echo $i; ?>" onclick="goToFeatured(<?php echo $i; ?>)" style="width: 10px; height: 10px; border-radius: 50%; border: none; background: rgba(108, 67, 231, 0.3); cursor: pointer; transition: all 0.3s ease; <?php echo $i === 0 ? 'background: #6C43E7; transform: scale(1.2);' : ''; ?>"></button>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="story-image">
                            <div class="image-placeholder">
                                <i class="fas fa-image"></i>
                            </div>
                        </div>
                        <div class="story-content">
                            <span class="category">Destaque</span>
                            <h2 class="story-title">Bem-vindo ao 101 Noticias</h2>
                            <p class="story-excerpt">Seu portal de notícias está pronto! <a href="admin/" style="color: #2563eb;">Acesse o painel administrativo</a> para criar sua primeira notícia.</p>
                            <div class="story-meta">
                                <span class="author">Por Redação</span>
                                <span class="date">Agora</span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="trending-stories" style="margin-left: 3rem;">
                    <h3>Em Alta</h3>
                    <?php if (!empty($trendingNews)): ?>
                        <?php foreach ($trendingNews as $trending): ?>
                            <div class="trending-item" onclick="location.href='news.php?id=<?php echo $trending['id']; ?>'" style="cursor: pointer;">
                                <div class="trending-image">
                                    <?php if (!empty($trending['images'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($trending['images'][0]['filename']); ?>" 
                                             alt="<?php echo htmlspecialchars($trending['title']); ?>">
                                    <?php else: ?>
                                        <div class="image-placeholder-small">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="trending-content">
                                    <span class="category"><?php echo htmlspecialchars($trending['category']); ?></span>
                                    <h4><?php echo htmlspecialchars($trending['title']); ?></h4>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="trending-item">
                            <div class="trending-image">
                                <div class="image-placeholder-small">
                                    <i class="fas fa-plus"></i>
                                </div>
                            </div>
                            <div class="trending-content">
                                <span class="category">Sistema</span>
                                <h4>Crie suas primeiras notícias no <a href="admin/">painel admin</a></h4>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- WhatsApp Channel Promotion -->
    <section class="whatsapp-promo-section">
        <div class="container">
            <div class="whatsapp-promo-card">
                <div class="whatsapp-promo-content">
                    <div class="whatsapp-promo-text">
                        <h3>Siga o canal "Portal 101 Notícias" no WhatsApp</h3>
                        <p>Receba as principais notícias da região diretamente no seu celular</p>
                    </div>
                    <a href="https://whatsapp.com/channel/0029VbAkf6fCcW4zIAZd4B1W" class="whatsapp-promo-btn" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                        Seguir Canal
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Regional News Section -->
    <section class="regional-news-section">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-map-marker-alt"></i> Notícias da Região</h2>
                <a href="category.php?cat=Região" class="view-all-link">Ver todas <i class="fas fa-arrow-right"></i></a>
            </div>

            <?php if (!empty($regionalNews)): ?>
                <div class="regional-news-grid">
                    <!-- Featured Regional News (first/most recent) -->
                    <?php if (!empty($regionalNews[0])): ?>
                        <article class="regional-featured-card" onclick="location.href='news.php?id=<?php echo $regionalNews[0]['id']; ?>'" style="cursor: pointer;">
                            <div class="regional-featured-image">
                                <?php if (!empty($regionalNews[0]['images'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($regionalNews[0]['images'][0]['filename']); ?>"
                                         alt="<?php echo htmlspecialchars($regionalNews[0]['title']); ?>">
                                <?php else: ?>
                                    <div class="image-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="regional-featured-content">
                                <span class="category"><?php echo htmlspecialchars($regionalNews[0]['category']); ?></span>
                                <h3 class="regional-featured-title"><?php echo htmlspecialchars($regionalNews[0]['title']); ?></h3>
                                <p class="regional-featured-excerpt"><?php echo htmlspecialchars($regionalNews[0]['excerpt']); ?></p>
                                <div class="card-meta">
                                    <span class="author"><?php echo htmlspecialchars($regionalNews[0]['author']); ?></span>
                                    <span class="date"><?php echo timeAgo($regionalNews[0]['created_at']); ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endif; ?>

                    <!-- Other Regional News (smaller cards) -->
                    <div class="regional-small-cards">
                        <?php for ($i = 1; $i < count($regionalNews); $i++): ?>
                            <?php $news = $regionalNews[$i]; ?>
                            <article class="regional-small-card" onclick="location.href='news.php?id=<?php echo $news['id']; ?>'" style="cursor: pointer;">
                                <div class="regional-small-image">
                                    <?php if (!empty($news['images'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($news['images'][0]['filename']); ?>"
                                             alt="<?php echo htmlspecialchars($news['title']); ?>">
                                    <?php else: ?>
                                        <div class="image-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="regional-small-content">
                                    <span class="category"><?php echo htmlspecialchars($news['category']); ?></span>
                                    <h4 class="regional-small-title"><?php echo htmlspecialchars($news['title']); ?></h4>
                                    <div class="card-meta">
                                        <span class="author"><?php echo htmlspecialchars($news['author']); ?></span>
                                        <span class="date"><?php echo timeAgo($news['created_at']); ?></span>
                                    </div>
                                </div>
                            </article>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <p>Nenhuma notícia da região disponível no momento.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Weather Section -->
    <section class="weather-section">
        <div class="container">
            <div class="weather-header">
                <h2><i class="fas fa-cloud-sun"></i> Previsão do Tempo</h2>
            </div>
            <div class="weather-with-banners">
                <!-- Banner Vertical Esquerdo (2 banners quadrados empilhados) -->
                <div class="vertical-banner-left">
                    <?php if (!empty($verticalBanners)): ?>
                        <!-- Banner Superior Esquerdo -->
                        <div class="square-banner-top" data-position="0">
                            <div class="square-banner-carousel">
                                <?php
                                $slotBannerIndex = 0;
                                foreach ($verticalBanners as $index => $banner):
                                ?>
                                    <div class="square-banner-slide <?php echo $index === $slotBannerIndex ? 'active' : ''; ?>" data-banner-index="<?php echo $index; ?>" data-slot="0">
                                        <?php if (!empty($banner['link'])): ?>
                                            <a href="<?php echo htmlspecialchars($banner['link']); ?>"
                                               target="<?php echo ($banner['target'] ?? '_self'); ?>"
                                               <?php if (($banner['target'] ?? '_self') === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>
                                               class="square-banner-link">
                                                <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                                                     alt="<?php echo htmlspecialchars($banner['title'] ?? 'Banner'); ?>"
                                                     class="square-banner-image">
                                            </a>
                                        <?php else: ?>
                                            <div class="square-banner-link no-link">
                                                <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                                                     alt="<?php echo htmlspecialchars($banner['title'] ?? 'Banner'); ?>"
                                                     class="square-banner-image">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Banner Inferior Esquerdo -->
                        <div class="square-banner-bottom" data-position="1">
                            <div class="square-banner-carousel">
                                <?php
                                $slotBannerIndex = count($verticalBanners) >= 2 ? 1 : 0;
                                foreach ($verticalBanners as $index => $banner):
                                ?>
                                    <div class="square-banner-slide <?php echo $index === $slotBannerIndex ? 'active' : ''; ?>" data-banner-index="<?php echo $index; ?>" data-slot="1">
                                        <?php if (!empty($banner['link'])): ?>
                                            <a href="<?php echo htmlspecialchars($banner['link']); ?>"
                                               target="<?php echo ($banner['target'] ?? '_self'); ?>"
                                               <?php if (($banner['target'] ?? '_self') === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>
                                               class="square-banner-link">
                                                <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                                                     alt="<?php echo htmlspecialchars($banner['title'] ?? 'Banner'); ?>"
                                                     class="square-banner-image">
                                            </a>
                                        <?php else: ?>
                                            <div class="square-banner-link no-link">
                                                <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                                                     alt="<?php echo htmlspecialchars($banner['title'] ?? 'Banner'); ?>"
                                                     class="square-banner-image">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Weather Grid -->
                <div class="weather-grid">
                <div class="weather-card" data-city="Cândido de Abreu">
                    <div class="weather-info">
                        <div class="city-name">Cândido de Abreu</div>
                        <div class="weather-icon">
                            <i class="fas fa-sun"></i>
                        </div>
                        <div class="temperature">--°C</div>
                        <div class="weather-desc">Carregando...</div>
                        <div class="weather-details">
                            <div class="detail">
                                <i class="fas fa-eye"></i>
                                <span class="humidity">--%</span>
                            </div>
                            <div class="detail">
                                <i class="fas fa-wind"></i>
                                <span class="wind">-- km/h</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="weather-card" data-city="Ivaiporã">
                    <div class="weather-info">
                        <div class="city-name">Ivaiporã</div>
                        <div class="weather-icon">
                            <i class="fas fa-sun"></i>
                        </div>
                        <div class="temperature">--°C</div>
                        <div class="weather-desc">Carregando...</div>
                        <div class="weather-details">
                            <div class="detail">
                                <i class="fas fa-eye"></i>
                                <span class="humidity">--%</span>
                            </div>
                            <div class="detail">
                                <i class="fas fa-wind"></i>
                                <span class="wind">-- km/h</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="weather-card" data-city="São João do Ivaí">
                    <div class="weather-info">
                        <div class="city-name">São João do Ivaí</div>
                        <div class="weather-icon">
                            <i class="fas fa-sun"></i>
                        </div>
                        <div class="temperature">--°C</div>
                        <div class="weather-desc">Carregando...</div>
                        <div class="weather-details">
                            <div class="detail">
                                <i class="fas fa-eye"></i>
                                <span class="humidity">--%</span>
                            </div>
                            <div class="detail">
                                <i class="fas fa-wind"></i>
                                <span class="wind">-- km/h</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                <!-- Banner Vertical Direito (2 banners quadrados empilhados) -->
                <div class="vertical-banner-right">
                    <?php if (!empty($verticalBanners)): ?>
                        <!-- Banner Superior Direito -->
                        <div class="square-banner-top" data-position="2">
                            <div class="square-banner-carousel">
                                <?php
                                $slotBannerIndex = count($verticalBanners) >= 3 ? 2 : 0;
                                foreach ($verticalBanners as $index => $banner):
                                ?>
                                    <div class="square-banner-slide <?php echo $index === $slotBannerIndex ? 'active' : ''; ?>" data-banner-index="<?php echo $index; ?>" data-slot="2">
                                        <?php if (!empty($banner['link'])): ?>
                                            <a href="<?php echo htmlspecialchars($banner['link']); ?>"
                                               target="<?php echo ($banner['target'] ?? '_self'); ?>"
                                               <?php if (($banner['target'] ?? '_self') === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>
                                               class="square-banner-link">
                                                <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                                                     alt="<?php echo htmlspecialchars($banner['title'] ?? 'Banner'); ?>"
                                                     class="square-banner-image">
                                            </a>
                                        <?php else: ?>
                                            <div class="square-banner-link no-link">
                                                <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                                                     alt="<?php echo htmlspecialchars($banner['title'] ?? 'Banner'); ?>"
                                                     class="square-banner-image">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Banner Inferior Direito -->
                        <div class="square-banner-bottom" data-position="3">
                            <div class="square-banner-carousel">
                                <?php
                                $slotBannerIndex = count($verticalBanners) >= 4 ? 3 : 0;
                                foreach ($verticalBanners as $index => $banner):
                                ?>
                                    <div class="square-banner-slide <?php echo $index === $slotBannerIndex ? 'active' : ''; ?>" data-banner-index="<?php echo $index; ?>" data-slot="3">
                                        <?php if (!empty($banner['link'])): ?>
                                            <a href="<?php echo htmlspecialchars($banner['link']); ?>"
                                               target="<?php echo ($banner['target'] ?? '_self'); ?>"
                                               <?php if (($banner['target'] ?? '_self') === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>
                                               class="square-banner-link">
                                                <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                                                     alt="<?php echo htmlspecialchars($banner['title'] ?? 'Banner'); ?>"
                                                     class="square-banner-image">
                                            </a>
                                        <?php else: ?>
                                            <div class="square-banner-link no-link">
                                                <img src="uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                                                     alt="<?php echo htmlspecialchars($banner['title'] ?? 'Banner'); ?>"
                                                     class="square-banner-image">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="weather-footer">
                <small>Dados fornecidos por Open-Meteo | Atualizado a cada 10 minutos</small>
            </div>
        </div>
    </section>

    <!-- Mega-Sena Section -->
    <section class="megasena-section">
        <div class="container">
            <div class="megasena-header">
                <h2><i class="fas fa-coins"></i> Resultado da Mega-Sena</h2>
            </div>
            <div class="megasena-content">
                <div class="megasena-card">
                    <div class="concurso-info">
                        <div class="concurso-number">Concurso <span id="concurso-num">--</span></div>
                        <div class="concurso-date" id="concurso-date">--/--/----</div>
                    </div>
                    
                    <div class="numbers-section">
                        <h3>Números Sorteados</h3>
                        <div class="numbers-grid" id="megasena-numbers">
                            <div class="number-ball">--</div>
                            <div class="number-ball">--</div>
                            <div class="number-ball">--</div>
                            <div class="number-ball">--</div>
                            <div class="number-ball">--</div>
                            <div class="number-ball">--</div>
                        </div>
                    </div>
                    
                    <div class="prize-section">
                        <div class="prize-info">
                            <div class="prize-item">
                                <span class="prize-label">6 acertos (Sena)</span>
                                <span class="prize-value" id="sena-prize">R$ --,--</span>
                                <span class="prize-winners" id="sena-winners">-- ganhadores</span>
                            </div>
                            <div class="prize-item">
                                <span class="prize-label">5 acertos (Quina)</span>
                                <span class="prize-value" id="quina-prize">R$ --,--</span>
                                <span class="prize-winners" id="quina-winners">-- ganhadores</span>
                            </div>
                            <div class="prize-item">
                                <span class="prize-label">4 acertos (Quadra)</span>
                                <span class="prize-value" id="quadra-prize">R$ --,--</span>
                                <span class="prize-winners" id="quadra-winners">-- ganhadores</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="next-draw">
                        <div class="next-info">
                            <span class="next-label">Próximo Concurso:</span>
                            <span class="next-value" id="next-prize">R$ --,--</span>
                            <span class="next-date" id="next-date">--/--/----</span>
                        </div>
                    </div>
                    
                    <div class="megasena-loading" id="megasena-loading" style="display: block;">
                        <i class="fas fa-spinner fa-spin"></i>
                        <span>Carregando resultados...</span>
                    </div>
                </div>
            </div>
            <div class="megasena-footer">
                <small>Dados fornecidos pela Loterias CAIXA | Atualizado automaticamente</small>
                <button id="refresh-megasena" class="refresh-btn" onclick="MegaSenaAPI.forceRefresh()" title="Forçar atualização">
                    <i class="fas fa-sync-alt"></i> Atualizar
                </button>
            </div>
        </div>
    </section>

    <!-- Banner Horizontal 2 (Após Mega-Sena) -->
    <?php
    $position = 1;
    $allHorizontalBanners = $horizontalBannerMeio;
    include 'includes/horizontal-banner.php';
    ?>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="content-grid">
                <!-- News Feed -->
                <section class="news-feed">
                    <div class="section-header">
                        <h2>Todas as Notícias</h2>
                        <div class="filter-tabs">
                            <button class="filter-tab active" data-category="Todas">Todas</button>
                            <button class="filter-tab" data-category="Política">Política</button>
                            <button class="filter-tab" data-category="Economia">Economia</button>
                            <button class="filter-tab" data-category="Esportes">Esportes</button>
                            <button class="filter-tab" data-category="Tecnologia">Tecnologia</button>
                            <button class="filter-tab" data-category="Cultura">Cultura</button>
                            <button class="filter-tab" data-category="Região">Região</button>
                            <button class="filter-tab" data-category="Acidentes">Acidentes</button>
                            <button class="filter-tab" data-category="Geral">Geral</button>
                        </div>
                    </div>
                    
                    <div class="news-grid">
                        <?php foreach ($regularNews as $news): ?>
                            <article class="news-card" data-category="<?php echo htmlspecialchars($news['category']); ?>" onclick="location.href='news.php?id=<?php echo $news['id']; ?>'" style="cursor: pointer;">
                                <div class="card-image">
                                    <?php if (!empty($news['images'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($news['images'][0]['filename']); ?>"
                                             alt="<?php echo htmlspecialchars($news['title']); ?>">
                                    <?php else: ?>
                                        <div class="image-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-content">
                                    <span class="category"><?php echo htmlspecialchars($news['category']); ?></span>
                                    <h3 class="card-title"><?php echo htmlspecialchars($news['title']); ?></h3>
                                    <p class="card-excerpt"><?php echo htmlspecialchars($news['excerpt']); ?></p>
                                    <div class="card-meta">
                                        <span class="author"><?php echo htmlspecialchars($news['author']); ?></span>
                                        <span class="date"><?php echo timeAgo($news['created_at']); ?></span>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if (count($allNews) > 8): ?>
                        <div class="load-more">
                            <button class="load-more-btn">Carregar mais notícias</button>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- Sidebar -->
                <aside class="sidebar">
                    <!-- Sidebar content can be added here if needed -->
                </aside>
            </div>
        </div>
    </main>

    <!-- Banner Horizontal 3 (Antes Grupo Master) -->
    <?php
    $position = 2;
    $allHorizontalBanners = $horizontalBannerBaixo;
    include 'includes/horizontal-banner.php';
    ?>

    <!-- Grupo Master Section -->
    <section class="grupo-master-section">
        <div class="container">
            <div class="grupo-master-header">
                <h2><i class="fas fa-star"></i> Grupo Master</h2>
            </div>
            <div class="grupo-master-grid">
                <div class="grupo-master-card">
                    <a href="https://radiovalefm.com.br/" class="master-card-link" target="_blank">
                        <div class="master-card-icon">
                            <img src="img/logovalesaojoao.png" alt="Rádio Vale FM São João do Ivaí" class="master-card-logo">
                        </div>
                        <div class="master-card-content">
                            <h3>Rádio Vale FM - São João do Ivaí</h3>
                            <p>88.3MHz FM</p>
                        </div>
                        <div class="master-card-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                </div>

                <div class="grupo-master-card">
                    <a href="https://www.valedosolfm.com/" class="master-card-link" target="_blank">
                        <div class="master-card-icon">
                            <img src="img/logovaledosol.png" alt="Rádio Vale Do Sol FM" class="master-card-logo">
                        </div>
                        <div class="master-card-content">
                            <h3>Rádio Vale Do Sol FM</h3>
                            <p>104.9MHz FM</p>
                        </div>
                        <div class="master-card-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                </div>

                <div class="grupo-master-card">
                    <a href="https://www.pevermelhofm.com.br/" class="master-card-link" target="_blank">
                        <div class="master-card-icon">
                            <img src="img/Logopé.png" alt="Rádio Pé Vermelho FM" class="master-card-logo">
                        </div>
                        <div class="master-card-content">
                            <h3>Rádio Pé Vermelho FM</h3>
                            <p>100.3MHz FM</p>
                        </div>
                        <div class="master-card-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                </div>

                <div class="grupo-master-card">
                    <a href="https://www.youtube.com/@tv101vale" class="master-card-link" target="_blank">
                        <div class="master-card-icon">
                            <img src="img/TV101.png" alt="TV 101" class="master-card-logo">
                        </div>
                        <div class="master-card-content">
                            <h3>TV 101</h3>
                            <p>Faça parte da nossa comunidade no YouTube</p>
                        </div>
                        <div class="master-card-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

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

    <script>
        // Featured news carousel
        let currentFeaturedIndex = 0;
        let totalFeatured = document.querySelectorAll('.featured-item').length;
        let featuredInterval;

        function showFeatured(index) {
            const items = document.querySelectorAll('.featured-item');
            const indicators = document.querySelectorAll('.featured-indicator');
            
            items.forEach((item, i) => {
                item.style.display = i === index ? 'block' : 'none';
            });
            
            // Update indicators
            indicators.forEach((indicator, i) => {
                if (i === index) {
                    indicator.style.background = '#6C43E7';
                    indicator.style.transform = 'scale(1.2)';
                } else {
                    indicator.style.background = 'rgba(108, 67, 231, 0.3)';
                    indicator.style.transform = 'scale(1)';
                }
            });
        }

        function goToFeatured(index) {
            currentFeaturedIndex = index;
            showFeatured(currentFeaturedIndex);
            resetAutoCarousel();
        }

        function nextFeaturedAuto() {
            // Função para auto-play (não reseta o timer)
            currentFeaturedIndex = (currentFeaturedIndex + 1) % totalFeatured;
            showFeatured(currentFeaturedIndex);
        }

        function nextFeatured() {
            // Função para clique do usuário (reseta o timer)
            currentFeaturedIndex = (currentFeaturedIndex + 1) % totalFeatured;
            showFeatured(currentFeaturedIndex);
            resetAutoCarousel();
        }

        function prevFeatured() {
            // Função para clique do usuário (reseta o timer)
            currentFeaturedIndex = (currentFeaturedIndex - 1 + totalFeatured) % totalFeatured;
            showFeatured(currentFeaturedIndex);
            resetAutoCarousel();
        }

        function startAutoCarousel() {
            // Primeiro, garantir que não há intervalo rodando
            stopAutoCarousel();

            if (totalFeatured > 1) {
                featuredInterval = setInterval(() => {
                    nextFeaturedAuto(); // Usar função sem reset
                }, 6000); // 6 seconds
            }
        }

        function stopAutoCarousel() {
            if (featuredInterval) {
                clearInterval(featuredInterval);
                featuredInterval = null; // Limpar a referência
            }
        }

        function resetAutoCarousel() {
            stopAutoCarousel();
            startAutoCarousel();
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            totalFeatured = document.querySelectorAll('.featured-item').length;
            if (totalFeatured > 1) {
                showFeatured(0);
                startAutoCarousel();
                
                // Pause on hover
                const featuredStory = document.querySelector('.featured-story');
                if (featuredStory) {
                    featuredStory.addEventListener('mouseenter', function() {
                        stopAutoCarousel();
                    });
                    featuredStory.addEventListener('mouseleave', function() {
                        startAutoCarousel();
                    });
                }
            }
        });
    </script>
    <script src="script.js?v=<?php echo time(); ?>"></script>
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
                const containers = document.querySelectorAll('.container, .nav-wrapper, .hero-content, .weather-grid, .megasena-card, .content-grid, .news-grid, .footer-content');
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

    <!-- Square Banner Carousel Script -->
    <script>
        // Sistema de carrossel para banners quadrados - cada posição roda todos os banners independentemente
        const squareBannerSlots = [0, 1, 2, 3]; // 4 slots: esq-top, esq-bottom, dir-top, dir-bottom
        const squareBannerSlides = document.querySelectorAll('.square-banner-slide');

        // Calcular total de banners disponíveis
        const allBanners = [...new Set([...squareBannerSlides].map(slide =>
            parseInt(slide.getAttribute('data-banner-index'))
        ))].sort((a, b) => a - b);
        const totalSquareBanners = allBanners.length;

        // Cada slot começa em um banner diferente para ter variedade visual
        // Slot 0 começa no banner 0, slot 1 no banner 1 (ou 0 se só houver 1), etc.
        let currentSquareBannerIndices = [
            0,
            totalSquareBanners > 1 ? 1 : 0,
            totalSquareBanners > 2 ? 2 : 0,
            totalSquareBanners > 3 ? 3 : 0
        ];

        function showSquareBannerInSlot(slotIndex, bannerIndex) {
            // Remover active de todos os slides neste slot
            const slidesInSlot = document.querySelectorAll(`.square-banner-slide[data-slot="${slotIndex}"]`);
            slidesInSlot.forEach(slide => slide.classList.remove('active'));

            // Adicionar active ao slide correto neste slot
            slidesInSlot.forEach(slide => {
                const slideIndex = parseInt(slide.getAttribute('data-banner-index'));
                if (slideIndex === bannerIndex) {
                    slide.classList.add('active');
                }
            });
        }

        function nextSquareBannerSlide() {
            // Avançar cada slot para o próximo banner de forma independente
            for (let i = 0; i < 4; i++) {
                // Avança para o próximo banner na sequência (0 -> 1 -> 2 -> ... -> N-1 -> 0)
                currentSquareBannerIndices[i] = (currentSquareBannerIndices[i] + 1) % totalSquareBanners;
                showSquareBannerInSlot(i, currentSquareBannerIndices[i]);
            }
        }

        // Inicializar banners
        if (totalSquareBanners > 0) {
            // Mostrar banner inicial em cada slot
            for (let i = 0; i < 4; i++) {
                showSquareBannerInSlot(i, currentSquareBannerIndices[i]);
            }

            // Auto-play carousel (trocar a cada 6 segundos) - funciona com qualquer quantidade de banners
            // Se houver apenas 1 banner, não precisa rodar o carrossel
            if (totalSquareBanners > 1) {
                setInterval(() => {
                    nextSquareBannerSlide();
                }, 6000);
            }
        }
    </script>

    <!-- Cookie Consent System -->
    <script src="cookie-consent.js?v=<?php echo time(); ?>"></script>
</body>
</html>