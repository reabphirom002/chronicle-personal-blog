<?php

require_once __DIR__ . '/../includes/header.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_category'])) {
    $name_en = trim($_POST['name_en']);
    $name_kh = trim($_POST['name_kh']);
    if (!empty($name_en) && !empty($name_kh)) {
        $sql = "INSERT INTO categories (name_en, name_kh) VALUES (?, ?)";
        $pdo->prepare($sql)->execute([$name_en, $name_kh]);
    }
    header("Location: index.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_post'])) {
    $title_en = trim($_POST['title_en']);
    $title_kh = trim($_POST['title_kh']);
    $body_en = trim($_POST['body_en']);
    $body_kh = trim($_POST['body_kh']);
    $category_id = $_POST['category_id'];
    $image_url = trim($_POST['image_url']);
    if (!empty($title_en) && !empty($body_en) && !empty($category_id)) {
        $sql = "INSERT INTO posts (category_id, title_en, title_kh, body_en, body_kh, image_url) VALUES (?, ?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([$category_id, $title_en, $title_kh, $body_en, $body_kh, $image_url]);
    }
    header("Location: index.php");
    exit();
}


if (isset($_GET['delete_post'])) {
    $id = $_GET['delete_post'];
    $pdo->prepare("DELETE FROM posts WHERE id = ?")->execute([$id]);
    header("Location: index.php");
    exit();
}
if (isset($_GET['delete_category'])) {
    $id = $_GET['delete_category'];
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    header("Location: index.php");
    exit();
}

// Logic ស្វែងរក
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$categories = $pdo->query("SELECT * FROM categories ORDER BY name_en")->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT p.id, p.title_en, p.title_kh, c.name_en as category_name_en, c.name_kh as category_name_kh 
        FROM posts p 
        JOIN categories c ON p.category_id = c.id";
$params = [];

if (!empty($search_term)) {
    $sql .= " WHERE p.title_en LIKE ? OR p.title_kh LIKE ?";
    $params[] = "%" . $search_term . "%";
    $params[] = "%" . $search_term . "%";
}

$sql .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<h1 class="mb-4 tech-font-header"><i class="bi bi-sliders"></i> <?= $lang['admin_panel'] ?></h1>

<div class="row">

    <div class="col-lg-8">
   
        <section class="admin-section">
            <h3 class="tech-font-header"><i class="bi bi-file-earmark-plus-fill"></i> <?= $lang['add_new_post'] ?></h3>
            <hr class="tech-hr">
            <form action="index.php" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title_en" class="form-label"><?= $lang['title_en'] ?></label>
                        <input type="text" class="form-control" id="title_en" name="title_en" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="title_kh" class="form-label"><?= $lang['title_kh'] ?></label>
                        <input type="text" class="form-control" id="title_kh" name="title_kh" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="category_id" class="form-label"><?= $lang['category'] ?></label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <option value=""><?= $lang['select_category'] ?></option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name_en']) ?> / <?= htmlspecialchars($cat['name_kh']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="body_en" class="form-label"><?= $lang['content_en'] ?></label>
                        <textarea class="form-control" id="body_en" name="body_en" rows="6" required></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="body_kh" class="form-label"><?= $lang['content_kh'] ?></label>
                        <textarea class="form-control" id="body_kh" name="body_kh" rows="6" required></textarea>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="image_url" class="form-label"><?= $lang['image_url'] ?></label>
                    <input type="text" class="form-control" id="image_url" name="image_url" placeholder="https://example.com/image.jpg">
                </div>
                <button type="submit" name="create_post" class="btn btn-tech-primary"><i class="bi bi-plus-circle"></i> <?= $lang['create_post'] ?></button>
            </form>
        </section>

    
        <section class="admin-section">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="tech-font-header"><i class="bi bi-file-earmark-text-fill"></i> <?= $lang['existing_posts'] ?> (<?= count($posts) ?>)</h3>
            </div>

            <form action="index.php" method="GET" class="my-3">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="<?= $lang['admin_search_placeholder'] ?>" value="<?= htmlspecialchars($search_term) ?>">
                    <button class="btn btn-tech-primary" type="submit"><i class="bi bi-search"></i> <?= $lang['search_button'] ?></button>
                    <?php if (!empty($search_term)): ?>
                        <a href="index.php" class="btn btn-secondary"><i class="bi bi-x-lg"></i> <?= $lang['clear_search'] ?></a>
                    <?php endif; ?>
                </div>
            </form>

            <hr class="tech-hr">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width: 45%;"><?= $lang['title_en'] ?> / <?= $lang['title_kh'] ?></th>
                            <th style="width: 25%;"><?= $lang['category'] ?></th>
                            <th style="width: 30%;" class="text-end"><?= $lang['actions'] ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($posts) > 0): ?>
                            <?php foreach ($posts as $post): ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars($post['title_en']) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($post['title_kh']) ?></small>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($post['category_name_en']) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($post['category_name_kh']) ?></small>
                                    </td>
                                    <td class="text-end">
                                
                                        <a href="../post.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-info" target="_blank" title="<?= $lang['tooltip_view'] ?>"><i class="bi bi-eye"></i></a>
                                        <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-warning" title="<?= $lang['tooltip_edit'] ?>"><i class="bi bi-pencil-square"></i></a>
                                        <a href="index.php?delete_post=<?= $post['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('តើអ្នកពិតជាចង់លុបអត្ថបទនេះមែនទេ?')" title="<?= $lang['tooltip_delete'] ?>"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">រកមិនឃើញអត្ថបទដែលត្រូវគ្នានឹងការស្វែងរករបស់អ្នកទេ។</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- ផ្នែកខាងស្តាំ៖ គ្រប់គ្រងប្រភេទអត្ថបទ -->
    <div class="col-lg-4">
        <section class="admin-section">
            <h3 class="tech-font-header"><i class="bi bi-tags-fill"></i> <?= $lang['manage_categories'] ?></h3>
            <hr class="tech-hr">
            <form action="index.php" method="POST" class="mb-4">
                <div class="mb-3">
                    <label for="name_en" class="form-label"><?= $lang['category_name_en'] ?></label>
                    <input type="text" class="form-control" id="name_en" name="name_en" required>
                </div>
                <div class="mb-3">
                    <label for="name_kh" class="form-label"><?= $lang['category_name_kh'] ?></label>
                    <input type="text" class="form-control" id="name_kh" name="name_kh" required>
                </div>
                <button type="submit" name="create_category" class="btn btn-secondary w-100"><i class="bi bi-plus-circle"></i> <?= $lang['create_category'] ?></button>
            </form>

            <h5 class="mt-4"><?= $lang['existing_categories'] ?></h5>
            <ul class="list-group">
                <?php foreach ($categories as $cat): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= htmlspecialchars($cat['name_en']) ?> / <?= htmlspecialchars($cat['name_kh']) ?></span>
                        <a href="index.php?delete_category=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('ការព្រមាន៖ ការលុបប្រភេទនេះនឹងលុបអត្ថបទទាំងអស់ដែលនៅក្នុងនោះដែរ។ តើអ្នកពិតជាចង់លុបមែនទេ?')" title="<?= $lang['tooltip_delete'] ?>"><i class="bi bi-trash"></i></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>