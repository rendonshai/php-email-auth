<?php include 'templates/header.php'; ?>
<h2>Register</h2>
<?php if(isset($message)) echo "<p>$message</p>"; ?>
<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Register</button>
</form>
<a href="index.php?action=login">Login</a>
<?php include 'templates/footer.php'; ?>