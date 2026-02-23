# Documentação do Sistema - SoftwarePortaria_v2

Este documento fornece uma visão geral técnica e funcional do sistema de Controle de Portaria.

## 1. Visão Geral
O **SoftwarePortaria_v2** é uma aplicação web desenvolvida em PHP para gerenciar o controle de acesso (entradas e saídas) de pessoas e veículos. O sistema permite o cadastro de visitantes, colaboradores e transportes, com registro de data/hora, documentos, placas e fotos.

## 2. Estrutura do Projeto

A estrutura de arquivos do projeto é organizada da seguinte maneira:

### Raiz
- **index.php**: Dashboard principal. Lista os registros, permite filtros (nome, status) e exibe botões de ação.
- **cadastrar.php**: Formulário para criar novos registros de entrada. Suporta upload de foto via arquivo ou webcam.
- **editar.php**: Formulário para editar registros existentes.
- **saida.php**: Script para registrar a saída (baixa) de um registro.
- **conexao.php**: Configurações de conexão com o banco de dados MySQL.
- **auth.php**: Verificação de autenticação de sessão.
- **login.php**: Página de login (acesso restrito).
- **logout.php**: Encerra a sessão do usuário.
- **exportar_csv.php**: Funcionalidade de exportação dos dados para planilha Excel (.csv).

### Estilos e Scripts
- **CSS/Global.css**: Arquivo de estilos global. Contém as definições de cores, layouts de componentes e regras para o **Modo Escuro**.
- **js/dark_mode.js**: Script responsável pela lógica de alternância de tema e persistência da preferência do usuário.

### Diretórios de Dados
- **uploads/**: Armazena as fotos dos registros.
- **exports/**: Armazena temporariamente arquivos gerados para exportação.

## 3. Funcionalidades Principais

### Controle de Acesso
- **Entrada**: Registro completo com Nome, Tipo, Documento, Placa e Foto.
- **Saída**: Botão rápido no dashboard para registrar a hora de saída.
- **Status**: Indicadores visuais (Em aberto / Finalizado).

### Busca e Filtros
- Barra de pesquisa por nome.
- Filtro por status (Todos, Sem saída, Com saída).

### Exportação
- Exportação de dados filtrados ou completos para CSV (compatível com Excel).

## 4. Modo Escuro (Dark Mode)

A versão mais recente do sistema inclui suporte nativo a temas Claro/Escuro.

### Como Funciona
1.  **CSS Variables**: O arquivo `CSS/Global.css` utiliza variáveis CSS (`--bg-light`, `--text-dark`, etc.) para definir as cores do sistema.
2.  **Classe `dark-mode`**: Quando a classe `dark-mode` é adicionada ao elemento `<body>`, as variáveis são redefinidas para cores escuras e contrastantes.
3.  **JavaScript (`js/dark_mode.js`)**:
    - Verifica o `localStorage` ao carregar a página para aplicar o tema salvo.
    - O botão de alternância (`🌙 Modo Escuro` / `☀️ Modo Claro`) altera a classe `body` e salva a preferência.

### Arquivos Modificados para Suporte
- **Global.css**: Adicionadas as definições de cores escuras e overrides para componentes Bootstrap (Cards, Tabelas, Inputs).
- **index.php, cadastrar.php, editar.php**: Incluem o script `js/dark_mode.js` e o botão de toggle.

## 5. Banco de Dados

O banco de dados utiliza uma tabela principal chamada `registros`:

| Coluna | Tipo | Descrição |
| :--- | :--- | :--- |
| `id` | INT (PK) | Identificador único. |
| `nome` | VARCHAR | Nome do visitante/colaborador. |
| `tipo` | VARCHAR | Categoria (Terceiro, Colaborador, Transporte). |
| `documento` | VARCHAR | CPF ou RG. |
| `placa` | VARCHAR | Placa do veículo (opcional). |
| `entrada` | DATETIME | Data e hora da entrada. |
| `saida` | DATETIME | Data e hora da saída (NULL se ainda presente). |
| `foto` | VARCHAR | Nome do arquivo da foto salva em `/uploads`. |

## 6. Instalação e Execução

### Requisitos
- PHP 7.4 ou superior.
- Banco de Dados MySQL.
- Servidor Web (Apache, Nginx ou PHP Built-in Server).

### Como Rodar Localmente
1. Configure o banco de dados em `conexao.php`.
2. No terminal, navegue até a pasta do projeto:
   ```bash
   cd c:\Users\User\Documents\Backup\Guilherme\SoftwarePortaria_v2
   ```
3. Inicie o servidor embutido do PHP:
   ```bash
   php -S localhost:8000
   ```
4. Acesse `http://localhost:8000` no navegador.
