<?php
session_start();

// Verificar se está logado
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Carregar funções de configuração e backup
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

$success_message = '';
$error_message = '';

// Processar formulário de edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    // Validação
    $errors = [];
    if (empty($title)) $errors[] = 'Título é obrigatório';
    if (empty($content)) $errors[] = 'Conteúdo é obrigatório';
    if (empty($category)) $errors[] = 'Categoria é obrigatória';
    if (empty($author)) $errors[] = 'Autor é obrigatório';
    
    // Processar upload de novas imagens
    $uploaded_images = $currentNews['images'] ?? [];
    if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
        $upload_dir = '../uploads/';
        
        foreach ($_FILES['images']['name'] as $key => $name) {
            if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                $tmp_name = $_FILES['images']['tmp_name'][$key];
                $size = $_FILES['images']['size'][$key];
                
                // Validar arquivo
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $file_type = $_FILES['images']['type'][$key];
                
                if (!in_array($file_type, $allowed_types)) {
                    $errors[] = "Formato de imagem não suportado: $name";
                    continue;
                }
                
                if ($size > 5 * 1024 * 1024) { // 5MB
                    $errors[] = "Imagem muito grande (máx 5MB): $name";
                    continue;
                }
                
                // Gerar nome único
                $extension = pathinfo($name, PATHINFO_EXTENSION);
                $new_name = uniqid() . '_' . time() . '.' . strtolower($extension);
                $upload_path = $upload_dir . $new_name;
                
                if (move_uploaded_file($tmp_name, $upload_path)) {
                    $uploaded_images[] = [
                        'filename' => $new_name,
                        'original_name' => $name,
                        'size' => $size,
                        'type' => $file_type
                    ];
                } else {
                    $errors[] = "Erro ao fazer upload: $name";
                }
            }
        }
    }
    
    // Remover imagens marcadas para exclusão
    if (isset($_POST['remove_images']) && is_array($_POST['remove_images'])) {
        foreach ($_POST['remove_images'] as $filename) {
            // Remover arquivo físico
            $file_path = '../uploads/' . $filename;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            // Remover do array
            $uploaded_images = array_filter($uploaded_images, function($img) use ($filename) {
                return $img['filename'] !== $filename;
            });
        }
        $uploaded_images = array_values($uploaded_images); // Reindex array
    }
    
    if (empty($errors)) {
        // Atualizar notícia (views são gerenciadas separadamente em views.json)
        $allNews[$newsIndex] = [
            'id' => $currentNews['id'],
            'title' => $title,
            'content' => $content,
            'excerpt' => $excerpt ?: substr(strip_tags($content), 0, 150) . '...',
            'category' => $category,
            'author' => $author,
            'featured' => $featured,
            'images' => $uploaded_images,
            'created_at' => $currentNews['created_at'],
            'updated_at' => date('Y-m-d H:i:s'),
            'slug' => strtolower(str_replace([' ', 'ã', 'á', 'à', 'â', 'é', 'ê', 'í', 'ó', 'ô', 'õ', 'ú', 'ç'], ['-', 'a', 'a', 'a', 'a', 'e', 'e', 'i', 'o', 'o', 'o', 'u', 'c'], $title))
        ];
        
        // Salvar com backup automático
        if (saveNewsWithBackup($allNews, '../data/news.json')) {
            $success_message = 'Notícia atualizada com sucesso!';
            $currentNews = $allNews[$newsIndex]; // Atualizar dados exibidos
        } else {
            $error_message = 'Erro ao salvar notícia. Verifique as permissões do diretório.';
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Notícia - 101 Noticias Admin</title>
    <link rel="icon" type="image/png" href="../img/apenaslogo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Quill Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    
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
        .edit-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: #6b7280;
        }

        /* Form Styles (reutilizando do create-news.php) */
        .news-form {
            background: #fff;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .form-grid {
            display: grid;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #374151;
        }

        .form-label .required {
            color: #dc2626;
        }

        .form-input,
        .form-select,
        .form-textarea {
            padding: 0.875rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .form-checkbox {
            width: 20px;
            height: 20px;
            accent-color: #2563eb;
        }

        .checkbox-label {
            font-weight: 500;
            cursor: pointer;
        }

        /* Editor */
        .editor-container {
            margin: 1rem 0;
        }
        
        .ql-editor {
            min-height: 250px;
            font-size: 1rem;
            line-height: 1.6;
        }
        
        .ql-toolbar {
            border-top: 2px solid #e5e7eb;
            border-left: 2px solid #e5e7eb;
            border-right: 2px solid #e5e7eb;
            border-radius: 8px 8px 0 0;
        }
        
        .ql-container {
            border-bottom: 2px solid #e5e7eb;
            border-left: 2px solid #e5e7eb;
            border-right: 2px solid #e5e7eb;
            border-radius: 0 0 8px 8px;
        }

        /* Existing Images */
        .existing-images {
            margin: 1rem 0;
        }

        .existing-images h4 {
            margin-bottom: 1rem;
            color: #374151;
        }

        .images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }

        .image-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            background: #f3f4f6;
            aspect-ratio: 1;
            border: 2px solid #e5e7eb;
        }

        .image-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-item .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .image-item:hover .image-overlay {
            opacity: 1;
        }

        .remove-image-btn {
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .remove-image-btn:hover {
            background: #b91c1c;
            transform: scale(1.1);
        }

        .image-checkbox {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 20px;
            height: 20px;
            accent-color: #dc2626;
            cursor: pointer;
            z-index: 10;
            transform: scale(1.3);
        }
        
        .image-item.marked-for-removal {
            opacity: 0.6;
            border-color: #dc2626;
            background: #fef2f2;
        }
        
        .image-item.marked-for-removal::after {
            content: '🗑️ REMOVER';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(220, 38, 38, 0.9);
            color: white;
            padding: 0.5rem;
            border-radius: 8px;
            font-weight: bold;
            font-size: 0.875rem;
            z-index: 5;
        }

        /* Image Upload Styles */
        .image-upload-container {
            margin: 1rem 0;
        }

        .upload-area {
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .upload-area:hover {
            border-color: #2563eb;
            background: #f0f9ff;
        }

        .upload-area i {
            font-size: 2rem;
            color: #9ca3af;
            margin-bottom: 1rem;
        }

        .image-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .preview-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            background: #f3f4f6;
            aspect-ratio: 1;
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-item .remove-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            cursor: pointer;
            font-size: 0.75rem;
        }

        /* Submit Button */
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e5e7eb;
        }

        .submit-btn {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .cancel-btn {
            background: #6b7280;
            color: #fff;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .cancel-btn:hover {
            background: #4b5563;
        }

        /* Messages */
        .success-message {
            background: #d1fae5;
            color: #065f46;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border: 1px solid #a7f3d0;
        }

        .error-message {
            background: #fee2e2;
            color: #dc2626;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border: 1px solid #fca5a5;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
            }

            .edit-container {
                padding: 0 15px;
            }

            .news-form {
                padding: 1.5rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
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
            <a href="manage-news.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <div class="edit-container">
        <div class="page-header">
            <h1 class="page-title">Editar Notícia</h1>
            <p class="page-subtitle">Modifique as informações da notícia</p>
        </div>

        <?php if ($success_message): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="news-form" id="newsForm" enctype="multipart/form-data">
            <div class="form-grid">
                <!-- Título e Categoria -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="title" class="form-label">
                            Título da Notícia <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            class="form-input" 
                            required 
                            maxlength="200"
                            value="<?php echo htmlspecialchars($currentNews['title']); ?>"
                        >
                    </div>
                    <div class="form-group">
                        <label for="category" class="form-label">
                            Categoria <span class="required">*</span>
                        </label>
                        <select id="category" name="category" class="form-select" required>
                            <option value="">Selecione uma categoria</option>
                            <option value="Política" <?php echo $currentNews['category'] === 'Política' ? 'selected' : ''; ?>>Política</option>
                            <option value="Economia" <?php echo $currentNews['category'] === 'Economia' ? 'selected' : ''; ?>>Economia</option>
                            <option value="Esportes" <?php echo $currentNews['category'] === 'Esportes' ? 'selected' : ''; ?>>Esportes</option>
                            <option value="Tecnologia" <?php echo $currentNews['category'] === 'Tecnologia' ? 'selected' : ''; ?>>Tecnologia</option>
                            <option value="Cultura" <?php echo $currentNews['category'] === 'Cultura' ? 'selected' : ''; ?>>Cultura</option>
                            <option value="Saúde" <?php echo $currentNews['category'] === 'Saúde' ? 'selected' : ''; ?>>Saúde</option>
                            <option value="Educação" <?php echo $currentNews['category'] === 'Educação' ? 'selected' : ''; ?>>Educação</option>
                            <option value="Região" <?php echo $currentNews['category'] === 'Região' ? 'selected' : ''; ?>>Região</option>
                            <option value="Acidentes" <?php echo $currentNews['category'] === 'Acidentes' ? 'selected' : ''; ?>>Acidentes</option>
                            <option value="Geral" <?php echo $currentNews['category'] === 'Geral' ? 'selected' : ''; ?>>Geral</option>
                        </select>
                    </div>
                </div>

                <!-- Resumo -->
                <div class="form-group">
                    <label for="excerpt" class="form-label">
                        Resumo/Chamada
                    </label>
                    <textarea 
                        id="excerpt" 
                        name="excerpt" 
                        class="form-textarea" 
                        maxlength="300"
                    ><?php echo htmlspecialchars($currentNews['excerpt']); ?></textarea>
                    <small style="color: #6b7280; font-size: 0.875rem;">Máximo 300 caracteres</small>
                </div>

                <!-- Imagens Existentes -->
                <?php if (!empty($currentNews['images'])): ?>
                    <div class="form-group">
                        <label class="form-label">Imagens Atuais</label>
                        <div class="existing-images">
                            <h4 style="color: #1f2937; margin-bottom: 0.5rem;">Gerenciar Imagens Atuais</h4>
                            <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 1rem;">
                                <i class="fas fa-info-circle" style="color: #3b82f6;"></i> 
                                Marque as imagens que deseja <strong>remover</strong> permanentemente. 
                                <span style="color: #dc2626;">Esta ação não pode ser desfeita.</span>
                            </p>
                            <div class="images-grid">
                                <?php foreach ($currentNews['images'] as $image): ?>
                                    <div class="image-item">
                                        <img src="../uploads/<?php echo htmlspecialchars($image['filename']); ?>" 
                                             alt="<?php echo htmlspecialchars($image['original_name']); ?>">
                                        <input type="checkbox" 
                                               name="remove_images[]" 
                                               value="<?php echo htmlspecialchars($image['filename']); ?>"
                                               class="image-checkbox">
                                        <div class="image-overlay">
                                            <span style="color: white; font-size: 0.875rem;">Marcar para remover</span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Upload de Novas Imagens -->
                <div class="form-group">
                    <label for="images" class="form-label">
                        Adicionar Novas Imagens
                    </label>
                    <div class="image-upload-container">
                        <input 
                            type="file" 
                            id="images" 
                            name="images[]" 
                            class="form-input-file" 
                            accept="image/*"
                            multiple
                            style="display: none;"
                        >
                        <div class="upload-area" id="uploadArea">
                            <i class="fas fa-plus"></i>
                            <p>Adicionar mais imagens</p>
                            <small>Máximo 5MB por imagem • JPEG, PNG, GIF, WebP</small>
                        </div>
                        <div class="image-preview" id="imagePreview"></div>
                    </div>
                </div>

                <!-- Conteúdo -->
                <div class="form-group">
                    <label for="content" class="form-label">
                        Conteúdo da Notícia <span class="required">*</span>
                    </label>
                    <div class="editor-container">
                        <div id="editor" style="height: 300px;"></div>
                        <textarea 
                            id="content" 
                            name="content" 
                            style="display: none;"
                        ><?php echo htmlspecialchars($currentNews['content']); ?></textarea>
                    </div>
                </div>

                <!-- Autor e Configurações -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="author" class="form-label">
                            Autor <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="author" 
                            name="author" 
                            class="form-input" 
                            required 
                            maxlength="100"
                            value="<?php echo htmlspecialchars($currentNews['author']); ?>"
                        >
                    </div>
                    <div class="form-group">
                        <div class="checkbox-group">
                            <input 
                                type="checkbox" 
                                id="featured" 
                                name="featured" 
                                class="form-checkbox"
                                <?php echo ($currentNews['featured'] ?? 0) ? 'checked' : ''; ?>
                            >
                            <label for="featured" class="checkbox-label">
                                Destacar como notícia principal
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="manage-news.php" class="cancel-btn">Cancelar</a>
                <button type="submit" class="submit-btn">
                    <i class="fas fa-save"></i> Atualizar Notícia
                </button>
            </div>
        </form>
    </div>

    <script>
        // Initialize Quill Editor
        var quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'align': [] }],
                    ['blockquote', 'code-block'],
                    ['link'],
                    ['clean']
                ]
            }
        });

        // Load existing content
        quill.root.innerHTML = document.getElementById('content').value;

        // Sync Quill content with hidden textarea
        quill.on('text-change', function() {
            document.getElementById('content').value = quill.root.innerHTML;
        });

        // Image Upload Functionality
        let selectedFiles = [];
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('images');
        const imagePreview = document.getElementById('imagePreview');

        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', (e) => {
            const files = Array.from(e.target.files);
            handleFiles(files);
        });

        function handleFiles(files) {
            files.forEach(file => {
                if (file.type.startsWith('image/')) {
                    if (file.size <= 5 * 1024 * 1024) {
                        selectedFiles.push(file);
                        displayImagePreview(file);
                    } else {
                        alert(`Imagem muito grande: ${file.name}. Máximo 5MB.`);
                    }
                } else {
                    alert(`Formato não suportado: ${file.name}`);
                }
            });
            
            updateFileInput();
        }

        function displayImagePreview(file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                const previewItem = document.createElement('div');
                previewItem.className = 'preview-item';
                previewItem.innerHTML = `
                    <img src="${e.target.result}" alt="${file.name}">
                    <button type="button" class="remove-btn" onclick="removeNewImage('${file.name}')">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                imagePreview.appendChild(previewItem);
            };
            reader.readAsDataURL(file);
        }

        window.removeNewImage = function(fileName) {
            selectedFiles = selectedFiles.filter(file => file.name !== fileName);
            
            const previewItems = imagePreview.querySelectorAll('.preview-item');
            previewItems.forEach(item => {
                if (item.querySelector('img').alt === fileName) {
                    item.remove();
                }
            });
            
            updateFileInput();
        }

        function updateFileInput() {
            const dt = new DataTransfer();
            selectedFiles.forEach(file => {
                dt.items.add(file);
            });
            fileInput.files = dt.files;
        }

        // Image removal interaction
        document.querySelectorAll('.image-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const imageItem = this.closest('.image-item');
                if (this.checked) {
                    imageItem.classList.add('marked-for-removal');
                } else {
                    imageItem.classList.remove('marked-for-removal');
                }
            });
        });

        // Form validation
        document.getElementById('newsForm').addEventListener('submit', function(e) {
            const content = quill.root.innerHTML;
            document.getElementById('content').value = content;

            if (!content.trim() || content.trim() === '<p><br></p>') {
                e.preventDefault();
                alert('Por favor, preencha o conteúdo da notícia.');
                return false;
            }

            // Warn about image removal
            const checkedBoxes = document.querySelectorAll('.image-checkbox:checked');
            if (checkedBoxes.length > 0) {
                const confirmRemoval = confirm(`Você marcou ${checkedBoxes.length} imagem(ns) para remoção. Esta ação não pode ser desfeita. Continuar?`);
                if (!confirmRemoval) {
                    e.preventDefault();
                    return false;
                }
            }

            const submitBtn = this.querySelector('.submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Salvando...';
        });
    </script>
</body>
</html>