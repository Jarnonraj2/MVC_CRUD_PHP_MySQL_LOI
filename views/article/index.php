<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles - MVC CRUD</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; }
        h1 { color: #333; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
        .btn:hover { background: #0056b3; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #218838; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .btn-small { padding: 5px 10px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #007bff; color: white; }
        tr:hover { background: #f5f5f5; }
        .actions { display: flex; gap: 10px; }
        .message { padding: 10px; margin-bottom: 20px; border-radius: 5px; }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Articles Management</h1>
        
        <?php if (isset($_GET['message'])): ?>
            <div class="message success">
                <?php
                    if ($_GET['message'] == 'created') echo 'Article created successfully!';
                    if ($_GET['message'] == 'updated') echo 'Article updated successfully!';
                    if ($_GET['message'] == 'deleted') echo 'Article deleted successfully!';
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="message error">
                <?php
                    if ($_GET['error'] == 'failed') echo 'Operation failed. Please try again.';
                    if ($_GET['error'] == 'notfound') echo 'Article not found.';
                    if ($_GET['error'] == 'deletefailed') echo 'Failed to delete article.';
                ?>
            </div>
        <?php endif; ?>

        <a href="index.php?action=create" class="btn btn-success">+ New Article</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($articles)): ?>
                    <?php foreach($articles as $article): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($article['id']); ?></td>
                            <td><?php echo htmlspecialchars($article['title']); ?></td>
                            <td><?php echo htmlspecialchars($article['author']); ?></td>
                            <td><?php echo date('d-m-Y H:i', strtotime($article['created_at'])); ?></td>
                            <td>
                                <div class="actions">
                                    <a href="index.php?action=edit&id=<?php echo $article['id']; ?>" class="btn btn-small">Edit</a>
                                    <a href="index.php?action=delete&id=<?php echo $article['id']; ?>" 
                                       class="btn btn-danger btn-small" 
                                       onclick="return confirm('Are you sure you want to delete this article?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No articles found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
