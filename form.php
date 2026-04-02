<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Получаем и очищаем данные из формы
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    
    echo "<h1>Дякую за відправку форми!</h1>";
    echo "<p>Ваше ім'я: $name</p>";
    echo "<p>Ваш Email: $email</p>";
    echo '<br><a href="index.html">Повернутися назад</a>';
} else {
    echo "<h1>Помилка!</h1>";
    echo "<p>Дані не були надіслані методом POST.</p>";
}
?>
