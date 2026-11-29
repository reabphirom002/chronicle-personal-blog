<?php
require_once 'includes/header.php';

// Handle comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    $post_id = $_POST['post_id'];
    $username = trim($_POST['username']);
    $comment_text = trim($_POST['comment_text']);

    if (!empty($username) && !empty($comment_text)) {
        try {
            $sql = "INSERT INTO comments (post_id, username, comment_text) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$post_id, $username, $comment_text]);
            // Redirect to the same page to show the new comment and prevent form resubmission
            header("Location: post.php?id=" . $post_id);
            exit();
        } catch (PDOException $e) {
            $comment_error = "Error submitting comment: " . $e->getMessage();
        }
    } else {
        $comment_error = "Name and comment fields are required.";
    }
}

// Get post ID from URL
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($post_id === 0) {
    // If no ID is provided, redirect to home page
    header("Location: index.php");
    exit();
}

try {
    // Fetch the single post based on the current language
    $sql_post = "SELECT
                    p.id,
                    p.title{$lang_suffix} AS title,
                    p.body{$lang_suffix} AS body,
                    p.image_url,
                    p.created_at,
                    c.name{$lang_suffix} AS category_name
                 FROM posts p
                 JOIN categories c ON p.category_id = c.id
                 WHERE p.id = ?";
    $stmt_post = $pdo->prepare($sql_post);
    $stmt_post->execute([$post_id]);
    $post = $stmt_post->fetch(PDO::FETCH_ASSOC);

    // If post with the given ID doesn't exist, redirect to home page
    if (!$post) {
        header("Location: index.php");
        exit();
    }

    // Fetch comments for the post
    $sql_comments = "SELECT username, comment_text, created_at FROM comments WHERE post_id = ? ORDER BY created_at DESC";
    $stmt_comments = $pdo->prepare($sql_comments);
    $stmt_comments->execute([$post_id]);
    $comments = $stmt_comments->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Post Content Card -->
        <div class="card border-0 shadow-sm mb-4">
            <img src="<?= htmlspecialchars($post['image_url'] ?: 'https://via.placeholder.com/1200x500.png?text=Blog+Post+Image') ?>" class="card-img-top" alt="<?= htmlspecialchars($post['title']) ?>">
            <div class="card-body p-4 p-md-5">
                <h1 class="card-title display-5 mb-3"><?= htmlspecialchars($post['title']) ?></h1>
                <div class="post-meta mb-4 text-muted">
                    <span><i class="bi bi-calendar3"></i> <?= date('F j, Y, g:i a', strtotime($post['created_at'])) ?></span> |
                    <span><i class="bi bi-tags-fill"></i> <?= htmlspecialchars($post['category_name']) ?></span>
                </div>
                <div class="post-content lh-lg fs-5">
                    <?= nl2br(htmlspecialchars($post['body'])) // nl2br converts newlines to <br> tags and htmlspecialchars for security 
                    ?>
                </div>
            </div>
        </div>

        <!-- Comments Section Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <h3 class="mb-4"><i class="bi bi-chat-dots-fill"></i> <?= $lang['comments'] ?> (<?= count($comments) ?>)</h3>

                <!-- Comment Submission Form -->
                <div class="mb-5 p-4 bg-light rounded-3">
                    <h5><?= $lang['leave_a_comment'] ?></h5>
                    <?php if (isset($comment_error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($comment_error) ?></div>
                    <?php endif; ?>
                    <form action="post.php?id=<?= $post_id ?>" method="POST">
                        <input type="hidden" name="post_id" value="<?= $post_id ?>">
                        <div class="mb-3">
                            <label for="username" class="form-label"><?= $lang['your_name'] ?></label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="comment_text" class="form-label"><?= $lang['your_comment'] ?></label>
                            <textarea class="form-control" id="comment_text" name="comment_text" rows="4" required></textarea>
                        </div>
                        <button type="submit" name="submit_comment" class="btn btn-primary"><i class="bi bi-send"></i> <?= $lang['submit_comment'] ?></button>
                    </form>
                </div>

                <!-- Display Existing Comments -->
                <?php if (count($comments) > 0): ?>
                    <?php foreach ($comments as $comment): ?>
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0"><i class="bi bi-person-circle fs-2 text-secondary"></i></div>
                            <div class="ms-3 w-100">
                                <div class="fw-bold"><?= htmlspecialchars($comment['username']) ?></div>
                                <div class="text-muted small mb-1"><?= date('F j, Y, g:i a', strtotime($comment['created_at'])) ?></div>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($comment['comment_text'])) ?></p>
                            </div>
                        </div>
                        <hr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-muted"><?= $lang['no_comments_yet'] ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="mt-4">
            <a href="index.php" class="text-decoration-none"><i class="bi bi-arrow-left-circle"></i> <?= $lang['back_to_home'] ?></a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>