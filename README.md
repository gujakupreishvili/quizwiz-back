## Table of Contents
- [Introduction](#introduction)
- [Prerequisites](#prerequisites)
- [Tech Stack](#tech-stack)
- [Getting Started](#getting-started)
  - [Local Setup](#local-setup)
- [Resources](#resources)

---

## Introduction

Quiz Wiz is a Laravel-based application for creating, managing, and organizing quizzes.
It includes features such as user authentication, quiz CRUD operations, question and answer management, quiz attempts, results tracking, email verification, and role-based functionalities.

Users can create quizzes, add multiple questions with possible answers, publish quizzes, and allow other users to take them. The system also supports tracking user progress and displaying quiz results.

Additionally, quizzes can be created and managed through the Filament Admin Panel, providing an easy-to-use interface for administrators to add quizzes, questions, and answers efficiently.

## Prerequisites
Before starting development, ensure you have the following installed:

PHP >= 8.4

Composer

Node.js & npm

MySQL

Nginx

Git

---

## Tech Stack
- **Backend:** Laravel 10
- **Database:** MySQL 
- **Server:** Nginx
- **Package Management:** Composer (PHP), npm (JS)

---

## Getting Started

### Local Setup

1. **Clone the repository:**
```bash
git clone https://github.com/RedberryInternship/guja-kupreishvili-quiz-wiz-back.git
cd guja-kupreishvili-quiz-wiz-back
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install Node.js dependencies and build assets:
```bash
npm install
npm run build
```

4. Copy the .env.example file to .env:
```bash
cp .env.example .env
```

5. Configure the .env file for local MySQL:
```bash
DB_CONNECTION=mysql
DB_DATABASE=quizwiz
```

6. Generate Laravel application key:
```bash
php artisan key:generate
```

7. Run database migrations:
```bash
php artisan migrate
```

8. Serve the application locally:
```bash
composer run dev 
```

9. login user email and password:
```
email:kupre@gmail.com  password:123
```

---

## Resources
- [Database Schema (DrawSQL)](https://drawsql.app/teams/gsb-1/diagrams/quizwiz)