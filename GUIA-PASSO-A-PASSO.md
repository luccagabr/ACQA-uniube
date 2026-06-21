# Guia passo a passo — Lista de Tarefas (PHP + MySQL + MVC)

Projeto para a ACQA de PHP (Uniube). Estrutura baseada no exemplo que você já tinha em
`C:\Users\Lucca\Desktop\app` (Core / Controllers / DAO / Models / Views / public).

Os arquivos já foram criados em `C:\Users\Lucca\Desktop\lista-tarefas`. Este guia explica
**cada arquivo, para onde ele vai e por quê**, e o que fazer no banco. Siga na ordem.

---

## Visão geral da pasta

```
lista-tarefas/
├── banco.sql
├── Core/
│   ├── Router.php
│   ├── Database.php
│   └── Auth.php
├── Models/
│   ├── Usuario.php
│   └── Tarefa.php
├── DAO/
│   ├── UsuarioDAO.php
│   └── TarefaDAO.php
├── Controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   └── TarefaController.php
├── Views/
│   ├── auth/
│   │   ├── cadastro.php
│   │   └── login.php
│   ├── dashboard.php
│   └── tarefas/
│       └── index.php
└── public/
    ├── index.php
    ├── .htaccess
    └── css/style.css
```

Por que essa divisão (isso é o **MVC**):
- **Model** (`Models/`): só guarda os dados (um Usuário, uma Tarefa). Não sabe nada de banco nem de tela.
- **DAO** (`DAO/`): só sabe falar com o banco (SQL). É quem o Model "deveria" ser se misturasse responsabilidade — por isso fica separado.
- **View** (`Views/`): só HTML/CSS/JS, o que o usuário vê.
- **Controller** (`Controllers/`): a "cola". Recebe a requisição, chama o DAO, decide qual View mostrar.
- **Core**: infraestrutura que todos usam (rotear URLs, conectar no banco, controlar sessão).

---

## Passo 1 — Levar o projeto para o XAMPP

1. Abra `C:\xampp\htdocs\`.
2. Copie a pasta inteira `lista-tarefas` (a que está no seu Desktop) para dentro de `C:\xampp\htdocs\`.
   Resultado esperado: `C:\xampp\htdocs\lista-tarefas\public\index.php` deve existir.
3. Abra o **XAMPP Control Panel** e clique em **Start** em `Apache` e `MySQL`.

### Habilitar o `.htaccess` (mod_rewrite)

O projeto usa um arquivo `.htaccess` (dentro de `public/`) para transformar URLs como
`/lista-tarefas/public/login` em chamadas para `index.php`. Para isso funcionar:

1. Abra `C:\xampp\apache\conf\httpd.conf` num editor de texto.
2. Procure o bloco `<Directory "C:/xampp/htdocs">`.
3. Garanta que a linha dentro dele esteja `AllowOverride All` (não `None`).
4. Salve e reinicie o Apache no XAMPP Control Panel.

Sem esse passo, o `.htaccess` é ignorado e todas as rotas (exceto a raiz) dão 404.

---

## Passo 2 — Criar o banco de dados

Arquivo: **`banco.sql`** (raiz do projeto).

```sql
CREATE DATABASE IF NOT EXISTS lista_tarefas_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE lista_tarefas_db;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT,
    status ENUM('pendente', 'concluida') NOT NULL DEFAULT 'pendente',
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
```

**O que cada coisa faz:**
- `usuarios.senha` é `VARCHAR(255)` porque o hash bcrypt do PHP ocupa até 60 caracteres, mas
  255 dá margem de segurança — nunca guardamos a senha original, só o hash.
- `usuarios.email UNIQUE` impede dois cadastros com o mesmo e-mail.
- `tarefas.usuario_id` + `FOREIGN KEY ... ON DELETE CASCADE`: liga cada tarefa a um usuário
  e, se o usuário for excluído, as tarefas dele somem automaticamente.
- `status ENUM('pendente','concluida')`: só aceita esses dois valores, evita erro de digitação.

**Como executar:**
1. Acesse `http://localhost/phpmyadmin`.
2. Clique na aba **SQL** (não precisa criar banco manualmente antes, o script já faz isso).
3. Cole todo o conteúdo de `banco.sql` e clique em **Executar**.
4. Confirme no menu lateral que apareceu o banco `lista_tarefas_db` com as tabelas `usuarios` e `tarefas`.

---

## Passo 3 — `Core/Database.php` (conexão com o banco — padrão Singleton)

