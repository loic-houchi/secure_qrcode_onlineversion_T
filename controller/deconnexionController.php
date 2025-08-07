<?php

require_once "../service.php";// Très important

// Supprime toutes les variables de session
$_SESSION = array();

// Si un cookie de session existe, le supprimer aussi
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruit la session
session_destroy();



echo "
<script>
    alert('Type: warning\\nMessage: Au revoir');
    window.location.href = '../index.php';
</script>
";
exit(); 

?>