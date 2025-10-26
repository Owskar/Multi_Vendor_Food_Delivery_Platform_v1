<?php
// Flash messages
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .menu-card { transition: 0.3s; }
        .menu-card:hover { transform: translateY(-5px); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        .menu-img { width: 100%; height: 180px; object-fit: cover; border-radius: 8px; }
        .veg-icon { color: green; }
        .non-veg-icon { color: red; }
    </style>
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Menu</h3>
        <button type="button" class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#menuModal"
            onclick="openAddModal()">
            <i class="fas fa-plus"></i> Add New Item
        </button>
    </div>

    <div class="row g-4">
        <?php if (!empty($menu_items)): ?>
            <?php foreach ($menu_items as $item): ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card menu-card h-100">
                        <?php if ($item['image_url'] && file_exists(__DIR__ . '/../../public/assets/images/' . $item['image_url'])): ?>
                            <img src="/Food_Delivery/public/assets/images/<?= $item['image_url'] ?>" class="menu-img card-img-top" alt="Menu Image">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/180" class="menu-img card-img-top" alt="No Image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($item['name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($item['description']) ?></p>
                            <p><strong>Price:</strong> ₹<?= number_format($item['price'],2) ?></p>
                            <p><strong>Rating:</strong> <?= number_format($item['rating'],1) ?> <i class="fas fa-star text-warning"></i></p>
                            <p>
                                <strong>Type:</strong>
                                <?php if ($item['is_veg']): ?>
                                    <i class="fas fa-circle veg-icon" title="Veg"></i>
                                <?php else: ?>
                                    <i class="fas fa-circle non-veg-icon" title="Non-Veg"></i>
                                <?php endif; ?>
                            </p>
                            <p>
                                <strong>Category:</strong>
                                <?php
                                $catName = '';
                                foreach ($categories as $cat) {
                                    if ((int)$cat['category_id'] === (int)$item['category']) {
                                        $catName = $cat['name'];
                                        break;
                                    }
                                }
                                echo htmlspecialchars($catName ?: 'Uncategorized');
                                ?>
                            </p>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <button class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#menuModal"
                                onclick='openEditModal(<?= json_encode($item) ?>)'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="?action=delete&id=<?= $item['item_id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this item?')">
                               <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>No menu items found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="menuModal" tabindex="-1" aria-labelledby="menuModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" enctype="multipart/form-data" id="menuForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="menuModalLabel">Add / Edit Menu Item</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="item_id" id="item_id">

          <div class="mb-3">
            <label class="form-label">Item Name</label>
            <input type="text" class="form-control" name="name" id="name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" id="description" rows="2"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Price (₹)</label>
            <input type="number" step="0.01" class="form-control" name="price" id="price" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" id="modal_category" class="form-select" required>
              <option value="">Select Category</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['category_id']; ?>"><?= htmlspecialchars($cat['name']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Rating</label>
            <input type="number" step="0.1" max="5" class="form-control" name="rating" id="rating" required>
          </div>

          <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" name="is_veg" id="is_veg">
            <label class="form-check-label" for="is_veg">Veg</label>
          </div>

          <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" class="form-control" name="image_file" id="image_file">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openAddModal() {
    document.getElementById('menuForm').action = '?action=add';
    document.getElementById('menuModalLabel').innerText = 'Add Menu Item';
    document.getElementById('item_id').value = '';
    document.getElementById('name').value = '';
    document.getElementById('description').value = '';
    document.getElementById('price').value = '';
    document.getElementById('modal_category').value = '';
    document.getElementById('rating').value = '';
    document.getElementById('is_veg').checked = false;
    document.getElementById('image_file').value = '';
}

function openEditModal(item) {
    document.getElementById('menuForm').action = '?action=update';
    document.getElementById('menuModalLabel').innerText = 'Edit Menu Item';
    document.getElementById('item_id').value = item.item_id;
    document.getElementById('name').value = item.name;
    document.getElementById('description').value = item.description;
    document.getElementById('price').value = item.price;
    document.getElementById('modal_category').value = item.category;
    document.getElementById('rating').value = item.rating;
    document.getElementById('is_veg').checked = item.is_veg == 1;
    document.getElementById('image_file').value = '';
}
</script>
</body>
</html>
