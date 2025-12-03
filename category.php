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

// Função para formatar data em português
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'Agora';
    if ($time < 3600) return floor($time/60) . 'min';
    if ($time < 86400) return floor($time/3600) . 'h';
    if ($time < 2592000) return floor($time/86400) . 'd';
    
    return date('d/m/Y', strtotime($datetime));
}

// Obter categoria da URL
$category = $_GET['cat'] ?? null;

// Lista de categorias válidas
$validCategories = ['Política', 'Economia', 'Esportes', 'Tecnologia', 'Cultura', 'Saúde', 'Educação', 'Região', 'Acidentes', 'Geral'];

if (!$category || !in_array($category, $validCategories)) {
    header('Location: index.php');
    exit;
}

// Carregar todas as notícias
$allNews = loadNews();

// Filtrar notícias por categoria
$categoryNews = array_filter($allNews, function($news) use ($category) {
    return $news['category'] === $category;
});

// Paginação
$perPage = 12;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;
$totalNews = count($categoryNews);
$totalPages = ceil($totalNews / $perPage);

// Aplicar paginação
$paginatedNews = array_slice($categoryNews, $offset, $perPage);

// Notícia em destaque da categoria (primeira da lista)
$featuredCategoryNews = !empty($categoryNews) ? reset($categoryNews) : null;

// Estatísticas da categoria
$categoryStats = [
    'total' => $totalNews,
    'this_month' => count(array_filter($categoryNews, function($news) {
        return date('Y-m', strtotime($news['created_at'])) === date('Y-m');
    })),
    'this_week' => count(array_filter($categoryNews, function($news) {
        return strtotime($news['created_at']) >= strtotime('-1 week');
    }))
];

// Categorias relacionadas (para sugestão)
$relatedCategories = array_filter($validCategories, function($cat) use ($category) {
    return $cat !== $category;
});
shuffle($relatedCategories);
$relatedCategories = array_slice($relatedCategories, 0, 4);

