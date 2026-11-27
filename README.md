# Sistema de Treinos (PHP + MySQL)

Aplicação web para gerenciar **treinos** e **modalidades esportivas**, com cadastro e login de usuários, atletas e administradores. Projeto do 3º trimestre de Desenvolvimento Web.

## Tecnologias

PHP (PDO), MySQL, HTML.

## Funcionalidades

- Cadastro e login de usuários, atletas e administradores.
- Senhas com `password_hash` / `password_verify`.
- Consultas com **prepared statements** (protege contra SQL Injection).
- CRUD de **treinos** (título, modalidade, local, horário) e de **modalidades**.
- Painéis separados para usuário, atleta e administrador.
- Exclusão de conta.

## Como executar

1. Instale o **XAMPP** (Apache + MySQL + PHP).
2. Copie a pasta `projeto/` para `htdocs/`.
3. Crie o banco executando o conteúdo de `database.sql` (no phpMyAdmin ou pelo terminal).
4. Copie `db.example.php` para `db.php` e preencha seus dados de conexão.
5. Acesse `http://localhost/projeto/`.

## Estrutura do banco

`users`, `adm`, `atleta`, `modalidades` e `treinos` (script em `database.sql`).

## Problemas conhecidos e melhorias planejadas

Este projeto foi feito para aprendizado e tem falhas que estou documentando de propósito:

- [x] **Autenticação (corrigido):** antes, o usuário era gravado na sessão *antes* de a senha ser verificada, o que permitia acessar páginas protegidas sem login válido. Agora a sessão só é criada depois do `password_verify`, com `session_regenerate_id`.
- [ ] Controle de acesso por tipo de conta: hoje qualquer usuário logado enxerga as páginas de treinos e modalidades.
- [ ] Código de acesso de administrador fixo no código-fonte. Substituir por papéis (roles) no banco.
- [x] Corrigido um erro de sintaxe em `novoTreino.php`, que impedia a página de criar treino de abrir. A lista de modalidades agora vem de uma consulta simples ao banco.
- [ ] Tela de editar treino com modalidades fixas no código (Futebol, Natação...); buscar do banco.
- [ ] Páginas do painel admin ainda sem implementação: gerenciar usuários, relatórios e configurações.
- [ ] Proteger formulários contra CSRF e escapar saídas contra XSS.
- [x] A senha e o hash não são mais guardados na sessão.

## Autor

**Carlos Augusto Lima da Silva** — [github.com/carlosaugusto-07](https://github.com/carlosaugusto-07)
