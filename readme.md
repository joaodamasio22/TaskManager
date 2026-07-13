# 📋 Task Manager

Um sistema de gerenciamento de tarefas desenvolvido com **PHP**, **MySQL**, **HTML**, **CSS** e **JavaScript**.

O projeto foi criado com o objetivo de praticar os principais conceitos do desenvolvimento web back-end, como autenticação de usuários, CRUD completo e integração com banco de dados.

---

## 📸 Preview

### Tela de Login

![Tela de Login](assets/login.png)

### Dashboard

![Dashboard](assets/dashboard.png)

### Editando uma tarefa

![Editar Tarefa](assets/editar.png)


## 🚀 Funcionalidades

- 👤 Cadastro de usuários
- 🔐 Login seguro com senha criptografada
- 📌 Cadastro de tarefas
- ✏️ Edição de tarefas
- 🗑️ Exclusão de tarefas
- 📊 Dashboard com resumo das tarefas
- 🔎 Filtro de tarefas por status
- 👥 Sessão de usuários
- 🔒 Proteção contra SQL Injection utilizando Prepared Statements

---

## 🛠️ Tecnologias utilizadas

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP
- Git
- GitHub

---

## 🗄️ Banco de Dados

O projeto utiliza duas tabelas principais:

### usuarios

- id
- nome
- email
- senha
- criado_em

### tarefas

- id
- usuario_id
- titulo
- descricao
- status
- prioridade
- criado_em

---

## 📚 Conceitos praticados

Durante o desenvolvimento foram aplicados conceitos importantes como:

- CRUD completo
- Sessões em PHP
- Password Hash
- Password Verify
- Prepared Statements
- Relacionamento entre tabelas
- Chaves estrangeiras
- Validação de formulários
- Organização de código
- Integração PHP + MySQL

---

## ▶️ Como executar

1. Clone este repositório

```bash
git clone https://github.com/joaodamasio22/TaskManager.git
```

2. Coloque o projeto dentro da pasta do XAMPP

```
htdocs/
```

3. Inicie

- Apache
- MySQL

4. Crie o banco de dados

```
task_manager
```

5. Execute o script SQL disponível no projeto.

6. Acesse

```
http://localhost/TaskManager
```

---

## 📈 Próximas melhorias

- Pesquisa por tarefas
- Data limite
- Responsividade
- Dashboard com gráficos
- Upload de imagem do usuário
- Ordenação por prioridade
- Paginação

---

## 👨‍💻 Autor

**João Vitor de Santana Damasio**

[LinkedIn](https://www.linkedin.com/in/joaodamasio/)
