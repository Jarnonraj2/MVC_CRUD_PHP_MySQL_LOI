# MVC CRUD Application - Setup Instructions

## Database Setup

1. Open phpMyAdmin or MySQL command line
2. Import the SQL file: `sql/data.sql`
   - This will create the database `mvc_crud_db`
   - Create the `articles` table
   - Insert 5 demo articles

## Configuration

Edit `config/Database.php` if your MySQL credentials are different:
```php
private $host = "localhost";
private $db_name = "mvc_crud_db";
private $username = "root";
private $password = "";
```

## Running the Application

1. Place the MVC-CRUD folder in your web server directory:
   - XAMPP: `C:\xampp\htdocs\MVC-CRUD`
   - WAMP: `C:\wamp64\www\MVC-CRUD`
   - AMPPS: `C:\Program Files\Ampps\www\MVC-CRUD`

2. Start your web server (Apache and MySQL)

3. Open browser and navigate to:
   `http://localhost/MVC-CRUD/`

## Features

- **Create**: Add new articles with title, content, and author
- **Read**: View all articles in a table
- **Update**: Edit existing articles
- **Delete**: Remove articles with confirmation

## File Structure

```
MVC-CRUD/
├── index.php                    # Entry point with routing
├── config/
│   └── Database.php            # Database connection
├── controllers/
│   └── ArticleController.php   # Article CRUD operations
├── models/
│   └── Article.php             # Article model with database queries
├── views/
│   └── article/
│       ├── index.php           # List all articles
│       ├── create.php          # Create form
│       └── edit.php            # Edit form
└── sql/
    └── data.sql                # Database structure and demo data
```
