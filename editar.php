<?php
/**
 * Arquivo: editar.php
 * 
 * Responsável pela edição de registros existentes.
 * 
 * Funcionalidades:
 * - Carrega os dados do registro com base no ID da URL.
 * - Permite alterar Nome, Tipo, Documento, Placa, Horário e Foto.
 * - Atualiza as informações no banco de dados.
 */

include 'auth.php';
include 'conexao.php';

// Pegar ID da URL
$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID inválido.");
}

// Buscar dados atuais para pré-preencher o formulário
$sql = "SELECT * FROM registros WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$registro = $result->fetch_assoc();

if (!$registro) {
    die("Registro não encontrado.");
}

// Processamento da atualização do registro
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $tipo = $_POST['tipo'];
    $documento = trim($_POST['documento']);
    $placa = trim($_POST['placa']);
    $entrada = $_POST['entrada'];
    $foto = $registro['foto']; // Manter foto atual por padrão

    // Upload de nova foto (se enviada)
    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES["foto"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
            $foto = $fileName;
        }
    }

    if (empty($nome) || empty($tipo) || empty($documento) || empty($entrada)) {
        echo "<div class='alert alert-danger'>Preencha todos os campos obrigatórios.</div>";
    } else {
        // Atualiza no banco
        $update = $conn->prepare("UPDATE registros SET nome=?, tipo=?, documento=?, placa=?, entrada=?, foto=? WHERE id=?");
        $update->bind_param("ssssssi", $nome, $tipo, $documento, $placa, $entrada, $foto, $id);

        if ($update->execute()) {
            echo "<div class='alert alert-success'>Registro atualizado com sucesso! <a href='index.php'>Voltar</a></div>";
        } else {
            echo "<div class='alert alert-danger'>Erro ao atualizar registro.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="CSS/Global.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>✏️ Editar Registro</h2>
        <button id="toggle-theme" class="btn btn-outline-dark">🌙 Modo Escuro</button>
    </div>
    <form method="POST" enctype="multipart/form-data" class="card p-4">
        <div class="mb-3">
            <label class="form-label">Nome *</label>
            <input type="text" name="nome" class="form-control" value="<?= $registro['nome'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo *</label>
            <select name="tipo" class="form-select" required>
                <option value="Terceiro" <?= $registro['tipo']=="Terceiro" ? "selected" : "" ?>>Terceiro</option>
                <option value="Colaborador" <?= $registro['tipo']=="Colaborador" ? "selected" : "" ?>>Colaborador</option>
                <option value="Transporte" <?= $registro['tipo']=="Transporte" ? "selected" : "" ?>>Transporte</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Documento *</label>
            <input type="text" name="documento" class="form-control" value="<?= $registro['documento'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Placa</label>
            <input type="text" name="placa" class="form-control" value="<?= $registro['placa'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Horário de Entrada *</label>
            <input type="datetime-local" name="entrada" class="form-control"
                   value="<?= date('Y-m-d\TH:i', strtotime($registro['entrada'])) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto</label>
            <?php if ($registro['foto']): ?>
                <div class="mb-2">
                    <img src="uploads/<?= $registro['foto'] ?>" width="100" class="img-thumbnail">
                </div>
            <?php endif; ?>
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Salvar Alterações</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
<script src="js/dark_mode.js"></script>
</body>
</html>
