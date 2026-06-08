<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $id > 0;
$recipe = ['title' => '', 'category' => '', 'cooking_time' => 30, 'difficulty' => 'средне', 'ingredients_count' => 5];

if ($isEdit) {
    $stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
    $stmt->execute([$id]);
    $recipe = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$recipe) {
        header('Location: index.php');
        exit;
    }
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $cooking_time = (int)$_POST['cooking_time'];
    $difficulty = $_POST['difficulty'];
    $ingredients_count = (int)$_POST['ingredients_count'];
    
    if (empty($title) || empty($category) || $cooking_time <= 0 || $ingredients_count <= 0) {
        $message = 'Заполните все поля корректно!';
    } else {
        try {
            if ($isEdit) {
                $sql = "UPDATE recipes SET title=?, category=?, cooking_time=?, difficulty=?, ingredients_count=? WHERE id=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$title, $category, $cooking_time, $difficulty, $ingredients_count, $id]);
                $message = 'Рецепт обновлён!';
            } else {
                $sql = "INSERT INTO recipes (title, category, cooking_time, difficulty, ingredients_count) VALUES (?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$title, $category, $cooking_time, $difficulty, $ingredients_count]);
                $message = 'Рецепт добавлен!';
            }
            // Перенаправление через 2 секунды
            header("refresh:2;url=index.php");
        } catch (PDOException $e) {
            $message = 'Ошибка: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo $isEdit ? 'Редактирование' : 'Добавление'; ?> рецепта</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .container { max-width: 500px; margin: auto; }
        label { display: block; margin: 10px 0 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-bottom: 10px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .message { padding: 10px; margin: 10px 0; background: #d4edda; color: #155724; border-radius: 4px; }
        .back { margin-top: 20px; display: inline-block; }
    </style>
</head>
<body>
<div class="container">
    <h1><?php echo $isEdit ? 'Редактирование рецепта' : 'Добавление нового рецепта'; ?></h1>
    
    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <label>Название рецепта:</label>
        <input type="text" name="title" required value="<?php echo htmlspecialchars($recipe['title']); ?>">
        
        <label>Категория:</label>
        <input type="text" name="category" required value="<?php echo htmlspecialchars($recipe['category']); ?>" placeholder="Например: Супы, Салаты, Десерты">
        
        <label>Время приготовления (мин):</label>
        <input type="number" name="cooking_time" required min="1" value="<?php echo $recipe['cooking_time']; ?>">
        
        <label>Сложность:</label>
        <select name="difficulty">
            <option value="легко" <?php echo $recipe['difficulty'] == 'легко' ? 'selected' : ''; ?>>Легко</option>
            <option value="средне" <?php echo $recipe['difficulty'] == 'средне' ? 'selected' : ''; ?>>Средне</option>
            <option value="сложно" <?php echo $recipe['difficulty'] == 'сложно' ? 'selected' : ''; ?>>Сложно</option>
        </select>
        
        <label>Количество ингредиентов:</label>
        <input type="number" name="ingredients_count" required min="1" value="<?php echo $recipe['ingredients_count']; ?>">
        
        <button type="submit"><?php echo $isEdit ? 'Обновить' : 'Добавить'; ?></button>
    </form>
    
    <a href="index.php" class="back">← Назад к списку</a>
</div>
</body>
</html>