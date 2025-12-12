<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Article.php';

class ArticleController {
    private $db;
    private $article;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->article = new Article($this->db);
    }

    // Display all articles
    public function index() {
        $stmt = $this->article->readAll();
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once __DIR__ . '/../views/article/index.php';
    }

    // Show create form
    public function create() {
        require_once __DIR__ . '/../views/article/create.php';
    }

    // Store new article
    public function store() {
        if ($_POST) {
            $this->article->title = $_POST['title'];
            $this->article->content = $_POST['content'];
            $this->article->author = $_POST['author'];

            if ($this->article->create()) {
                header("Location: index.php?message=created");
                exit();
            } else {
                header("Location: index.php?action=create&error=failed");
                exit();
            }
        }
    }

    // Show edit form
    public function edit() {
        if (isset($_GET['id'])) {
            $this->article->id = $_GET['id'];
            
            if ($this->article->readOne()) {
                require_once __DIR__ . '/../views/article/edit.php';
            } else {
                header("Location: index.php?error=notfound");
                exit();
            }
        }
    }

    // Update article
    public function update() {
        if ($_POST) {
            $this->article->id = $_POST['id'];
            $this->article->title = $_POST['title'];
            $this->article->content = $_POST['content'];
            $this->article->author = $_POST['author'];

            if ($this->article->update()) {
                header("Location: index.php?message=updated");
                exit();
            } else {
                header("Location: index.php?action=edit&id=" . $this->article->id . "&error=failed");
                exit();
            }
        }
    }

    // Delete article
    public function delete() {
        if (isset($_GET['id'])) {
            $this->article->id = $_GET['id'];

            if ($this->article->delete()) {
                header("Location: index.php?message=deleted");
                exit();
            } else {
                header("Location: index.php?error=deletefailed");
                exit();
            }
        }
    }
}
?>
