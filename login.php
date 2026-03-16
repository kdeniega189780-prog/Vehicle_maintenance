
<?php require_once 'header.php'; ?>

<style>
  body {
  background: #4CAF50; /* green background */
  font-family: Arial, sans-serif;
}

.form-container {
  background: #fff;
  padding: 25px;
  width: 350px;
  border-radius: 10px;
  box-shadow: 0 0 15px rgba(0,0,0,0.2);


  /* NEW: border around the form box */
  border: 3px solid #249249; /* blue border */
}

.form-container h2 {
  margin-bottom: 20px;
}

.form-label {
  font-weight: bold;
}

.form-control {
  border-radius: 6px;

  /* NEW: border styling for inputs */
  border: 2px solid #4CAF50; /* green border */
  padding: 8px;
}

.form-control:focus {
  border-color: #1c7c2c; /* blue highlight when focused */
  box-shadow: 0 0 5px rgba(24, 133, 51, 0.5);
}

.btn-primary {
  background-color: #1c7c2c; /* custom blue */
  border: none;
}

.btn-primary:hover {
  background-color: #1c7c2c;
}

.alert-danger {
  background-color: #f44336;
  color: #fff;
  border: none;
}

    </style>

<div class="card" style="max-width: 400px;">
    <h2 class="text-center mb-4">Login</h2>
    <?php
    require_once 'db.php';
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $remember = isset($_POST['remember']);

        if (empty($username) || empty($password)) {
            $error = "All fields are required.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Update last login
                $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);

                // Remember me
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('remember', $token, time() + 86400 * 30, '/');
                    $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?")->execute([$token, $user['id']]);
                }
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid username/email or password.";
            }
        }
    }
    ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" novalidate>
        <div class="mb-3">
            <label for="username" class="form-label">Username or Email</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Remember Me</label>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <p class="mt-3 text-center">Don't have an account? <a href="register.php">Register</a></p>
</div>
<?php require_once 'footer.php'; ?> 