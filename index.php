<?php
require_once 'config.php';

$fastestStmt = $pdo->query("SELECT * FROM recipes ORDER BY cooking_time ASC LIMIT 1");
$fastestRecipe = $fastestStmt->fetch(PDO::FETCH_ASSOC);

$hardStmt = $pdo->query("SELECT * FROM recipes WHERE difficulty = 'сложно'");
$hardRecipes = $hardStmt->fetchAll(PDO::FETCH_ASSOC);

$allRecipesStmt = $pdo->query("SELECT * FROM recipes ORDER BY id DESC");
$allRecipes = $allRecipesStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Кулинарные рецепты</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .container { max-width: 1200px; margin: auto; }
        .recipe-list { margin-top: 20px; }
        .recipe-item { border: 1px solid #ddd; padding: 10px; margin: 5px 0; }
        .btn { display: inline-block; padding: 5px 10px; margin: 2px; text-decoration: none; background: #007bff; color: white; border-radius: 3px; }
        .btn-danger { background: #dc3545; }
        .btn-warning { background: #ffc107; color: black; }
        .btn-success { background: #28a745; }
        .queries { background: #f0f0f0; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .query-result { margin: 10px 0; }
        hr { margin: 20px 0; }
    </style>
</head>
<body>
<div class="container">
    <h1>Кулинарные рецепты</h1>
    
    <div class="queries">
        <h2>Результаты запросов</h2>
        
        <div class="query-result">
            <h3>Самый быстрый рецепт:</h3>
            <?php if ($fastestRecipe): ?>
                <strong><?php echo htmlspecialchars($fastestRecipe['title']); ?></strong><br>
                Время приготовления: <?php echo $fastestRecipe['cooking_time']; ?> мин<br>
                Категория: <?php echo htmlspecialchars($fastestRecipe['category']); ?>
            <?php else: ?>
                Нет данных
            <?php endif; ?>
        </div>
        
        <div class="query-result">
            <h3>Рецепты со сложностью "сложно":</h3>
            <?php if (count($hardRecipes) > 0): ?>
                <ul>
                <?php foreach ($hardRecipes as $recipe): ?>
                    <li><?php echo htmlspecialchars($recipe['title']); ?> (<?php echo $recipe['cooking_time']; ?> мин)</li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                Нет сложных рецептов
            <?php endif; ?>
        </div>
    </div>
    
    <a href="recipe_form.php" class="btn btn-success">Добавить новый рецепт</a>
    
    <div class="recipe-list">
        <h2>Список всех рецептов</h2>
        <?php foreach ($allRecipes as $recipe): ?>
            <div class="recipe-item">
                <strong><?php echo htmlspecialchars($recipe['title']); ?></strong><br>
                Категория: <?php echo htmlspecialchars($recipe['category']); ?> | 
                Время: <?php echo $recipe['cooking_time']; ?> мин | 
                Сложность: <?php echo htmlspecialchars($recipe['difficulty']); ?> | 
                Ингредиентов: <?php echo $recipe['ingredients_count']; ?>
                <div style="margin-top: 5px;">
                    <a href="recipe_view.php?id=<?php echo $recipe['id']; ?>" class="btn">Просмотр</a>
                    <a href="recipe_form.php?id=<?php echo $recipe['id']; ?>" class="btn btn-warning">Редактировать</a>
                    <a href="delete_recipe.php?id=<?php echo $recipe['id']; ?>" class="btn btn-danger" onclick="return confirm('Удалить рецепт?')">Удалить</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>