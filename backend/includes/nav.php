<?php
$loggedIn = currentUserId() !== null;
?>
<nav>
<?php if ($loggedIn) { ?>
    <a href="index.php">Dashboard</a>
    <a href="input.php">Input</a>
    <a href="history.php">History</a>
    <a href="account.php">Account</a>
    <a href="logout.php">Log out</a>
<?php } else { ?>
    <a href="index.php">Home</a>
    <a href="login.php">Log in</a>
    <a href="register.php">Register</a>
<?php } ?>
</nav>
