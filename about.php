<?php
$page_title = "About Us";
include 'includes/header.php';
?>

<section class="container">
    <div class="section-title">
        <h2>About Kigali Flavors</h2>
    </div>

    <div class="about-content">
        <div class="about-image">
            <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600" 
                 alt="Restaurant interior">
        </div>
        <div>
            <h3>Our Story</h3>
            <p style="margin-bottom: 1rem; color: #555;">
                Founded in 2018 in the heart of Kigali, <strong>Kigali Flavors</strong> began as a small family kitchen 
                with a big dream: to share the authentic tastes of Rwanda with locals and visitors alike. 
                What started with a few tables and traditional recipes has grown into one of the city’s 
                most loved dining destinations.
            </p>
            <p style="color: #555;">
                We believe that food is a celebration of culture, community, and hospitality. Every dish 
                we serve is prepared with care, using locally sourced ingredients from Rwandan farmers 
                and producers whenever possible.
            </p>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="mission-vision">
        <div class="mv-card">
            <h3><i class="fas fa-bullseye" style="color: var(--primary);"></i> Our Mission</h3>
            <p>
                To provide exceptional dining experiences that showcase the richness of Rwandan cuisine 
                while creating a warm, welcoming space for every guest who walks through our doors.
            </p>
        </div>
        <div class="mv-card">
            <h3><i class="fas fa-eye" style="color: var(--primary);"></i> Our Vision</h3>
            <p>
                To become the leading restaurant in East Africa known for authentic flavors, sustainable 
                practices, and outstanding hospitality that makes every customer feel at home.
            </p>
        </div>
    </div>

    <!-- Services -->
    <div class="mt-2">
        <div class="section-title">
            <h2>Our Services</h2>
        </div>
        <div class="meals-grid">
            <div class="meal-card">
                <div class="content" style="text-align: center; padding: 2rem;">
                    <i class="fas fa-utensils" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 1rem;"></i>
                    <h3>Dine-In</h3>
                    <p>Comfortable indoor and outdoor seating for families, couples, and groups.</p>
                </div>
            </div>
            <div class="meal-card">
                <div class="content" style="text-align: center; padding: 2rem;">
                    <i class="fas fa-calendar-check" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 1rem;"></i>
                    <h3>Table Reservations</h3>
                    <p>Book your table online easily and enjoy a guaranteed seat.</p>
                </div>
            </div>
            <div class="meal-card">
                <div class="content" style="text-align: center; padding: 2rem;">
                    <i class="fas fa-birthday-cake" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 1rem;"></i>
                    <h3>Private Events</h3>
                    <p>Host birthdays, meetings, and celebrations in our private area.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Opening Hours -->
    <div class="mt-2">
        <div class="section-title">
            <h2>Opening Hours</h2>
        </div>
        <table class="hours-table" style="max-width: 500px; margin: 0 auto;">
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Hours</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Monday – Friday</td>
                    <td>11:00 AM – 10:00 PM</td>
                </tr>
                <tr>
                    <td>Saturday</td>
                    <td>10:00 AM – 11:00 PM</td>
                </tr>
                <tr>
                    <td>Sunday</td>
                    <td>10:00 AM – 11:00 PM</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
