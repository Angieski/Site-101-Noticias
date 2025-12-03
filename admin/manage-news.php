<?php
session_start();

// Verificar se está logado
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Incluir funções de configuração (inclui getNewsViews)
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
$totalNews = count($news);

// Paginação
$perPage = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $perPage;
$totalPages = ceil($totalNews / $perPage);
$paginatedNews = array_slice($news, $offset, $perPage, true);

// Filtro por categoria
$filterCategory = $_GET['category'] ?? '';
if ($filterCategory) {
    $filteredNews = array_filter($news, function($article) use ($filterCategory) {
        return $article['category'] === $filterCategory;
    });
    $paginatedNews = array_slice($filteredNews, $offset, $perPage, true);
    $totalNews = count($filteredNews);
    $totalPages = ceil($totalNews / $perPage);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Notícias - 101 Noticias Admin</title>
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

        .back-btn {
            background: #6b7280;
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .back-btn:hover {
            background: #4b5563;
        }

        /* Main Content */
        .manage-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .new-news-btn {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .new-news-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        /* Filters */
        .filters-section {
            background: #fff;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .filters-row {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .filter-select {
            padding: 0.5rem;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-size: 0.875rem;
        }

        .filter-select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .clear-filters {
            background: #6b7280;
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            cursor: pointer;
            text-decoration: none;
        }

        .clear-filters:hover {
            background: #4b5563;
        }

        /* Stats */
        .stats-bar {
            background: #fff;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .total-count {
            font-weight: 600;
            color: #374151;
        }

        /* News Table */
        .news-table-container {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .news-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .news-table th,
        .news-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #f3f4f6;
            overflow: hidden;
        }

        /* Larguras fixas para as colunas */
        .news-table th:nth-child(1),
        .news-table td:nth-child(1) {
            width: 40%;
        }

        .news-table th:nth-child(2),
        .news-table td:nth-child(2) {
            width: 12%;
        }

        .news-table th:nth-child(3),
        .news-table td:nth-child(3) {
            width: 15%;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .news-table th:nth-child(4),
        .news-table td:nth-child(4) {
            width: 8%;
            text-align: center;
        }

        .news-table th:nth-child(5),
        .news-table td:nth-child(5) {
            width: 8%;
            text-align: center;
        }

        .news-table th:nth-child(6),
        .news-table td:nth-child(6) {
            width: 8%;
            text-align: center;
        }

        /* Coluna de Ações - largura fixa */
        .news-table th:last-child,
        .news-table td:last-child {
            width: 180px;
            min-width: 180px;
            white-space: nowrap;
            padding-left: 0.5rem;
            padding-right: 1rem;
        }

        .news-table th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
        }

        .news-table tbody tr:hover {
            background: #f8fafc;
        }

        .news-title {
            font-weight: 600;
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .news-category {
            display: inline-block;
            background: #2563eb;
            color: #fff;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .news-date {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .news-status {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-published {
            background: #d1fae5;
            color: #065f46;
        }

        .status-featured {
            background: #fef3c7;
            color: #92400e;
        }

        .news-actions {
            display: flex;
            gap: 0.3rem;
            flex-wrap: nowrap;
            justify-content: flex-start;
            align-items: center;
            width: 100%;
            max-width: 140px;
        }

        .action-btn {
            padding: 0.4rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            flex-shrink: 0;
        }
        
        .action-btn i {
            font-size: 0.875rem;
        }

        .edit-btn {
            background: #f59e0b;
            color: #fff;
        }

        .delete-btn {
            background: #dc2626;
            color: #fff;
        }

        .view-btn {
            background: #059669;
            color: #fff;
        }

        .edit-btn:hover {
            background: #d97706;
            transform: scale(1.1);
        }

        .delete-btn:hover {
            background: #b91c1c;
            transform: scale(1.1);
        }

        .view-btn:hover {
            background: #047857;
            transform: scale(1.1);
        }

        .external-btn {
            background: #7c3aed;
            color: #fff;
        }

        .external-btn:hover {
            background: #6d28d9;
            transform: scale(1.1);
        }

        .text-center {
            text-align: center;
        }

        .images-count {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-weight: 600;
        }

        .views-count {
            font-weight: 600;
            color: #374151;
        }

        .status-group {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin: 2rem 0;
        }

        .page-btn {
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
            background: #fff;
            color: #374151;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .page-btn:hover,
        .page-btn.active {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
        }

        .page-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* No Results */
        .no-results {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }

        .no-results i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #d1d5db;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .news-table-container {
                overflow-x: auto;
                overflow-y: visible;
            }
            
            .news-table {
                min-width: 800px;
            }
            
            /* Garantir que os botões de ação não sejam cortados */
            .news-actions {
                white-space: nowrap;
                max-width: 180px;
                flex-wrap: nowrap;
                gap: 0.3rem;
            }
            
            .news-table th:last-child,
            .news-table td:last-child {
                width: 200px;
                min-width: 200px;
                padding-left: 0.5rem;
                padding-right: 1rem;
            }
        }

        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
            }

            .admin-nav {
                gap: 1rem;
            }

            .manage-container {
                padding: 0 15px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .filters-row {
                flex-direction: column;
                align-items: stretch;
            }

            .stats-bar {
                flex-direction: column;
                gap: 1rem;
            }

            .pagination {
                flex-wrap: wrap;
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
                <a href="dashboard.php">Dashboard</a>
                <a href="create-news.php">Nova Notícia</a>
                <a href="manage-news.php" class="active">Gerenciar Notícias</a>
                <a href="manage-banners.php">Gerenciar Banners</a>
                <a href="../index.php" target="_blank">Ver Site</a>
            </nav>
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <div class="manage-container">
        <div class="page-header">
            <div>
                <h1 class="page-title">Gerenciar Notícias</h1>
                <p style="color: #6b7280;">Edite, exclua ou organize suas notícias</p>
            </div>
            <div class="header-actions">
                <a href="create-news.php" class="new-news-btn">
                    <i class="fas fa-plus"></i> Nova Notícia
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-section">
            <form method="GET" class="filters-row">
                <div class="filter-group">
                    <label>Categoria:</label>
                    <select name="category" class="filter-select" onchange="this.form.submit()">
                        <option value="">Todas as categorias</option>
                        <option value="Política" <?php echo $filterCategory === 'Política' ? 'selected' : ''; ?>>Política</option>
                        <option value="Economia" <?php echo $filterCategory === 'Economia' ? 'selected' : ''; ?>>Economia</option>
                        <option value="Esportes" <?php echo $filterCategory === 'Esportes' ? 'selected' : ''; ?>>Esportes</option>
                        <option value="Tecnologia" <?php echo $filterCategory === 'Tecnologia' ? 'selected' : ''; ?>>Tecnologia</option>
                        <option value="Cultura" <?php echo $filterCategory === 'Cultura' ? 'selected' : ''; ?>>Cultura</option>
                        <option value="Saúde" <?php echo $filterCategory === 'Saúde' ? 'selected' : ''; ?>>Saúde</option>
                        <option value="Educação" <?php echo $filterCategory === 'Educação' ? 'selected' : ''; ?>>Educação</option>
                        <option value="Região" <?php echo $filterCategory === 'Região' ? 'selected' : ''; ?>>Região</option>
                        <option value="Acidentes" <?php echo $filterCategory === 'Acidentes' ? 'selected' : ''; ?>>Acidentes</option>
                        <option value="Geral" <?php echo $filterCategory === 'Geral' ? 'selected' : ''; ?>>Geral</option>
                    </select>
                </div>
                <?php if ($filterCategory): ?>
                    <a href="manage-news.php" class="clear-filters">Limpar filtros</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Stats -->
        <div class="stats-bar">
            <div class="total-count">
                Total: <?php echo $totalNews; ?> notícia<?php echo $totalNews !== 1 ? 's' : ''; ?>
            </div>
            <?php if ($totalPages > 1): ?>
                <div>
                    Página <?php echo $page; ?> de <?php echo $totalPages; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- News Table -->
        <div class="news-table-container">
            <?php if (empty($paginatedNews)): ?>
                <div class="no-results">
                    <i class="fas fa-newspaper"></i>
                    <h3>Nenhuma notícia encontrada</h3>
                    <p>Não há notícias para exibir com os filtros atuais.</p>
                    <a href="create-news.php" class="new-news-btn" style="margin-top: 1rem; display: inline-block;">
                        <i class="fas fa-plus"></i> Criar primeira notícia
                    </a>
                </div>
            <?php else: ?>
                <table class="news-table">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Categoria</th>
                            <th>Autor</th>
                            <th>Imagens</th>
                            <th>Visualizações</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($paginatedNews as $index => $article): ?>
                            <tr>
                                <td>
                                    <div class="news-title" title="<?php echo htmlspecialchars($article['title']); ?>">
                                        <?php echo htmlspecialchars($article['title']); ?>
                                    </div>
                                    <div class="news-excerpt" style="font-size: 0.8rem; color: #6b7280; margin-top: 0.25rem;">
                                        <?php echo htmlspecialchars(substr($article['excerpt'] ?? '', 0, 80)) . (strlen($article['excerpt'] ?? '') > 80 ? '...' : ''); ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="news-category">
                                        <?php echo htmlspecialchars($article['category']); ?>
                                    </span>
                                </td>
                                <td title="<?php echo htmlspecialchars($article['author']); ?>">
                                    <?php echo htmlspecialchars(strlen($article['author']) > 20 ? substr($article['author'], 0, 17) . '...' : $article['author']); ?>
                                </td>
                                <td class="text-center">
                                    <?php if (!empty($article['images'])): ?>
                                        <span class="images-count">
                                            <i class="fas fa-images" style="color: #059669;"></i>
                                            <?php echo count($article['images']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #9ca3af;">
                                            <i class="fas fa-image"></i> 0
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="views-count">
                                        <?php echo number_format(getNewsViews($article['id'])); ?>
                                    </span>
                                </td>
                                <td class="news-date">
                                    <div><?php echo date('d/m/Y', strtotime($article['created_at'])); ?></div>
                                    <div style="font-size: 0.75rem; color: #6b7280;">
                                        <?php echo date('H:i', strtotime($article['created_at'])); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="status-group">
                                        <span class="news-status <?php echo $article['featured'] ? 'status-featured' : 'status-published'; ?>">
                                            <?php echo $article['featured'] ? 'Destaque' : 'Publicada'; ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="news-actions">
                                        <a href="view-news.php?id=<?php echo $index + $offset; ?>" class="action-btn view-btn" title="Visualizar">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="../news.php?id=<?php echo $article['id']; ?>" target="_blank" class="action-btn external-btn" title="Ver no Site">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <a href="edit-news.php?id=<?php echo $index + $offset; ?>" class="action-btn edit-btn" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="deleteNews(<?php echo $index + $offset; ?>)" class="action-btn delete-btn" title="Excluir">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?><?php echo $filterCategory ? '&category=' . urlencode($filterCategory) : ''; ?>" class="page-btn">
                        <i class="fas fa-chevron-left"></i> Anterior
                    </a>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <a href="?page=<?php echo $i; ?><?php echo $filterCategory ? '&category=' . urlencode($filterCategory) : ''; ?>" 
                       class="page-btn <?php echo $i === $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?><?php echo $filterCategory ? '&category=' . urlencode($filterCategory) : ''; ?>" class="page-btn">
                        Próxima <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function deleteNews(id) {
            if (confirm('Tem certeza que deseja excluir esta notícia? Esta ação não pode ser desfeita.')) {
                fetch('delete-news.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id=${id}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        const successMsg = document.createElement('div');
                        successMsg.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; z-index: 1000; border: 1px solid #a7f3d0;';
                        successMsg.innerHTML = '<i class="fas fa-check-circle"></i> Notícia excluída com sucesso!';
                        document.body.appendChild(successMsg);
                        
                        // Remove message and reload page
                        setTimeout(() => {
                            document.body.removeChild(successMsg);
                            location.reload();
                        }, 2000);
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

        // Auto-refresh every 5 minutes to show updated data
        setTimeout(() => {
            location.reload();
        }, 300000);
    </script>
</body>
</html>