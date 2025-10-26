
<?php if (!empty($message)): ?>
    <div class="alert alert-danger"><?php echo $message; ?></div>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg p-4 rounded-4 border-0">
        <h3 class="text-danger mb-3">
            <i class="fa fa-trash"></i> Delete User
        </h3>
        <p>Are you sure you want to delete the following user?</p>

        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></li>
            <li class="list-group-item"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></li>
            <li class="list-group-item"><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></li>
            <li class="list-group-item"><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></li>
        </ul>

        <?php if (!empty($message)): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <button type="submit" name="confirm" value="yes" class="btn btn-danger">
                <i class="fa fa-check"></i> Yes, Delete
            </button>
            <button type="submit" name="confirm" value="no" class="btn btn-secondary">
                <i class="fa fa-times"></i> Cancel
            </button>
        </form>
    </div>
</div>

</body>
</html>
