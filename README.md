# Sistema de Gestão de Consultório

Sistema completo de gestão de consultório desenvolvido em PHP com MySQL, oferecendo uma interface limpa e profissional para gerenciar atendimentos, supervisões e reuniões.

## ✨ Características Técnicas

- ✅ **Código leve e otimizado**
- ✅ **Zero dependências externas** (sem CDNs, bibliotecas externas ou frameworks)
- ✅ **PHP nativo** (sem frameworks como Laravel, CodeIgniter, etc.)
- ✅ **JavaScript vanilla** (sem jQuery, Bootstrap, React, etc.)
- ✅ **CSS puro** (sem frameworks como Bootstrap, Tailwind, etc.)
- ✅ **100% funcional offline** (após configurar o banco de dados)

## 📋 Características

- ✅ Interface limpa e profissional
- ✅ Gestão de eventos (Atendimentos, Supervisões, Reuniões)
- ✅ Sistema de busca e filtros
- ✅ Cadastro, edição e exclusão de sessões
- ✅ Gerenciamento de pacientes e salas
- ✅ Design responsivo
- ✅ Paleta de cores suave e moderna

## 🛠️ Requisitos

Antes de instalar o projeto, certifique-se de ter os seguintes requisitos instalados:

- **XAMPP** (ou similar) com:
  - PHP 7.4 ou superior
  - MySQL 5.7 ou superior
  - Apache Server
- **Navegador web moderno** (Chrome, Firefox, Edge, etc.)

## 📥 Instalação

### 1. Baixar o Projeto

1. Faça o download do projeto ou clone o repositório
2. Extraia os arquivos (se estiver em ZIP)
3. Copie a pasta `consultas` para o diretório do XAMPP:
   ```
   C:\xampp\htdocs\consultas
   ```

### 2. Estrutura de Diretórios

Certifique-se de que a estrutura de pastas esteja organizada assim:

```
consultas/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── img/
│       └── filtro.png
├── api.php
├── config.php
├── index.php
├── schema.sql
└── README.md
```

### 3. Configurar o Banco de Dados

1. **Iniciar o XAMPP:**
   - Abra o painel de controle do XAMPP
   - Inicie os serviços **Apache** e **MySQL**

2. **Acessar o phpMyAdmin:**
   - Abra seu navegador
   - Acesse: `http://localhost/phpmyadmin`

3. **Importar o Banco de Dados:**
   - Clique na aba **"SQL"** no topo do phpMyAdmin
   - Ou vá em **"Importar"** no menu lateral
   - Selecione o arquivo `schema.sql` do projeto
   - Clique em **"Executar"** ou **"Importar"**

   O script criará automaticamente:
   - Banco de dados `gestao_consultorio`
   - Tabelas: `pacientes`, `salas`, `eventos`
   - Dados de exemplo (pacientes, salas e eventos)

### 4. Configurar a Conexão com o Banco

1. Abra o arquivo `config.php`
2. Verifique as configurações de conexão:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gestao_consultorio');
```

**Nota:** Se suas credenciais do MySQL forem diferentes, altere os valores acima.

## 🚀 Como Usar

### Acessar o Sistema

1. Certifique-se de que o Apache e MySQL estão rodando no XAMPP
2. Abra seu navegador
3. Acesse: `http://localhost/consultas`
4. A página principal será exibida com os eventos cadastrados

### Funcionalidades Principais

#### 🔍 Buscar Eventos
- Digite no campo "Pesquisar" para buscar por paciente, sala ou observações
- Pressione Enter ou clique fora do campo para aplicar a busca

#### ➕ Cadastrar Nova Sessão
1. Clique no botão **"+ Sessão"**
2. Preencha o formulário:
   - Tipo de sessão (Atendimento, Supervisão ou Reunião)
   - Paciente
   - Data e horário
   - Sala
   - Observações (opcional)
3. Clique em **"Salvar Sessão"**

#### 🎯 Filtrar Eventos
1. Clique no botão de filtro (ícone circular)
2. Selecione o tipo de evento desejado
3. Os eventos serão filtrados automaticamente

