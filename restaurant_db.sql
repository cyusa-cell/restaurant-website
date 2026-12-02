-- Restaurant Database Setup
-- Database: restaurant_db

CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

-- Table: menu_items
CREATE TABLE IF NOT EXISTS menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255)
);

-- Table: reservations
CREATE TABLE IF NOT EXISTS reservations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    guests INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: messages
CREATE TABLE IF NOT EXISTS messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Menu Items (at least 8)
INSERT INTO menu_items (item_name, category, description, price, image) VALUES
('Grilled Tilapia', 'Main Course', 'Fresh tilapia grilled with local spices, served with ugali and steamed vegetables.', 12.50, 'tilapia.jpg'),
('Beef Brochettes', 'Main Course', 'Tender beef skewers marinated in Rwandan herbs, served with peanut sauce.', 14.00, 'brochettes.jpg'),
('Chicken Stew', 'Main Course', 'Slow-cooked chicken in a rich tomato and peanut stew, served with rice.', 11.00, 'chicken_stew.jpg'),
('Isombe', 'Side Dish', 'Traditional Rwandan dish of cassava leaves cooked with peanut butter and palm oil.', 6.50, 'isombe.jpg'),
('Ugali', 'Side Dish', 'Staple maize meal porridge, perfect accompaniment to stews and grilled meats.', 3.00, 'ugali.jpg'),
('Matoke', 'Side Dish', 'Steamed green bananas cooked in a savory sauce with onions and tomatoes.', 5.50, 'matoke.jpg'),
('Fresh Fruit Salad', 'Dessert', 'Seasonal tropical fruits including pineapple, mango, passion fruit and banana.', 5.00, 'fruit_salad.jpg'),
('Icyayi (Milk Tea)', 'Beverage', 'Traditional Rwandan milk tea sweetened and spiced lightly.', 2.50, 'tea.jpg'),
('Passion Fruit Juice', 'Beverage', 'Freshly squeezed passion fruit juice, refreshing and tangy.', 3.50, 'juice.jpg'),
('Chocolate Cake', 'Dessert', 'Rich chocolate cake with a smooth ganache topping.', 6.00, 'cake.jpg'),
('Vegetable Spring Rolls', 'Appetizer', 'Crispy rolls filled with fresh mixed vegetables and served with chili sauce.', 7.00, 'spring_rolls.jpg'),
('Sambaza', 'Appetizer', 'Small lake fish deep-fried until crispy, a popular Rwandan snack.', 8.50, 'sambaza.jpg');
