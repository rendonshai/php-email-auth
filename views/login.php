<?php include 'templates/header.php'; ?>
<h2>Login</h2>
<?php if(isset($message)) echo "<p>$message</p>"; ?>
<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>
<a href="index.php?action=register">Register</a>
<?php include 'templates/footer.php'; ?>