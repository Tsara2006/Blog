<?php

require_once 'includes/init.php';
require_once 'includes/csrf.php';
include 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin'] = $admin['username'];
        header('Location: dashboard.php');
        exit();
    }

    $error = 'Username ou password incorrect';
}

$page_title = 'Login Admin';
require_once 'includes/header.php';
?>

<h1>Admin Login</h1>

<?php if ($error): ?>
    <p class="erreur"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
    <?= csrf_field() ?>

    <label for="username">Username</label>
    <input type="text" name="username" id="username" required>

    <label for="password">Mot de passe</label>
    <input type="password" name="password" id="password" required>

    <button type="submit" class="btn btn-primary">Se connecter</button>
</form>

<?php require_once 'includes/footer.php'; ?>
