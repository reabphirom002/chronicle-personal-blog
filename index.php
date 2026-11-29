<?php
require_once 'includes/header.php';

try {
    // Fetch all posts with their categories
    $sql = "SELECT 
                p.id, 
                p.title{$lang_suffix} AS title, 
                p.body{$lang_suffix} AS body, 
                p.image_url, 
                p.created_at,
                c.name{$lang_suffix} AS category_name
            FROM posts p
            JOIN categories c ON p.category_id = c.id
            ORDER BY p.created_at DESC";
    $stmt = $pdo->query($sql);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $posts = [];
}

?>

<div class="row">
    <div class="col-12 text-center mb-4">
        <h1 class="display-4"><?= $lang['blog_title'] ?></h1>
        <p class="lead">Welcome to our collection of stories and articles.</p>
    </div>
</div>

<div class="row">
    <?php if (count($posts) > 0): ?>
        <?php foreach ($posts as $post): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-3 post-card">
                    <a href="post.php?id=<?= $post['id'] ?>">
                        <img src="<?= htmlspecialchars($post['image_url'] ?: 'https://via.placeholder.com/400x250.png?text=Blog+Post') ?>" class="card-img-top post-card-img" alt="<?= htmlspecialchars($post['title']) ?>">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><a href="post.php?id=<?= $post['id'] ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($post['title']) ?></a></h5>
                        <div class="post-meta mb-2">
                            <span><i class="bi bi-calendar3"></i> <?= date('F j, Y', strtotime($post['created_at'])) ?></span> |
                            <span><i class="bi bi-tags-fill"></i> <?= htmlspecialchars($post['category_name']) ?></span>
                        </div>
                        <p class="card-text text-muted"><?= htmlspecialchars(mb_substr(strip_tags($post['body']), 0, 100)) ?>...</p>
                        <div class="mt-auto">
                            <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-primary"><?= $lang['read_more'] ?> <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info text-center" role="alert">
                <?= $lang['no_posts_found'] ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>