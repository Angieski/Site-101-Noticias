<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API 101 Notícias - Documentação</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f8f9fa;
        }
        .header {
            background: linear-gradient(45deg, #6C43E7, #8B5CF6);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            text-align: center;
        }
        .endpoint {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .method {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .url {
            background: #f1f3f4;
            padding: 10px;
            border-radius: 6px;
            font-family: monospace;
            margin: 10px 0;
            word-break: break-all;
        }
        .params {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 15px;
            margin: 10px 0;
        }
        .example {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 6px;
            padding: 15px;
            margin: 10px 0;
        }
        .code {
            background: #2d3748;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 6px;
            font-family: monospace;
            font-size: 0.9rem;
            overflow-x: auto;
            margin: 10px 0;
        }
        h1, h2, h3 {
            color: #2d3748;
        }
        h2 {
            border-bottom: 2px solid #6C43E7;
            padding-bottom: 10px;
        }
        .badge {
            background: #6C43E7;
            color: white;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🚀 API 101 Notícias</h1>
        <p>API RESTful para acessar notícias do Portal 101 Notícias</p>
    </div>

    <div class="endpoint">
        <h2>📋 Informações Gerais</h2>
        <p><strong>URL Base:</strong> <code><?php echo (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']); ?></code></p>
        <p><strong>Formato:</strong> JSON</p>
        <p><strong>Encoding:</strong> UTF-8</p>
        <p><strong>CORS:</strong> Habilitado (Access-Control-Allow-Origin: *)</p>
    </div>

    <div class="endpoint">
        <h2>📰 Listar Notícias</h2>
        <span class="method">GET</span>
        <div class="url">/api/news.php</div>

        <h3>Parâmetros (opcionais):</h3>
        <div class="params">
            <p><code>limit</code> <span class="badge">integer</span> - Número de notícias por página (padrão: 10)</p>
            <p><code>offset</code> <span class="badge">integer</span> - Número de notícias para pular (padrão: 0)</p>
            <p><code>category</code> <span class="badge">string</span> - Filtrar por categoria (Política, Economia, Esportes, etc.)</p>
            <p><code>featured</code> <span class="badge">boolean</span> - Filtrar apenas notícias em destaque (true/false)</p>
        </div>

        <h3>Exemplo de Uso:</h3>
        <div class="example">
            <div class="code">GET /api/news.php?limit=5&category=Política&featured=true</div>
        </div>

        <h3>Resposta:</h3>
        <div class="code">{
  "status": "success",
  "data": {
    "news": [
      {
        "id": "123abc",
        "title": "Título da Notícia",
        "content": "Conteúdo HTML da notícia...",
        "excerpt": "Resumo da notícia",
        "category": "Política",
        "author": "Nome do Autor",
        "featured": true,
        "views": 150,
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00",
        "slug": "titulo-da-noticia",
        "url": "https://seusite.com/news.php?id=123abc",
        "images": [
          {
            "filename": "imagem_123.jpg",
            "original_name": "foto-noticia.jpg",
            "url": "https://seusite.com/uploads/imagem_123.jpg",
            "size": 245760,
            "type": "image/jpeg"
          }
        ]
      }
    ],
    "pagination": {
      "total": 25,
      "limit": 5,
      "offset": 0,
      "current_page": 1,
      "total_pages": 5
    }
  },
  "meta": {
    "site_name": "101 Noticias",
    "site_url": "https://seusite.com",
    "api_version": "1.0",
    "timestamp": "2024-01-15T10:30:00-03:00"
  }
}</div>
    </div>

    <div class="endpoint">
        <h2>📄 Obter Notícia Específica</h2>
        <span class="method">GET</span>
        <div class="url">/api/news-single.php</div>

        <h3>Parâmetros (obrigatórios):</h3>
        <div class="params">
            <p><code>id</code> <span class="badge">string</span> - ID único da notícia</p>
        </div>

        <h3>Exemplo de Uso:</h3>
        <div class="example">
            <div class="code">GET /api/news-single.php?id=123abc</div>
        </div>

        <h3>Resposta:</h3>
        <div class="code">{
  "status": "success",
  "data": {
    "id": "123abc",
    "title": "Título da Notícia",
    "content": "Conteúdo HTML completo da notícia...",
    "excerpt": "Resumo da notícia",
    "category": "Política",
    "author": "Nome do Autor",
    "featured": true,
    "views": 150,
    "created_at": "2024-01-15 10:30:00",
    "updated_at": "2024-01-15 10:30:00",
    "slug": "titulo-da-noticia",
    "url": "https://seusite.com/news.php?id=123abc",
    "images": [...]
  },
  "meta": {...}
}</div>
    </div>

    <div class="endpoint">
        <h2>🔧 Códigos de Status HTTP</h2>
        <div class="params">
            <p><code>200 OK</code> - Requisição bem-sucedida</p>
            <p><code>400 Bad Request</code> - Parâmetros inválidos ou obrigatórios ausentes</p>
            <p><code>404 Not Found</code> - Notícia não encontrada</p>
            <p><code>500 Internal Server Error</code> - Erro interno do servidor</p>
        </div>
    </div>

    <div class="endpoint">
        <h2>💻 Exemplos de Implementação</h2>

        <h3>JavaScript (Fetch API):</h3>
        <div class="code">// Obter últimas 5 notícias
fetch('<?php echo (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']); ?>/news.php?limit=5')
  .then(response => response.json())
  .then(data => {
    if (data.status === 'success') {
      console.log(data.data.news);
    }
  });</div>

        <h3>PHP (cURL):</h3>
        <div class="code">$url = '<?php echo (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']); ?>/news.php';
$response = file_get_contents($url);
$data = json_decode($response, true);

if ($data['status'] === 'success') {
    foreach ($data['data']['news'] as $news) {
        echo $news['title'] . "\n";
    }
}</div>

        <h3>Python (requests):</h3>
        <div class="code">import requests

url = '<?php echo (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']); ?>/news.php'
response = requests.get(url, params={'limit': 5, 'category': 'Tecnologia'})

if response.status_code == 200:
    data = response.json()
    if data['status'] == 'success':
        for news in data['data']['news']:
            print(news['title'])</div>
    </div>

    <div class="endpoint">
        <h2>📝 Notas Importantes</h2>
        <div class="params">
            <p>• Esta API é somente leitura (GET)</p>
            <p>• Todas as URLs de imagens são absolutas e incluem o domínio</p>
            <p>• O conteúdo HTML pode conter tags de formatação do editor Quill.js</p>
            <p>• As datas estão no formato Y-m-d H:i:s (hora local do servidor)</p>
            <p>• A API suporta CORS, permitindo requisições de qualquer domínio</p>
        </div>
    </div>

    <footer style="text-align: center; margin-top: 2rem; color: #666; border-top: 1px solid #ddd; padding-top: 1rem;">
        <p>© 2024 101 Noticias - API v1.0</p>
    </footer>
</body>
</html>