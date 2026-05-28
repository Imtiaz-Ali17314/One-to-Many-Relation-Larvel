# Laravel One-to-Many Eloquent Relationship

A comprehensive and production-ready implementation of a classic **One-to-Many Eloquent Relationship** using **Laravel 12** and **PHP 8.2+**. This project illustrates how to establish, query, and inverse relationships between two separate database entities (Students and Books) using standard Eloquent mapping profiles — where a single student can own multiple book records.

---

## 🛠️ Technology Stack & Dependencies

![Laravel 12](https://img.shields.io/badge/Laravel_12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP 8.2+](https://img.shields.io/badge/PHP_8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![SQLite/MySQL](https://img.shields.io/badge/Database-SQLite%20%7C%20MySQL-blue?style=flat-square)
![Composer](https://img.shields.io/badge/Composer-Dependency_Manager-orange?style=flat-square&logo=composer&logoColor=white)

---

## 🚀 Key Features

*   **HasMany Relation Mapping**: Maps multiple book records directly to a single student entity using `hasMany(Book::class)` in the parent model.
*   **BelongsTo Inverse Mapping**: Implements the inverse relationship mapping using `belongsTo(Student::class)` in the child model, allowing each book to reference its owning student.
*   **Database Cascade-on-Delete Integrity**: Enforces strict database integrity using foreign key constraints with `onDelete('cascade')` — when a student is deleted, all associated books are automatically removed.
*   **Eager Loading Optimization**: Eliminates the N+1 query overhead by executing database queries with nested relationships (`Student::with('book')` and `Book::with('student')`).
*   **Bidirectional Querying**: Demonstrates both parent-to-children queries (list all students with their books) and child-to-parent queries (list all books with their owning student details).

---

## 📐 Relationship Architecture

This system configures a single-parent to multiple-children connection:

```mermaid
classDiagram
    class Student {
        +id
        +name
        +age
        +gender
        +book() hasMany
    }
    class Book {
        +id
        +book
        +date
        +student_id FK
        +student() belongsTo
    }
    Student "1" --> "*" Book : owns
```

---

## 📂 Repository File Directory

```
One-to-Many-Relation-Larvel/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php        # Base controller
│   │       ├── BookController.php    # Queries Books with inverse Student details
│   │       └── StudentController.php # Queries Students with nested Book collections
│   └── Models/
│       ├── Student.php               # Parent model establishing hasMany(Book)
│       └── Book.php                  # Child model establishing belongsTo(Student)
├── database/
│   └── migrations/
│       ├── create_students_table.php # Students schema (id, name, age, gender)
│       └── create_books_table.php    # Books schema with FK referencing students
├── routes/
│   ├── web.php                       # Resource routes for student and book controllers
│   └── console.php                   # Command-line configuration settings
└── composer.json                     # Composer PHP dependency package list
```

---

## 📝 Key Source Code Showcases

### 1. Model Definitions Establishing the Relationship
```php
// app/Models/Student.php (Parent — owns many books)
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $guarded = [];

    public function book()
    {
        return $this->hasMany(Book::class);
    }
}

// app/Models/Book.php (Child — belongs to one student)
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $guarded = [];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
```

### 2. Parent-to-Children Query ([StudentController.php](file:///d:/for%20CV/My%20learnings/One-to-Many-Relation-Larvel/app/Http/Controllers/StudentController.php))
Lists all students and iterates through each student's book collection:
```php
public function index()
{
    $students = Student::with('book')->get();

    foreach ($students as $stu) {
        echo "<h2>Name : $stu->name</h2>";
        echo "<h4>Age : $stu->age</h4>";
        echo "<h4>Gender : $stu->gender</h4>";

        foreach ($stu->book as $book) {
            echo $book->book . " | ";
            echo $book->date . "<br>";
        }
        echo "<hr>";
    }
}
```

### 3. Child-to-Parent Inverse Query ([BookController.php](file:///d:/for%20CV/My%20learnings/One-to-Many-Relation-Larvel/app/Http/Controllers/BookController.php))
Lists all books and accesses the owning student through the inverse relation:
```php
public function index()
{
    $books = Book::with('student')->get();

    foreach ($books as $book) {
        echo "
            <div style='border:1px solid red; margin:1rem; padding:0 0 1rem 1rem;'>
                <h3>{$book->student->name}</h3>
                <span>$book->book</span>
            </div>
        ";
    }
}
```

---

## 💾 Relational Schema Definition

### 1. `students` Table
*   `id` (Big Integer, Primary Key)
*   `name` (String)
*   `age` (Integer)
*   `gender` (String)

### 2. `books` Table
*   `id` (Big Integer, Primary Key)
*   `book` (String — book title)
*   `date` (Date — issue or record date)
*   `student_id` (Foreign Key referencing `students.id` with cascade deletion)

---

## 🚀 Setup & Execution Guide

### Prerequisites
Make sure the following are installed:
*   **PHP** version 8.2 or higher
*   **Composer** (PHP dependency manager)
*   An active database server (**MySQL / MariaDB**) or **SQLite**.

### Installation & Run Steps
1.  **Clone the Repository**:
    ```bash
    git clone https://github.com/Imtiaz-Ali17314/One-to-Many-Relation-Larvel.git
    cd One-to-Many-Relation-Larvel
    ```
2.  **Install Composer Dependencies**:
    ```bash
    composer install
    ```
3.  **Create Environment Configuration**:
    ```bash
    cp .env.example .env
    ```
4.  **Generate Secure Application Key**:
    ```bash
    php artisan key:generate
    ```
5.  **Configure Database**:
    Open the `.env` file and set up your preferred database. For SQLite:
    ```env
    DB_CONNECTION=sqlite
    ```
6.  **Run Database Migrations**:
    ```bash
    php artisan migrate
    ```
7.  **Start Local Development Server**:
    ```bash
    php artisan serve
    ```
    Access demonstrations in your browser:
    *   **Students with Books (HasMany)**: `http://127.0.0.1:8000/student`
    *   **Books with Students (BelongsTo)**: `http://127.0.0.1:8000/book`
