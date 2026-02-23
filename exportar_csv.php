<?php
/**
 * Arquivo: exportar_csv.php
 * 
 * Responsável pela exportação dos dados do sistema para formato CSV.
 * 
 * Funcionalidades:
 * - Gera um arquivo CSV com todos os registros.
 * - Adiciona BOM (Byte Order Mark) para compatibilidade com Excel.
 * - Gerencia o diretório de exports (criação e exclusão de arquivos antigos).
 * - Exibe lista de arquivos disponíveis para download.
 */

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "124578", "portaria");
if ($conn->connect_error) {
    die("Erro na conexão");
}

// Cria pasta exports se não existir
$exportDir = __DIR__ . '/exports';
if (!is_dir($exportDir)) {
    mkdir($exportDir, 0777, true);
}

$mensagem = '';
$arquivoGerado = '';

// Lógica de Geração do Arquivo
if (isset($_POST['gerar'])) {
    $sql = "SELECT * FROM registros ORDER BY entrada DESC";
    $result = $conn->query($sql);
    
    $filename = 'registros_portaria_' . date('Ymd_His') . '.csv';
    $filepath = $exportDir . '/' . $filename;
    
    // Abre arquivo para escrita
    $file = fopen($filepath, 'w');
    
    // Adiciona BOM para UTF-8 (Essencial para acentuação correta no Excel)
    fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Escreve o Cabeçalho do CSV
    fputcsv($file, ['ID', 'Tipo', 'Nome', 'Documento', 'Placa', 'Entrada', 'Saida', 'Tem_Foto'], ';');
    
    // Escreve os Dados
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            fputcsv($file, [
                $row['id'],
                $row['tipo'],
                $row['nome'],
                $row['documento'],
                $row['placa'] ?: '',
                date('d/m/Y H:i', strtotime($row['entrada'])),
                $row['saida'] ? date('d/m/Y H:i', strtotime($row['saida'])) : 'Em aberto',
                $row['foto'] ? 'Sim' : 'Nao'
            ], ';');
        }
    }
    
    fclose($file);
    $arquivoGerado = $filename;
    $mensagem = "Arquivo gerado com sucesso! Total de registros: " . $result->num_rows;
}

// Lógica de Exclusão de Arquivo
if (isset($_GET['delete'])) {
    $fileToDelete = basename($_GET['delete']);
    $filePath = $exportDir . '/' . $fileToDelete;
    // Validação de segurança para garantir que apenas arquivos de exportação sejam deletados
    if (file_exists($filePath) && strpos($fileToDelete, 'registros_portaria_') === 0) {
        unlink($filePath);
        $mensagem = "Arquivo deletado com sucesso!";
    }
}

// Listar arquivos CSV existentes para download
$arquivos = glob($exportDir . '/registros_portaria_*.csv');
rsort($arquivos); // Ordena para mostrar os mais recentes primeiro

// Estatísticas para exibição
$sql = "SELECT COUNT(*) as total FROM registros";
$resultCount = $conn->query($sql);
$totalRegistros = $resultCount->fetch_assoc()['total'];

$sql = "SELECT * FROM registros ORDER BY entrada DESC LIMIT 5";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exportar Dados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="CSS/Global.css">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h2 class="mb-4">📊 Exportar Registros para CSV</h2>
        
        <?php if ($mensagem): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <strong>✅ <?= $mensagem ?></strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4 shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">📝 Gerar Novo Arquivo</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">
                            <strong>Total de registros no sistema:</strong> 
                            <span class="badge bg-info"><?= $totalRegistros ?></span>
                        </p>
                        <p>Clique no botão abaixo para gerar um novo arquivo CSV com todos os registros:</p>
                        <form method="POST">
                            <button type="submit" name="gerar" class="btn btn-success btn-lg w-100">
                                📝 Gerar Arquivo CSV
                            </button>
                        </form>
                        <hr>
                        <small class="text-muted">
                            <strong>Formato:</strong> CSV com delimitador ponto e vírgula (;)<br>
                            <strong>Encoding:</strong> UTF-8 com BOM (compatível com Excel)
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4 shadow">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">💾 Arquivos Disponíveis</h5>
                        <span class="badge bg-light text-dark"><?= count($arquivos) ?> arquivo(s)</span>
                    </div>
                    <div class="card-body">
                        <?php if (count($arquivos) > 0): ?>
                            <p class="mb-3">
                                <strong>Como baixar:</strong> Clique com botão direito no arquivo e escolha "Salvar link como..."
                            </p>
                            <div class="list-group">
                                <?php foreach ($arquivos as $arquivo): ?>
                                    <?php 
                                    $nome = basename($arquivo);
                                    $tamanho = filesize($arquivo);
                                    $data = filemtime($arquivo);
                                    ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div class="flex-grow-1">
                                            <a href="exports/<?= $nome ?>" target="_blank" class="text-decoration-none fw-bold">
                                                📄 <?= $nome ?>
                                            </a>
                                            <br>
                                            <small class="text-muted">
                                                <?= date('d/m/Y H:i:s', $data) ?> • 
                                                <?= number_format($tamanho / 1024, 1) ?> KB
                                            </small>
                                        </div>
                                        <a href="?delete=<?= $nome ?>" class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Deseja realmente deletar este arquivo?')">
                                            🗑️
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info mb-0">
                                <strong>ℹ️ Nenhum arquivo gerado ainda.</strong><br>
                                Clique em "Gerar Arquivo CSV" para criar o primeiro arquivo.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4 shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">👁️ Prévia dos Dados (últimos 5 registros)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Tipo</th>
                                <th>Nome</th>
                                <th>Documento</th>
                                <th>Entrada</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                                    echo "<td><span class='badge bg-secondary'>" . htmlspecialchars($row['tipo']) . "</span></td>";
                                    echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['documento']) . "</td>";
                                    echo "<td>" . date('d/m/Y H:i', strtotime($row['entrada'])) . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted'>Nenhum registro encontrado</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <a href="index.php" class="btn btn-secondary btn-lg">← Voltar ao Dashboard</a>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
