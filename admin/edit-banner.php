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

// Obter ID do banner
$bannerId = $_GET['id'] ?? null;

if (!$bannerId) {
    header('Location: manage-banners.php');
    exit;
}

// Carregar banners
$banners = loadBanners();

// Encontrar o banner
$currentBanner = null;
$bannerIndex = null;
foreach ($banners as $index => $banner) {
    if ($banner['id'] === $bannerId) {
        $currentBanner = $banner;
        $bannerIndex = $index;
        break;
    }
}

if (!$currentBanner) {
    header('Location: manage-banners.php');
    exit;
}

// Processar atualização
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_banner'])) {
    // Atualizar dados do banner
    $banners[$bannerIndex]['title'] = $_POST['banner_title'] ?? '';
    $banners[$bannerIndex]['link'] = $_POST['banner_link'] ?? '';
    $banners[$bannerIndex]['target'] = $_POST['banner_target'] ?? '_self';
    $banners[$bannerIndex]['active'] = isset($_POST['banner_active']) ? 1 : 0;

    // Atualizar posição apenas se for horizontal
    if ($banners[$bannerIndex]['type'] === 'horizontal') {
        $banners[$bannerIndex]['position'] = (int)$_POST['banner_position'];
    }

    $banners[$bannerIndex]['updated_at'] = date('Y-m-d H:i:s');

    saveBanners($banners);
    $success = "Banner atualizado com sucesso!";

    // Recarregar banner atualizado
    $currentBanner = $banners[$bannerIndex];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Banner - 101 Noticias Admin</title>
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
        .edit-container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .page-header {
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        /* Banner Preview */
        .banner-preview-section {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .banner-preview-section h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #1e293b;
        }

        .banner-preview {
            max-height: 200px;
            overflow: hidden;
            border-radius: 8px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .banner-preview img {
            max-width: 100%;
            max-height: 200px;
            object-fit: contain;
        }

        /* Edit Form */
        .edit-form {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .edit-form h2 {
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

        .form-group input:focus,
        .form-group select:focus {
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

        .btn-secondary {
            background: #6b7280;
            margin-left: 1rem;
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

        .info-box {
            background: #e0e7ff;
            border-left: 4px solid #6366f1;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .info-box p {
            margin: 0;
            color: #4338ca;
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
            <a href="manage-banners.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Voltar para Banners
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <div class="edit-container">
        <div class="page-header">
            <h1 class="page-title">Editar Banner</h1>
            <p style="color: #6b7280;">Atualize as informações do banner</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Banner Preview -->
        <div class="banner-preview-section">
            <h2><i class="fas fa-image"></i> Preview do Banner</h2>
            <div class="banner-preview">
                <img src="../uploads/<?php echo htmlspecialchars($currentBanner['filename']); ?>"
                     alt="<?php echo htmlspecialchars($currentBanner['title']); ?>">
            </div>
            <p style="margin-top: 1rem; color: #666; font-size: 0.9rem;">
                <strong>Arquivo:</strong> <?php echo htmlspecialchars($currentBanner['original_name']); ?>
            </p>
        </div>

        <!-- Edit Form -->
        <div class="edit-form">
            <h2><i class="fas fa-edit"></i> Editar Informações</h2>

            <div class="info-box">
                <p><strong>Nota:</strong> Você não pode alterar o tipo do banner (horizontal/vertical) ou substituir a imagem. Para isso, crie um novo banner.</p>
            </div>

            <form method="POST">
                <?php if ($currentBanner['type'] === 'horizontal'): ?>
                <div class="form-group">
                    <label for="banner_position">Posição do Banner *</label>
                    <select id="banner_position" name="banner_position" required>
                        <option value="0" <?php echo (isset($currentBanner['position']) && $currentBanner['position'] == 0) ? 'selected' : ''; ?>>Topo (cabeçalho)</option>
                        <option value="1" <?php echo (isset($currentBanner['position']) && $currentBanner['position'] == 1) ? 'selected' : ''; ?>>Meio (após Mega-Sena)</option>
                        <option value="2" <?php echo (isset($currentBanner['position']) && $currentBanner['position'] == 2) ? 'selected' : ''; ?>>Baixo (antes Grupo Master)</option>
                    </select>
                </div>
                <?php else: ?>
                <div class="info-box" style="background: #fef3c7; border-left-color: #f59e0b;">
                    <p style="color: #92400e;"><strong>Tipo:</strong> Banner Quadrado (Vertical) - Exibido nas 4 posições ao redor da Previsão do Tempo</p>
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="banner_title">Título/Alt Text</label>
                    <input type="text"
                           id="banner_title"
                           name="banner_title"
                           placeholder="Título do banner"
                           value="<?php echo htmlspecialchars($currentBanner['title'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="banner_link">Link (opcional)</label>
                    <input type="url"
                           id="banner_link"
                           name="banner_link"
                           placeholder="https://exemplo.com"
                           value="<?php echo htmlspecialchars($currentBanner['link'] ?? ''); ?>">
                    <small style="color: #666; display: block; margin-top: 0.5rem;">
                        Deixe em branco se não quiser que o banner seja clicável
                    </small>
                </div>

                <div class="form-group">
                    <label for="banner_target">Abrir link</label>
                    <select id="banner_target" name="banner_target">
                        <option value="_self" <?php echo ($currentBanner['target'] ?? '_self') === '_self' ? 'selected' : ''; ?>>Na mesma aba</option>
                        <option value="_blank" <?php echo ($currentBanner['target'] ?? '_self') === '_blank' ? 'selected' : ''; ?>>Em nova aba</option>
                    </select>
                </div>

                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox"
                               id="banner_active"
                               name="banner_active"
                               <?php echo $currentBanner['active'] ? 'checked' : ''; ?>>
                        <label for="banner_active">Banner ativo</label>
                    </div>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" name="update_banner" class="btn">
                        <i class="fas fa-save"></i> Salvar Alterações
                    </button>
                    <a href="manage-banners.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
