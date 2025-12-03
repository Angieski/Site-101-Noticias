<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Função para carregar banners
function loadBanners() {
    $bannerFile = '../data/banners.json';
    if (file_exists($bannerFile)) {
        $content = file_get_contents($bannerFile);
        return json_decode($content, true) ?: [];
    }
    return [];
}

// Função para salvar banners com file locking para evitar race conditions
function saveBanners($banners) {
    file_put_contents('../data/banners.json', json_encode($banners, JSON_PRETTY_PRINT), LOCK_EX);
}

// Processar upload de banner
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_banner'])) {
    $banners = loadBanners();

    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        $fileExtension = pathinfo($_FILES['banner_image']['name'], PATHINFO_EXTENSION);
        $fileName = 'banner_' . uniqid() . '_' . time() . '.' . $fileExtension;
        $uploadPath = $uploadDir . $fileName;

        // Validar tipo de arquivo
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array(strtolower($fileExtension), $allowedTypes)) {
            if (move_uploaded_file($_FILES['banner_image']['tmp_name'], $uploadPath)) {
                $banner = [
                    'id' => uniqid(),
                    'filename' => $fileName,
                    'original_name' => $_FILES['banner_image']['name'],
                    'title' => $_POST['banner_title'] ?? '',
                    'link' => $_POST['banner_link'] ?? '',
                    'target' => $_POST['banner_target'] ?? '_self',
                    'type' => $_POST['banner_type'] ?? 'horizontal', // horizontal ou vertical
                    'position' => $_POST['banner_position'] ?? null, // posição para banners horizontais (0=topo, 1=meio, 2=baixo)
                    'active' => isset($_POST['banner_active']) ? 1 : 0,
                    'order' => count($banners) + 1,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $banners[] = $banner;
                saveBanners($banners);
                $success = "Banner adicionado com sucesso!";
            } else {
                $error = "Erro ao fazer upload do arquivo.";
            }
        } else {
            $error = "Tipo de arquivo não permitido. Use JPG, PNG, GIF ou WebP.";
        }
    } else {
        $error = "Erro no upload do arquivo.";
    }
}

