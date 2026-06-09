# Trabalho Final A1 — Desenvolvimento de Sistemas (2026/1)

Prof. Dr. José Jairo de S. e Silva

## Tema
**Clínica Vida+ — Sistema de Agendamento Médico.**
Sistema web em PHP para uma clínica fictícia. Administradores cadastram especialidades,
médicos e gerenciam consultas. Pacientes se cadastram, fazem login e agendam suas
próprias consultas.

## Integrantes
- Huan machado
- Felipe gabriel da silva
- Igor theodoro

## Credenciais de teste

| Tipo      | E-mail                | Senha    |
|-----------|-----------------------|----------|
| Admin     | `admin@clinica.com`   | `123456` |
| Paciente  | `maria@email.com`     | `123456` |
| Paciente  | `joao@email.com`      | `123456` |

## Como rodar

1. Tenha o **XAMPP** rodando (Apache + MySQL).
2. Copie esta pasta para `C:\xampp\htdocs\clinica`.
3. Abra o **phpMyAdmin** (`http://localhost/phpmyadmin`) e:
   - Clique em **Importar**
   - Selecione o arquivo `clinica.sql` (na raiz do projeto)
   - Clique em **Executar**
4. Acesse o sistema em: `http://localhost/clinica/`

## Estrutura (MVC)

```
clinica/
├── index.php                      # Front controller (roteador)
├── clinica.sql                    # Dump do banco (exportado do phpMyAdmin)
├── README.md
├── config/
│   └── database.php               # Credenciais do MySQL
├── public/
│   └── css/style.css              # CSS próprio
└── app/
    ├── core/                      # Núcleo MVC (Database, Controller, Model, Auth, Csrf)
    ├── controllers/               # Controllers (1 por área)
    ├── models/                    # Models (1 por tabela)
    └── views/                     # Views (HTML semântico + Bootstrap)
```

## Funcionalidades

### Páginas públicas (sem login) — mais de 3, conforme exigido
- Home (`/`)
- Especialidades (`?r=pagina/especialidades`)
- Equipe — médicos (`?r=pagina/equipe`)
- Sobre (`?r=pagina/sobre`)
- Contato (`?r=pagina/contato`)
- Login (`?r=auth/login`)
- Cadastro de paciente (`?r=auth/registro`)

### Paciente logado
- Minhas Consultas (lista, criar, editar, excluir as próprias)

### Admin logado
- Painel (`?r=admin`)
- CRUD de Especialidades (`?r=especialidade`)
- CRUD de Médicos (`?r=medico`)
- Listagem completa de Consultas (`?r=consulta`)

## Requisitos da A1 atendidos

Mapeamento direto dos itens cobrados no enunciado:

- **CRUDs com POO (mín. 3):** Especialidades, Médicos, Consultas e Usuários/Pacientes.
- **Mín. 3 páginas públicas (fora login/cadastro):** Home, Especialidades, Equipe, Sobre, Contato.
- **Sistema de login:** cadastro e login com `password_hash()` / `password_verify()` em `Usuario::criar` e `Auth::login`.
- **Sessões e cookies:** `$_SESSION` em `Auth::login`, CSRF e layout; `setcookie()` em `lembrar_email` e `ultimo_acesso`.
- **CSRF:** classe `Csrf` validando todos os POSTs (login, cadastro, criar/editar/excluir).
- **MVC:** pasta `app/` separada em `models/`, `controllers/` e `views/`; `index.php` é o front controller.
- **PDO + prepared statements:** classe `Database` e todos os Models — sem `mysqli_query` e sem concatenar variáveis em SQL.
- **Relacionamento de tabelas:** `medicos.especialidade_id`, `consultas.paciente_id`, `consultas.medico_id`.
- **Estruturas de controle:** `if/else`, `foreach`, `switch` (ex.: `ConsultaController::editar`).
- **Funções com parâmetros tipados e retorno:** todos os métodos dos Models.
- **`include` / `require`:** layout, views e bootstrap do roteador.
- **HTML semântico + CSS:** `<header>`, `<main>`, `<section>`, `<nav>`, `<footer>` em todas as views; CSS próprio + Bootstrap.
- **`htmlspecialchars()`** em todas as saídas de dados vindos do usuário.
- **Dump do banco (`clinica.sql`)** versionado na raiz do projeto.
