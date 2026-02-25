<?php include 'templates/header.php'; ?>
<h2>Email Verification</h2>
<?php
if($message === true){
    echo "<p>Email verified! You can now <a href='index.php?action=login'>login</a>.</p>";
} else {
    echo "<p>Verification failed!</p>";
}
?>
<?php include 'templates/footer.php'; ?>