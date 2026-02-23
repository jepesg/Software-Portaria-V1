<?php 
/**
 * Arquivo: header.php
 * 
 * Componente de cabeçalho (Header) reutilizável.
 * Contém a barra de navegação, logo e botões de usuário.
 * Pode ser incluído em várias páginas para manter a consistência visual.
 */
?>
<header class="custom-header">
    <div class="container d-flex justify-content-between align-items-center">
        <h1 class="logo">Gestão de Entrada e Saída</h1>
        <nav>
            <ul class="menu d-flex mb-0">
                <li><a href="index.php" class="submenu">Gestão</a></li>
                <li><a href="about.php" class="submenu">Opções</a></li>
                <!-- Exibe saudação e botão de sair se o usuário estiver logado -->
                <?php if(isset($_SESSION['user_name'])): ?>
                    <li class="ms-3"><span style="color:#dfbc48;">Olá, <?= $_SESSION['user_name'] ?></span></li>
                    <li class="ms-2"><a href="logout.php" class="submenu">Sair</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
