<?php
include "connectdb.php";

$recipe_id = $_GET['id'] ?? 0;
$recipe = [];

if ($recipe_id) {
    $stmt = $conn->prepare("SELECT * FROM recipes WHERE recipe_id = ?");
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $recipe = $result->fetch_assoc();
    $stmt->close();
}

$conn->close();
?>

<div id="admin_edit_<?php echo $row['recipe_id']; ?>" class="admin-modal">
    <div class="admin-modal-content">
        <span class="admin-modal-close" onclick="closeAdminModal('admin_edit_<?php echo $row['recipe_id']; ?>')">&times;</span>
        <h2>Edit Recipe</h2>
        
        <form method="POST" action="admin_edit.php" enctype="multipart/form-data">
            <input type="hidden" name="recipe_id" value="<?php echo $row['recipe_id']; ?>">

            <div class="admin-form-group">
                <label>Title</label>
                <input type="text" name="recipe_title" value="<?php echo $row['recipe_title']; ?>">
            </div>
            
            <div class="admin-form-group">
                <label>Description</label>
                <input type="text" name="recipe_description" value="<?php echo $row['recipe_description']; ?>">
            </div>

            <div class="admin-form-group">
                <label>Ingredients</label>
                <textarea name="ingredients"><?php echo $row['ingredients']; ?></textarea>
            </div>

            <div class="admin-form-group">
                <label>Instructions</label>
                <textarea name="instructions"><?php echo $row['instructions']; ?></textarea>
            </div>

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label>Cuisine Type</label>
                    <input type="text" name="cuisine_type" value="<?php echo $row['cuisine_type']; ?>">
                </div>

                <div class="admin-form-group">
                    <label>Dietary Preference</label>
                    <select name="dietary_preference" id="dietary">
                        <option value="Non-Vegetarian" <?php if ($row['dietary_preference'] == 'Non-Vegetarian') echo 'selected'; ?>>Non-Vegetarian</option>
                        <option value="Vegetarian" <?php if ($row['dietary_preference'] == 'Vegetarian') echo 'selected'; ?>>Vegetarian</option>
                        <option value="Vegan" <?php if ($row['dietary_preference'] == 'Vegan') echo 'selected'; ?>>Vegan</option>
                        <option value="Gluten-Free" <?php if ($row['dietary_preference'] == 'Gluten-Free') echo 'selected'; ?>>Gluten-Free</option>
                        <option value="Dairy-Free" <?php if ($row['dietary_preference'] == 'Dairy-Free') echo 'selected'; ?>>Dairy-Free</option>
                        <option value="Keto" <?php if ($row['dietary_preference'] == 'Keto') echo 'selected'; ?>>Keto</option>
                        <option value="Halal" <?php if ($row['dietary_preference'] == 'Halal') echo 'selected'; ?>>Halal</option>
                    </select>
                </div>
            </div>

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label>Difficulty</label>
                    <select name="difficulty">
                        <option value="Easy" <?php echo ($row['difficulty'] == 'Easy') ? 'selected' : ''; ?>>Easy</option>
                        <option value="Medium" <?php echo ($row['difficulty'] == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                        <option value="Hard" <?php echo ($row['difficulty'] == 'Hard') ? 'selected' : ''; ?>>Hard</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label>New Image</label>
                    <input type="file" name="recipe_image">
                </div>
            </div>

            <div class="admin-form-group">
                <label>Current Image</label>
                <input type="text" name="current_image" value="<?php echo $row['recipe_image']; ?>" readonly>
            </div>

            <div class="admin-form-group">
                <label>Video URL</label>
                <input type="url" name="recipe_video" value="<?php echo $row['recipe_video']; ?>">
            </div>

            <div class="admin-modal-actions">
                <button type="button" class="admin-button admin-button-secondary" onclick="closeAdminModal('admin_edit_<?php echo $row['recipe_id']; ?>')">Cancel</button>
                <button type="submit" name="update_recipe" class="admin-button admin-button-primary">Update Recipe</button>
            </div>
        </form>
    </div>
</div>


<div id="admin_delete_<?php echo $row['recipe_id']; ?>" class="admin-modal">
    <div class="admin-modal-content admin-delete-modal">
        <span class="admin-modal-close" onclick="closeAdminModal('admin_delete_<?php echo $row['recipe_id']; ?>')">&times;</span>
        <h2>Delete Recipe</h2>
        
        <div class="admin-delete-content">
            <p>Are you sure you want to delete this recipe?</p>
            <div class="admin-delete-preview">"<?php echo substr($row['recipe_title'], 0, 50); ?>"</div>
        </div>

        <div class="admin-modal-actions">
            <button type="button" class="admin-button admin-button-secondary" onclick="closeAdminModal('admin_delete_<?php echo $row['recipe_id']; ?>')">Cancel</button>
            <a href="admin_delete.php?id=<?php echo $row['recipe_id']; ?>" class="admin-button admin-button-danger">Delete</a>
        </div>
    </div>
</div>

