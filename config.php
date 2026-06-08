<?php
try {
    $pdo = new PDO('sqlite:recipes.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS recipes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            category TEXT NOT NULL,
            cooking_time INTEGER NOT NULL,
            difficulty TEXT NOT NULL CHECK(difficulty IN ('легко', 'средне', 'сложно')),
            ingredients_count INTEGER NOT NULL
        )
    ");
    
    $check = $pdo->query("SELECT COUNT(*) FROM recipes")->fetchColumn();
    
    if ($check == 0) {
        $pdo->exec("
            INSERT INTO recipes (title, category, cooking_time, difficulty, ingredients_count) VALUES
            ('Борщ классический', 'Супы', 120, 'сложно', 15),
            ('Цезарь с курицей', 'Салаты', 30, 'средне', 8),
            ('Оливье', 'Салаты', 60, 'средне', 10),
            ('Сырники', 'Десерты', 20, 'легко', 5),
            ('Пицца Маргарита', 'Выпечка', 90, 'сложно', 9),
            ('Греческий салат', 'Салаты', 15, 'легко', 7),
            ('Куриный суп с лапшой', 'Супы', 45, 'средне', 8),
            ('Шарлотка', 'Десерты', 60, 'легко', 6),
            ('Лагман', 'Горячие блюда', 150, 'сложно', 14),
            ('Бутерброд с авокадо', 'Завтраки', 10, 'легко', 4)
        ");
    }
} catch (PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
?>