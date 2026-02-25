<?php include 'templates/header.php'; ?>
<h2>Welcome, <?php echo $_SESSION['user']; ?></h2>
<a href="index.php?action=logout">Logout</a>
<?php include 'templates/footer.php'; ?>