#### ✏️ Editar Evento
1. Clique nos **três pontinhos (⋯)** no card do evento
2. Selecione **"Editar"**
3. Modifique os dados desejados
4. Clique em **"Atualizar Sessão"**

#### 🗑️ Excluir Evento
1. Clique nos **três pontinhos (⋯)** no card do evento
2. Selecione **"Excluir"**
3. Confirme a exclusão

#### 👁️ Ver Detalhes
1. Clique nos **três pontinhos (⋯)** no card do evento
2. Selecione **"Ver Detalhes"**
3. Uma janela mostrará todas as informações do evento

## 🎨 Paleta de Cores

O sistema utiliza uma paleta de cores suave e profissional:

- **Fundo geral:** Off-white (#F8F8F8)
- **Header e Footer:** Azul claro (#99BBDD)
- **Atendimentos:** Verde (#4CAF50)
- **Supervisões:** Azul (#2196F3)
- **Reuniões:** Amarelo (#FFC107)

## 📂 Estrutura do Banco de Dados

### Tabela: `pacientes`
- `id` - ID único do paciente
- `nome` - Nome do paciente
- `email` - Email do paciente
- `telefone` - Telefone do paciente
- `data_cadastro` - Data de cadastro
- `ativo` - Status ativo/inativo

### Tabela: `salas`
- `id` - ID único da sala
- `nome` - Nome da sala
- `descricao` - Descrição da sala
- `ativo` - Status ativo/inativo

### Tabela: `eventos`
- `id` - ID único do evento
- `tipo` - Tipo: atendimento, supervisao ou reuniao
- `paciente_id` - ID do paciente (foreign key)
- `sala_id` - ID da sala (foreign key)
- `data_evento` - Data do evento
- `horario` - Horário do evento
- `observacoes` - Observações sobre o evento
- `status` - Status: agendado, em_andamento, concluido, cancelado
- `data_criacao` - Data de criação
- `data_atualizacao` - Data da última atualização

## 🔧 Arquivos Principais

- **index.php** - Página principal do sistema
- **config.php** - Configurações e funções de banco de dados
- **api.php** - Endpoints para operações AJAX
- **schema.sql** - Script de criação do banco de dados
- **assets/css/style.css** - Estilos do sistema
- **assets/js/script.js** - Funcionalidades JavaScript

## 🐛 Solução de Problemas

### Erro de conexão com o banco de dados
- Verifique se o MySQL está rodando no XAMPP
- Confirme as credenciais em `config.php`
- Certifique-se de que o banco `gestao_consultorio` foi criado

### Página em branco
- Verifique se o Apache está rodando
- Confirme que os arquivos estão na pasta correta
- Verifique os logs de erro do PHP no XAMPP

### Erros de JavaScript/CSS não carregando
- Verifique se as pastas `assets/css` e `assets/js` existem
- Confirme os caminhos dos arquivos no `index.php`
- Limpe o cache do navegador (Ctrl + F5)

### Erro ao importar schema.sql
- Verifique se o MySQL está rodando
- Certifique-se de que não há erros de sintaxe no arquivo
- Tente executar o script em partes menores

## 📝 Notas Adicionais

- Os dados de exemplo são inseridos automaticamente ao importar o `schema.sql`
- O sistema não inclui autenticação de usuários (você pode adicionar se necessário)
- As datas dos eventos de exemplo são sempre do dia atual (CURDATE())

## 👨‍💻 Tecnologias Utilizadas

- **Backend:** PHP 7.4+
- **Banco de Dados:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Servidor:** Apache (XAMPP)
- **Fonte:** Fontes do sistema (sem dependências externas)

## 📄 Licença

Este projeto foi desenvolvido para fins educacionais e de gestão de consultório.

## 🤝 Suporte

Para problemas ou dúvidas sobre o projeto, verifique:
- A seção de "Solução de Problemas" acima
- Os comentários no código
- Os logs de erro do PHP e MySQL

---

**Desenvolvido com ❤️ para facilitar a gestão de consultórios**

