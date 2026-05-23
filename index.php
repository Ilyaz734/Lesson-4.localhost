<?php 
header('Content-Type: text/html; charset=utf-8');

/*
http://php.net/manual/ru/ref.strings.php
http://php.net/manual/ru/ref.mbstring.php

array explode ( string $delimiter , string $string [, int $limit ] )
string implode ( string $glue , array $pieces ) || join()
string trim ( string $str [, string $character_mask = " \t\n\r\0\x0B" ] )
string rtrim ( string $str [, string $character_mask ] )
string ltrim ( string $str [, string $character_mask ] )
string md5 ( string $str [, bool $raw_output = false ] )
string sha1 ( string $str [, bool $raw_output = false ] )
string nl2br ( string $string [, bool $is_xhtml = true ] )

mixed str_replace ( mixed $search , mixed $replace , mixed $subject [, int &$count ] )
mixed str_ireplace ( mixed $search , mixed $replace , mixed $subject [, int &$count ] )
string strip_tags ( string $str [, string $allowable_tags ] )
int strlen ( string $string )

mixed mb_strlen ( string $str [, string $encoding = mb_internal_encoding() ] )
int mb_strpos ( string $haystack , string $needle [, int $offset = 0 [, string $encoding = mb_internal_encoding() ]] )
string mb_strtolower ( string $str [, string $encoding = mb_internal_encoding() ] )
string mb_strtoupper ( string $str [, string $encoding = mb_internal_encoding() ] )
string mb_substr ( string $str , int $start [, int $length = NULL [, string $encoding = mb_internal_encoding() ]] )
string htmlspecialchars ( string $string [, int $flags = ENT_COMPAT | ENT_HTML401 [, string $encoding = ini_get("default_charset") [, bool $double_encode = true ]]] )
string htmlspecialchars_decode ( string $string [, int $flags = ENT_COMPAT | ENT_HTML401 ] )
string htmlentities ( string $string [, int $flags = ENT_COMPAT | ENT_HTML401 [, string $encoding = ini_get("default_charset") [, bool $double_encode = true ]]] )
*/

echo '<h2>===== БАЗОВЫЕ ПРИМЕРЫ =====</h2>';

/*
$str = 'Иванов Иван Иванович';
echo $str . '<br>'; 
$data = explode(' ', $str);
print_r($data);
*/

/*
$data = ['Иванов', 'Иван', 'Иванович'];
echo $str = implode(' ', $data);
*/

/*
$str = "\t<p>Hello</p>\n";
$str .= "\n<p>world!</p>\t";
echo trim($str, "\t");
*/

$srt = "<p>Hello</p>";
$srt .= "<p>World!</p>";

$pass = 'password123';
echo $pass . '<br>';
echo md5($pass) . '<br>';
echo sha1($pass) . '<br>';

echo '<hr>';
echo '<h2>===== ПРОВЕРКА И ВАЛИДАЦИЯ ДАННЫХ ПОЛЬЗОВАТЕЛЯ =====</h2>';

// ===== 1. ПРОВЕРКА НА ПУСТЫЕ ПОЛЯ =====
echo '<h3>1. Проверка на пустые данные:</h3>';

function checkEmpty($data) {
    $data = trim($data);
    if (empty($data)) {
        return 'Ошибка: поле пусто!';
    }
    return 'OK: "' . $data . '"';
}

echo checkEmpty('  Иван  ') . '<br>';
echo checkEmpty('   ') . '<br>';
echo checkEmpty('') . '<br>';

// ===== 2. ПРОВЕРКА ДЛИНЫ СТРОКИ =====
echo '<h3>2. Проверка длины имени:</h3>';

function validateName($name, $minLen = 2, $maxLen = 30) {
    $name = trim($name);
    $len = mb_strlen($name, 'UTF-8');
    
    if ($len < $minLen) {
        return "Ошибка: имя слишком короткое (минимум $minLen символов)";
    }
    if ($len > $maxLen) {
        return "Ошибка: имя слишком длинное (максимум $maxLen символов)";
    }
    return "OK: '$name' ($len символов)";
}

echo validateName('И') . '<br>';           // Коротко
echo validateName('Иван') . '<br>';        // ОК
echo validateName('Александр') . '<br>';   // ОК
echo validateName('А'.str_repeat('а', 50)) . '<br>'; // Длинно

// ===== 3. ПРОВЕРКА EMAIL =====
echo '<h3>3. Валидация Email:</h3>';

