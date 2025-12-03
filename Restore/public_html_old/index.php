<?php
// Função para carregar notícias do arquivo JSON
function loadNews() {
    $newsFile = 'data/news.json';
    if (file_exists($newsFile)) {
        $content = file_get_contents($newsFile);
        return json_decode($content, true) ?: [];
    }
    return [];
}

// Carregar notícias
$allNews = loadNews();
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

// Notícias regulares para o grid (primeiras 6, incluindo destaque)
$regularNews = array_slice($allNews, 0, 6);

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
    <link rel="icon" type="image/png" href="img/apenaslogo.png">
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            transform: translateY(-50%) scale(1.1) !important;
            box-shadow: 0 6px 20px rgba(108, 67, 231, 0.5) !important;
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
            .featured-nav-btn {
                width: 35px !important;
                height: 35px !important;
                font-size: 14px !important;
            }
            
            .featured-nav-btn.prev {
                left: 10px !important;
                right: auto !important;
            }
            
            .featured-nav-btn.next {
                right: 10px !important;
                left: auto !important;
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

    <!-- Banner Carousel -->
    <?php include 'includes/banner-carousel.php'; ?>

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

    <!-- Weather Section -->
    <section class="weather-section">
        <div class="container">
            <div class="weather-header">
                <h2><i class="fas fa-cloud-sun"></i> Previsão do Tempo</h2>
            </div>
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

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="content-grid">
                <!-- News Feed -->
                <section class="news-feed">
                    <div class="section-header">
                        <h2>Últimas Notícias</h2>
                        <div class="filter-tabs">
                            <button class="filter-tab active" data-category="Todas">Todas</button>
                            <button class="filter-tab" data-category="Política">Política</button>
                            <button class="filter-tab" data-category="Economia">Economia</button>
                            <button class="filter-tab" data-category="Esportes">Esportes</button>
                            <button class="filter-tab" data-category="Tecnologia">Tecnologia</button>
                            <button class="filter-tab" data-category="Cultura">Cultura</button>
                            <button class="filter-tab" data-category="Geral">Geral</button>
                        </div>
                    </div>
                    
                    <div class="news-grid">
                        <?php if (!empty($regularNews)): ?>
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
                        <?php else: ?>
                            <!-- Placeholder quando não há notícias -->
                            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #6b7280;">
                                <i class="fas fa-newspaper" style="font-size: 4rem; margin-bottom: 1rem; color: #d1d5db;"></i>
                                <h3>Nenhuma notícia encontrada</h3>
                                <p>Suas notícias aparecerão aqui quando forem criadas.</p>
                                <a href="admin/" style="display: inline-block; margin-top: 1rem; background: #2563eb; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
                                    <i class="fas fa-plus"></i> Criar primeira notícia
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (count($allNews) > 6): ?>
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
                <!--<div class="footer-section">
                    <h4>Empresa</h4>
                    <ul>
                        <li><a href="#">Sobre nós</a></li>
                        <li><a href="#">Contato</a></li>
                        <li><a href="#">Trabalhe conosco</a></li>
                        <li><a href="#">Anuncie</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#">Termos de uso</a></li>
                        <li><a href="#">Política de privacidade</a></li>
                        <li><a href="#">Cookies</a></li>
                        <li><a href="admin/">Painel Admin</a></li>
                    </ul>
                </div>-->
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

        function nextFeatured() {
            currentFeaturedIndex = (currentFeaturedIndex + 1) % totalFeatured;
            showFeatured(currentFeaturedIndex);
            resetAutoCarousel();
        }

        function prevFeatured() {
            currentFeaturedIndex = (currentFeaturedIndex - 1 + totalFeatured) % totalFeatured;
            showFeatured(currentFeaturedIndex);
            resetAutoCarousel();
        }

        function startAutoCarousel() {
            if (totalFeatured > 1) {
                featuredInterval = setInterval(() => {
                    nextFeatured();
                }, 6000); // 6 seconds
            }
        }

        function stopAutoCarousel() {
            if (featuredInterval) {
                clearInterval(featuredInterval);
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
                    featuredStory.addEventListener('mouseenter', stopAutoCarousel);
                    featuredStory.addEventListener('mouseleave', startAutoCarousel);
                }
            }
        });
    </script>
    <script src="script.js"></script>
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
</body>
</html>