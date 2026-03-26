<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('admin');
$page_title = 'Manage Books';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title = sanitize($conn, $_POST['title']);
        $author = sanitize($conn, $_POST['author']);
        $isbn = sanitize($conn, $_POST['isbn']);
        $category = sanitize($conn, $_POST['category']);
        $publisher = sanitize($conn, $_POST['publisher']);
        $year = intval($_POST['year']);
        $copies = intval($_POST['copies']);
        $desc = sanitize($conn, $_POST['description']);
        $added_by = $_SESSION['user_id'];

        $check = $conn->query("SELECT id FROM books WHERE isbn='$isbn'");
        if ($check->num_rows > 0) {
            setFlash('error', 'ISBN already exists.');
        } else {
            $conn->query("INSERT INTO books (title,author,isbn,category,publisher,year,total_copies,available_copies,description,added_by) VALUES ('$title','$author','$isbn','$category','$publisher',$year,$copies,$copies,'$desc',$added_by)");
            setFlash('success', 'Book added successfully.');
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        $conn->query("DELETE FROM books WHERE id=$id");
        setFlash('success', 'Book deleted.');
    }
    header("Location: books.php"); exit();
}

$search = sanitize($conn, $_GET['search'] ?? '');
$category = sanitize($conn, $_GET['category'] ?? '');
$where = "WHERE 1=1";
if ($search) $where .= " AND (title LIKE '%$search%' OR author LIKE '%$search%' OR isbn LIKE '%$search%')";
if ($category) $where .= " AND category='$category'";

$books = $conn->query("SELECT * FROM books $where ORDER BY created_at DESC");
$categories = $conn->query("SELECT DISTINCT category FROM books ORDER BY category");

include '../includes/header.php';
?>

<?php showFlash(); ?>

<div class="page-header">
    <div><h1>Manage Books</h1><p>Add, view, and manage the library catalog</p></div>
    <button class="btn btn-primary" onclick="openModal('addBookModal')">
        <i class="fas fa-plus"></i> Add Book
    </button>
</div>

<div class="card" style="margin-bottom:20px">
    <div class="card-body" style="padding:16px 20px">
        <form method="GET" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search title, author, ISBN..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <select name="category" style="width:auto">
                <option value="">All Categories</option>
                <?php $categories->data_seek(0); while($c = $categories->fetch_assoc()): ?>
                <option value="<?= $c['category'] ?>" <?= $category===$c['category']?'selected':'' ?>><?= $c['category'] ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="books.php" class="btn btn-outline">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Book Catalog (<?= $books->num_rows ?> books)</h2>
    </div>
    <div class="table-wrapper">
        <table>
            <thead><tr>
                <th>#</th><th>Title</th><th>Author</th><th>ISBN</th><th>Category</th>
                <th>Total</th><th>Available</th><th>Actions</th>
            </tr></thead>
            <tbody>
            <?php if ($books->num_rows === 0): ?>
            <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">No books found.</td></tr>
            <?php else: ?>
            <?php while($b = $books->fetch_assoc()): ?>
            <tr>
                <td><?= $b['id'] ?></td>
                <td><strong><?= htmlspecialchars($b['title']) ?></strong></td>
                <td><?= htmlspecialchars($b['author']) ?></td>
                <td><code style="font-size:11px"><?= $b['isbn'] ?></code></td>
                <td><span class="badge badge-info"><?= $b['category'] ?></span></td>
                <td><?= $b['total_copies'] ?></td>
                <td>
                    <span class="badge badge-<?= $b['available_copies']>0?'success':'error' ?>">
                        <?= $b['available_copies'] ?>
                    </span>
                </td>
                <td>
                    <form method="POST" style="display:inline" onsubmit="return confirmDelete(this)">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm btn-icon"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Book Modal -->
<div class="modal-backdrop" id="addBookModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Add New Book</h3>
            <button class="modal-close" onclick="closeModal('addBookModal')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group full"><label>Book Title *</label><input type="text" name="title" required></div>
                    <div class="form-group"><label>Author *</label><input type="text" name="author" required></div>
                    <div class="form-group"><label>ISBN *</label><input type="text" name="isbn" required placeholder="978-..."></div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required>
                            <option value="">Select Category</option>
                            <option>Fiction</option><option>Non-Fiction</option><option>Science</option>
                            <option>Mathematics</option><option>History</option><option>Technology</option>
                            <option>Literature</option><option>Biography</option><option>Reference</option><option>Children</option>
                        </select>
                    </div>
                    <div class="form-group"><label>Publisher</label><input type="text" name="publisher"></div>
                    <div class="form-group"><label>Year</label><input type="number" name="year" min="1800" max="2030" placeholder="e.g. 2023"></div>
                    <div class="form-group"><label>Number of Copies *</label><input type="number" name="copies" value="1" min="1" required></div>
                    <div class="form-group full"><label>Description</label><textarea name="description" rows="3"></textarea></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addBookModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Book</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
