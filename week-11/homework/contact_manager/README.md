# Contact Manager (OOP & MVC Edition)

## Overview
Refactored version of Week 10's Contact Manager built with PHP 8 OOP, namespaces (`App\Core`, `App\Models`, `App\Controllers`), a `Database` Singleton, an abstract base `Model`, `spl_autoload_register()`, and a `Router` front controller.

## Architecture
```text
contact_manager/
├── public/
│   ├── index.php          # Front controller, autoloader, route registration
│   └── css/style.css      # Responsive stylesheet
├── app/
│   ├── core/
│   │   ├── Database.php   # PDO Singleton (getInstance / getConnection)
│   │   └── Router.php     # URL/route dispatcher (?route= & /contacts/* aliases)
│   ├── controllers/
│   │   └── ContactController.php
│   ├── models/
│   │   ├── Model.php      # Abstract base model
│   │   └── ContactModel.php
│   └── views/
│       ├── layout.php
│       └── contacts/{index,create,edit,delete}.php
├── config/database.php    # Connection settings
└── setup.sql              # Database schema & sample seed data
```

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Import `setup.sql` in phpMyAdmin (if `contact_manager` is not already populated).
3. Open `http://localhost/INS3064-24070407/week-11/homework/contact_manager/public/index.php`