```php
class Database {
    private static $instance = null;
    private $connection;
    private $host = 'localhost';
    private $dbname = 'lista_tarefas_db';
    private $username = 'root';
    private $password = '';

    private function __construct() { /* abre a conexão PDO */ }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }
}
```

**Por que isso é o padrão Singleton:** o construtor é `private`, então **ninguém** consegue
fazer `new Database()` de fora da classe. A única forma de obter a conexão é chamando
`Database::getInstance()`, que cria a conexão **uma única vez** e devolve sempre a mesma
instância nas próximas chamadas. Isso evita abrir várias conexões PDO desnecessárias.

Se seu MySQL do XAMPP tiver senha (raramente o padrão tem), troque `$password` aqui.

---

## Passo 4 — `Core/Router.php` (front controller / roteador)

Recebe toda requisição, olha o método (GET/POST) e a URL, e decide qual `Controller@método`
chamar. As rotas são cadastradas em `public/index.php` com `$router->get(...)` / `$router->post(...)`.

A linha importante:
```php
$uri = rtrim(str_replace(BASE_URL, '', $uri), '/');
```
Remove o "prefixo" `/lista-tarefas/public` da URL, para que internamente as rotas sejam só
`/login`, `/dashboard`, etc.

---

## Passo 5 — `Core/Auth.php` (sessão do usuário logado)

Centraliza tudo que envolve "quem está logado": guardar o `id`/`nome` na `$_SESSION` no
login, limpar no logout, e `exigirLogin()` — chamado no início de toda página que só pode
ser vista por quem já entrou (dashboard, tarefas). Se não houver sessão, redireciona para `/login`.

---

## Passo 6 — `Models/Usuario.php` e `Models/Tarefa.php`

São classes simples, só com propriedades (`id`, `nome`, `email`, `senha` / `id`,
`usuario_id`, `titulo`, `descricao`, `status`) e um construtor. Não têm SQL nem regra de
negócio — só representam "um usuário" e "uma tarefa" na memória do PHP.

---

## Passo 7 — `DAO/UsuarioDAO.php` e `DAO/TarefaDAO.php` (padrão DAO)

**DAO = Data Access Object.** Toda instrução SQL do projeto mora aqui, e em nenhum outro
lugar — Controllers nunca escrevem SQL diretamente. Vantagem: se um dia você trocar de
banco ou mudar uma query, só toca nesses dois arquivos.

`UsuarioDAO` tem `create()` (cadastro) e `buscarPorEmail()` (usado no login e para checar
e-mail duplicado).

`TarefaDAO` tem os 4 métodos do CRUD:
- `create()` → **inserção**
- `listarPorUsuario()` / `buscarPorId()` → **seleção**
- `update()` → **atualização**
- `delete()` → **remoção**

Note que `update`, `delete` e `buscarPorId` sempre filtram também por `usuario_id` — isso
impede que um usuário edite/exclua a tarefa de outro só adivinhando o `id`.

---

## Passo 8 — `Controllers/AuthController.php` (cadastro/login)

- `cadastro()`: lê `$_POST`, valida campos vazios, checa e-mail duplicado, gera o hash
  com `password_hash($senha, PASSWORD_BCRYPT)` e salva via `UsuarioDAO`.
- `login()`: busca o usuário pelo e-mail e confere a senha com
  `password_verify($senha, $usuario['senha'])`. Se bater, chama `Auth::login(...)` e manda
  para o dashboard.
- `logout()`: limpa a sessão.
- `home()`: rota `/`, manda para `/login` ou `/dashboard` dependendo se já está logado.

**Isso atende o requisito de senha segura** — em nenhum momento a senha em texto puro é
gravada no banco, só o hash bcrypt.

---

## Passo 9 — `Controllers/DashboardController.php`

Exige login, busca as tarefas do usuário (`TarefaDAO::listarPorUsuario`), conta quantas
estão pendentes/concluídas, e manda tudo para `Views/dashboard.php`.

---

## Passo 10 — `Controllers/TarefaController.php` (a tela com o CRUD completo)

- `tela()` → mostra a página (`Views/tarefas/index.php`)
- `listar()` → devolve as tarefas em JSON (a página busca isso via JavaScript)
- `store()` → cria tarefa (**C**reate)
- `listar()` → também cobre o **R**ead
- `update()` → **U**pdate
- `destroy()` → **D**elete

Esses 4 métodos formam o "CRUD completo" pedido no requisito 3.

---

## Passo 11 — Views (telas)

- `Views/auth/cadastro.php` e `login.php`: formulários simples, com mensagens de erro lidas
  da URL (`?erro=...`).
