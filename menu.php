<?php
$page_title = "Our Menu";
include 'includes/header.php';
include 'includes/db_connect.php';

// Fetch all menu items
$result = $conn->query("SELECT * FROM menu_items ORDER BY category, item_name");

// Get unique categories for filters
$categories = $conn->query("SELECT DISTINCT category FROM menu_items ORDER BY category");
?>

<section class="container">
    <div class="section-title">
        <h2>Our Menu</h2>
        <p style="color: #666; margin-top: 0.5rem;">Discover authentic Rwandan flavors and international favorites</p>
    </div>

    <!-- Search & Filter Controls -->
    <div class="menu-controls">
        <div class="search-box">
            <input type="text" id="menuSearch" placeholder="Search menu items...">
        </div>
        <div class="category-filters">
            <button class="filter-btn active" data-category="all">All</button>
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <button class="filter-btn" data-category="<?php echo strtolower(htmlspecialchars($cat['category'])); ?>">
                    <?php echo htmlspecialchars($cat['category']); ?>
                </button>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Menu Grid -->
    <div class="menu-grid" id="menuGrid">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($item = $result->fetch_assoc()): ?>
                <div class="meal-card menu-item"
                     data-name="<?php echo htmlspecialchars($item['item_name']); ?>"
                     data-category="<?php echo strtolower(htmlspecialchars($item['category'])); ?>"
                     data-description="<?php echo htmlspecialchars($item['description']); ?>">
                    <img src="https://picsum.photos/seed/menu<?php echo $item['id']; ?>/400/250" 
                         alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                    <div class="content">
                        <span class="category"><?php echo htmlspecialchars($item['category']); ?></span>
                        <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                        <p class="price">RWF <?php echo number_format($item['price'] * 1200, 0); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No menu items found. Please check the database.</p>
        <?php endif; ?>
        <div id="noResults" class="no-results" style="display: none;">
            <h3>No items match your search</h3>
            <p>Try a different keyword or category.</p>
        </div>
    </div>
</section>

<?php
$conn->close();
include 'includes/footer.php';
?>
