<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/helpers.php';

class HelpersTest extends TestCase {

    public function testLoadRecipesReturnsArray() {
        $recipes = loadRecipes();
        $this->assertIsArray($recipes, 'loadRecipes должен возвращать массив');
    }

    public function testSaveAndLoadRecipe() {
        // Минимальный тест: сохраняем и проверяем, что рецепт добавился
        $title = 'Test Recipe';
        $category = 'Dessert';
        $ingredients = 'Sugar, Milk';
        $description = 'Test description';
        $tags = ['test'];
        $steps = ['Step 1'];
        
        saveRecipe($title, $category, $ingredients, $description, $tags, $steps);
        
        $recipes = loadRecipes();
        $lastRecipe = end($recipes);
        $this->assertEquals($title, $lastRecipe['title']);
    }
}
