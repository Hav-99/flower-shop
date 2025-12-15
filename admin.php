<?php
session_start();

$adminUser = "admin";
$adminPass = "1234";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['username'] === $adminUser && $_POST['password'] === $adminPass) {
        $_SESSION['admin'] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}

include "includes/header.php";
?>

<div class="container" style="max-width:400px; margin:auto;">

    <h2 style="text-align:center; color:#c44569;">Admin Login</h2>

    <div class="card">
        <?php if ($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Admin Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn" style="width:100%;">Login</button>
        </form>
    </div>

</div>

<?php include "includes/navbar.php"; ?>
<?php include "includes/footer.php"; ?>
