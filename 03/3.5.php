<!-- 1 -->
<?php
session_start();

function authenticate(string $login, string $password): bool
{
    $valid_login = 'admin';
    $valid_password = 'password';
    return $login === $valid_login && $password === $valid_password;
}

// fix `readline` -> `fgets`. `readline` вызывает Warning с `setcookie`
$login = trim(fgets(STDIN));
$password = trim(fgets(STDIN));
$is_remember = trim(fgets(STDIN)) === 'да';
$is_logout = trim(fgets(STDIN)) === 'да';

if (!authenticate($login, $password)) {
    echo 'Неправильное имя пользователя или пароль.';
    exit();
}

$_SESSION['login'] = $login;
$_SESSION['authenticated'] = true;

if ($is_remember) {
    setcookie('login', $login, time() + 30 * 24 * 60 * 60);
}

if ($is_logout) {
    session_destroy();
    setcookie('login', $login, time() - 1);
}

echo "Вход выполнен успешно. Добро пожаловать, $login!";

if ($is_logout) {
    echo PHP_EOL, 'Вы вышли из системы.';
}
?>
