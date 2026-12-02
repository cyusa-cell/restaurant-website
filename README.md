# Kigali Flavors Restaurant Website
**Dynamic Five-Page Website Project**  
Course technologies: HTML, CSS, JavaScript, PHP and MySQL  
Total marks: 30

---

## Project Overview

This is a complete solution for the restaurant website assignment.  
The website is **dynamic**: menu items, reservations and contact messages are stored and retrieved from a MySQL database using PHP.

### Pages
1. **Home** (`index.php`) – Banner, introduction, featured meals
2. **Our Menu** (`menu.php`) – Dynamic menu from database + JavaScript search & category filter
3. **About Us** (`about.php`) – History, mission, vision, services, opening hours
4. **Table Reservation** (`reservation.php`) – Form with validation + saves to MySQL
5. **Contact Us** (`contact.php`) – Contact info + form that saves messages to MySQL

---

## How to Set Up and Run (Step-by-Step)

### Step 1: Install XAMPP
1. Download and install **XAMPP** from https://www.apachefriends.org/
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.

### Step 2: Place the Project Folder
1. Copy the entire `restaurant_website` folder into:
   ```
   C:\xampp\htdocs\          (Windows)
   /opt/lampp/htdocs/        (Linux)
   /Applications/XAMPP/htdocs/  (Mac)
   ```

### Step 3: Create the Database
1. Open your browser and go to: **http://localhost/phpmyadmin**
2. Click **New** → Database name: `restaurant_db` → Create
3. Select the `restaurant_db` database
4. Go to the **Import** tab
5. Choose the file: `database/restaurant_db.sql`
6. Click **Go**

   *(Alternatively you can open the SQL file and run all the commands in the SQL tab.)*

### Step 4: Check Database Connection
Open `includes/db_connect.php`.  
By default it uses:
- Host: `localhost`
- Username: `root`
- Password: `` (empty – standard for XAMPP)

If you set a MySQL password, update it in that file.

### Step 5: Run the Website
Open your browser and visit:

```
http://localhost/restaurant_website/
```

or

```
http://localhost/restaurant_website/index.php
```

---

## Folder Structure

```
restaurant_website/
├── index.php
├── menu.php
├── about.php
├── reservation.php
├── contact.php
├── css/
│   └── style.css
├── js/
│   └── script.js
├── images/               ← (optional – currently using online placeholders)
├── includes/
│   ├── db_connect.php
│   ├── header.php
│   └── footer.php
└── database/
    └── restaurant_db.sql
```

---

## Features Implemented

| Requirement                        | Status | Notes |
|------------------------------------|--------|-------|
| 5 pages as specified               | ✅     | All pages present |
| Menu retrieved from MySQL          | ✅     | Dynamic query in menu.php & index.php |
| At least 8 menu items              | ✅     | 12 sample items included |
| Categories + JavaScript filter     | ✅     | Search + category buttons |
| Reservation form → MySQL           | ✅     | With PHP + JS validation |
| Contact form → MySQL               | ✅     | With confirmation message |
| Responsive design                  | ✅     | Mobile-friendly CSS |
| Form validation (JS + PHP)         | ✅     | Client-side + server-side |
| Prepared statements                | ✅     | Secure against SQL injection |

---

## Notes for Submission / Demo

- The project uses **prepared statements** for security (good practice).
- Images currently use online placeholders (picsum.photos / Unsplash) so the site works immediately without downloading images.
- If your teacher requires local images, place them in the `images/` folder and update the `src` attributes.
- Prices are shown in RWF (Rwandan Francs) by multiplying the sample USD prices by ~1200 for realism.

---

## Testing Checklist

- [ ] Home page loads and shows 3 featured meals from database
- [ ] Menu page shows all items and filter/search works
- [ ] Reservation form validates and inserts into `reservations` table
- [ ] Contact form validates and inserts into `messages` table
- [ ] Check phpMyAdmin → tables have new records after form submissions
- [ ] Website looks good on mobile (responsive)

Good luck with your project!
