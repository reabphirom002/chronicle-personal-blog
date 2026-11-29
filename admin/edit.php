<?php
require_once __DIR__ . '/../includes/header.php';

// កំណត់អថេរទុកជាមុន
$post = null;
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $title_en = trim($_POST['title_en']);
    $title_kh = trim($_POST['title_kh']);
    $body_en = trim($_POST['body_en']);
    $body_kh = trim($_POST['body_kh']);
    $category_id = $_POST['category_id'];
    $image_url = trim($_POST['image_url']);

    // រៀបចំ និងដំណើរការកូដ UPDATE SQL
    try {
        $sql = "UPDATE posts SET 
                    title_en = ?, 
                    title_kh = ?, 
                    body_en = ?, 
                    body_kh = ?, 
                    category_id = ?, 
                    image_url = ? 
                WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title_en, $title_kh, $body_en, $body_kh, $category_id, $image_url, $id]);

        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
       
        die("Error updating post: " . $e->getMessage());
    }
}

if ($post_id > 0) {
    try {
  
        $stmt_post = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt_post->execute([$post_id]);
        $post = $stmt_post->fetch(PDO::FETCH_ASSOC);


        if (!$post) {
            header("Location: index.php");
            exit();
        }

      
        $categories = $pdo->query("SELECT * FROM categories ORDER BY name_en")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Error fetching post data: " . $e->getMessage());
    }
} else {
    
    header("Location: index.php");
    exit();
}
?>

<h1 class="mb-4"><i class="bi bi-pencil-square"></i> កែសម្រួលអត្ថបទ</h1>

<!-- ហ្វอร์មសម្រាប់កែសម្រួលអត្ថបទ -->
<section class="admin-section">
    <form action="edit.php?id=<?= $post_id ?>" method="POST">
        <!-- Input លាក់ទុកសម្រាប់បញ្ជូន ID របស់អត្ថបទ -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($post['id']) ?>">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="title_en" class="form-label"><?= $lang['title_en'] ?></label>
                <input type="text" class="form-control" id="title_en" name="title_en" value="<?= htmlspecialchars($post['title_en']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="title_kh" class="form-label"><?= $lang['title_kh'] ?></label>
                <input type="text" class="form-control" id="title_kh" name="title_kh" value="<?= htmlspecialchars($post['title_kh']) ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label"><?= $lang['category'] ?></label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value=""><?= $lang['select_category'] ?></option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>" <?= ($category['id'] == $post['category_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['name_en']) ?> / <?= htmlspecialchars($category['name_kh']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="body_en" class="form-label"><?= $lang['content_en'] ?></label>
                <textarea class="form-control" id="body_en" name="body_en" rows="10" required><?= htmlspecialchars($post['body_en']) ?></textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label for="body_kh" class="form-label"><?= $lang['content_kh'] ?></label>
                <textarea class="form-control" id="body_kh" name="body_kh" rows="10" required><?= htmlspecialchars($post['body_kh']) ?></textarea>
            </div>
        </div>

        <div class="mb-3">
            <label for="image_url" class="form-label"><?= $lang['image_url'] ?></label>
            <input type="text" class="form-control" id="image_url" name="image_url" value="<?= htmlspecialchars($post['image_url']) ?>" placeholder="https://example.com/image.jpg">
        </div>

        <button type="submit" class="btn btn-success"><i class="bi bi-check-circle-fill"></i> រក្សាទុកការផ្លាស់ប្តូរ</button>
        <a href="index.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> បោះបង់</a>
    </form>
</section>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>