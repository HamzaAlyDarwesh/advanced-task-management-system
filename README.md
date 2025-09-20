# Advanced Task Management System

A Laravel-based API for managing tasks with role-based access control, filtering, and audit logging.

## 🚀 Project Setup

### Prerequisites
- PHP 8.1+
- Composer
- MySQL/PostgreSQL
- Node.js & NPM

### Installation
```bash
# Clone the repository
git clone <repository-url>
cd advanced-task-management-system

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Generate JWT secret
php artisan jwt:secret
```

## 🗄️ Database Configuration

### Environment Setup
Update your `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Run Migrations
```bash
# Run all migrations
php artisan migrate
```

## 📡 API Endpoints

### Authentication
```bash
POST /api/auth/register
POST /api/auth/login
POST /api/auth/logout
POST /api/auth/refresh
```

### Tasks
```bash
GET    /api/tasks                    # List tasks with filters
POST   /api/tasks                    # Create task
GET    /api/tasks/{id}               # Get task details
PUT    /api/tasks/{id}               # Update task
DELETE /api/tasks/{id}               # Delete task
PATCH  /api/tasks/{id}/toggle-status # Toggle task status
PATCH  /api/tasks/{id}/restore       # Restore deleted task
GET    /api/tasks/{id}/logs          # Get task audit logs
```

### Tags
```bash
GET    /api/tags                     # List tags
POST   /api/tags                     # Create tag
PUT    /api/tags/{id}                # Update tag
DELETE /api/tags/{id}                # Delete tag
```

### Example Requests
```bash
# Register user
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"John Doe","email":"john@example.com","password":"password","role":"user"}'

# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"password"}'

# Create task
curl -X POST http://localhost:8000/api/tasks \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"title":"New Task","description":"Task description","priority":"high","due_date":"2024-12-31"}'

# List tasks with filters
curl -X GET "http://localhost:8000/api/tasks?status=pending&priority=high&per_page=10" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

## 🧪 Testing

### Run Tests
```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run with coverage
php artisan test --coverage
```

### Test Database
```bash
# Use SQLite for testing (faster)
# Update .env.testing
DB_CONNECTION=sqlite
DB_DATABASE=:memory:
```

## 🎨 Frontend Usage

### Demo Interface
A single-page HTML demo is available at:
```
http://localhost:8000/demo.html
```

### Features
- ✅ Task listing with filters
- ✅ Create/Update/Delete tasks
- ✅ Toggle task status
- ✅ Tag management
- ✅ User authentication
- ✅ Responsive design

### Postman Collection

RTI_Solutions.postman_collection.json