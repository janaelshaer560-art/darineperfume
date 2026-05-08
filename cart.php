<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Darine | Cart</title>

    <link rel="stylesheet" href="css/cart_styling.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>

<body>

<header class="cart-header">
    <h1>Your Cart</h1>

   
</header>

<main class="cart-page">

    <script src="js/cart_global.js"></script>

    <section id="cartContainer"></section>

    <section class="cart-summary">
    <h2>Order Summary</h2>

    <p>Total Items: <span id="cartCount">0</span></p>
    <p>Total Payment: $<span id="cartTotal">0</span></p>

    <button class="checkout-btn" onclick="goToCheckout()">
        Checkout
    </button>

    <button class="clear-btn" onclick="clearCart()">
        Clear Cart
    </button>
</section>

</main>

<script>
let cart = JSON.parse(localStorage.getItem("darineCart")) || [];

const cartContainer = document.getElementById("cartContainer");
const cartCount = document.getElementById("cartCount");

const cartTotal = document.getElementById("cartTotal");

function displayCart() {
    let totalItems = 0;
    let totalPayment = 0;
    
    cartContainer.innerHTML = ""; // Clear container

    if (cart.length === 0) {
        cartContainer.innerHTML = `
            <div class="empty-cart">
                Your cart is empty.
            </div>
        `;
        cartCount.innerText = "0";
        cartTotal.innerText = "0";
        return;
    }

    cart.forEach(function(item, index) {
        // Calculations
        totalItems += item.quantity;
        totalPayment += (item.price || 0) * item.quantity;

        const div = document.createElement("div");
        div.className = "cart-item";

        // Safety checks for rendering
        const categoriesStr = Array.isArray(item.categories) ? item.categories.join(", ") : "N/A";
        const topNote = (item.notes && item.notes.top) ? item.notes.top : "N/A";
        const middleNote = (item.notes && item.notes.middle) ? item.notes.middle : "N/A";
        const baseNote = (item.notes && item.notes.base) ? item.notes.base : "N/A";

        div.innerHTML = `
            <div class="cart-img"></div>

            <div class="cart-details">
                <span class="cart-type">${item.type}</span>

                <h3>${item.name}</h3>

                <p class="cart-description">${item.description || ""}</p>

                <p><strong>Quantity:</strong> ${item.quantity}</p>

                <p><strong>Gender:</strong> ${item.gender || "unisex"}</p>

                <p><strong>Category:</strong> ${categoriesStr}</p>

                <p class="cart-notes">
                    <strong>Top:</strong> ${topNote}<br>
                    <strong>Heart:</strong> ${middleNote}<br>
                    <strong>Base:</strong> ${baseNote}
                </p>
            </div>

            <div class="cart-actions">
                <button onclick="decreaseQty(${index})">-</button>
                <button onclick="increaseQty(${index})">+</button>
                <button class="remove-btn" onclick="removeItem(${index})">Remove</button>
            </div>
        `;

        cartContainer.appendChild(div);
    });

    cartCount.innerText = totalItems;
    cartTotal.innerText = totalPayment;
}

function increaseQty(index) {
    cart[index].quantity = cart[index].quantity + 1;
    localStorage.setItem("darineCart", JSON.stringify(cart));
    displayCart();
}

function decreaseQty(index) {
    if (cart[index].quantity > 1) {
        cart[index].quantity = cart[index].quantity - 1;
    } else {
        cart.splice(index, 1);
    }

    localStorage.setItem("darineCart", JSON.stringify(cart));
    displayCart();
}

function removeItem(index) {
    cart.splice(index, 1);
    localStorage.setItem("darineCart", JSON.stringify(cart));
    displayCart();
}

function clearCart() {
    cart = [];
    localStorage.removeItem("darineCart");
    displayCart();
}

function goToCheckout() {
    window.location.href = "checkout.php";
}

displayCart();
</script>

</body>
</html>