<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/12eddb00f4.js" crossorigin="anonymous"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f9fa;
            padding-top: 60px;
        }
        .edit-container {
            max-width: 500px;
            background: white;
            margin: auto;
            padding: 25px 25px;
            border-radius: 12px;
            border-style:solid; 
            border-color: #DEE2E6;
            border-width: thin;
        

        }
        /* .edit-container:hover{
            transform:scale(1.05);
            transition:0.3s;
            box-shadow:0 5px 15px rgba(185, 255, 155, 0.95);
        } */
        .edit-container h2 {
            text-align: center;
            font-weight: 700;
            margin-bottom: 25px;
        }
        .form-label {
            font-weight: 500;
        }
        .message {
            margin-top: 10px;
            text-align: center;
            font-weight: 500;
        }
        .btn-custom {
            width: 100%;
            background-color: #0d6efd;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background-color: #0b5ed7;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            text-align: center;
            width: 100%;
            color: #6c757d;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
      #updateUser:hover{
        background-color: #5CB338;
        border-style:solid; 
        /* border-color: #3E7B27; */
        border-width: thin;
        
      }
        .position-relative {
            position: relative;
        }
    </style>
</head>

<body>

<div class="container mt-3">
    <div class="edit-container">
        <h2 style="color:#3E7B27;"><i class="fa-solid fa-user-pen me-2" ></i>Edit User</h2>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info text-center p-2"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="mb-3">
                <label for="name" class="form-label"><i class="fa fa-user me-2"></i>Name</label>
                <input type="text" name="name" id="name" class="form-control"
                       value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label"><i class="fa fa-envelope me-2"></i>Email</label>
                <input type="email" name="email" id="email" class="form-control"
                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label"><i class="fa fa-phone me-2"></i>Phone</label>
                <input type="number" name="phone" id="phone" class="form-control"
                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" pattern="[0-9]{10}" maxlength="10" required>
            </div>

            <div class="mb-3">
                <label for="role" class="form-label"><i class="fa fa-user-shield me-2"></i>Role</label>
                <select name="role" id="role" class="form-select" required>
                    <!-- <option value="admin" <#?php if ($user['role'] === 'admin') echo 'selected'; ?>>Admin</option> -->
                    <option value="restaurant_owner" <?php if ($user['role'] === 'restaurant_owner') echo 'selected'; ?>>Owner</option>
                    <option value="customer" <?php if ($user['role'] === 'customer') echo 'selected'; ?>>Customer</option>
                </select>
            </div>

            <button type="submit" id="updateUser" class="btn btn-custom mt-3">
                <i class="fa fa-save me-2"></i>Update User
            </button>
        </form>

        <a href="admin.php?action=manage_users" class="back-link">
            <i class="fa fa-arrow-left me-1"></i> Back to Users
        </a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Password Show/Hide Script -->
<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', () => {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        togglePassword.classList.toggle('fa-eye');
        togglePassword.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>
