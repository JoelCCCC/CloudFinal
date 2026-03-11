# API Documentation

This API provides endpoints for both frontend user operations and backend admin operations.

## Authentication

All API endpoints require authentication using Laravel Sanctum. Include the Bearer token in the Authorization header:

```
Authorization: Bearer {your-token}
```

## Frontend API Endpoints (User Operations)

### Base URL: `/api/user`

#### User Profile
- `GET /api/user/profile` - Get current user profile information

#### Budgets
- `GET /api/user/budgets` - Get all budgets for the authenticated user
- `POST /api/user/add_budget` - Create a new budget
- `GET /api/user/budget/{id}` - Get budget details with transactions

#### Transactions
- `POST /api/user/add_transaction` - Create a new transaction (deposit/withdrawal)

### Request/Response Examples

#### Create Budget
```json
POST /api/user/add_budget
{
    "name": "Vacation Fund",
    "duration": "2025-12-31",
    "saving_goal": 5000.00,
    "monthly_deposit": 500.00,
    "is_shared": false
}
```

#### Create Transaction
```json
POST /api/user/add_transaction
{
    "budget_id": 1,
    "type": "deposit",
    "amount": 100.00,
    "description": "Monthly deposit",
    "transaction_date": "2025-07-10"
}
```

## Backend API Endpoints (Admin Operations)

### Base URL: `/api/admin`

#### Dashboard Statistics
- `GET /api/admin/dashboard` - Get admin dashboard statistics

#### User Management
- `GET /api/admin/users` - Get all users with pagination
- `GET /api/admin/user/{id}` - Get detailed user information

#### System Statistics
- `GET /api/admin/stats` - Get system-wide statistics

### Query Parameters

#### Users List
- `per_page` - Number of users per page (default: 15)

## Models

### User
- `id` - User ID
- `name` - User name
- `email` - User email
- `last_login_at` - Last login timestamp
- `created_at` - Account creation date

### Budget
- `id` - Budget ID
- `user_id` - Owner user ID
- `name` - Budget name
- `saving_goal` - Target amount (in cents)
- `monthly_deposit` - Monthly deposit amount (in cents)
- `duration` - End date
- `is_shared` - Whether budget is shared
- `created_at` - Creation date

### Transaction
- `id` - Transaction ID
- `user_id` - User ID
- `budget_id` - Budget ID
- `type` - 'deposit' or 'withdraw'
- `amount` - Transaction amount (in cents)
- `description` - Transaction description
- `transaction_date` - Transaction date
- `created_at` - Creation timestamp

### Admin
- `id` - Admin ID
- `name` - Admin name
- `email` - Admin email
- `password` - Hashed password
- `email_verified_at` - Email verification timestamp
- `created_at` - Account creation date

## Error Responses

All endpoints return appropriate HTTP status codes:

- `200` - Success
- `201` - Created
- `401` - Unauthorized
- `404` - Not Found
- `422` - Validation Error

Error response format:
```json
{
    "error": "Error message",
    "errors": {
        "field": ["Validation error message"]
    }
}
```

## Setup Instructions

1. Install dependencies: `composer install`
2. Copy `.env.example` to `.env` and configure database
3. Generate application key: `php artisan key:generate`
4. Run migrations: `php artisan migrate`
5. Create admin user (if needed)
6. Generate API tokens for testing

## Testing

You can test the API endpoints using tools like Postman, Insomnia, or curl.

Example curl command:
```bash
curl -X GET "http://localhost:8092/api/user/profile" \
  -H "Authorization: Bearer {your-token}" \
  -H "Accept: application/json"
```

## Server Information

- **API Server**: Running on port 8092
- **Base URL**: `http://localhost:8092`
- **API Endpoints**: `http://localhost:8092/api/user/...` and `http://localhost:8092/api/admin/...` 