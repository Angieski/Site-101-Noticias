<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

require_once '../includes/config.php';

$message = '';
$backups = [];
$backupDir = '../data/backups';

// Listar backups existentes
if (is_dir($backupDir)) {
    $backupFiles = glob($backupDir . '/news_backup_*.json');

    foreach ($backupFiles as $file) {
        $backups[] = [
            'file' => basename($file),
            'path' => $file,
            'size' => filesize($file),
            'date' => date('d/m/Y H:i:s', filemtime($file)),
            'timestamp' => filemtime($file)
        ];
    }

    // Ordenar por data (mais recente primeiro)
    usort($backups, function($a, $b) {
        return $b['timestamp'] - $a['timestamp'];
    });
}

// Processar ações
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_backup':
                $backupFile = createNewsBackup('../data/news.json');
                if ($backupFile) {
                    $message = '<div class="alert alert-success">Backup criado com sucesso: ' . basename($backupFile) . '</div>';
                } else {
                    $message = '<div class="alert alert-danger">Erro ao criar backup.</div>';
                }
                break;

            case 'restore_backup':
                if (isset($_POST['backup_file'])) {
                    $backupPath = $backupDir . '/' . $_POST['backup_file'];
                    if (file_exists($backupPath)) {
                        if (copy($backupPath, '../data/news.json')) {
                            $message = '<div class="alert alert-success">Backup restaurado com sucesso.</div>';
                        } else {
                            $message = '<div class="alert alert-danger">Erro ao restaurar backup.</div>';
                        }
                    }
                }
                break;

            case 'delete_backup':
                if (isset($_POST['backup_file'])) {
                    $backupPath = $backupDir . '/' . $_POST['backup_file'];
                    if (file_exists($backupPath)) {
                        if (unlink($backupPath)) {
                            $message = '<div class="alert alert-success">Backup deletado com sucesso.</div>';
                        } else {
                            $message = '<div class="alert alert-danger">Erro ao deletar backup.</div>';
                        }
                    }
                }
                break;

            case 'clean_old_backups':
                cleanOldBackups($backupDir);
                $message = '<div class="alert alert-success">Backups antigos limpos com sucesso.</div>';
                break;
        }

        // Recarregar lista de backups
        header('Location: backup-manager.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Backups - 101 Notícias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">101 Notícias - Admin</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="logout.php">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-database"></i> Gerenciador de Backups</h2>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="create_backup">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-plus"></i> Criar Backup
                        </button>
                    </form>
                </div>

                <?php echo $message; ?>

                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-list"></i> Backups Disponíveis</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($backups)): ?>
                            <p class="text-muted">Nenhum backup encontrado.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Data/Hora</th>
                                            <th>Arquivo</th>
                                            <th>Tamanho</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($backups as $backup): ?>
                                            <tr>
                                                <td><?php echo $backup['date']; ?></td>
                                                <td><code><?php echo $backup['file']; ?></code></td>
                                                <td><?php echo number_format($backup['size'] / 1024, 2); ?> KB</td>
                                                <td>
                                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja restaurar este backup? Esta ação substituirá os dados atuais.')">
                                                        <input type="hidden" name="action" value="restore_backup">
                                                        <input type="hidden" name="backup_file" value="<?php echo $backup['file']; ?>">
                                                        <button type="submit" class="btn btn-warning btn-sm">
                                                            <i class="fas fa-undo"></i> Restaurar
                                                        </button>
                                                    </form>

                                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja deletar este backup?')">
                                                        <input type="hidden" name="action" value="delete_backup">
                                                        <input type="hidden" name="backup_file" value="<?php echo $backup['file']; ?>">
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="fas fa-trash"></i> Deletar
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja limpar backups antigos? Serão mantidos apenas os <?php echo getConfig('MAX_BACKUPS', 30); ?> mais recentes.')">
                                    <input type="hidden" name="action" value="clean_old_backups">
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="fas fa-broom"></i> Limpar Backups Antigos
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle"></i> Configurações de Backup</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Backup Automático
                                <span class="badge bg-<?php echo getConfig('ENABLE_AUTO_BACKUP', true) ? 'success' : 'danger'; ?>">
                                    <?php echo getConfig('ENABLE_AUTO_BACKUP', true) ? 'Ativo' : 'Inativo'; ?>
                                </span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Máximo de Backups
                                <span class="badge bg-primary"><?php echo getConfig('MAX_BACKUPS', 30); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Total de Backups Atual
                                <span class="badge bg-info"><?php echo count($backups); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>