<?php
require_once 'config/config.php';
<<<<<<< HEAD


if(isset($_SESSION['user_id'])){
=======
require_once 'config/functions.php';

if (isset($_SESSION['user_id'])) {
>>>>>>> a04c85aeab0af932774773c016bd358ba03a3893
    header('Location: ' . BASE_URL . '/app/' . $_SESSION['user_role'] . '/index.php');
    exit;
}

<<<<<<< HEAD
$error='';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    
        requireCsrfToken();

=======
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
>>>>>>> a04c85aeab0af932774773c016bd358ba03a3893
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    $error = 'Invalid login credentials';

<<<<<<< HEAD
    if ($login === '' || $password === ''){

        //Log incomplete login attempt
        logActivity(
            $pdo, 
            null, 
            $login, 
            'login', 
            'failed'
        );

    
    } else{

        $result = loginUser($pdo, $login, $password);

        if($result === true){

            //Log successful login attempt
            logActivity(
                $pdo,$_SESSION['user_id'],
=======
    if ($login === '' || $password === '') {

        // Log incomplete login attempt
        logActivity(
            $pdo,
            null,
            $login,
            'login',
            'failed'
        );

    } else {

        if (loginUser($pdo, $login, $password)) {

            // Log complete login attempt
            logActivity(
                $pdo,
                $_SESSION['user_id'],
>>>>>>> a04c85aeab0af932774773c016bd358ba03a3893
                $_SESSION['user_email'],
                'login',
                'success'
            );
<<<<<<< HEAD
            echo('Location: ' . BASE_URL . '/app/' . $_SESSION['user_role'] . '/index.php');
            header('Location: ' . BASE_URL . '/app/' . $_SESSION['user_role'] . '/index.php');
            exit;

        }elseif($result === 'active_session'){
                echo 'This account is already logged in on another device';


            $error = 'This account is already logged in on another device';

        } else{

            $error = 'Invalid login credentials';
        }
    }
}

=======

            header('Location: ' . BASE_URL . '/app/' . $_SESSION['user_role'] . '/index.php');
            exit;
        }
    }
}
>>>>>>> a04c85aeab0af932774773c016bd358ba03a3893
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<<<<<<< HEAD
<body>

<form method="POST">
    <label>Username or Email</label>
    <input type="hidden" name="csrf_token" 
    value="<?= htmlspecialchars(generateCsrfToken()) ?>" >
    <input type="text" name="login" required>
    <br>
    <br>
    <label>Password</label>
    <input type="password" name="password"required>
    <br>
    <button type="submit">Sign In</button>
</form>

<?php if ($error !== ''): ?>
    <p>
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<?php if (isset($_GET['timeout'])): ?>
    <p>Your session has expired due to inactivity. Please log in again.</p>
<?php endif; ?>

    <!-- ADD THIS OUTSIDE THE FORM -->
    <hr>
    <a href="<?= BASE_URL ?>/auth/google-redirect.php"
       style="display:inline-block;padding:10px 16px;background:#4285F4;color:#fff;
              text-decoration:none;border-radius:4px;">
        Sign in with Google
    </a>

    <!-- Show error if Google login failed -->
    <?php if (($_GET['error'] ?? '') === 'oauth'): ?>
        <p style="color:red;">Google sign-in failed. Please try again.</p>
    <?php endif; ?>
</body>
</html>
=======

<body>

<form method="POST">

    <label>Username or Email</label>
    <input type="text"
           name="login"
           required>

    <br>
    <br>

    <label>Password</label>
    <input type="password"
           name="password"
           required>

    <br>

    <button type="submit">Sign In</button>

</form>

</body>
</html>
>>>>>>> a04c85aeab0af932774773c016bd358ba03a3893
