<?php
declare(strict_types=1);

// Створює базу coffee.sqlite зі схеми та наповнює її товарами.
// Запуск: php backend/database/seed.php

$dbFile = __DIR__ . '/coffee.sqlite';
if (file_exists($dbFile)) {
    unlink($dbFile);
}

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

$products = [
    ['Еспресо',             'Кава',    55,  '40 мл',    'images/espresso.jpg',   'Насичений шот із щільною золотистою пінкою.'],
    ['Американо',           'Кава',    65,  '250 мл',   'images/americano.jpg',  'М’яка чорна кава для неквапливого ранку.'],
    ['Капучино',            'Кава',    85,  '250 мл',   'images/cappuccino.jpg', 'Еспресо, оксамитове молоко та лате-арт.'],
    ['Лате',                'Кава',    95,  '350 мл',   'images/latte.jpg',      'Ніжні шари молока, кави та пишної піни.'],
    ['Зелений чай',         'Чай',     70,  '300 мл',   'images/green-tea.jpg',  'Листовий чай зі свіжим легким ароматом.'],
    ['Круасан класичний',   'Випічка', 85,  '1 шт.',    'images/croissant.jpg',  'Хрусткий листковий круасан на вершковому маслі.'],
    ['Печиво з шоколадом',  'Випічка', 65,  '1 шт.',    'images/cookies.jpg',    'Тепле печиво зі шматочками темного шоколаду.'],
    ['Чізкейк з ягодами',   'Десерти', 165, '1 порція', 'images/cheesecake.jpg', 'Вершковий чізкейк із лохиною та полуничним соусом.'],
];

$pdo->beginTransaction();

$insertCategory = $pdo->prepare('INSERT OR IGNORE INTO categories (name) VALUES (?)');
$categoryId     = $pdo->prepare('SELECT id FROM categories WHERE name = ?');
$insertProduct  = $pdo->prepare(
    'INSERT INTO products (name, category_id, price, volume, image, description)
     VALUES (?, ?, ?, ?, ?, ?)'
);

foreach ($products as [$name, $category, $price, $volume, $image, $description]) {
    $insertCategory->execute([$category]);
    $categoryId->execute([$category]);
    $insertProduct->execute([$name, $categoryId->fetchColumn(), $price, $volume, $image, $description]);
}

$pdo->commit();

$count = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
echo "Базу створено: {$dbFile}\nТоварів: {$count}\n";