// Processar exclusão de banner
if (isset($_GET['delete'])) {
    $banners = loadBanners();
    $bannerId = $_GET['delete'];

    foreach ($banners as $key => $banner) {
        if ($banner['id'] === $bannerId) {
            // Deletar arquivo físico
            $filePath = '../uploads/' . $banner['filename'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            unset($banners[$key]);
            break;
        }
    }

    $banners = array_values($banners); // Reindexar array
    saveBanners($banners);
    header('Location: manage-banners.php');
    exit;
}

// Processar toggle ativo/inativo
if (isset($_GET['toggle'])) {
    $banners = loadBanners();
    $bannerId = $_GET['toggle'];

    foreach ($banners as $key => $banner) {
        if ($banner['id'] === $bannerId) {
            $banners[$key]['active'] = $banner['active'] ? 0 : 1;
            break;
        }
    }

    saveBanners($banners);
    header('Location: manage-banners.php');
    exit;
}

$banners = loadBanners();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Banners - 101 Noticias Admin</title>
    <link rel="icon" type="image/png" href="../img/apenaslogo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            line-height: 1.6;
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
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            color: #64748b;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            color: #6366f1;
            background: #f1f5f9;
        }

        /* Main Container */
        .manage-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
        }

        .new-banner-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(99, 102, 241, 0.3);
        }

        .new-banner-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.4);
        }

        /* Banner Form */
        .banner-form {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .banner-form h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1E1E1E;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #E7E6E6;
            border-radius: 8px;
            font-size: 1rem;
        }

        .form-group input:focus {
            border-color: #6C43E7;
            outline: none;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn {
            background: linear-gradient(45deg, #6C43E7, #8B5CF6);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 67, 231, 0.3);
        }

        .btn-danger {
            background: linear-gradient(45deg, #dc3545, #e74c3c);
        }

        .btn-success {
            background: linear-gradient(45deg, #28a745, #2ecc71);
        }

        .banners-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .banner-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .banner-preview {
            height: 120px;
            overflow: hidden;
        }

        .banner-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .banner-info {
            padding: 1rem;
        }

        .banner-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .filter-btn {
            background: #fff;
            border: 2px solid #e5e7eb;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            color: #64748b;
        }

        .filter-btn:hover {
            border-color: #6366f1;
            color: #6366f1;
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            border-color: #6366f1;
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
                <a href="manage-banners.php" class="active">Gerenciar Banners</a>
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
                <h1 class="page-title">Gerenciar Banners</h1>
                <p style="color: #6b7280;">Adicione, edite e gerencie os banners que aparecem no topo do site</p>
            </div>
            <div class="header-actions">
                <a href="#add-banner-form" class="new-banner-btn">
                    <i class="fas fa-plus"></i> Novo Banner
                </a>
            </div>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Formulário para adicionar banner -->
        <div class="banner-form">
            <h2><i class="fas fa-plus"></i> Adicionar Novo Banner</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="banner_type">Tipo de Banner *</label>
                    <select id="banner_type" name="banner_type" required onchange="togglePositionField()">
                        <option value="horizontal">Banner Horizontal (Topo do site)</option>
                        <option value="vertical">Banners Quadrados (4 posições nas laterais - Previsão do Tempo)</option>
                    </select>
                </div>

                <div class="form-group" id="position_field">
                    <label for="banner_position">Posição do Banner Horizontal *</label>
                    <select id="banner_position" name="banner_position">
                        <option value="0">Topo (cabeçalho)</option>
                        <option value="1">Meio (após Mega-Sena)</option>
                        <option value="2">Baixo (antes Grupo Master)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="banner_image">Imagem do Banner *</label>
                    <input type="file" id="banner_image" name="banner_image" accept=".jpg,.jpeg,.png,.gif,.webp" required>
                    <small id="banner_recommendation" style="color: #666; display: block; margin-top: 0.5rem;">
                        <strong>Horizontal:</strong> 1200x200px | <strong>Quadrados:</strong> 300x290px (formato quadrado). Máximo 5MB.
                    </small>
                </div>

                <div class="form-group">
                    <label for="banner_title">Título/Alt Text</label>
                    <input type="text" id="banner_title" name="banner_title" placeholder="Título do banner">
                </div>

                <div class="form-group">
                    <label for="banner_link">Link (opcional)</label>
                    <input type="url" id="banner_link" name="banner_link" placeholder="https://exemplo.com">
                </div>

                <div class="form-group">
                    <label for="banner_target">Abrir link</label>
                    <select id="banner_target" name="banner_target">
                        <option value="_self">Na mesma aba</option>
                        <option value="_blank">Em nova aba</option>
                    </select>
                </div>

                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" id="banner_active" name="banner_active" checked>
                        <label for="banner_active">Banner ativo</label>
                    </div>
                </div>

                <button type="submit" name="upload_banner" class="btn">
                    <i class="fas fa-upload"></i> Adicionar Banner
                </button>
            </form>
        </div>

        <!-- Lista de banners -->
        <div class="banner-list">
            <h2><i class="fas fa-list"></i> Banners Cadastrados (<?php echo count($banners); ?>)</h2>

            <!-- Filtros -->
            <div style="margin: 1rem 0; display: flex; gap: 1rem;">
                <button onclick="filterBanners('all')" class="filter-btn active" data-filter="all">
                    Todos (<?php echo count($banners); ?>)
                </button>
                <button onclick="filterBanners('horizontal')" class="filter-btn" data-filter="horizontal">
                    Horizontais (<?php echo count(array_filter($banners, function($b) { return ($b['type'] ?? 'horizontal') === 'horizontal'; })); ?>)
                </button>
                <button onclick="filterBanners('vertical')" class="filter-btn" data-filter="vertical">
                    Quadrados (<?php echo count(array_filter($banners, function($b) { return ($b['type'] ?? 'horizontal') === 'vertical'; })); ?>)
                </button>
            </div>

            <?php if (empty($banners)): ?>
                <div style="text-align: center; padding: 3rem; color: #666;">
                    <i class="fas fa-images" style="font-size: 4rem; margin-bottom: 1rem; color: #ddd;"></i>
                    <h3>Nenhum banner cadastrado</h3>
                    <p>Adicione o primeiro banner usando o formulário acima.</p>
                </div>
            <?php else: ?>
                <div class="banners-grid">
                    <?php foreach ($banners as $banner): ?>
                        <div class="banner-card" data-banner-type="<?php echo htmlspecialchars($banner['type'] ?? 'horizontal'); ?>">
                            <div class="banner-preview">
                                <img src="../uploads/<?php echo htmlspecialchars($banner['filename']); ?>"
                                     alt="<?php echo htmlspecialchars($banner['title']); ?>">
                            </div>
                            <div class="banner-info">
                                <h4><?php echo htmlspecialchars($banner['title'] ?: 'Banner #' . $banner['id']); ?></h4>

                                <div style="display: flex; gap: 0.5rem; margin: 0.5rem 0; flex-wrap: wrap;">
                                    <span class="status-badge <?php echo $banner['active'] ? 'status-active' : 'status-inactive'; ?>">
                                        <?php echo $banner['active'] ? 'Ativo' : 'Inativo'; ?>
                                    </span>
                                    <span class="status-badge" style="background: #e0e7ff; color: #4338ca;">
                                        <?php echo ($banner['type'] ?? 'horizontal') === 'horizontal' ? 'Horizontal' : 'Quadrado'; ?>
                                    </span>
                                    <?php if (($banner['type'] ?? 'horizontal') === 'horizontal' && isset($banner['position'])): ?>
                                        <span class="status-badge" style="background: #fef3c7; color: #92400e;">
                                            <?php
                                            $positions = ['Topo', 'Meio', 'Baixo'];
                                            echo $positions[$banner['position']] ?? 'N/A';
                                            ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($banner['link']): ?>
                                    <p style="margin-top: 0.5rem; font-size: 0.9rem; color: #666;">
                                        <i class="fas fa-link"></i>
                                        <a href="<?php echo htmlspecialchars($banner['link']); ?>" target="_blank" style="color: #6C43E7;">
                                            <?php echo htmlspecialchars($banner['link']); ?>
                                        </a>
                                    </p>
                                <?php endif; ?>

                                <p style="font-size: 0.8rem; color: #888; margin-top: 0.5rem;">
                                    Criado em: <?php echo date('d/m/Y H:i', strtotime($banner['created_at'])); ?>
                                </p>

                                <div class="banner-actions">
                                    <a href="edit-banner.php?id=<?php echo $banner['id']; ?>"
                                       class="btn"
                                       style="font-size: 0.8rem; padding: 0.5rem 1rem; background: linear-gradient(45deg, #2563eb, #3b82f6);">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>

                                    <a href="?toggle=<?php echo $banner['id']; ?>"
                                       class="btn <?php echo $banner['active'] ? 'btn-danger' : 'btn-success'; ?>"
                                       style="font-size: 0.8rem; padding: 0.5rem 1rem;">
                                        <i class="fas fa-<?php echo $banner['active'] ? 'pause' : 'play'; ?>"></i>
                                        <?php echo $banner['active'] ? 'Desativar' : 'Ativar'; ?>
                                    </a>

                                    <a href="?delete=<?php echo $banner['id']; ?>"
                                       class="btn btn-danger"
                                       style="font-size: 0.8rem; padding: 0.5rem 1rem;"
                                       onclick="return confirm('Tem certeza que deseja excluir este banner?')">
                                        <i class="fas fa-trash"></i> Excluir
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Filtrar banners por tipo
        function filterBanners(type) {
            const cards = document.querySelectorAll('.banner-card');
            const buttons = document.querySelectorAll('.filter-btn');

            // Atualizar botões ativos
            buttons.forEach(btn => {
                btn.classList.remove('active');
                if (btn.dataset.filter === type) {
                    btn.classList.add('active');
                }
            });

            // Filtrar cards
            cards.forEach(card => {
                const cardType = card.dataset.bannerType;

                if (type === 'all') {
                    card.style.display = 'block';
                } else {
                    card.style.display = cardType === type ? 'block' : 'none';
                }
            });
        }

        // Mostrar/ocultar campo de posição baseado no tipo de banner
        function togglePositionField() {
            const bannerType = document.getElementById('banner_type').value;
            const positionField = document.getElementById('position_field');

            if (bannerType === 'horizontal') {
                positionField.style.display = 'block';
                document.getElementById('banner_position').required = true;
            } else {
                positionField.style.display = 'none';
                document.getElementById('banner_position').required = false;
            }
        }

        // Executar ao carregar a página
        document.addEventListener('DOMContentLoaded', function() {
            togglePositionField();
        });
    </script>
</body>
</html>