<?php
$data_file = 'visits.txt';
/** Получает реальный IP-адрес пользователя. */
function get_client_ip() {
    $ip = $_SERVER['REMOTE_ADDR'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    // Удаляем порты и оставляем только первый IP
    $ip = explode(',', $ip)[0];
    return trim($ip);
}

/** Записывает посещение в файл. */
function record_visit() {
    global $data_file;
    $ip = get_client_ip();
    $timestamp = time(); // Храним timestamp
    $data = "$ip|$timestamp\n";

    // Безопасная запись с блокировкой файла
    $file_handle = fopen($data_file, 'a+');
    if ($file_handle) {
        flock($file_handle, LOCK_EX);
        fwrite($file_handle, $data);
        flock($file_handle, LOCK_UN);
        fclose($file_handle);
    }
}

/** Читает данные о посещениях и возвращает массив. */
function get_visit_data() {
    global $data_file;
    if (!file_exists($data_file)) {
        return [];
    }
    $content = file_get_contents($data_file);
    $lines = explode("\n", trim($content));
    $visits = [];
    foreach ($lines as $line) {
        if (empty($line)) continue;
        list($ip, $timestamp) = explode('|', $line);
        $visits[] = ['ip' => $ip, 'time' => (int)$timestamp];
    }
    return $visits;
}

/** Подсчитывает уникальные IP за период. */
function count_unique_ips_since($start_time) {
    $visits = get_visit_data();
    $unique_ips = [];

    foreach ($visits as $visit) {
        if ($visit['time'] >= $start_time) {
            $unique_ips[$visit['ip']] = true;
        }
    }
    return count($unique_ips);
}

// --- ЛОГИКА АВТОРИЗАЦИИ И COOKIES ---

// Инициализация переменных
$login_error = $password_error = $email_error = '';
$success_message = '';
$is_authenticated = isset($_COOKIE['auth_key']);

// --- 1. ЛОГИКА ВЫХОДА (УДАЛЕНИЕ COOKIE) ---
if (isset($_POST['logout'])) {
    setcookie('auth_key', '', time() - 3600, '/');
    $is_authenticated = false;
    header('Location: index.php');
    exit;
}

// --- 2. ЛОГИКА АВТОРИЗАЦИИ И ПРОВЕРКА EMAIL ---
if (isset($_POST['authorize']) && !$is_authenticated) {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    $email = $_POST['email'] ?? '';

    $all_valid = true;

    // Проверка обязательных полей
    if (empty($login)) {$login_error = 'Логин обязателен.'; $all_valid = false;}
    if (empty($password)) {$password_error = 'Пароль обязателен.'; $all_valid = false;}
    if (empty($email)) {$email_error = 'Email обязателен.'; $all_valid = false;}

    // RegEx для Email
    $email_pattern = '/^([a-z0-9]+_?[a-z0-9]*?)@([a-z0-9]{2,})\.(ru|com|net|by)$/i';

    if ($all_valid) {
        if (strlen($email) <= 8) {
            $email_error = 'Email должен быть длиннее 8 символов.';
            $all_valid = false;
        } elseif (!preg_match($email_pattern, $email)) {
            $email_error = 'Email не соответствует заданным правилам (формат, один "_", окончание).';
            $all_valid = false;
        }
    }

    // Если все поля валидны и проверка RegEx пройдена
    if ($all_valid) {
        // Имитация успешной авторизации
        if ($login === 'test' && $password === '12345') {
            // Генерируем ключ сессии
            $auth_key = bin2hex(random_bytes(16));

            // Устанавливаем Cookie на 1 час
            setcookie('auth_key', $auth_key, time() + 3600, '/');
            $success_message = 'Авторизация прошла успешно!';

            // Перенаправляем, чтобы избежать повторной отправки формы и обновить состояние
            header('Location: index.php');
            exit;
        } else {
            $login_error = 'Неверный логин или пароль (имитация).';
        }
    }
}
// Запись текущего посещения при каждом открытии файла
record_visit();

// Время начала периода
$today_start = strtotime('today midnight');
$week_start = strtotime('-6 days midnight');

// Подсчет статистики
$today_count = count_unique_ips_since($today_start);
$week_count = count_unique_ips_since($week_start);
$all_time_unique = count(array_unique(array_column(get_visit_data(), 'ip')));
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация и Счетчик</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <h1>Авторизация и Статистика</h1>

    <?php if ($success_message): ?>
        <p class="success-msg"><?php echo $success_message; ?></p>
    <?php endif; ?>

    <h2>Авторизация</h2>
    <?php if ($is_authenticated): ?>
        <div class="auth-status">
            <p>Вы успешно авторизованы! Теперь вам доступен "Выход".</p>
            <form method="POST" action="">
                <button type="submit" name="logout" class="logout-btn">🚪 Выход</button>
            </form>
        </div>
    <?php else: ?>
        <form method="POST" action="">

            <div class="form-group">
                <label for="login">Логин</label>
                <input type="text" id="login" name="login" required
                       value="<?php echo htmlspecialchars($_POST['login'] ?? ''); ?>">
                <?php if ($login_error): ?><span class="error"><?php echo $login_error; ?></span><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
                <?php if ($password_error): ?><span class="error"><?php echo $password_error; ?></span><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" required
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                <?php if ($email_error): ?><span class="error"><?php echo $email_error; ?></span><?php endif; ?>
                <small>Правила: >8 симв., один '_', домен *.ru|com|net|by, >= 2 символа до точки.</small>
            </div>

            <button type="submit" name="authorize" class="submit-btn">Войти</button>
        </form>
    <?php endif; ?>

    ---

    <h2>Статистика Посещений (Уникальные IP)</h2>
    <div class="stats-table">
        <table>
            <tr>
                <th>Период</th>
                <th>Уникальных Посетителей</th>
            </tr>
            <tr>
                <td>Сегодня</td>
                <td><?php echo $today_count; ?></td>
            </tr>
            <tr>
                <td>За неделю</td>
                <td><?php echo $week_count; ?></td>
            </tr>
            <tr>
                <td>За все время</td>
                <td><?php echo $all_time_unique; ?></td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>