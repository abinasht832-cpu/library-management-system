<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('student');
$page_title = 'Browse Books';

$search   = sanitize($conn, $_GET['search'] ?? '');
$category = sanitize($conn, $_GET['category'] ?? '');
$avail    = sanitize($conn, $_GET['available'] ?? '');

$where = "WHERE 1=1";
if ($search)   $where .= " AND (title LIKE '%$search%' OR author LIKE '%$search%' OR isbn LIKE '%$search%')";
if ($category) $where .= " AND category='$category'";
if ($avail)    $where .= " AND available_copies>0";

$books      = $conn->query("SELECT * FROM books $where ORDER BY title");
$categories = $conn->query("SELECT DISTINCT category FROM books ORDER BY category");

include '../includes/header.php';
?>
<div class="page-header">
    <div><h1>Browse Books</h1><p>Explore the full library catalog</p></div>
</div>

<div class="card" style="margin-bottom:20px">
    <div class="card-body" style="padding:14px 20px">
        <form method="GET" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search title, author, ISBN..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <select name="category" style="width:auto">
                <option value="">All Categories</option>
                <?php while($c = $categories->fetch_assoc()): ?>
                <option value="<?= $c['category'] ?>" <?= $category===$c['category']?'selected':'' ?>><?= $c['category'] ?></option>
                <?php endwhile; ?>
            </select>
            <label style="display:flex;align-items:center;gap:6px;font-size:13px;cursor:pointer">
                <input type="checkbox" name="available" value="1" <?= $avail?'checked':'' ?>> Available only
            </label>
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="books.php" class="btn btn-outline">Reset</a>
        </form>
    </div>
</div>

<p style="color:var(--text-muted);font-size:13px;margin-bottom:16px"><?= $books->num_rows ?> book(s) found</p>

<div class="books-grid">
<?php if ($books->num_rows === 0): ?>
<div class="empty-state" style="grid-column:1/-1">
    <i class="fas fa-search"></i>
    <h3>No books found</h3>
    <p>Try adjusting your search</p>
</div>
<?php else: ?>
<?php while($b = $books->fetch_assoc()): ?>
<div class="book-card">
    <div class="book-cover">
        <i class="fas fa-book"></i>
    </div>
    <div class="book-info">
        <div class="book-title"><?= htmlspecialchars($b['title']) ?></div>
        <div class="book-author"><i class="fas fa-user-edit" style="font-size:10px"></i> <?= htmlspecialchars($b['author']) ?></div>
        <div style="font-size:11px;color:var(--text-muted);margin-bottom:8px">
            <span class="badge badge-info" style="font-size:10px"><?= $b['category'] ?></span>
            <?php if ($b['year']): ?> · <?= $b['year'] ?><?php endif; ?>
        </div>
        <div class="book-meta">
            <span class="badge badge-<?= $b['available_copies']>0?'success':'error' ?>" style="font-size:11px">
                <?= $b['available_copies']>0 ? $b['available_copies'].' Available' : 'Not Available' ?>
            </span>
        </div>
        <?php if ($b['description']): ?>
        <p style="font-size:11.5px;color:var(--text-muted);margin-top:8px;line-height:1.5"><?= htmlspecialchars(substr($b['description'],0,80)) ?>...</p>
        <?php endif; ?>
        <div style="margin-top:10px;font-size:11px;color:var(--text-muted)">
            <i class="fas fa-barcode"></i> <?= $b['isbn'] ?>
        </div>
    </div>
</div>
<?php endwhile; endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
