# Pipeline of YARA — Sales Pipeline & Quotation System

A Laravel web application that tracks a customer's journey from the first showroom visit to the final payment. Sales staff register visitors, record product demos, build quotations with dynamic pricing, and generate printable invoices and payment receipts.

![Laravel](https://img.shields.io/badge/Laravel-8-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.3%2B%20%7C%208-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?logo=bootstrap&logoColor=white)

## Workflow

```
Visitor  →  Product demo  →  Quotation  →  Approval  →  Invoice  →  Payment
```

Each quotation moves through the statuses **Pending → Approved → Completed** (or **Cancelled**).

## Features

- **Visitor onboarding** — register new visitors and look up existing ones
- **Product demos** — record which products were demonstrated and view demo details
- **Quotations** — add multiple products per quotation with dynamic pricing, then edit or view them
- **Role-based approval** — area sales manager (ASM) fields on quotations for the approval flow
- **Invoices & receipts** — print-ready quotation and payment receipt pages, with PDF export via DomPDF
- **Payment tracking** — record payment details against each quotation
- **Status management** — pending, approved, completed and cancelled

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP, Laravel 8, Eloquent ORM |
| Frontend | Blade templates, Bootstrap, JavaScript |
| Database | MySQL |
| PDF | barryvdh/laravel-dompdf |

## Project structure

```
app/Http/Controllers/   VisitorController, DemoController
app/Models/             Visitor, ExistingVisitor, DemoDetail, Quotation,
                        QuotationProduct, Product, ProductModel, Payment, AsmDetail
resources/views/visitor/ create, list, demo, quotation, editQuotation,
                        showQuotation, payment_details, payment_receipt, print
database/seeders/       DatabaseSeeder, ExistingVisitorsSeeder
```

## Getting started

```bash
git clone https://github.com/Dev-Santhosh-steven/pipeline-of-yara.git
cd pipeline-of-yara
composer install
cp .env.example .env
php artisan key:generate
# set DB_DATABASE, DB_USERNAME and DB_PASSWORD in .env
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000

## Author

**Santhosh** — [GitHub](https://github.com/Dev-Santhosh-steven)