function validateEmail($email) {
    $email = trim($email);
    
    // Простая проверка
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "✓ Email валиден: $email";
    }
    return "✗ Email невалиден: $email";
}

echo validateEmail('user@example.com') . '<br>';
echo validateEmail('user.name@example.co.uk') . '<br>';
echo validateEmail('invalid.email@') . '<br>';
echo validateEmail('no-at-sign.com') . '<br>';

// ===== 4. ПРОВЕРКА ТЕЛЕФОНА =====
echo '<h3>4. Валидация телефона (Россия):</h3>';

function validatePhone($phone) {
    // Удаляем пробелы, дефисы, скобки
    $phone = preg_replace('/[\s\-\(\)]/u', '', $phone);
    
    // Если начинается с +7 или 8
    if (preg_match('/^(\+7|8)\d{10}$/', $phone)) {
        return "✓ Телефон валиден: $phone";
    }
    return "✗ Телефон невалиден: $phone";
}

echo validatePhone('+7 (921) 123-45-67') . '<br>';
echo validatePhone('8 921 123 45 67') . '<br>';
echo validatePhone('+79211234567') . '<br>';
echo validatePhone('123456') . '<br>';

// ===== 5. ПРОВЕРКА ПАРОЛЯ =====
echo '<h3>5. Валидация пароля:</h3>';

function validatePassword($pass, $minLen = 6) {
    $pass = trim($pass);
    $len = mb_strlen($pass, 'UTF-8');
    
    $errors = [];
    
    if ($len < $minLen) {
        $errors[] = "минимум $minLen символов";
    }
    if (!preg_match('/\d/', $pass)) {
        $errors[] = "минимум одна цифра";
    }
    if (!preg_match('/[a-zA-Z]/', $pass)) {
        $errors[] = "минимум одна буква";
    }
    
    if (!empty($errors)) {
        return "✗ Пароль слабый. Требуется: " . implode(', ', $errors);
    }
    return "✓ Пароль надежный";
}

echo validatePassword('pass') . '<br>';
echo validatePassword('password123') . '<br>';
echo validatePassword('Pass123') . '<br>';

// ===== 6. САНИТИЗАЦИЯ ДАННЫХ =====
echo '<h3>6. Очистка вредоносного кода:</h3>';

function sanitizeInput($data) {
    // Удаляем HTML-теги
    $data = strip_tags($data);
    // Экранируем специальные символы
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return trim($data);
}

$dangerous = '<script>alert("hack")</script>Привет';
echo 'Исходные данные: ' . $dangerous . '<br>';
echo 'После санитизации: ' . sanitizeInput($dangerous) . '<br>';

// ===== 7. ПОЛНАЯ ВАЛИДАЦИЯ ФОРМЫ =====
echo '<h3>7. Пример валидации всей формы:</h3>';

$formData = [
    'name' => '  Иван Петров  ',
    'email' => 'ivan@example.com',
    'phone' => '+7 (921) 555-55-55',
    'password' => 'SecurePass123',
    'message' => '<b>Hello</b> world!'
];

echo '<pre>';
echo "Исходные данные:\n";
print_r($formData);
echo "</pre>";

// Валидация
$errors = [];

// Имя
$name = sanitizeInput($formData['name']);
if (!validateName($name)) {
    $errors[] = 'Ошибка в имени';
}

// Email
if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email невалиден';
}

// Телефон
$phone = preg_replace('/[\s\-\(\)]/u', '', $formData['phone']);
if (!preg_match('/^(\+7|8)\d{10}$/', $phone)) {
    $errors[] = 'Телефон невалиден';
}

// Пароль
if (mb_strlen($formData['password'], 'UTF-8') < 6) {
    $errors[] = 'Пароль короткий';
}

// Сообщение
$message = sanitizeInput($formData['message']);

if (empty($errors)) {
    echo '<div style="color: green;"><b>✓ Форма заполнена корректно!</b></div>';
    echo '<pre>';
    echo "Очищенные данные:\n";
    echo "Имя: " . $name . "\n";
    echo "Email: " . $formData['email'] . "\n";
    echo "Телефон: " . $phone . "\n";
    echo "Пароль (хеш): " . sha1($formData['password']) . "\n";
    echo "Сообщение: " . $message . "\n";
    echo '</pre>';
} else {
    echo '<div style="color: red;"><b>✗ Ошибки в форме:</b></div>';
    echo '<ul>';
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo '</ul>';
}

?>
