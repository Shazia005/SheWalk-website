<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SheWalk | Step Into Elegance</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* This ensures smooth fading when shoes disappear or appear */
        .product-card {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
    </style>
</head>
<body>

    <header>
        <a href="#" class="logo">SheWalk</a>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="collection.php">Collection</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>
 
    <section class="collection-header">
        <h1>The Collection</h1>
        <p>Hand-crafted elegance for every occasion.</p>
    </section>

    <div class="container">
        <!-- FIXED: Added data-filter attributes to your labels -->
        <div class="filter-bar">
            <a href="#" class="active" data-filter="all">All</a>
            <a href="#" data-filter="stilettos">Stilettos</a>
            <a href="#" data-filter="bridal">Bridal</a>
            <a href="#" data-filter="classic">Classic</a>
        </div>

        <div class="product-grid">
            <!-- ================= ORIGINAL 10 HEELS WITH CART FUNCTIONALITY ================= -->
            <div class="product-card stilettos">
                <img src="shoe1.jpg" alt="Heel 1">
                <h3>Bigtree High Heels</h3>
                <p class="price">$120.00</p>
                <button class="add-to-cart" onclick="addToCart('Bigtree High Heels', 120.00)">Add to Cart</button>
            </div>

            <div class="product-card bridal">
                <img src="shoe2.jpg" alt="Heel 2">
                <h3>Sparkle Sequins</h3>
                <p class="price">$150.00</p>
                <button class="add-to-cart" onclick="addToCart('Sparkle Sequins', 150.00)">Add to Cart</button>
            </div>

            <div class="product-card classic">
                <img src="shoe3.jpg" alt="Heel 3">
                <h3>Burgundy Thick Heels</h3>
                <p class="price">$140.00</p>
                <button class="add-to-cart" onclick="addToCart('Burgundy Thick Heels', 140.00)">Add to Cart</button>
            </div>

            <div class="product-card classic">
                <img src="shoe4.jpg" alt="Heel 4">
                <h3>Classic Black Slingback</h3>
                <p class="price">$135.00</p>
                <button class="add-to-cart" onclick="addToCart('Classic Black Slingback', 135.00)">Add to Cart</button>
            </div>

            <div class="product-card bridal">
                <img src="shoe5.jpg" alt="Heel 5">
                <h3>Golden Glamour</h3>
                <p class="price">$160.00</p>
                <button class="add-to-cart" onclick="addToCart('Golden Glamour', 160.00)">Add to Cart</button>
            </div>

            <div class="product-card stilettos">
                <img src="shoe6.jpg" alt="Heel 6">
                <h3>Midnight Suede</h3>
                <p class="price">$125.00</p>
                <button class="add-to-cart" onclick="addToCart('Midnight Suede', 125.00)">Add to Cart</button>
            </div>

            <div class="product-card classic">
                <img src="shoe7.jpg" alt="Heel 7">
                <h3>Ruby Red Pumps</h3>
                <p class="price">$145.00</p>
                <button class="add-to-cart" onclick="addToCart('Ruby Red Pumps', 145.00)">Add to Cart</button>
            </div>

            <div class="product-card stilettos">
                <img src="shoe8.jpg" alt="Heel 8">
                <h3>Silver Satin Stiletto</h3>
                <p class="price">$155.00</p>
                <button class="add-to-cart" onclick="addToCart('Silver Satin Stiletto', 155.00)">Add to Cart</button>
            </div>

            <div class="product-card classic">
                <img src="shoe9.jpg" alt="Heel 9">
                <h3>Nude Pointed Toe</h3>
                <p class="price">$110.00</p>
                <button class="add-to-cart" onclick="addToCart('Nude Pointed Toe', 110.00)">Add to Cart</button>
            </div>

            <div class="product-card bridal">
                <img src="shoe10.jpg" alt="Heel 10">
                <h3>Emerald Evening Heel</h3>
                <p class="price">$170.00</p>
                <button class="add-to-cart" onclick="addToCart('Emerald Evening Heel', 170.00)">Add to Cart</button>
            </div>

            <!-- ================= ADDED BRIDAL IMAGES WITH MATCHING BUTTONS ================= -->
            <div class="product-card bridal">
                <img src="bridal1.jpg" alt="Aura Ivory Stiletto">
                <h3>Aura Ivory Stiletto</h3>
                <p class="price">$180.00</p>
                <button class="add-to-cart" onclick="addToCart('Aura Ivory Stiletto', 180.00)">Add to Cart</button>
            </div>

            <div class="product-card bridal">
                <img src="bridal2.jpg" alt="Seraphina Pearl Pump">
                <h3>Seraphina Pearl Pump</h3>
                <p class="price">$210.00</p>
                <button class="add-to-cart" onclick="addToCart('Seraphina Pearl Pump', 210.00)">Add to Cart</button>
            </div>

            <div class="product-card bridal">
                <img src="bridal3.jpg" alt="Majesty Lace Heel">
                <h3>Majesty Lace Heel</h3>
                <p class="price">$195.00</p>
                <button class="add-to-cart" onclick="addToCart('Majesty Lace Heel', 195.00)">Add to Cart</button>
            </div>

            <div class="product-card bridal">
                <img src="bridal4.jpg" alt="Eternal Gold Blossom">
                <h3>Eternal Gold Blossom</h3>
                <p class="price">$240.00</p>
                <button class="add-to-cart" onclick="addToCart('Eternal Gold Blossom', 240.00)">Add to Cart</button>
            </div>

            <div class="product-card bridal">
                <img src="bridal5.jpg" alt="Celestial Crystal Strap">
                <h3>Celestial Crystal Strap</h3>
                <p class="price">$225.00</p>
                <button class="add-to-cart" onclick="addToCart('Celestial Crystal Strap', 225.00)">Add to Cart</button>
            </div>
        </div>

        <section class="newsletter-section">
            <div class="newsletter-card">
                <div class="newsletter-decorator">
                    <span class="line"></span>
                    <span class="star">★</span>
                    <span class="line"></span>
                </div>
                
                <h2 class="newsletter-title">Join Our Circle</h2>
                <p class="newsletter-subtitle">
                    Subscribe to receive exclusive access to new collections, special offers, and styling inspiration
                </p>

                <form action="#" class="newsletter-form">
                    <input type="email" placeholder="Enter Your Email" class="email-input" required>
                    <button type="submit" class="subscribe-btn">Subscribe</button>
                </form>
            </div>
        </section>

        <footer class="main-footer">
            <div class="footer-container">
                <div class="footer-column branding">
                    <h2 class="footer-logo">SheWalk</h2>
                    <p>Luxury women's heels crafted with precision and passion. Each pair is designed to elevate your style and confidence.</p>
                </div>

                <div class="footer-column">
                    <h3>QUICK LINKS</h3>
                    <ul>
                        <li><a href="#">Shop Collection</a></li>
                        <li><a href="#">Our Story</a></li>
                        <li><a href="#">Contact Us</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3>CUSTOMER SERVICE</h3>
                    <ul>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">Size Guide</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-container" style="justify-content: center; padding-top: 0;">
                <div class="footer-bottom">
                    <p>&copy; 2026 SheWalk. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div> <!-- FIXED: Closed your main container div accurately here -->

    <!-- ================= SHOPPING CART SIDEBAR & FLOATING BUTTON MARKUP LAYER ================= -->
    <div onclick="openCartSidebar()" class="floating-cart-trigger">
        <span>🛒<span id="cart-count">0</span></span>
    </div>

    <div id="cart-sidebar">
        <div>
            <div class="cart-sidebar-header">
                <h2>Your Cart</h2>
                <button onclick="closeCartSidebar()" class="cart-sidebar-close">✕</button>
            </div>
            
            <!-- Cart Items List injection area wrapper -->
            <div id="cart-items"></div>
        </div>

        <!-- Summary Box & Dynamic Checkout Link -->
        <div class="cart-sidebar-footer">
            <div class="cart-total-row">
                <span>Total:</span>
                <span>$<span id="cart-total">0.00</span></span>
            </div>
            <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
        </div>
    </div>

    <!-- Product Filtering and Shopping Cart Logic Engines -->
    <script>
    // --- 1. Product Filtering Logic ---
    document.querySelectorAll('.filter-bar a').forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelectorAll('.filter-bar a').forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            const filterValue = button.getAttribute('data-filter');
            const products = document.querySelectorAll('.product-card');
            products.forEach(product => {
                if (filterValue === 'all' || product.classList.contains(filterValue)) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        });
    });

    // --- 2. Advanced Shopping Cart Logic ---
    let cart = JSON.parse(localStorage.getItem('shewalk_cart')) || [];

    function updateCartUI() {
        localStorage.setItem('shewalk_cart', JSON.stringify(cart));
        
        const cartItemsContainer = document.getElementById('cart-items');
        const cartCount = document.getElementById('cart-count');
        const cartTotal = document.getElementById('cart-total');
        
        if (!cartItemsContainer) return;

        cartItemsContainer.innerHTML = '';
        let total = 0;
        let totalItems = 0;

        cart.forEach((item, index) => {
            total += item.price * item.quantity;
            totalItems += item.quantity;

            cartItemsContainer.innerHTML += `
                <div class="cart-item" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid #222; padding-bottom: 10px;">
                    <div>
                        <h4 style="margin: 0; color: #fff; font-size: 0.95rem;">${item.name}</h4>
                        <span style="color: #D4AF37; font-size: 0.9rem;">$${item.price.toFixed(2)}</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <button onclick="changeQuantity(${index}, -1)" style="background: #111; color: #fff; border: 1px solid #D4AF37; padding: 2px 8px; cursor: pointer;">-</button>
                        <span style="color: #fff; font-size: 0.9rem;">${item.quantity}</span>
                        <button onclick="changeQuantity(${index}, 1)" style="background: #111; color: #fff; border: 1px solid #D4AF37; padding: 2px 8px; cursor: pointer;">+</button>
                        <button onclick="removeFromCart(${index})" style="background: none; border: none; color: #ff4d4d; cursor: pointer; margin-left: 10px;">✕</button>
                    </div>
                </div>
            `;
        });

        if (cartCount) cartCount.innerText = totalItems;
        if (cartTotal) cartTotal.innerText = total.toFixed(2);
    }

    // Explicit window object mounting to keep click hooks from missing global instances
    window.addToCart = function(name, price) {
        const existingItem = cart.find(item => item.name === name);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({ name, price: parseFloat(price), quantity: 1 });
        }
        updateCartUI();
        openCartSidebar();
    };

    window.changeQuantity = function(index, amount) {
        cart[index].quantity += amount;
        if (cart[index].quantity <= 0) {
            cart.splice(index, 1);
        }
        updateCartUI();
    };

    window.removeFromCart = function(index) {
        cart.splice(index, 1);
        updateCartUI();
    };

    window.openCartSidebar = function() { 
        const sidebar = document.getElementById('cart-sidebar');
        if (sidebar) sidebar.style.right = '0px'; 
    };
    
    window.closeCartSidebar = function() { 
        const sidebar = document.getElementById('cart-sidebar');
        if (sidebar) sidebar.style.right = '-350px'; 
    };

    document.addEventListener('DOMContentLoaded', () => {
        updateCartUI();
    });
    </script>
</body>
</html>