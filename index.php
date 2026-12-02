<?php
$page_title = "Home";
include 'includes/header.php';
include 'includes/db_connect.php';

// Fetch 3 featured meals (first 3 from menu)
$featured = $conn->query("SELECT * FROM menu_items ORDER BY id LIMIT 3");
?>

<!-- Hero Banner -->
<section class="hero">
    <div class="hero-content">
        <h1>Welcome to Kigali Flavors</h1>
        <p>Experience the rich taste of Rwanda and beyond. Fresh ingredients, authentic recipes, and warm hospitality await you.</p>
        <a href="menu.php" class="btn">Explore Our Menu</a>
        <a href="reservation.php" class="btn btn-secondary">Book a Table</a>
    </div>
</section>

<!-- Introduction -->
<section class="container">
    <div class="section-title">
        <h2>About Our Restaurant</h2>
    </div>
    <div style="max-width: 800px; margin: 0 auto; text-align: center; font-size: 1.1rem; color: #555;">
        <p>
            Located in the vibrant heart of Kigali, <strong>Kigali Flavors</strong> is a place where traditional Rwandan cuisine 
            meets modern culinary creativity. We source the freshest local ingredients to create memorable dining experiences 
            for families, friends, and visitors from around the world.
        </p>
        <p style="margin-top: 1rem;">
            Whether you are craving grilled tilapia by the lake, classic brochettes, or a refreshing passion fruit juice, 
            our kitchen is ready to delight your taste buds.
        </p>
    </div>
</section>

<!-- Featured Meals -->
<section class="container">
    <div class="section-title">
        <h2>Featured Meals</h2>
    </div>
    <div class="meals-grid">
        <?php if ($featured && $featured->num_rows > 0): ?>
            <?php while ($item = $featured->fetch_assoc()): ?>
                <div class="meal-card">
                    <img src="https://picsum.photos/seed/<?php echo $item['id']; ?>/400/250" 
                         alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                    <div class="content">
                        <span class="category"><?php echo htmlspecialchars($item['category']); ?></span>
                        <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($item['description'], 0, 80)) . '...'; ?></p>
                        <p class="price">RWF <?php echo number_format($item['price'] * 1200, 0); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No featured meals available at the moment.</p>
        <?php endif; ?>
    </div>
    <div class="text-center mt-2">
        <a href="menu.php" class="btn">View Full Menu</a>
    </div>
</section>

<?php
$conn->close();
include 'includes/footer.php';
?>
