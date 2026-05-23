# Projeto Laravel + Vite

## Instruções para rodar o projeto:

### 1. Instalar dependências PHP:
```bash
composer install
```

### 2. Copiar arquivo de ambiente:
```bash
cp .env.example .env
```

### 3. Gerar chave da aplicação:
```bash
php artisan key:generate
```

### 4. Configurar banco de dados no arquivo .env (usando XAMPP MySQL):
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Rodar migrações:
```bash
php artisan migrate
```

### 6. Instalar dependências Node.js:
```bash
npm install
```

### 7. Compilar assets com Vite:
```bash
npm run dev
```

### 8. Iniciar servidor Laravel:
```bash
php artisan serve
```

Acesse o projeto em http://localhost:8000
