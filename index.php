<?php
/**
 * Arquivo Principal: index.php
 * 
 * Este arquivo é a tela principal do sistema (Dashboard).
 * 
 * Funcionalidades:
 * - Exibe a lista de todos os registros de entrada e saída.
 * - Permite filtrar os registros por nome e por status (com/sem saída).
 * - Fornece botões de ação para cadastro, edição, registro de saída e exportação.
 */

// Inclui verificação de autenticação e conexão com o banco de dados
include 'auth.php';
include 'conexao.php';

// Inicializa variáveis de filtro
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

// Monta a consulta SQL base
$sql = "SELECT * FROM registros WHERE 1=1";

// Filtro por Nome: Adiciona condição se houver texto na busca
if (!empty($busca)) {
    // Escapa o texto para prevenir SQL Injection
    $termo = $conn->real_escape_string($busca);
    $sql .= " AND nome LIKE '%$termo%'";
}

// Filtro por Status
if ($status === 'com_saida') {
    // Apenas registros que JÁ possuem data de saída
    $sql .= " AND saida IS NOT NULL";
} elseif ($status === 'sem_saida') {
    // Apenas registros que AINDA NÃO possuem data de saída (saída é NULL)
    $sql .= " AND saida IS NULL";
}

// Ordena pelos registros mais recentes primeiro
$sql .= " ORDER BY entrada DESC";

// Executa a consulta
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Controle de Portaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="CSS/Global.css">
</head>

<body class="bg-light">

    <!-- Cabeçalho Principal -->
    <header class="custom-header mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="logo">Controle de Portaria</h1>
            <nav>
                <ul class="menu m-0 d-flex align-items-center">
                    <li><button id="toggle-theme" class="btn btn-outline-light me-2">🌙 Modo Escuro</button></li>
                    <li><a href="logout.php" class="btn btn-danger text-white"> Sair</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <!-- Mensagens de Feedback -->
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'saida_ok'): ?>
            <div class="alert alert-success">✅ Saída registrada com sucesso!</div>
        <?php endif; ?>

        <h2 class="mb-4">Registros de Entrada e Saída</h2>

        <!-- Formulário de Busca e Filtro -->
        <div class="card p-3 mb-4 shadow-sm">
            <h5 class="card-title">Filtrar Registros</h5>
            <form method="GET" class="row g-3">
                <div class="col-md-5">
                    <label for="busca" class="form-label">Buscar por Nome</label>
                    <input type="text" name="busca" id="busca" class="form-control" placeholder="Digite o nome..." value="<?= htmlspecialchars($busca) ?>">
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Filtrar por Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Todos</option>
                        <option value="sem_saida" <?= $status == 'sem_saida' ? 'selected' : '' ?>>Sem saída registrada (Aberto)</option>
                        <option value="com_saida" <?= $status == 'com_saida' ? 'selected' : '' ?>>Com saída registrada (Finalizado)</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                    <a href="index.php" class="btn btn-secondary w-100">Limpar</a>
                </div>
            </form>
        </div>

        <!-- Botões de Ação Global -->
        <div class="mb-3 d-flex gap-2">
            <a href="cadastrar.php" class="btn btn-success">➕ Novo Registro</a>
            <a href="exportar_csv.php" class="btn btn-primary"> Exportar Excel</a>
        </div>

        <!-- Tabela de Registros -->
        <div class="table-container">
            <table class="table table-striped table-bordered align-middle shadow-sm">
                <thead class="table-dark text-center">
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Tipo</th>
                        <th>Nome</th>
                        <th>Documento</th>
                        <th>Placa</th>
                        <th>Entrada</th>
                        <th>Saída</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td>
                                    <?php if ($row['foto']): ?>
                                        <img src="uploads/<?= $row['foto'] ?>" width="50" class="rounded-circle" style="object-fit: cover; height: 50px;">
                                    <?php else: ?>
                                        <span class="text-muted">Sem foto</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $row['tipo'] ?></td>
                                <td><?= $row['nome'] ?></td>
                                <td><?= $row['documento'] ?></td>
                                <td><?= $row['placa'] ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($row['entrada'])) ?></td>
                                <td>
                                    <?php if ($row['saida']): ?>
                                        <?= date('d/m/Y H:i', strtotime($row['saida'])) ?>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Em aberto</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <!-- Botões de Ação por Registro -->
                                    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning"> Editar</a>

                                    <?php if (!$row['saida']): ?>
                                        <a href="saida.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary"> Registrar Saída</a>
                                    <?php else: ?>
                                        <span class="text-success fw-bold">✅ Finalizado</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <span class="text-muted fs-5">Nenhum registro encontrado.</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="js/dark_mode.js"></script>
</body>

</html>