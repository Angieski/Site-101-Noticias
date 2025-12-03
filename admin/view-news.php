<?php
session_start();

// Verificar se está logado
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Incluir funções de configuração
require_once '../includes/config.php';

// Função para carregar notícias
function loadNews() {
    $newsFile = '../data/news.json';
    if (file_exists($newsFile)) {
        $content = file_get_contents($newsFile);
        return json_decode($content, true) ?: [];
    }
    return [];
}

// Função para formatar data
function formatDate($datetime) {
    return date('d/m/Y \à\s H:i', strtotime($datetime));
}

// Obter ID da notícia
$newsId = $_GET['id'] ?? null;
if ($newsId === null || !is_numeric($newsId)) {
    header('Location: manage-news.php');
    exit;
}

$allNews = loadNews();
$newsIndex = intval($newsId);

if (!isset($allNews[$newsIndex])) {
    header('Location: manage-news.php');
    exit;
}

$currentNews = $allNews[$newsIndex];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Notícia - 101 Noticias Admin</title>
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

        .admin-nav a:hover {
            color: #6366f1;
            background: #f1f5f9;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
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

        .edit-btn {
            background: #f59e0b;
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .edit-btn:hover {
            background: #d97706;
        }

        /* Main Content */
        .view-container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .news-header {
            background: #fff;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .news-status {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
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

        .news-category {
            background: #2563eb;
            color: #fff;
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
            margin-bottom: 2rem;
            font-style: italic;
            border-left: 4px solid #2563eb;
            padding-left: 1rem;
        }

        .news-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 12px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #6b7280;
            font-size: 0.875rem;
        }

        .meta-icon {
            color: #2563eb;
            width: 20px;
        }

        .meta-value {
            font-weight: 600;
            color: #374151;
        }

        /* Images Section */
        .images-section {
            background: #fff;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #1a1a1a;
        }

        .images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }

        .image-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            aspect-ratio: 16/9;
            background: #f3f4f6;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .image-item:hover {
            transform: scale(1.02);
        }

        .image-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
            color: white;
            padding: 1rem;
            font-size: 0.875rem;
        }

        .no-images {
            text-align: center;
            color: #9ca3af;
            padding: 2rem;
            font-style: italic;
        }

        /* Content Section */
        .content-section {
            background: #fff;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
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

        /* Actions */
        .actions-section {
            background: #fff;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.875rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #f59e0b;
            color: #fff;
        }

        .btn-secondary:hover {
            background: #d97706;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #dc2626;
            color: #fff;
        }

        .btn-danger:hover {
            background: #b91c1c;
            transform: translateY(-2px);
        }

        /* Image Modal */
        .image-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            cursor: pointer;
        }

        .modal-content {
            max-width: 90%;
            max-height: 90%;
            border-radius: 8px;
            cursor: default;
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            color: white;
            font-size: 2rem;
            cursor: pointer;
            background: rgba(0, 0, 0, 0.5);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
            }

            .header-actions {
                order: -1;
                width: 100%;
                justify-content: space-between;
            }

            .view-container {
                padding: 0 15px;
            }

            .news-header,
            .images-section,
            .content-section,
            .actions-section {
                padding: 1.5rem;
            }

            .news-title {
                font-size: 2rem;
            }

            .news-excerpt {
                font-size: 1.1rem;
            }

            .news-meta {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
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
                <a href="manage-news.php">Gerenciar Notícias</a>
                <a href="manage-banners.php">Gerenciar Banners</a>
                <a href="../index.php" target="_blank">Ver Site</a>
            </nav>
            <div class="header-actions">
                <a href="manage-news.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
                <a href="edit-news.php?id=<?php echo $newsIndex; ?>" class="edit-btn">
                    <i class="fas fa-edit"></i> Editar
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="view-container">
        <!-- News Header -->
        <div class="news-header">
            <div class="news-status">
                <span class="status-badge status-published">
                    <i class="fas fa-check-circle"></i> Publicada
                </span>
                <?php if ($currentNews['featured'] ?? false): ?>
                    <span class="status-badge status-featured">
                        <i class="fas fa-star"></i> Destaque
                    </span>
                <?php endif; ?>
                <span class="status-badge news-category">
                    <?php echo htmlspecialchars($currentNews['category']); ?>
                </span>
            </div>
            
            <h1 class="news-title"><?php echo htmlspecialchars($currentNews['title']); ?></h1>
            
            <?php if (!empty($currentNews['excerpt'])): ?>
                <p class="news-excerpt"><?php echo htmlspecialchars($currentNews['excerpt']); ?></p>
            <?php endif; ?>
            
            <div class="news-meta">
                <div class="meta-item">
                    <i class="fas fa-user meta-icon"></i>
                    <span>Autor: <span class="meta-value"><?php echo htmlspecialchars($currentNews['author']); ?></span></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-calendar-plus meta-icon"></i>
                    <span>Criada em: <span class="meta-value"><?php echo formatDate($currentNews['created_at']); ?></span></span>
                </div>
                <?php if (isset($currentNews['updated_at']) && $currentNews['updated_at'] !== $currentNews['created_at']): ?>
                    <div class="meta-item">
                        <i class="fas fa-calendar-check meta-icon"></i>
                        <span>Atualizada em: <span class="meta-value"><?php echo formatDate($currentNews['updated_at']); ?></span></span>
                    </div>
                <?php endif; ?>
                <div class="meta-item">
                    <i class="fas fa-eye meta-icon"></i>
                    <span>Visualizações: <span class="meta-value"><?php echo number_format(getNewsViews($currentNews['id'])); ?></span></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-link meta-icon"></i>
                    <span>ID: <span class="meta-value"><?php echo htmlspecialchars($currentNews['id']); ?></span></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-hashtag meta-icon"></i>
                    <span>Slug: <span class="meta-value"><?php echo htmlspecialchars($currentNews['slug']); ?></span></span>
                </div>
            </div>
        </div>

        <!-- Images Section -->
        <?php if (!empty($currentNews['images'])): ?>
            <div class="images-section">
                <h2 class="section-title">
                    <i class="fas fa-images"></i> Imagens (<?php echo count($currentNews['images']); ?>)
                </h2>
                <div class="images-grid">
                    <?php foreach ($currentNews['images'] as $image): ?>
                        <div class="image-item" onclick="openImageModal('../uploads/<?php echo htmlspecialchars($image['filename']); ?>')">
                            <img src="../uploads/<?php echo htmlspecialchars($image['filename']); ?>" 
                                 alt="<?php echo htmlspecialchars($image['original_name']); ?>">
                            <div class="image-info">
                                <div><?php echo htmlspecialchars($image['original_name']); ?></div>
                                <div><?php echo round($image['size'] / 1024, 1); ?>KB • <?php echo strtoupper(pathinfo($image['filename'], PATHINFO_EXTENSION)); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="images-section">
                <h2 class="section-title">
                    <i class="fas fa-images"></i> Imagens
                </h2>
                <div class="no-images">
                    <i class="fas fa-image" style="font-size: 3rem; margin-bottom: 1rem; color: #d1d5db;"></i>
                    <p>Esta notícia não possui imagens</p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Content Section -->
        <div class="content-section">
            <h2 class="section-title">
                <i class="fas fa-newspaper"></i> Conteúdo
            </h2>
            <div class="article-content">
                <?php echo $currentNews['content']; ?>
            </div>
        </div>

        <!-- Actions Section -->
        <div class="actions-section">
            <h3 style="margin-bottom: 1.5rem;">Ações</h3>
            <div class="action-buttons">
                <a href="../news.php?id=<?php echo $currentNews['id']; ?>" target="_blank" class="action-btn btn-primary">
                    <i class="fas fa-external-link-alt"></i> Ver no Site
                </a>
                <a href="edit-news.php?id=<?php echo $newsIndex; ?>" class="action-btn btn-secondary">
                    <i class="fas fa-edit"></i> Editar Notícia
                </a>
                <button onclick="deleteNews(<?php echo $newsIndex; ?>)" class="action-btn btn-danger">
                    <i class="fas fa-trash"></i> Excluir Notícia
                </button>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div class="image-modal" id="imageModal" onclick="closeImageModal()">
        <span class="modal-close" onclick="closeImageModal()">×</span>
        <img class="modal-content" id="modalImage">
    </div>

    <script>
        function openImageModal(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('imageModal').style.display = 'flex';
        }

        function closeImageModal() {
            document.getElementById('imageModal').style.display = 'none';
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
            }
        });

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
                        alert('Notícia excluída com sucesso!');
                        window.location.href = 'manage-news.php';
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
    </script>
</body>
</html>