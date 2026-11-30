# Product CRUD

A Laravel product catalog with an admin dashboard, authenticated versioned JSON API, soft deletion, filtering, pagination, and Excel export.

## Requirements

- PHP 8.5.12 and Composer
- Node.js 22.15.0 and npm
- MySQL

## Setup

```sh
composer install
cp .env.example .env
php artisan key:generate
```

Set the MySQL connection values in `.env` (`DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Set the admin account before seeding:

```dotenv
ADMIN_NAME="Product Admin"
ADMIN_EMAIL="admin@example.com"
ADMIN_PASSWORD="password"
```

Create the database, then run migrations and seed the administrator and starter categories:

```sh
php artisan migrate --seed
npm install
npm run build
```

You can start the local development server with `composer run dev` and sign in at `/login`. The seeder requires `ADMIN_PASSWORD`; choose a private password before seeding. The default email is `admin@example.com` and can be changed with `ADMIN_EMAIL`.

To run the automated feature tests:
Remember to edit env in phpunit.xml and ensure the database user has corresponding privileges.

```sh
php artisan test
```


## Admin dashboard

- `GET /login` and `POST /login`: administrator sign-in
- `POST /admin/logout`: sign out
- `GET /admin/products`: list products, with `status=enabled|disabled`, `category_id`, and pagination
- `GET /admin/products/{product}`: view product details
- `GET /admin/products/create`, `POST /admin/products`: create
- `GET /admin/products/{product}/edit`, `PUT /admin/products/{product}`: edit
- `DELETE /admin/products/{product}`: soft delete
- `POST /admin/products/bulk-delete` with `ids[]`: bulk soft delete
- `GET /admin/products/export`: Excel export; accepts the same `status` and `category_id` filters

The export route calls `Excel::download` in [`Admin\ProductController`](app/Http/Controllers/Admin/ProductController.php). [`ProductsExport`](app/Exports/ProductsExport.php) supplies the query, column headings, and row mapping through Laravel Excel's `FromQuery`, `WithHeadings`, and `WithMapping` concerns.

Dashboard routes require a signed-in administrator account and use Laravel's session and CSRF protections.

## API

API routes are versioned under `/api/v1`. Obtain a bearer token with the administrator credentials:

After starting the app, open Swagger UI at `http://127.0.0.1:8000/api/documentation`.

```http
POST /api/v1/auth/token
Content-Type: application/json

{"email":"admin@example.com","password":"your-password","device_name":"assessment-client"}
```

The response contains a `token` that expires after 30 days. Send it on protected requests as `Authorization: Bearer <token>`. `DELETE /api/v1/auth/token` revokes the current token.

| Method | Endpoint | Description |
| --- | --- | --- |
| POST | `/api/v1/auth/token` | Issue an admin API token |
| DELETE | `/api/v1/auth/token` | Revoke the current token |
| GET | `/api/v1/products` | Paginated product list; optional `category_id`, `status=enabled|disabled`, `per_page` (1–100) |
| POST | `/api/v1/products` | Create a product |
| GET | `/api/v1/products/{id}` | Product detail |
| PUT/PATCH | `/api/v1/products/{id}` | Update a product |
| DELETE | `/api/v1/products/{id}` | Soft delete a product |
| POST | `/api/v1/products/bulk-delete` | Soft delete products by IDs |

The OpenAPI attributes and bearer-token configuration are in [`ApiDocumentation`](app/Api/ApiDocumentation.php). The route definitions are in [`routes/api.php`](routes/api.php), controller behavior is in [`Api\V1\ProductController`](app/Http/Controllers/Api/V1/ProductController.php), and JSON shape is defined by the Laravel API Resource [`ProductResource`](app/Http/Resources/ProductResource.php). The Swagger UI supports bearer-token authorization for trying the protected endpoints.

Product create/update fields:

```json
{
  "name": "Desk Lamp",
  "category_id": 1,
  "description": "Warm dimmable light",
  "price": 39.9,
  "stock": 8,
  "enabled": true
}
```

The product resource includes the category ID and category name:

```json
{
  "data": {
    "id": 12,
    "name": "Desk Lamp",
    "category": {"id": 1, "name": "Home & Kitchen"},
    "price": "39.90",
    "stock": 8,
    "enabled": true
  }
}
```

Bulk delete payload: `{"ids":[12,13]}`. Validation failures return Laravel's standard JSON validation response (HTTP 422). Requests without a valid token return 401; authenticated non-admin accounts return 403. List responses use Laravel's resource pagination envelope.

## Design notes

- `Category` has many products; products require a valid category. Category deletion is restricted while products reference it.
- Products use soft deletes, so deleted rows are retained for recovery/auditing and excluded from normal lists and exports.
- All product writes pass through Form Requests. List endpoints eager-load categories and paginate results; API page size is capped at 100.
- `is_admin` is an explicit authorization flag. The seeder provisions one administrator; users created through other means are non-admin by default.

## Docker Setup

### 1. Build Docker Image

Navigate to the project root directory and build the Docker image:

```bash
docker build -t product_crud:latest . --no-cache
```

### 2. Run Docker Container

Create and start a container using the newly built image:

```bash
docker run --name product_crud \
    -p 8081:80 \
    --env-file .env \
    --add-host=host.docker.internal:host-gateway \
    -d \
    product_crud:latest
```

The application will be accessible at [http://localhost:8081](http://localhost:8081).

### 3. Access the Running Container

Execute an interactive shell inside the container:

```bash
docker exec -it product_crud /bin/sh
```

### 4. View Container Logs

Check application and startup logs for troubleshooting:

```bash
docker logs product_crud
```

### 5. Stop and Remove Container

Stop and remove the container when no longer needed:

```bash
docker stop product_crud
docker rm product_crud
```
