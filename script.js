// ============================================
// Kigali Flavors Restaurant - Main JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ----- Mobile Navigation Toggle -----
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', function () {
            navLinks.classList.toggle('active');
        });
    }

    // ----- Menu Search & Category Filter -----
    const searchInput = document.getElementById('menuSearch');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const menuCards = document.querySelectorAll('.menu-item');
    const noResults = document.getElementById('noResults');

    function filterMenu() {
        const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const activeCategory = document.querySelector('.filter-btn.active')?.dataset.category || 'all';
        let visibleCount = 0;

        menuCards.forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const category = card.dataset.category.toLowerCase();
            const description = card.dataset.description.toLowerCase();

            const matchesSearch = name.includes(searchTerm) || description.includes(searchTerm);
            const matchesCategory = activeCategory === 'all' || category === activeCategory;

            if (matchesSearch && matchesCategory) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (noResults) {
            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterMenu);
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterMenu();
        });
    });

    // ----- Client-side Form Validation -----
    const reservationForm = document.getElementById('reservationForm');
    const contactForm = document.getElementById('contactForm');

    function showError(input, message) {
        const formGroup = input.closest('.form-group');
        formGroup.classList.add('error');
        const errorEl = formGroup.querySelector('.error-message');
        if (errorEl) errorEl.textContent = message;
    }

    function clearError(input) {
        const formGroup = input.closest('.form-group');
        formGroup.classList.remove('error');
    }

    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    function validatePhone(phone) {
        // Accepts numbers with optional +, spaces, dashes (at least 9 digits)
        const digits = phone.replace(/\D/g, '');
        return digits.length >= 9 && digits.length <= 15;
    }

    if (reservationForm) {
        reservationForm.addEventListener('submit', function (e) {
            let isValid = true;

            const name = document.getElementById('customer_name');
            const email = document.getElementById('email');
            const phone = document.getElementById('phone');
            const date = document.getElementById('reservation_date');
            const time = document.getElementById('reservation_time');
            const guests = document.getElementById('guests');

            // Clear previous errors
            [name, email, phone, date, time, guests].forEach(clearError);

            if (!name.value.trim() || name.value.trim().length < 2) {
                showError(name, 'Please enter your full name (at least 2 characters).');
                isValid = false;
            }

            if (!email.value.trim() || !validateEmail(email.value.trim())) {
                showError(email, 'Please enter a valid email address.');
                isValid = false;
            }

            if (!phone.value.trim() || !validatePhone(phone.value.trim())) {
                showError(phone, 'Please enter a valid phone number (9-15 digits).');
                isValid = false;
            }

            if (!date.value) {
                showError(date, 'Please select a reservation date.');
                isValid = false;
            } else {
                const selectedDate = new Date(date.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                if (selectedDate < today) {
                    showError(date, 'Reservation date cannot be in the past.');
                    isValid = false;
                }
            }

            if (!time.value) {
                showError(time, 'Please select a reservation time.');
                isValid = false;
            }

            if (!guests.value || parseInt(guests.value) < 1 || parseInt(guests.value) > 20) {
                showError(guests, 'Number of guests must be between 1 and 20.');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            let isValid = true;

            const name = document.getElementById('customer_name');
            const email = document.getElementById('email');
            const subject = document.getElementById('subject');
            const message = document.getElementById('message');

            [name, email, subject, message].forEach(clearError);

            if (!name.value.trim() || name.value.trim().length < 2) {
                showError(name, 'Please enter your full name.');
                isValid = false;
            }

            if (!email.value.trim() || !validateEmail(email.value.trim())) {
                showError(email, 'Please enter a valid email address.');
                isValid = false;
            }

            if (!subject.value.trim() || subject.value.trim().length < 3) {
                showError(subject, 'Please enter a subject (at least 3 characters).');
                isValid = false;
            }

            if (!message.value.trim() || message.value.trim().length < 10) {
                showError(message, 'Please enter a message (at least 10 characters).');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    // Set minimum date for reservation to today
    const dateInput = document.getElementById('reservation_date');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    }
});