- `Views/dashboard.php`: mostra os contadores e as 5 últimas tarefas, com link para a tela
  de tarefas.
- `Views/tarefas/index.php`: formulário de tarefa + tabela. O JavaScript no final do arquivo
  usa `fetch()` para chamar as rotas JSON do `TarefaController` sem recarregar a página
  (mesmo padrão AJAX do exemplo de Cliente que você já tinha).

---

## Passo 12 — `public/index.php` (ponto de entrada) e `.htaccess`

Todo pedido ao site passa primeiro por aqui. Esse arquivo:
1. Inicia a sessão (`session_start()`).
2. Define `BASE_URL` (o caminho do projeto dentro do htdocs).
3. Registra um **autoloader** (`spl_autoload_register`) — em vez de um monte de
   `require_once` repetido, essa função carrega automaticamente a classe certa sempre que o
   PHP encontra `new App\Controllers\AlgumaCoisa()`, convertendo o namespace em caminho de
   arquivo. É a mesma ideia que já estava comentada no seu exemplo de Cliente, só ativada.
4. Declara todas as rotas (`$router->get(...)`, `$router->post(...)`).
5. Chama `$router->run()`.

O `.htaccess` (dentro de `public/`) redireciona qualquer URL que não seja um arquivo/pasta
real para `index.php`, permitindo as URLs "bonitas" (`/login` em vez de
`index.php?rota=login`).

---

## Passo 13 — Testar

1. Apache e MySQL rodando no XAMPP.
2. Acesse `http://localhost/lista-tarefas/public/`.
3. Deve cair na tela de **login**. Clique em "Cadastre-se", crie uma conta.
4. Faça login → você cai no **dashboard**.
5. Clique em "Gerenciar minhas tarefas" → crie, edite, exclua tarefas.
6. Confira no phpMyAdmin (tabela `usuarios` e `tarefas`) que os dados foram realmente salvos
   e que a senha aparece como hash (algo como `$2y$10$...`), nunca em texto puro.

---

## Padrões de projeto usados (para a sua conclusão)

A atividade pede a arquitetura MVC + pelo menos 2 Design Patterns. Use isto como base para
escrever sua conclusão com suas palavras:

1. **MVC (arquitetural):** o projeto separa Model (`Models/`), View (`Views/`) e Controller
   (`Controllers/`), com o DAO isolando o acesso a dados. Isso facilita manutenção: para
   mudar a regra de negócio de tarefas, só se toca em `TarefaController`/`TarefaDAO`, sem
   precisar tocar na tela.

2. **Singleton** (`Core/Database.php`): garante uma única instância de conexão PDO
   compartilhada por toda a aplicação, evitando reabrir conexões a cada requisição/DAO.

3. **DAO — Data Access Object** (`DAO/UsuarioDAO.php`, `DAO/TarefaDAO.php`): isola todo o
   SQL em classes específicas, separando a lógica de persistência da lógica de negócio dos
   Controllers e dos Models (que ficam "burros", só com dados).

Rascunho de conclusão (ajuste com suas palavras antes de entregar):

> O projeto foi estruturado em camadas seguindo o padrão MVC: os Models representam os
> dados, as Views cuidam da exibição e os Controllers orquestram as requisições. Para a
> conexão com o banco foi aplicado o padrão Singleton (`Database::getInstance()`), evitando
> múltiplas conexões simultâneas. O acesso aos dados foi isolado em classes DAO
> (`UsuarioDAO` e `TarefaDAO`), que concentram todo o SQL da aplicação, mantendo os
> Controllers livres de lógica de persistência. A autenticação usa sessão PHP e hashing
> bcrypt (`password_hash`/`password_verify`), garantindo que senhas nunca sejam armazenadas
> em texto puro. Essa organização tornou o código mais fácil de entender, testar e estender
> — por exemplo, adicionar um novo campo em "tarefas" exige alterações pontuais no Model,
> no DAO e na View, sem afetar o restante do sistema.

---

## Problemas comuns

- **404 em qualquer rota que não seja `/`:** falta `AllowOverride All` no `httpd.conf`
  (Passo 1) ou o módulo `mod_rewrite` não está ativo no XAMPP (geralmente já vem ativo).
- **"Erro na conexão":** confira usuário/senha do MySQL em `Core/Database.php` e se o
  banco `lista_tarefas_db` foi criado (Passo 2).
- **Tela em branco:** ative a exibição de erros temporariamente colocando no topo de
  `public/index.php`: `error_reporting(E_ALL); ini_set('display_errors', 1);`
- **Mudou o nome da pasta do projeto:** atualize `BASE_URL` em `public/index.php`.
