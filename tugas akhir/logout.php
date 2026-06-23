<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Logout</title>
</head>
<body>
  <script>
    // Clear localStorage sebelum redirect
    localStorage.removeItem('cart');
    sessionStorage.removeItem('transaction_session');
    window.location.href = 'halaman_login.php';
  </script>
</body>
</html>
