/**
 * Arquivo: dark_mode.js
 * Descrição: Gerencia a alternância entre tema claro e escuro.
 */

document.addEventListener('DOMContentLoaded', () => {
    const toggleButton = document.getElementById('toggle-theme');
    const body = document.body;
    
    // 1. Verificar preferência salva
    const savedTheme = localStorage.getItem('theme');
    
    // 2. Aplicar tema salvo
    if (savedTheme === 'dark') {
        body.classList.add('dark-mode');
        updateIcon(true);
    }

    // 3. Listener para o botão de toggle
    if (toggleButton) {
        toggleButton.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            const isDark = body.classList.contains('dark-mode');
            
            // Salvar preferência
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            
            // Atualizar ícone (opcional)
            updateIcon(isDark);
        });
    }

    function updateIcon(isDark) {
        if (!toggleButton) return;
        // Se o botão tiver um ícone dentro (ex: 🌙 / ☀️)
        if (isDark) {
            toggleButton.innerHTML = '☀️ Modo Claro';
            toggleButton.classList.remove('btn-outline-dark');
            toggleButton.classList.add('btn-outline-light');
        } else {
            toggleButton.innerHTML = '🌙 Modo Escuro';
            toggleButton.classList.remove('btn-outline-light');
            toggleButton.classList.add('btn-outline-dark');
        }
    }
});
