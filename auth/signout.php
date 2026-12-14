<?php
<<<<<<< HEAD
require_once __DIR__ . '/../../config/config.php';


if(isset($_SESSION['user_id'])){
    logActivity($pdo,
    $_SESSION['user_id'],
    $_SESSION['user_email'],
    'logout',
    'success'
    );
}   

endUserSession($pdo);

=======

require_once '../config/config.php';

if (isset($_SESSION['user_id'])) {

    logActivity(
        $pdo,
        $_SESSION['user_id'],
        $_SESSION['user_email'],
        'logout',
        'success'
    );

}
>>>>>>> a04c85aeab0af932774773c016bd358ba03a3893

$_SESSION = [];

session_destroy();

header('Location: ' . BASE_URL . '/index.php');
exit;
<<<<<<< HEAD
=======

>>>>>>> a04c85aeab0af932774773c016bd358ba03a3893
?>