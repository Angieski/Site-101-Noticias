<?php
session_start();

// Verificar se está logado
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Carregar funções de configuração e backup
require_once '../includes/config.php';

$success_message = '';
$error_message = '';

// Processar formulário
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
    if (empty($excerpt)) $errors[] = 'Resumo/Chamada é obrigatório';
    if (empty($category)) $errors[] = 'Categoria é obrigatória';
    if (empty($author)) $errors[] = 'Autor é obrigatório';
    
    // Processar upload de imagens
    $uploaded_images = [];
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
    
    if (empty($errors)) {
        // Criar diretório de dados se não existir
        $dataDir = '../data';
        if (!file_exists($dataDir)) {
            mkdir($dataDir, 0777, true);
        }
        
        // Carregar notícias existentes
        $newsFile = '../data/news.json';
        $news = [];
        if (file_exists($newsFile)) {
            $content_file = file_get_contents($newsFile);
            $news = json_decode($content_file, true) ?: [];
        }
        
        // Criar nova notícia (views são gerenciadas separadamente em views.json)
        $newNews = [
            'id' => uniqid(),
            'title' => $title,
            'content' => $content,
            'excerpt' => $excerpt,
            'category' => $category,
            'author' => $author,
            'featured' => $featured,
            'images' => $uploaded_images,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'slug' => strtolower(str_replace([' ', 'ã', 'á', 'à', 'â', 'é', 'ê', 'í', 'ó', 'ô', 'õ', 'ú', 'ç'], ['-', 'a', 'a', 'a', 'a', 'e', 'e', 'i', 'o', 'o', 'o', 'u', 'c'], $title))
        ];
        
        // Adicionar ao início do array
        array_unshift($news, $newNews);

        // Definir limite máximo de notícias usando configuração
        $maxNews = getConfig('MAX_NEWS_LIMIT', 100);
        if (count($news) > $maxNews) {
            // Remover notícias mais antigas e suas imagens
            $removedNews = array_splice($news, $maxNews);

            // Limpar imagens das notícias removidas
            foreach ($removedNews as $removedArticle) {
                if (!empty($removedArticle['images'])) {
                    foreach ($removedArticle['images'] as $image) {
                        $imagePath = '../uploads/' . $image['filename'];
                        if (file_exists($imagePath)) {
                            unlink($imagePath);
                        }
                    }
                }
            }

            $cleanup_count = count($removedNews);
        }
        
        // Salvar com backup automático
        if (saveNewsWithBackup($news, $newsFile)) {
            $success_message = 'Notícia criada com sucesso!';

            // Adicionar informação sobre limpeza automática se ocorreu
            if (isset($cleanup_count) && $cleanup_count > 0) {
                $success_message .= " (Limpeza automática: {$cleanup_count} notícia(s) antiga(s) removida(s) para manter o limite de {$maxNews})";
            }

            // Limpar campos após sucesso
            $title = $content = $excerpt = $category = $author = '';
            $featured = 0;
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
    <title>Nova Notícia - 101 Noticias Admin</title>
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
        .create-container {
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

        /* Form */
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
        
        .ql-editor:focus {
            outline: none;
        }
        
        .ql-toolbar:focus-within + .ql-container,
        .ql-container:focus-within {
            border-color: #2563eb;
            box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.1);
        }

        /* Image Upload Styles */
        .image-upload-container {
            margin: 1rem 0;
        }

        .upload-area {
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 3rem 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .upload-area:hover {
            border-color: #2563eb;
            background: #f0f9ff;
        }

        .upload-area.dragover {
            border-color: #2563eb;
            background: #dbeafe;
            transform: scale(1.02);
        }

        .upload-area i {
            font-size: 3rem;
            color: #9ca3af;
            margin-bottom: 1rem;
        }

        .upload-area p {
            font-size: 1.1rem;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .upload-area small {
            color: #6b7280;
            font-size: 0.875rem;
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
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.9;
            transition: opacity 0.3s ease;
        }

        .preview-item .remove-btn:hover {
            opacity: 1;
        }

        .preview-item .image-name {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 0.25rem;
            font-size: 0.75rem;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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

        .submit-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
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

        /* Preview */
        .preview-section {
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }

        .preview-title {
            font-weight: 600;
            margin-bottom: 1rem;
            color: #374151;
        }

        .preview-content {
            background: #fff;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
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

            .create-container {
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
                <a href="create-news.php" class="active">Nova Notícia</a>
                <a href="manage-news.php">Gerenciar Notícias</a>
                <a href="manage-banners.php">Gerenciar Banners</a>
                <a href="../index.php" target="_blank">Ver Site</a>
            </nav>
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <div class="create-container">
        <div class="page-header">
            <h1 class="page-title">Nova Notícia</h1>
            <p class="page-subtitle">Crie e publique uma nova notícia no seu portal</p>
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
                            value="<?php echo htmlspecialchars($title ?? ''); ?>"
                            placeholder="Digite o título da notícia..."
                        >
                    </div>
                    <div class="form-group">
                        <label for="category" class="form-label">
                            Categoria <span class="required">*</span>
                        </label>
                        <select id="category" name="category" class="form-select" required>
                            <option value="">Selecione uma categoria</option>
                            <option value="Política" <?php echo ($category ?? '') === 'Política' ? 'selected' : ''; ?>>Política</option>
                            <option value="Economia" <?php echo ($category ?? '') === 'Economia' ? 'selected' : ''; ?>>Economia</option>
                            <option value="Esportes" <?php echo ($category ?? '') === 'Esportes' ? 'selected' : ''; ?>>Esportes</option>
                            <option value="Tecnologia" <?php echo ($category ?? '') === 'Tecnologia' ? 'selected' : ''; ?>>Tecnologia</option>
                            <option value="Cultura" <?php echo ($category ?? '') === 'Cultura' ? 'selected' : ''; ?>>Cultura</option>
                            <option value="Saúde" <?php echo ($category ?? '') === 'Saúde' ? 'selected' : ''; ?>>Saúde</option>
                            <option value="Educação" <?php echo ($category ?? '') === 'Educação' ? 'selected' : ''; ?>>Educação</option>
                            <option value="Região" <?php echo ($category ?? '') === 'Região' ? 'selected' : ''; ?>>Região</option>
                            <option value="Acidentes" <?php echo ($category ?? '') === 'Acidentes' ? 'selected' : ''; ?>>Acidentes</option>
                            <option value="Geral" <?php echo ($category ?? '') === 'Geral' ? 'selected' : ''; ?>>Geral</option>
                        </select>
                    </div>
                </div>

                <!-- Resumo -->
                <div class="form-group">
                    <label for="excerpt" class="form-label">
                        Resumo/Chamada <span class="required">*</span>
                    </label>
                    <textarea 
                        id="excerpt" 
                        name="excerpt" 
                        class="form-textarea" 
                        maxlength="300"
                        required
                        placeholder="Breve resumo da notícia que aparecerá nas listagens..."
                    ><?php echo htmlspecialchars($excerpt ?? ''); ?></textarea>
                    <small style="color: #6b7280; font-size: 0.875rem;">Máximo 300 caracteres</small>
                </div>

                <!-- Upload de Imagens -->
                <div class="form-group">
                    <label for="images" class="form-label">
                        Imagens da Notícia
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
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Clique ou arraste imagens aqui</p>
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
                        ><?php echo htmlspecialchars($content ?? ''); ?></textarea>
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
                            value="<?php echo htmlspecialchars($author ?? 'Redação'); ?>"
                            placeholder="Nome do autor"
                        >
                    </div>
                    <div class="form-group">
                        <div class="checkbox-group">
                            <input 
                                type="checkbox" 
                                id="featured" 
                                name="featured" 
                                class="form-checkbox"
                                <?php echo ($featured ?? 0) ? 'checked' : ''; ?>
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
                <a href="dashboard.php" class="cancel-btn">Cancelar</a>
                <button type="button" id="previewBtn" class="cancel-btn" style="background: #059669;">
                    <i class="fas fa-eye"></i> Visualizar
                </button>
                <button type="submit" class="submit-btn">
                    <i class="fas fa-save"></i> Publicar Notícia
                </button>
            </div>
        </form>

        <!-- Preview Section (Hidden by default) -->
        <div id="previewSection" class="preview-section" style="display: none;">
            <h3 class="preview-title">Prévia da Notícia</h3>
            <div class="preview-content" id="previewContent">
                <!-- Preview will be generated here -->
            </div>
        </div>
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
            },
            placeholder: 'Digite o conteúdo completo da notícia...'
        });

        // Sync Quill content with hidden textarea
        quill.on('text-change', function() {
            document.getElementById('content').value = quill.root.innerHTML;
        });

        // Load initial content if exists
        var initialContent = document.getElementById('content').value;
        if (initialContent) {
            quill.root.innerHTML = initialContent;
        }

        // Image Upload Functionality
        let selectedFiles = [];
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('images');
        const imagePreview = document.getElementById('imagePreview');

        // Click to upload
        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        // Drag and drop
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            
            const files = Array.from(e.dataTransfer.files);
            handleFiles(files);
        });

        // File input change
        fileInput.addEventListener('change', (e) => {
            const files = Array.from(e.target.files);
            handleFiles(files);
        });

        // Handle selected files
        function handleFiles(files) {
            files.forEach(file => {
                if (file.type.startsWith('image/')) {
                    if (file.size <= 5 * 1024 * 1024) { // 5MB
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

        // Display image preview
        function displayImagePreview(file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                const previewItem = document.createElement('div');
                previewItem.className = 'preview-item';
                previewItem.innerHTML = `
                    <img src="${e.target.result}" alt="${file.name}">
                    <button type="button" class="remove-btn" onclick="removeImage('${file.name}')">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="image-name">${file.name}</div>
                `;
                imagePreview.appendChild(previewItem);
            };
            reader.readAsDataURL(file);
        }

        // Remove image
        window.removeImage = function(fileName) {
            selectedFiles = selectedFiles.filter(file => file.name !== fileName);
            
            // Remove preview
            const previewItems = imagePreview.querySelectorAll('.preview-item');
            previewItems.forEach(item => {
                if (item.querySelector('.image-name').textContent === fileName) {
                    item.remove();
                }
            });
            
            updateFileInput();
        }

        // Update file input with selected files
        function updateFileInput() {
            const dt = new DataTransfer();
            selectedFiles.forEach(file => {
                dt.items.add(file);
            });
            fileInput.files = dt.files;
        }

        // Form validation
        document.getElementById('newsForm').addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const category = document.getElementById('category').value;
            const author = document.getElementById('author').value.trim();
            
            // Get content from Quill
            const content = quill.root.innerHTML;
            
            if (!title || !category || !author || !content.trim() || content.trim() === '<p><br></p>') {
                e.preventDefault();
                alert('Por favor, preencha todos os campos obrigatórios.');
                return false;
            }

            // Update hidden textarea
            document.getElementById('content').value = content;

            // Show loading state
            const submitBtn = this.querySelector('.submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Publicando...';
        });

        // Preview functionality
        document.getElementById('previewBtn').addEventListener('click', function() {
            const title = document.getElementById('title').value;
            const category = document.getElementById('category').value;
            const author = document.getElementById('author').value;
            const content = quill.root.innerHTML;
            const excerpt = document.getElementById('excerpt').value;
            
            if (!title || !content || !excerpt) {
                alert('Preencha o título, conteúdo e resumo para visualizar.');
                return;
            }

            const previewSection = document.getElementById('previewSection');
            const previewContent = document.getElementById('previewContent');
            
            previewContent.innerHTML = `
                <div style="border-left: 4px solid #2563eb; padding-left: 1rem; margin-bottom: 1rem;">
                    <span style="background: #2563eb; color: white; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">${category}</span>
                </div>
                <h1 style="font-size: 1.75rem; font-weight: 700; margin-bottom: 1rem; line-height: 1.3;">${title}</h1>
                <div style="color: #6b7280; margin-bottom: 1rem; font-size: 0.875rem;">
                    Por <strong>${author}</strong> • ${new Date().toLocaleDateString('pt-BR')}
                </div>
                ${excerpt ? `<p style="font-size: 1.1rem; color: #6b7280; margin-bottom: 1.5rem; font-style: italic;">${excerpt}</p>` : ''}
                <div style="line-height: 1.6;">${content}</div>
            `;
            
            previewSection.style.display = 'block';
            previewSection.scrollIntoView({ behavior: 'smooth' });
        });

        // Auto-save draft (localStorage)
        function saveDraft() {
            const title = document.getElementById('title').value.trim();
            const category = document.getElementById('category').value;
            const excerpt = document.getElementById('excerpt').value.trim();
            const content = quill.root.innerHTML;
            const author = document.getElementById('author').value.trim();
            const featured = document.getElementById('featured').checked;
            
            // Only save if at least one field has content (excluding empty Quill defaults)
            const hasContent = title || 
                             category || 
                             excerpt || 
                             author || 
                             featured || 
                             (content && 
                              content !== '<p><br></p>' && 
                              content !== '<p></p>' && 
                              content.trim() !== '' && 
                              content.trim() !== '<p><br></p>' &&
                              content.trim() !== '<p></p>');
            
            if (hasContent) {
                const draft = {
                    title: title,
                    category: category,
                    excerpt: excerpt,
                    content: content,
                    author: author,
                    featured: featured,
                    timestamp: new Date().getTime()
                };
                localStorage.setItem('news_draft', JSON.stringify(draft));
            }
        }

        // Load draft
        function loadDraft() {
            const draft = localStorage.getItem('news_draft');
            if (draft) {
                const data = JSON.parse(draft);
                
                // Verify if draft has actual content
                const hasRealContent = (data.title && data.title.trim()) || 
                                     data.category || 
                                     (data.excerpt && data.excerpt.trim()) || 
                                     (data.author && data.author.trim()) || 
                                     data.featured || 
                                     (data.content && data.content !== '<p><br></p>' && data.content.trim() !== '' && data.content !== '<p></p>');
                
                // If no real content, remove the empty draft
                if (!hasRealContent) {
                    localStorage.removeItem('news_draft');
                    return;
                }
                
                // Only load if less than 24 hours old and has content
                if (new Date().getTime() - data.timestamp < 24 * 60 * 60 * 1000) {
                    if (confirm('Foi encontrado um rascunho salvo. Deseja carregá-lo?')) {
                        document.getElementById('title').value = data.title || '';
                        document.getElementById('category').value = data.category || '';
                        document.getElementById('excerpt').value = data.excerpt || '';
                        document.getElementById('author').value = data.author || '';
                        document.getElementById('featured').checked = data.featured || false;
                        
                        // Load content in Quill
                        if (data.content && data.content !== '<p><br></p>' && data.content !== '<p></p>') {
                            quill.root.innerHTML = data.content;
                        }
                    } else {
                        // If user declined to load, remove the draft
                        localStorage.removeItem('news_draft');
                    }
                } else {
                    // Remove expired draft
                    localStorage.removeItem('news_draft');
                }
            }
        }

        // Save on form changes
        document.querySelectorAll('input, select, textarea').forEach(element => {
            element.addEventListener('input', saveDraft);
        });
        
        // Save on Quill editor changes
        quill.on('text-change', saveDraft);

        // Load draft on page load
        window.addEventListener('load', () => {
            setTimeout(() => {
                loadDraft();
                // Also clean any existing empty draft on page load
                const draft = localStorage.getItem('news_draft');
                if (draft) {
                    try {
                        const data = JSON.parse(draft);
                        const hasRealContent = (data.title && data.title.trim()) || 
                                             data.category || 
                                             (data.excerpt && data.excerpt.trim()) || 
                                             (data.author && data.author.trim()) || 
                                             data.featured || 
                                             (data.content && 
                                              data.content !== '<p><br></p>' && 
                                              data.content !== '<p></p>' && 
                                              data.content.trim() !== '' && 
                                              data.content.trim() !== '<p><br></p>' &&
                                              data.content.trim() !== '<p></p>');
                        
                        if (!hasRealContent) {
                            localStorage.removeItem('news_draft');
                        }
                    } catch (e) {
                        // If JSON parsing fails, remove corrupted draft
                        localStorage.removeItem('news_draft');
                    }
                }
            }, 500); // Wait for Quill to initialize
        });

        // Clear draft on successful submission
        <?php if ($success_message): ?>
        localStorage.removeItem('news_draft');
        <?php endif; ?>
    </script>
</body>
</html>