<?php
$restaurants = $restaurants ?? [];
$users = $users ?? [];
$totalRestaurants = $totalRestaurants ?? 0;
$totalUsers = $totalUsers ?? 0;
$totalOrders = $totalOrders ?? 0;
$totalRevenue = $totalRevenue ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body { background-color: #f4f6f8; font-family: 'Segoe UI', sans-serif; }
        .card-summary { border-radius: 1rem; transition: transform 0.3s, box-shadow 0.3s; cursor: pointer; }
        .card-summary:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
        .section-title { margin-top: 50px; margin-bottom: 20px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        .table-actions a { margin-right: 5px; }
        @media(max-width: 768px) {
            
            table th, table td {
        padding: 0.5rem;
        font-size: 0.8rem;
        word-wrap: break-word; /* wrap long text */
        overflow-wrap: break-word;
    }
 
    table td:nth-child(3), /* Email column */
    table th:nth-child(3) {
        max-width: 112px; /* adjust as needed */
    }
    table td:nth-child(4), /* Phone column */
    table th:nth-child(4) {
        max-width: 86px; /* adjust as needed */
    }
    table td:nth-child(5), /* Role column */
    table th:nth-child(5) {
        max-width: 74px; /* adjust as needed */
    }
    table td:nth-child(6), /* Role column */
    table th:nth-child(6) {
        max-width: 62px; /* adjust as needed */
    }
    table thead {
        font-size: 0.85rem;
    }

    .table-responsive {
        -webkit-overflow-scrolling: touch; /* smooth scroll for iOS */
         overflow-x: auto;
    }
        }
    </style>
</head>
<body>
<div class="container-fluid p-4 mt-5">

    <h1 class="mb-4 d-flex align-items-center"><i class="fas fa-tachometer-alt me-2"></i> Admin Dashboard</h1>

    <!-- Summary Cards -->
    <div class="row g-3">
        <div class="col-md-3 col-sm-6">
            <div class="card card-summary text-white bg-primary p-3 text-center">
                <i class="fas fa-utensils fa-2x mb-2"></i>
                <h5>Total Restaurants</h5>
                <h2><?= $totalRestaurants ?></h2>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-summary text-white bg-success p-3 text-center">
                <i class="fas fa-users fa-2x mb-2"></i>
                <h5>Total Users</h5>
                <h2><?= $totalUsers ?></h2>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-summary text-dark bg-warning p-3 text-center">
                <i class="fas fa-receipt fa-2x mb-2"></i>
                <h5>Total Orders</h5>
                <h2><?= $totalOrders ?></h2>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-summary text-white bg-danger p-3 text-center">
                <i class="fas fa-dollar-sign fa-2x mb-2"></i>
                <h5>Total Revenue</h5>
                <h2>₹<?= number_format($totalRevenue,2) ?></h2>
            </div>
        </div>
    </div>

    <!-- Restaurants Section -->
    <h3 class="section-title"><i class="fas fa-store me-2"></i> Restaurants</h3>
    <div class="mb-4">
        <a href="/Food_Delivery/app/views/admin/create_restaurant.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add New Restaurant</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Restaurant Name</th>
                    <th>Owner Name</th>
                    <th>Restaurant Address</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($restaurants as $r): 
                $status = $r['status'] ?? 'N/A';
            ?>
                <tr>
                    <td><?= $r['restaurant_id'] ?? '' ?></td>
                    <td><?= htmlspecialchars($r['name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['owner_name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['address'] ?? '') ?></td>
                    <td>
                        <span class="badge <?= $status=='active' ? 'bg-success' : ($status=='suspended' ? 'bg-danger' : 'bg-warning') ?>">
                            <?= ucfirst($status) ?>
                        </span>
                    </td>
                    <td class="table-actions">
                      
                        <a href="/Food_Delivery/public/admin/edit_restaurant.php?id=<?= $r['restaurant_id'] ?? '' ?>"  data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Edit" class="btn btn-info btn-sm mt-2"><i class="fas fa-edit"></i></a>
                        <a href="/Food_Delivery/public/admin/delete_restaurant.php?id=<?= $r['restaurant_id'] ?? '' ?>"  data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Delete" class="btn btn-danger btn-sm mt-2" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Users Section -->
    <h3 class="section-title"><i class="fas fa-user-friends me-2"></i> Users</h3>
    <div class="mb-4">
        <a href="/Food_Delivery/app/views/admin/create_new_user.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add New User</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($users as $u): 
                $userStatus = $u['status'] ?? 'N/A';
            ?>
                <tr>
                    <td><?= $u['user_id'] ?? '' ?></td>
                    <td><?= htmlspecialchars($u['name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($u['email'] ?? '') ?></td>
                    <td><?= htmlspecialchars($u['phone']?? '') ?></td>
                    <td><?= htmlspecialchars($u['role']?? '') ?></td>
                     <td class="table-actions">
                  
                        <a href="/Food_Delivery/public/admin.php?action=editUser&id=<?php echo $u['user_id']; ?>"  data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Edit" class="btn btn-info btn-sm mt-2"><i class="fas fa-edit"></i></a>
                        <a href="/Food_Delivery/public/admin.php?action=deleteUser&id=<?php echo $u['user_id']; ?>"   data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Delete" class="btn btn-danger btn-sm mt-2"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Enable all tooltips on the page
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>

</body>
</html>
