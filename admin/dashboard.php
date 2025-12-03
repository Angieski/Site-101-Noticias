<?php
session_start();

// Verificar se está logado
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Carregar configurações do sistema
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

// Carregar notícias existentes
$news = loadNews();
$newsCount = count($news);
$recentNews = array_slice($news, 0, 5); // Últimas 5 notícias

// Configurações do sistema usando config
$maxNews = getConfig('MAX_NEWS_LIMIT', 100);
$newsPercentage = getNewsUsagePercentage($newsCount);

// Calcular total de visualizações
$totalViews = 0;
foreach ($news as $article) {
    $totalViews += (int)getNewsViews($article['id']);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - 101 Noticias Admin</title>
    <link rel="icon" type="image/png" href="../img/apenaslogo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1a1a1a;
        }

        /* Admin Header */
        .admin-header {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 70px;
        }

        .admin-logo {
            display: flex;
            align-items: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: #6366f1;
        }

        .admin-nav {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .admin-nav a {
            text-decoration: none;
            color: #64748b;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            color: #6366f1;
            background: #f1f5f9;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logout-btn {
            background: #dc2626;
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .logout-btn:hover {
            background: #b91c1c;
        }

        /* Main Content */
        .dashboard-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .dashboard-header {
            margin-bottom: 2rem;
        }

        .dashboard-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .dashboard-subtitle {
            color: #6b7280;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: #fff;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: #2563eb;
            color: #fff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #6b7280;
            font-weight: 500;
        }

        /* Action Buttons */
        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .action-card {
            background: #fff;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .action-card:hover {
            transform: translateY(-4px);
        }

        .action-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
        }

        .action-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .action-description {
            color: #6b7280;
            margin-bottom: 1.5rem;
        }

        .action-btn {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        /* Recent News */
        .recent-section {
            background: #fff;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .recent-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .recent-title {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .view-all-btn {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        .news-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .news-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .news-item:hover {
            background: #f8fafc;
        }

        .news-thumbnail {
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, #e2e8f0, #cbd5e1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
        }

        .news-info {
            flex: 1;
        }

        .news-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: #1a1a1a;
        }

        .news-meta {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .news-actions {
            display: flex;
            gap: 0.5rem;
        }

        .edit-btn, .delete-btn {
            padding: 0.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .edit-btn {
            background: #f59e0b;
            color: #fff;
        }

        .delete-btn {
            background: #dc2626;
            color: #fff;
        }

        .edit-btn:hover {
            background: #d97706;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .no-news {
            text-align: center;
            color: #6b7280;
            font-style: italic;
            padding: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
            }

            .admin-nav {
                gap: 1rem;
            }

            .dashboard-container {
                padding: 0 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                grid-template-columns: 1fr;
            }

            .news-item {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="admin-header">
        <div class="header-container">
            <div class="admin-logo">
                <img src="../img/apenaslogo.png" alt="101 Notícias" style="height: 35px; width: auto; margin-right: 10px; vertical-align: middle;">
                <span>Admin</span>
            </div>
            <nav class="admin-nav">
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="create-news.php">Nova Notícia</a>
                <a href="manage-news.php">Gerenciar Notícias</a>
                <a href="manage-banners.php">Gerenciar Banners</a>
                <a href="../index.php" target="_blank">Ver Site</a>
            </nav>
            <div class="user-info">
                <span>Olá, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</span>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Sair
                </a>
            </div>
        </div>
    </header>

    <!-- Main Dashboard -->
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Dashboard</h1>
            <p class="dashboard-subtitle">Gerencie seu portal de notícias</p>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="stat-number"><?php echo $newsCount; ?> / <?php echo $maxNews; ?></div>
                <div class="stat-label">Notícias (<?php echo $newsPercentage; ?>% do limite)</div>
                <?php if ($newsPercentage > 90): ?>
                    <div style="color: #dc2626; font-size: 0.8rem; margin-top: 0.5rem;">
                        <i class="fas fa-warning"></i> Próximo do limite
                    </div>
                <?php elseif ($newsPercentage > 75): ?>
                    <div style="color: #f59e0b; font-size: 0.8rem; margin-top: 0.5rem;">
                        <i class="fas fa-info-circle"></i> Uso moderado
                    </div>
                <?php endif; ?>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-number"><?php echo number_format($totalViews, 0, ',', '.'); ?></div>
                <div class="stat-label">Total de Visualizações</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #10b981;">
                    <i class="fas fa-server"></i>
                </div>
                <div class="stat-number"><?php echo round(filesize('../data/news.json') / 1024, 1); ?> KB</div>
                <div class="stat-label">Tamanho do Arquivo</div>
            </div>
        </div>

        <!-- System Info -->
        <?php if (shouldShowWarning($newsCount)): ?>
        <div class="stat-card" style="margin-bottom: 2rem; background: <?php echo isCriticalUsage($newsCount) ? '#fef2f2' : '#fefce8'; ?>; border-left: 4px solid <?php echo isCriticalUsage($newsCount) ? '#dc2626' : '#f59e0b'; ?>;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas fa-<?php echo isCriticalUsage($newsCount) ? 'exclamation-triangle' : 'info-circle'; ?>" style="color: <?php echo isCriticalUsage($newsCount) ? '#dc2626' : '#f59e0b'; ?>; font-size: 1.5rem;"></i>
                <div>
                    <h4 style="color: <?php echo isCriticalUsage($newsCount) ? '#dc2626' : '#f59e0b'; ?>; margin-bottom: 0.25rem;">
                        <?php echo isCriticalUsage($newsCount) ? 'Limite de Notícias Quase Atingido' : 'Monitoramento de Capacidade'; ?>
                    </h4>
                    <p style="color: #4b5563; font-size: 0.9rem; margin: 0;">
                        Você está usando <?php echo $newsPercentage; ?>% do limite máximo (<?php echo $newsCount; ?>/<?php echo $maxNews; ?>).
                        <?php if (isCriticalUsage($newsCount)): ?>
                            Ao criar novas notícias, as mais antigas serão automaticamente removidas para manter a performance.
                        <?php else: ?>
                            Quando atingir 100%, as notícias mais antigas serão automaticamente removidas ao criar novas.
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-plus"></i>
                </div>
                <h3 class="action-title">Nova Notícia</h3>
                <p class="action-description">Crie e publique uma nova notícia no seu portal</p>
                <a href="create-news.php" class="action-btn">Criar Notícia</a>
            </div>
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <h3 class="action-title">Gerenciar Notícias</h3>
                <p class="action-description">Edite, exclua ou organize suas notícias existentes</p>
                <a href="manage-news.php" class="action-btn">Gerenciar</a>
            </div>
            <div class="action-card">
                <div class="action-icon">
                    <i class="fas fa-images"></i>
                </div>
                <h3 class="action-title">Gerenciar Banners</h3>
                <p class="action-description">Adicione e gerencie banners publicitários do site</p>
                <a href="manage-banners.php" class="action-btn">Gerenciar</a>
            </div>
        </div>

        <!-- Recent News -->
        <div class="recent-section">
            <div class="recent-header">
                <h2 class="recent-title">Notícias Recentes</h2>
                <a href="manage-news.php" class="view-all-btn">Ver todas</a>
            </div>
            <div class="news-list">
                <?php if (empty($recentNews)): ?>
                    <div class="no-news">
                        <i class="fas fa-newspaper"></i><br>
                        Nenhuma notícia encontrada. <a href="create-news.php">Crie sua primeira notícia!</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($recentNews as $index => $article): ?>
                        <div class="news-item">
                            <div class="news-thumbnail">
                                <i class="fas fa-image"></i>
                            </div>
                            <div class="news-info">
                                <div class="news-title"><?php echo htmlspecialchars($article['title']); ?></div>
                                <div class="news-meta">
                                    <?php echo htmlspecialchars($article['category']); ?> • 
                                    <?php echo date('d/m/Y H:i', strtotime($article['created_at'])); ?>
                                </div>
                            </div>
                            <div class="news-actions">
                                <button class="edit-btn" onclick="editNews(<?php echo $index; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="delete-btn" onclick="deleteNews(<?php echo $index; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function editNews(index) {
            window.location.href = `edit-news.php?id=${index}`;
        }

        function deleteNews(index) {
            if (confirm('Tem certeza que deseja excluir esta notícia?')) {
                fetch('delete-news.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id=${index}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Erro ao excluir notícia: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erro ao excluir notícia');
                });
            }
        }

        // Auto-refresh stats every 30 seconds
        setInterval(() => {
            // Refresh page to update stats (in a real app, you'd use AJAX)
            // location.reload();
        }, 30000);
    </script>
</body>
</html>