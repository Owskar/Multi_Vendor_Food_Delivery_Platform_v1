<?php
// ==========================
// manage_menu.php (Restaurant Owner CRUD with Image Preview & Update)
// ==========================

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers/Database.php';
require_once __DIR__ . '/../../helpers/Auth.php';

use App\Helpers\Database;
use App\Helpers\Auth;

$db   = new Database();
$conn = $db->connect();

$auth = new Auth($conn);
$auth->requireRole('restaurant_owner');
$user = $auth->user();

if (!isset($_SESSION['restaurant_id'])) die("Restaurant ID not found. Please log in again.");
$restaurant_id = $_SESSION['restaurant_id'];

$success = '';
$error = '';

// destination folder for images (filesystem path)
$imagesDir = __DIR__ . '/../../../public/assets/images/';
// url base for images (browser)
$imageUrlBase = '/Food_Delivery/public/assets/images/';

// make sure images dir exists
if (!is_dir($imagesDir)) {
    mkdir($imagesDir, 0755, true);
}

// ==========================
// ADD ITEM
// ==========================
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = (int)$_POST['category'];
    $rating = (float)$_POST['rating'];
    $is_veg = isset($_POST['is_veg']) ? 1 : 0;
    $image_url = '';

    // Image upload
    if (!empty($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['image_file']['tmp_name'];
        $fileName = $_FILES['image_file']['name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $allowed)) {
            $newFile = uniqid('menu_', true) . '.' . $ext;
            $dest = $imagesDir . $newFile;
            if (move_uploaded_file($fileTmp, $dest)) {
                $image_url = $newFile;
            } else {
                $error = "Failed to move uploaded image.";
            }
        } else {
            $error = "Invalid image type. Allowed: jpg,jpeg,png,gif.";
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("
            INSERT INTO menu_items (restaurant_id, name, description, price, image_url, category, rating, is_veg, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        // types: i (restaurant_id), s, s, d (price), s (image_url), i (category), d (rating), i (is_veg)
        $stmt->bind_param("isssdidi", $restaurant_id, $name, $description, $price, $image_url, $category, $rating, $is_veg);
        if ($stmt->execute()) {
            $success = "Item added successfully.";
        } else {
            $error = "Insert failed: " . $stmt->error;
            // If we created a new image but DB failed, try to delete the uploaded file
            if ($image_url && file_exists($imagesDir . $image_url)) unlink($imagesDir . $image_url);
        }
        $stmt->close();
    }
}

// ==========================
// UPDATE ITEM
// ==========================
if (isset($_POST['update'])) {
    $id = (int)($_POST['item_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $category = (int)($_POST['category'] ?? 0);
    $rating = (float)($_POST['rating'] ?? 0);
    $is_veg = isset($_POST['is_veg']) ? 1 : 0;

    // fetch existing image
    $stmt = $conn->prepare("SELECT image_url FROM menu_items WHERE item_id=? AND restaurant_id=?");
    $stmt->bind_param("ii", $id, $restaurant_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $current = $res->fetch_assoc();
    $stmt->close();

    $image_url = $current['image_url'] ?? '';

    // handle new image upload (if provided)
    if (!empty($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['image_file']['tmp_name'];
        $fileName = $_FILES['image_file']['name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if (in_array($ext, $allowed)) {
            $fileHash = md5_file($fileTmp);
            $existingFile = null;

            // scan folder for existing files with same hash
            foreach (glob($imagesDir . "*.$ext") as $f) {
                if (md5_file($f) === $fileHash) {
                    $existingFile = basename($f);
                    break;
                }
            }

            if ($existingFile) {
                // duplicate found, use existing file name
                $image_url = $existingFile;
            } else {
                // no duplicate, store new file
                $newFile = uniqid('menu_', true) . '.' . $ext;
                $dest = $imagesDir . $newFile;
                if (move_uploaded_file($fileTmp, $dest)) {
                    // delete old image only if it exists and is not same as new one
                    if ($image_url && file_exists($imagesDir . $image_url) && $image_url !== $newFile) {
                        @unlink($imagesDir . $image_url);
                    }
                    $image_url = $newFile;
                } else {
                    $error = "Failed to move uploaded image.";
                }
            }
        } else {
            $error = "Invalid image type. Allowed: jpg,jpeg,png,gif.";
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("
            UPDATE menu_items
            SET name=?, description=?, price=?, image_url=?, category=?, rating=?, is_veg=?
            WHERE item_id=? AND restaurant_id=?
        ");
        $stmt->bind_param("ssdsidiii", $name, $description, $price, $image_url, $category, $rating, $is_veg, $id, $restaurant_id);
        if ($stmt->execute()) {
            $success = "Item updated successfully.";
        } else {
            $error = "Update failed: " . $stmt->error;
        }
        $stmt->close();
    }
}


// ==========================
// DELETE ITEM
// ==========================
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("SELECT image_url FROM menu_items WHERE item_id=? AND restaurant_id=?");
    $stmt->bind_param("ii", $id, $restaurant_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $item = $res->fetch_assoc();
    $stmt->close();

    if ($item && $item['image_url'] && file_exists($imagesDir . $item['image_url'])) {
        @unlink($imagesDir . $item['image_url']);
    }

    $stmt = $conn->prepare("DELETE FROM menu_items WHERE item_id=? AND restaurant_id=?");
    $stmt->bind_param("ii", $id, $restaurant_id);
    if ($stmt->execute()) {
        $success = "Item deleted.";
    } else {
        $error = "Delete failed: " . $stmt->error;
    }
    $stmt->close();

    // redirect to avoid resubmission
    header("Location: manage_menu.php");
    exit;
}
// Fetch categories
$stmt = $conn->prepare("SELECT category_id, name FROM categories ORDER BY name ASC");
$stmt->execute();
$categories = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// ==========================
// FETCH ITEMS
// ==========================
$stmt = $conn->prepare("SELECT * FROM menu_items WHERE restaurant_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$menu_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Manage Menu</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
<style>
.img-uniform {width: 100px; height: 145px; object-fit: cover; border-radius: 5px; transition: transform 0.3s ease;}
.img-uniform:hover {transform: scale(1.05);}
.badge-veg {background-color:#198754;color:#fff;padding:3px 8px;border-radius:5px;font-weight:bold;}
.badge-nonveg {background-color:#dc3545;color:#fff;padding:3px 8px;border-radius:5px;font-weight:bold;}
.table-container {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

.table {
  min-width: 900px;
  background-color: #fff;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.table th {
  background-color: #007bff;
  color: white;
  text-align: center;
  white-space: nowrap;
}

.table td {
  vertical-align: middle;
}

.table img {
  width: 80px;
  height: 80px;
  object-fit: cover;
  border-radius: 10px;
}

@media (max-width: 768px) {
  .table {
    font-size: 13px;
  }
  .table img {
    width: 60px;
    height: 60px;
  }
}
</style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/Food_Delivery/public/index.php" style="font-weight:700; font-family: 'Montserrat', sans-serif;">
            <i class="fa-solid fa-bowl-food me-1"></i> Food Delivery
        </a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                 <li class="nav-item"><a class=" nav-link ms-3" href="/Food_Delivery/app/views/restaurant/order_details.php">My Orders</a></li>
                <li class="nav-item"><span class="nav-link">Hello, <?= htmlspecialchars($user['name']); ?></span></li>
                <li class="nav-item"><a class="nav-link" href="/Food_Delivery/public/index.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">Manage Menu</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Add Item Form -->
    <div class="card mb-4">
        <div class="card-body">
            <h5>Add New Item</h5>
            <form method="POST" enctype="multipart/form-data" class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="name" class="form-control" placeholder="Item Name" required>
                </div>
                <div class="col-md-4">
                    <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select" required>
    <option value="">Select Category</option>
    <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['category_id']; ?>" <?= isset($item['category']) && $item['category'] == $cat['category_id'] ? 'selected' : ''; ?>>
            <?= htmlspecialchars($cat['name']); ?>
        </option>
    <?php endforeach; ?>
</select>

                </div>

                <div class="col-12">
                    <textarea name="description" class="form-control" placeholder="Description"></textarea>
                </div>

                <div class="col-md-4">
                    <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control" placeholder="Rating (0-5)" required>
                </div>
                <div class="col-md-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="is_veg" id="is_veg" checked>
                        <label class="form-check-label" for="is_veg">Veg</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <input type="file" name="image_file" class="form-control" accept=".jpg,.jpeg,.png,.gif">
                </div>

                <div class="col-12">
                    <button type="submit" name="add" class="btn btn-success">Add Item</button>
                </div>
            </form>
        </div>
    </div>


    <!-- Menu Items List -->
  <div class="card shadow-sm">
  <div class="card-body">
    <h5 class="mb-3">Menu Items</h5>

    <div class="table-responsive d-none d-md-block">
      <table class="table table-hover align-middle text-center" style="table-layout: fixed; word-wrap: break-word;">
        <thead class="table-dark">
          <tr>
            <th style="width:12%;">Item</th>
            <th style="width:25%;">Description</th>
            <th style="width:8%;">Price</th>
            <th style="width:8%;">Rating</th>
            <th style="width:8%;">Type</th>
            <th style="width:15%;">Image</th>
            <th style="width:12%;">Category</th>
            <th style="width:12%;">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if (!empty($menu_items)): ?>
          <?php foreach($menu_items as $item): ?>
            <tr>
              <form method="POST" enctype="multipart/form-data">
                <td><input type="text" name="name" class="form-control form-control-sm" value="<?= htmlspecialchars($item['name']); ?>"></td>
                <td><textarea name="description" class="form-control form-control-sm" style="height:80px; resize:none;"><?= htmlspecialchars($item['description']); ?></textarea></td>
                <td><input type="number" step="0.01" name="price" class="form-control form-control-sm" value="<?= htmlspecialchars($item['price']); ?>"></td>
                <td><input type="number" step="0.1" min="0" max="5" name="rating" class="form-control form-control-sm" value="<?= htmlspecialchars($item['rating']); ?>"></td>
                <td>
                  <div class="form-check d-flex justify-content-center align-items-center gap-2">
                    <input type="checkbox" class="form-check-input" name="is_veg" <?= $item['is_veg'] ? 'checked' : ''; ?>>
                    <?= $item['is_veg'] ? '<span class="badge bg-success">Veg</span>' : '<span class="badge bg-danger">Non-Veg</span>'; ?>
                  </div>
                </td>
                <td>
                  <?php if($item['image_url']): ?>
                    <img src="/Food_Delivery/public/assets/images/<?= htmlspecialchars($item['image_url']); ?>" class="img-fluid rounded img-thumbnail mb-2" style="width:100px; height:100px; object-fit:cover;">
                  <?php endif; ?>
                  <input type="file" name="image_file" class="form-control form-control-sm mt-1" accept=".jpg,.jpeg,.png,.gif">
                </td>
                <td>
                  <select name="category" id="modal_category"  class="form-select" required>
    <option value="">Select Category</option>
    <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['category_id']; ?>" <?= isset($item['category']) && $item['category'] == $cat['category_id'] ? 'selected' : ''; ?>>
            <?= htmlspecialchars($cat['name']); ?>
        </option>
    <?php endforeach; ?>
</select>
                </td>
                <td>
                  <input type="hidden" name="item_id" value="<?= $item['item_id']; ?>">
                  <button type="button"
  class="btn btn-warning btn-sm btn-edit w-100 mb-2"
  data-id="<?= $item['item_id']; ?>"
  data-name="<?= htmlspecialchars($item['name']); ?>"
  data-description="<?= htmlspecialchars($item['description']); ?>"
  data-price="<?= htmlspecialchars($item['price']); ?>"
  data-rating="<?= htmlspecialchars($item['rating']); ?>"
  data-category="<?=  htmlspecialchars($cat['name']); ?>"
  data-is-veg="<?= $item['is_veg']; ?>"
  data-image="<?= htmlspecialchars($item['image_url']); ?>">
  <i class="fa fa-edit"></i> Edit
</button>

                  <a href="manage_menu.php?delete=<?= $item['item_id']; ?>" class="btn btn-danger btn-sm w-100" onclick="return confirm('Delete this item?')">
                    <i class="fa fa-trash"></i> Delete
                  </a>
                </td>
              </form>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="8" class="text-center text-muted">No items found.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

<!-- Edit Modal -->
<div class="modal fade" id="editItemModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="editItemForm" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Menu Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <input type="hidden" name="item_id" id="modal_item_id">

          <div class="mb-3 row">
            <div class="col-md-6">
              <label class="form-label">Name</label>
              <input type="text" name="name" id="modal_name" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Price</label>
              <input type="number" step="0.01" name="price" id="modal_price" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Category</label>
              <select name="category" id="modal_category"  class="form-select" required>
    <option value="">Select Category</option>
    <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['category_id']; ?>" <?= isset($item['category']) && $item['category'] == $cat['category_id'] ? 'selected' : ''; ?>>
            <?= htmlspecialchars($cat['name']); ?>
        </option>
    <?php endforeach; ?>
</select>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" id="modal_description" class="form-control" rows="3"></textarea>
          </div>

          <div class="mb-3 row">
            <div class="col-md-4">
              <label class="form-label">Rating</label>
              <input type="number" step="0.1" min="0" max="5" name="rating" id="modal_rating" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label">Veg</label>
              <div class="form-check">
                <input type="checkbox" name="is_veg" id="modal_is_veg" class="form-check-input">
                <label class="form-check-label" for="modal_is_veg">Veg</label>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Image (upload to replace)</label>
              <input type="file" name="image_file" id="modal_image_file" class="form-control" accept=".jpg,.jpeg,.png,.gif">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img id="modal_current_image" src="" style="max-width:220px; border-radius:6px;" alt="No image">
          </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="update" class="btn btn-primary">Save changes</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var editModal = new bootstrap.Modal(document.getElementById('editItemModal'));
    document.querySelectorAll('.btn-edit').forEach(function(btn){
        btn.addEventListener('click', function(){
            var id = this.dataset.id;
            var name = this.dataset.name || '';
            var description = this.dataset.description || '';
            var price = this.dataset.price || '';
            var rating = this.dataset.rating || '';
            var isVeg = this.dataset.isVeg == '1' ? true : false;
            var category = this.dataset.category || '';
            var image = this.dataset.image || '';

            document.getElementById('modal_item_id').value = id;
            document.getElementById('modal_name').value = name;
            document.getElementById('modal_description').value = description;
            document.getElementById('modal_price').value = price;
            document.getElementById('modal_rating').value = rating;
            document.getElementById('modal_category').value = category;
            document.getElementById('modal_is_veg').checked = isVeg;

            if (image) {
                document.getElementById('modal_current_image').src = "<?= $imageUrlBase ?>" + image;
                document.getElementById('modal_current_image').style.display = 'inline-block';
            } else {
                document.getElementById('modal_current_image').src = '';
                document.getElementById('modal_current_image').style.display = 'none';
            }

            editModal.show();
        });
    });
});
</script>
</body>
</html>
