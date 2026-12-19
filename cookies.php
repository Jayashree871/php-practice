<?php
// Set Cookie
setcookie("username", "John", time() + 3600);

// Retrieve Cookie
if (isset($_COOKIE["username"])) {
    echo "Welcome, " . $_COOKIE["username"];
} else {
    echo "Cookie not found. Refresh the page.";
}

// Delete Cookie
if (isset($_GET["delete"])) {
    setcookie("username", "", time() - 3600);
    echo "<br>Cookie deleted successfully.";
}
?>

<br>
<a href="?delete=1">Delete Cookie</a>