// Meta para SEO
$pageTitle = "$category - 101 Noticias";
$pageDescription = "Últimas notícias de $category no 101 Noticias. Confira todas as atualizações e informações relevantes sobre $category.";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <?php if ($featuredCategoryNews && !empty($featuredCategoryNews['images'])): ?>
    <meta property="og:image" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/noticiasvale/uploads/' . htmlspecialchars($featuredCategoryNews['images'][0]['filename']); ?>">
    <?php else: ?>
    <meta property="og:image" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/noticiasvale/img/logoblack.png'; ?>">
    <?php endif; ?>
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="101 Notícias">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <?php if ($featuredCategoryNews && !empty($featuredCategoryNews['images'])): ?>
    <meta name="twitter:image" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/noticiasvale/uploads/' . htmlspecialchars($featuredCategoryNews['images'][0]['filename']); ?>">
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
        /* Category Page Specific Styles */
        .category-header {
            background: linear-gradient(135deg, #6C43E7 0%, #4C1D95 100%);
            color: white;
            padding: 4rem 0 2rem;
            position: relative;
            overflow: hidden;
        }

        .category-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .category-header .container {
            position: relative;
            z-index: 2;
        }

        .category-breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .category-breadcrumb a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .category-breadcrumb a:hover {
            color: white;
        }

        .category-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .category-description {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            backdrop-filter: blur(10px);
        }

        .stat-number {
            font-weight: 700;
            font-size: 1.1rem;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* Featured News in Category */
        .category-featured {
            margin: -2rem 0 4rem 0;
            position: relative;
            z-index: 3;
        }

        .featured-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 400px;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .featured-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .featured-image {
            position: relative;
            overflow: hidden;
        }

        .featured-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .featured-card:hover .featured-image img {
            transform: scale(1.05);
        }

        .featured-content {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .featured-category {
            display: inline-block;
            background: linear-gradient(45deg, #6C43E7, #8B5CF6);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(108, 67, 231, 0.3);
        }

        .featured-title {
            font-size: 1.8rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 1rem;
            color: #1E1E1E;
        }

        .featured-excerpt {
            color: #666666;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .featured-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.9rem;
            color: #888888;
        }

        /* News Grid */
        .category-content {
            padding: 2rem 0;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1E1E1E;
        }

        .view-toggle {
            display: flex;
            gap: 0.5rem;
        }

        .toggle-btn {
            padding: 0.5rem;
            border: 2px solid #E7E6E6;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .toggle-btn.active,
        .toggle-btn:hover {
            border-color: #6C43E7;
            background: linear-gradient(45deg, #6C43E7, #8B5CF6);
            color: white;
            box-shadow: 0 4px 15px rgba(108, 67, 231, 0.3);
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        /* Seletores mais específicos */
        #newsGrid {
            grid-template-columns: repeat(3, 1fr) !important;
        }

        .category-content .news-grid {
            grid-template-columns: repeat(3, 1fr) !important;
        }

        .news-list {
            display: none;
            flex-direction: column;
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .news-list.active {
            display: flex;
        }

        .news-grid.hidden {
            display: none;
        }

        /* List View Specific */
        .news-list-item {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            display: grid;
            grid-template-columns: 200px 1fr auto;
            gap: 1.5rem;
            align-items: center;
            box-shadow: 0 2px 10px rgba(108, 67, 231, 0.05);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid #F3F3F3;
        }

        .news-list-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 67, 231, 0.15);
            border-color: #6C43E7;
        }

        .list-image {
            aspect-ratio: 16/9;
            border-radius: 8px;
            overflow: hidden;
        }

        .list-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .list-content h3 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .list-excerpt {
            color: #666666;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 0.75rem;
        }

        .list-meta {
            font-size: 0.85rem;
            color: #888888;
        }

        .list-date {
            color: #666666;
            font-size: 0.85rem;
            text-align: right;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            margin: 3rem 0;
        }

        .pagination a,
        .pagination span {
            padding: 0.75rem 1rem;
            border: 1px solid #E7E6E6;
            background: white;
            color: #1E1E1E;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .pagination a:hover {
            background: linear-gradient(45deg, #6C43E7, #8B5CF6);
            color: white;
            border-color: #6C43E7;
            box-shadow: 0 4px 15px rgba(108, 67, 231, 0.3);
        }

        .pagination .current {
            background: linear-gradient(45deg, #6C43E7, #8B5CF6);
            color: white;
            border-color: #6C43E7;
            box-shadow: 0 4px 15px rgba(108, 67, 231, 0.3);
        }

        .pagination .disabled {
            color: #888888;
            cursor: not-allowed;
        }

        /* Sidebar */
        .category-sidebar {
            background: #E7E6E6;
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid #D4D4D4;
        }

        .sidebar-section {
            margin-bottom: 2rem;
        }

        .sidebar-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #1E1E1E;
        }

        .related-categories {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .category-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem;
            background: white;
            border-radius: 8px;
            color: #1E1E1E;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid #D4D4D4;
        }

        .category-link:hover {
            background: linear-gradient(45deg, #6C43E7, #8B5CF6);
            color: white;
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(108, 67, 231, 0.3);
        }

        /* Dark theme support */
        .dark-theme .category-content,
        .dark-theme .category-sidebar {
            background: #1E1E1E;
            color: #E7E6E6;
        }

        .dark-theme .featured-card,
        .dark-theme .news-list-item,
        .dark-theme .category-link {
            background: #2A2A2A;
            border-color: #444444;
        }

        .dark-theme .featured-title,
        .dark-theme .section-title,
        .dark-theme .sidebar-title {
            color: #E7E6E6;
        }

        .dark-theme .category-sidebar {
            background: #2A2A2A;
            border-color: #444444;
        }

        /* Additional dark theme fixes */
        .dark-theme .featured-excerpt,
        .dark-theme .list-excerpt {
            color: #CCCCCC;
        }

        .dark-theme .featured-meta,
        .dark-theme .list-meta,
        .dark-theme .list-date {
            color: #888888;
        }

        .dark-theme .toggle-btn {
            background: #2A2A2A;
            border-color: #444444;
            color: #E7E6E6;
        }

        .dark-theme .pagination a,
        .dark-theme .pagination span {
            background: #2A2A2A;
            border-color: #444444;
            color: #E7E6E6;
        }

        .dark-theme .pagination .disabled {
            color: #666666;
        }

        .dark-theme .list-content h3 {
            color: #E7E6E6;
        }

        .dark-theme .category-link {
            color: #E7E6E6;
        }

        .dark-theme .category-link:hover {
            color: #E7E6E6;
        }

        /* Content grid mobile layout */
        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr !important;
                gap: 2rem !important;
            }

            .category-sidebar {
                order: 2;
            }

            section {
                order: 1;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .category-title {
                font-size: 2rem;
            }

            .stat-item {
                padding: 0.5rem 1rem;
            }

            .featured-card {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .featured-image {
                height: 250px;
            }

            .featured-content {
                padding: 2rem;
            }

            .news-grid,
            #newsGrid,
            .category-content .news-grid {
                grid-template-columns: 1fr !important;
            }

            .news-list-item {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .list-image {
                justify-self: center;
                width: 100%;
                max-width: 300px;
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
            .content-grid, .news-grid, .footer-content, .category-header,
            .category-content, .category-stats, .view-toggle {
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
                        <li><a href="category.php?cat=Política" class="nav-link <?php echo $category === 'Política' ? 'active' : ''; ?>">Política</a></li>
                        <li><a href="category.php?cat=Economia" class="nav-link <?php echo $category === 'Economia' ? 'active' : ''; ?>">Economia</a></li>
                        <li><a href="category.php?cat=Esportes" class="nav-link <?php echo $category === 'Esportes' ? 'active' : ''; ?>">Esportes</a></li>
                        <li><a href="category.php?cat=Tecnologia" class="nav-link <?php echo $category === 'Tecnologia' ? 'active' : ''; ?>">Tecnologia</a></li>
                        <li><a href="category.php?cat=Cultura" class="nav-link <?php echo $category === 'Cultura' ? 'active' : ''; ?>">Cultura</a></li>
                        <li><a href="category.php?cat=Região" class="nav-link <?php echo $category === 'Região' ? 'active' : ''; ?>">Região</a></li>
                        <li><a href="category.php?cat=Acidentes" class="nav-link <?php echo $category === 'Acidentes' ? 'active' : ''; ?>">Acidentes</a></li>
                        <li><a href="category.php?cat=Geral" class="nav-link <?php echo $category === 'Geral' ? 'active' : ''; ?>">Geral</a></li>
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

    <!-- Category Header -->
    <section class="category-header">
        <div class="container">
            <div class="category-breadcrumb">
                <a href="index.php">Início</a>
                <i class="fas fa-chevron-right"></i>
                <span><?php echo htmlspecialchars($category); ?></span>
            </div>
            
            <h1 class="category-title"><?php echo htmlspecialchars($category); ?></h1>
            <p class="category-description">
                Fique por dentro das últimas notícias de <?php echo htmlspecialchars($category); ?>. 
                Informações atualizadas e conteúdo relevante sobre <?php echo htmlspecialchars(strtolower($category)); ?>.
            </p>
        </div>
    </section>

    <!-- Featured News -->
    <?php if ($featuredCategoryNews): ?>
    <section class="category-featured">
        <div class="container">
            <div class="featured-card" onclick="location.href='news.php?id=<?php echo $featuredCategoryNews['id']; ?>'" style="cursor: pointer;">
                <div class="featured-image">
                    <?php if (!empty($featuredCategoryNews['images'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($featuredCategoryNews['images'][0]['filename']); ?>" 
                             alt="<?php echo htmlspecialchars($featuredCategoryNews['title']); ?>">
                    <?php else: ?>
                        <div style="background: linear-gradient(45deg, #e2e8f0, #cbd5e1); height: 100%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-image" style="font-size: 4rem; color: #94a3b8;"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="featured-content">
                    <span class="featured-category"><?php echo htmlspecialchars($featuredCategoryNews['category']); ?></span>
                    <h2 class="featured-title"><?php echo htmlspecialchars($featuredCategoryNews['title']); ?></h2>
                    <p class="featured-excerpt"><?php echo htmlspecialchars($featuredCategoryNews['excerpt']); ?></p>
                    <div class="featured-meta">
                        <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($featuredCategoryNews['author']); ?></span>
                        <span><i class="fas fa-clock"></i> <?php echo timeAgo($featuredCategoryNews['created_at']); ?></span>
                        <span><i class="fas fa-eye"></i> <?php echo number_format(getNewsViews($featuredCategoryNews['id'])); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="category-content">
        <div class="container">
            <div class="content-grid" style="display: grid; grid-template-columns: 1fr 300px; gap: 3rem;">
                <!-- News Section -->
                <section>
                    <?php if (!empty($paginatedNews)): ?>
                        <div class="section-header">
                            <h2 class="section-title">
                                Todas as notícias 
                                <span style="font-size: 0.8em; color: #6b7280;">(<?php echo $totalNews; ?>)</span>
                            </h2>
                            <div class="view-toggle">
                                <button class="toggle-btn active" id="gridToggle">
                                    <i class="fas fa-th"></i>
                                </button>
                                <button class="toggle-btn" id="listToggle">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Grid View -->
                        <div class="news-grid" id="newsGrid">
                            <?php foreach ($paginatedNews as $news): ?>
                                <article class="news-card" onclick="location.href='news.php?id=<?php echo $news['id']; ?>'" style="cursor: pointer;">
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

                        <!-- List View -->
                        <div class="news-list" id="newsList">
                            <?php foreach ($paginatedNews as $news): ?>
                                <article class="news-list-item" onclick="location.href='news.php?id=<?php echo $news['id']; ?>'">
                                    <div class="list-image">
                                        <?php if (!empty($news['images'])): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($news['images'][0]['filename']); ?>" 
                                                 alt="<?php echo htmlspecialchars($news['title']); ?>">
                                        <?php else: ?>
                                            <div class="image-placeholder" style="height: 100%;">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="list-content">
                                        <h3><?php echo htmlspecialchars($news['title']); ?></h3>
                                        <p class="list-excerpt"><?php echo htmlspecialchars($news['excerpt']); ?></p>
                                        <div class="list-meta">
                                            Por <?php echo htmlspecialchars($news['author']); ?> •
                                            <?php echo number_format(getNewsViews($news['id'])); ?> visualizações
                                        </div>
                                    </div>
                                    <div class="list-date">
                                        <?php echo timeAgo($news['created_at']); ?>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <!-- Pagination -->
                        <?php if ($totalPages > 1): ?>
                            <div class="pagination">
                                <?php if ($page > 1): ?>
                                    <a href="?cat=<?php echo urlencode($category); ?>&page=<?php echo $page - 1; ?>">
                                        <i class="fas fa-chevron-left"></i> Anterior
                                    </a>
                                <?php else: ?>
                                    <span class="disabled">
                                        <i class="fas fa-chevron-left"></i> Anterior
                                    </span>
                                <?php endif; ?>

                                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                                    <?php if ($i == $page): ?>
                                        <span class="current"><?php echo $i; ?></span>
                                    <?php else: ?>
                                        <a href="?cat=<?php echo urlencode($category); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php if ($page < $totalPages): ?>
                                    <a href="?cat=<?php echo urlencode($category); ?>&page=<?php echo $page + 1; ?>">
                                        Próxima <i class="fas fa-chevron-right"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="disabled">
                                        Próxima <i class="fas fa-chevron-right"></i>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- Empty State -->
                        <div style="text-align: center; padding: 4rem 2rem; color: #6b7280;">
                            <i class="fas fa-newspaper" style="font-size: 4rem; margin-bottom: 1rem; color: #d1d5db;"></i>
                            <h3>Nenhuma notícia encontrada</h3>
                            <p>Não há notícias publicadas na categoria <?php echo htmlspecialchars($category); ?> ainda.</p>
                            <a href="index.php" style="display: inline-block; margin-top: 1rem; background: #2563eb; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
                                <i class="fas fa-home"></i> Voltar ao início
                            </a>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- Sidebar -->
                <aside class="category-sidebar">
                    <div class="sidebar-section">
                        <h3 class="sidebar-title">Outras Categorias</h3>
                        <div class="related-categories">
                            <?php foreach ($relatedCategories as $relatedCat): ?>
                                <a href="category.php?cat=<?php echo urlencode($relatedCat); ?>" class="category-link">
                                    <span><?php echo htmlspecialchars($relatedCat); ?></span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="sidebar-section">
                        <h3 class="sidebar-title">Navegação Rápida</h3>
                        <div class="related-categories">
                            <a href="index.php" class="category-link">
                                <span><i class="fas fa-home"></i> Página Inicial</span>
                            </a>
                            <?php if ($totalNews > 0): ?>
                                <?php 
                                // Garantir que pegamos a primeira notícia da categoria (mais recente)
                                $mostRecentNews = reset($categoryNews);
                                ?>
                                <a href="news.php?id=<?php echo $mostRecentNews['id']; ?>" class="category-link">
                                    <span><i class="fas fa-star"></i> Notícia Mais Recente</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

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
        // View Toggle Functionality
        const gridToggle = document.getElementById('gridToggle');
        const listToggle = document.getElementById('listToggle');
        const newsGrid = document.getElementById('newsGrid');
        const newsList = document.getElementById('newsList');

        gridToggle.addEventListener('click', () => {
            gridToggle.classList.add('active');
            listToggle.classList.remove('active');
            newsGrid.style.display = 'grid';
            newsList.style.display = 'none';
            localStorage.setItem('newsViewMode', 'grid');
        });

        listToggle.addEventListener('click', () => {
            listToggle.classList.add('active');
            gridToggle.classList.remove('active');
            newsGrid.style.display = 'none';
            newsList.style.display = 'flex';
            localStorage.setItem('newsViewMode', 'list');
        });

        // Load saved view mode
        const savedViewMode = localStorage.getItem('newsViewMode');
        if (savedViewMode === 'list') {
            listToggle.click();
        }

        // Smooth scroll for pagination
        document.querySelectorAll('.pagination a').forEach(link => {
            link.addEventListener('click', function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });

        // Animation removed for better mobile performance
        /*
        const categoryObserverOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const categoryObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, categoryObserverOptions);

        // Observe all news cards
        document.querySelectorAll('.news-card, .news-list-item').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            categoryObserver.observe(card);
        });
        */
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
                const containers = document.querySelectorAll('.container, .nav-wrapper, .hero-content, .weather-grid, .megasena-card, .content-grid, .news-grid, .footer-content, .category-header, .category-content, .category-stats, .view-toggle');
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