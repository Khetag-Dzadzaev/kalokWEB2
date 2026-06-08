<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->execute([$id]);
$recipe = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$recipe) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($recipe['title']); ?></title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .container { max-width: 600px; margin: auto; }
        .card { border: 1px solid #ddd; padding: 20px; border-radius: 5px; background: #f9f9f9; }
        .field { margin: 10px 0; }
        .label { font-weight: bold; display: inline-block; width: 180px; }
        .buttons { margin-top: 20px; }
        .btn { display: inline-block; padding: 8px 15px; text-decoration: none; border-radius: 3px; margin-right: 10px; }
        .btn-edit { background: #ffc107; color: black; }
        .btn-back { background: #007bff; color: white; }
    </style>
</head>
<body>
<div class="container">
    <h1>Рецепт: <?php echo htmlspecialchars($recipe['title']); ?></h1>
    
    <div class="card">
        <div class="field">
            <span class="label">ID:</span> <?php echo $recipe['id']; ?>
        </div>
        <div class="field">
            <span class="label">Название:</span> <?php echo htmlspecialchars($recipe['title']); ?>
        </div>
        <div class="field">
            <span class="label">Категория:</span> <?php echo htmlspecialchars($recipe['category']); ?>
        </div>
        <div class="field">
            <span class="label">Время приготовления:</span> <?php echo $recipe['cooking_time']; ?> минут
        </div>
        <div class="field">
            <span class="label">Сложность:</span> <?php echo htmlspecialchars($recipe['difficulty']); ?>
        </div>
        <div class="field">
            <span class="label">Количество ингредиентов:</span> <?php echo $recipe['ingredients_count']; ?>
        </div>
    </div>
    
    <div class="buttons">
        <a href="recipe_form.php?id=<?php echo $recipe['id']; ?>" class="btn btn-edit">Редактировать</a>
        <a href="index.php" class="btn btn-back">← Назад к списку</a>
    </div>
</div>
</body>
</html>