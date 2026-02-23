<?php
/**
 * Arquivo: cadastrar.php
 * 
 * Responsável pelo cadastro de novos registros de entrada.
 * 
 * Funcionalidades:
 * - Formulário para coleta de dados (Nome, Tipo, Documento, Placa, Entrada).
 * - Upload de foto local ou captura via Webcam.
 * - Inserção dos dados na tabela 'registros'.
 */

include 'auth.php';
include 'conexao.php';

// Tratamento do envio do formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $tipo = $_POST['tipo'];
    $documento = trim($_POST['documento']);
    $entrada = $_POST['entrada'];
    $foto = null;

    // Validação de campos obrigatórios
    if (empty($nome) || empty($tipo) || empty($documento) || empty($entrada)) {
        echo "<div class='alert alert-danger'>Preencha todos os campos obrigatórios.</div>";
    } else {
        // Processamento da foto (Upload de arquivo tradicional)
        if (!empty($_FILES['foto']['name'])) {
            $targetDir = "uploads/";
            // Cria diretório se não existir
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $fileName = time() . "_" . basename($_FILES["foto"]["name"]);
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
                $foto = $fileName;
            }
        }

        // Processamento da foto vinda da Webcam (Formato Base64)
        if (!empty($_POST['foto_webcam'])) {
            $data = $_POST['foto_webcam'];
            // Remove o prefixo do base64
            $data = str_replace('data:image/png;base64,', '', $data);
            $data = str_replace(' ', '+', $data);
            $fileName = time() . "_webcam.png";
            $targetFile = "uploads/" . $fileName;
            
            // Salva o arquivo decodificado
            file_put_contents($targetFile, base64_decode($data));
            $foto = $fileName;
        }

        // Inserção no Banco de Dados
        $placa = ''; // Campo placa (atualmente não obrigatório/vazio no form padrão, ajustável)
        $stmt = $conn->prepare("INSERT INTO registros (tipo, nome, documento, entrada, placa, foto, saida) VALUES (?, ?, ?, ?, ?, ?, NULL)");
        $stmt->bind_param("ssssss", $tipo, $nome, $documento, $entrada, $placa, $foto);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Registro cadastrado com sucesso!</div>";
        } else {
            echo "<div class='alert alert-danger'>Erro ao salvar no banco.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Entrada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="CSS/Global.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>➕ Cadastrar Entrada</h2>
        <button id="toggle-theme" class="btn btn-outline-dark">🌙 Modo Escuro</button>
    </div>
    <form method="POST" enctype="multipart/form-data" class="card p-4">
        <div class="mb-3">
            <label class="form-label">Nome *</label>
            <input type="text" name="nome" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo *</label>
            <select name="tipo" class="form-select" required>
                <option value="">Selecione...</option>
                <option value="Terceiro">Terceiro</option>
                <option value="Colaborador">Colaborador</option>
                <option value="Transporte">Transporte</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Documento *</label>
            <input type="text" name="documento" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Horário de Entrada *</label>
            <input type="datetime-local" name="entrada" class="form-control" required>
        </div>

        <!-- Seção de Foto: Arquivo ou Webcam -->
        <div class="mb-3">
            <label class="form-label">Foto *</label>
            <input type="file" name="foto" class="form-control mb-2">

            <button type="button" class="btn btn-secondary" onclick="startCamera()">📷 Usar Webcam</button>
            <div id="camera" class="mt-3" style="display:none;">
                <video id="video" width="320" height="240" autoplay></video><br>
                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="takeSnapshot()">Capturar</button>
                <canvas id="canvas" width="320" height="240" style="display:none;"></canvas>
                <input type="hidden" name="foto_webcam" id="foto_webcam">
                <div id="preview" class="mt-2"></div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="index.php" class="btn btn-secondary">Voltar</a>
    </form>
</div>

<!-- Script para controle da Webcam -->
<script>
function startCamera() {
    document.getElementById("camera").style.display = "block";
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            document.getElementById("video").srcObject = stream;
        })
        .catch(err => {
            alert("Erro ao acessar a câmera: " + err);
        });
}

function takeSnapshot() {
    let video = document.getElementById("video");
    let canvas = document.getElementById("canvas");
    let context = canvas.getContext("2d");
    context.drawImage(video, 0, 0, canvas.width, canvas.height);
    let dataUrl = canvas.toDataURL("image/png");
    document.getElementById("foto_webcam").value = dataUrl;
    document.getElementById("preview").innerHTML = '<img src="'+dataUrl+'" width="160">';
}
</script>
<script src="js/dark_mode.js"></script>
</body>
</html>
