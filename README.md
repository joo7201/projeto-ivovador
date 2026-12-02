# ERP Consultório Odontológico

Sistema ERP completo para consultório odontológico desenvolvido em **PHP + Laravel + MySQL**, atendendo a todos os requisitos da Atividade Prática.

Funciona com cadastro, listagem, edição e exclusão (CRUD) de pacientes, dentistas, agendamentos, procedimentos e atendimentos, mais dashboard administrativo com cards resumidos.

## Tecnologias utilizadas

- **PHP 8.1+** — linguagem principal
- **Laravel 10** — framework (rotas, controllers, models, migrations, Eloquent, Blade, validação)
- **MySQL** — banco de dados relacional
- **Bootstrap 5** — interface responsiva
- **HTML5 / CSS3 / JavaScript** — frontend

## Módulos implementados

| Módulo | Funcionalidades |
|--------|-----------------|
| Dashboard | Cards: pacientes, dentistas, total de agendamentos, agendamentos do dia, atendimentos concluídos |
| Pacientes | Cadastro, listagem, edição, exclusão, busca (nome, CPF, nascimento, telefone, e-mail, endereço) |
| Dentistas | Cadastro, listagem, edição, exclusão (nome, CRO, especialidade, telefone, e-mail) |
| Agendamentos | Cadastro, listagem, edição, cancelamento (paciente, dentista, data, horário, tipo, obs., situação) |
| Procedimentos | Cadastro, listagem, edição, exclusão (nome, descrição, valor, tempo estimado) |
| Atendimentos | Registro de procedimentos realizados (paciente, dentista, procedimento, agendamento, data, descrição, valor) |

## Regras de negócio aplicadas

- Não permite agendar sem selecionar paciente e dentista.
- Não permite que um dentista tenha dois agendamentos no mesmo horário.
- Não permite cadastrar paciente sem nome e CPF.
- Atendimento deve estar associado a um agendamento.
- Agendamentos cancelados não podem virar atendimento concluído.
- Mensagens de confirmação/erro após cada operação.
- Validação de formulários para evitar campos incompletos.

## Estrutura do projeto

```
erp-consultorio/
├── README.md
├── composer.json
├── .env.example
├── artisan
├── server.php
├── vite.config.js
├── tailwind.config.js
├── postcss.config.js
├── .gitignore
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php
│   │   │   ├── PatientController.php
│   │   │   ├── DentistController.php
│   │   │   ├── AppointmentController.php
│   │   │   ├── ProcedureController.php
│   │   │   └── TreatmentController.php
│   │   └── Requests/
│   │       ├── StorePatientRequest.php
│   │       ├── UpdatePatientRequest.php
│   │       ├── StoreDentistRequest.php
│   │       ├── UpdateDentistRequest.php
│   │       ├── StoreAppointmentRequest.php
│   │       ├── UpdateAppointmentRequest.php
│   │       ├── StoreProcedureRequest.php
│   │       ├── UpdateProcedureRequest.php
│   │       └── StoreTreatmentRequest.php
│   ├── Models/
│   │   ├── Patient.php
│   │   ├── Dentist.php
│   │   ├── Procedure.php
│   │   ├── Appointment.php
│   │   └── Treatment.php
│   └── Providers/
├── bootstrap/
│   ├── app.php
│   └── providers.php
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   ├── migrations/
│   │   ├── create_patients_table.php
│   │   ├── create_dentists_table.php
│   │   ├── create_procedures_table.php
│   │   ├── create_appointments_table.php
│   │   └── create_treatments_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── routes/
│   └── web.php
├── public/
│   └── index.php
└── resources/
    ├── css/app.css
    ├── js/app.js
    ├── views/
    │   ├── components/layout.blade.php
    │   ├── dashboard.blade.php
    │   ├── patients/{index,create,edit}.blade.php
    │   ├── dentists/{index,create,edit}.blade.php
    │   ├── appointments/{index,create,edit}.blade.php
    │   ├── procedures/{index,create,edit}.blade.php
    │   └── treatments/{index,create}.blade.php
```

## Como instalar e executar

### 1. Instalar PHP e Composer (Windows)

Se você ainda não tem PHP e Composer:

**Opção A – XAMPP (mais fácil):**  
Baixe e instale o [XAMPP](https://www.apachefriends.org/). Ele inclui PHP, MySQL, Apache e phpMyAdmin. Após instalar, adicione a pasta do PHP ao PATH do Windows (ex: `C:\xampp\php`).

**Opção B – PHP standalone + Composer:**  
- Baixe o PHP para Windows em [windows.php.net](https://windows.php.net/download) (versão Thread Safe, 8.1+).  
- Instale o [Composer](https://getcomposer.org/download/).

Verifique a instalação:
```bash
php -v
composer --version
```

### 2. Instalar dependências do Laravel

Entre na pasta do projeto e rode:
```bash
cd "C:\Users\aluno_bim3D_06\Documents\Projeto Padrão\erp-consultorio"
composer install
```

*(O Composer vai baixar o framework Laravel e suas dependências. Requer internet nesta etapa.)*

### 3. Configurar ambiente

Copie o arquivo de exemplo de ambiente:
```bash
copy .env.example .env
```

Gere a chave da aplicação:
```bash
php artisan key:generate
```

### 4. Criar o banco de dados

No MySQL (via phpMyAdmin ou linha de comando), crie um banco chamado `erp_consultorio`:

```sql
CREATE DATABASE erp_consultorio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Ajuste o arquivo `.env` com seus dados do MySQL:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erp_consultorio
DB_USERNAME=root
DB_PASSWORD=SUA_SENHA
```

### 5. Rodar migrações e popular dados fictícios

```bash
php artisan migrate --seed
```

Isso cria as 5 tabelas (pacientes, dentistas, procedimentos, agendamentos, atendimentos) com chaves primárias e estrangeiras, e insere dados fictícios de exemplo.

### 6. Iniciar o servidor

```bash
php artisan serve
```

Acesse no navegador: **http://localhost:8000**

## Como usar o sistema

1. **Dashboard** — veja os resumos (cards) e agendamentos de hoje.
2. **Pacientes** — cadastre pacientes (nome, CPF, nascimento, telefone, e-mail, endereço).
3. **Dentistas** — cadastre dentistas (nome, CRO fictício, especialidade, telefone, e-mail).
4. **Agendamentos** — marque atendimentos vinculando paciente + dentista + data + horário. O sistema impede horário duplicado para o mesmo dentista.
5. **Procedimentos** — cadastre os procedimentos oferecidos (limpeza, restauração, clareamento, extração, avaliação, etc.).
6. **Atendimentos** — registre o que foi feito em cada paciente, vinculando a um agendamento existente e não cancelado.

## Observações importantes da atividade

- Todos os dados cadastrados pelo seeder são **fictícios**.
- O código segue boas práticas: controllers, models, migrations, Eloquent, Blade e validação nativa do Laravel.
- O sistema foi desenvolvido para fins acadêmicos; não é um ERP comercial completo.

## DER (Diagrama Entidade-Relacionamento)

As tabelas e relacionamentos são:

```
patients (1) ----< (N) appointments
patients (1) ----< (N) treatments
dentists (1) ----< (N) appointments
dentists (1) ----< (N) treatments
procedures (1) ----< (N) treatments
appointments (1) ----< (1) treatments
```

Chaves estrangeiras: `patient_id`, `dentist_id`, `procedure_id`, `appointment_id`.

---

**Caminho do projeto:** `C:\Users\aluno_bim3D_06\Documents\Projeto Padrão\erp-consultorio`
