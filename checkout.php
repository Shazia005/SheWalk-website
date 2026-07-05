<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SheWalk | Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Complete Your Order</h2>
        
        <!-- Area where cart items will be displayed -->
        <div id="checkout-summary" style="background: #111; padding: 20px; margin-bottom: 20px; border: 1px solid #D4AF37;"></div>
        
        <!-- Billing / Shipping Form -->
        <form action="place_order.php" method="POST" style="display: flex; flex-direction: column; gap: 15px; max-width: 500px;">
            <input type="text" name="name" placeholder="Full Name" required style="padding: 10px;">
            <input type="email" name="email" placeholder="Email Address" required style="padding: 10px;">
            <input type="text" name="address" placeholder="Shipping Address" required style="padding: 10px;">
            
            <!-- Hidden input to pass cart JSON data to PHP backend -->
            <input type="hidden" name="cart_data" id="cart-data-input">
            
            <button type="submit" style="background: #D4AF37; color: #000; padding: 12px; font-weight: bold; border: none; cursor: pointer;">Place Order</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Retrieve cart from local storage
            let cart = JSON.parse(localStorage.getItem('shewalk_cart')) || [];
            const summaryContainer = document.getElementById('checkout-summary');
            const hiddenInput = document.getElementById('cart-data-input');
            
            if(cart.length === 0) {
                summaryContainer.innerHTML = "<p style='color: #fff;'>Your cart is empty.</p>";
                return;
            }

            let total = 0;
            let htmlContent = '<h3 style="color: #D4AF37; margin-top: 0;">Order Summary</h3>';
            
            cart.forEach(item => {
                let itemTotal = item.price * item.quantity;
                total += itemTotal;
                htmlContent += `
                    <div style="display: flex; justify-content: space-between; color: #fff; margin-bottom: 10px;">
                        <span>${item.name} (x${item.quantity})</span>
                        <span>$${itemTotal.toFixed(2)}</span>
                    </div>`;
            });

            htmlContent += `<hr style="border-color: #222;"><div style="display: flex; justify-content: space-between; color: #D4AF37; font-weight: bold;"><span>Total:</span><span>$${total.toFixed(2)}</span></div>`;
            summaryContainer.innerHTML = htmlContent;

            // Put the cart data inside the hidden input so the PHP backend can process it
            hiddenInput.value = JSON.stringify(cart);
        });
    </script>
</body>
</html>