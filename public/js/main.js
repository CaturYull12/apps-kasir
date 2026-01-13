// POS System Main JavaScript

// Format currency to IDR
function formatCurrency(value) {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
    }).format(value);
}

// Format date
function formatDate(date) {
    return new Intl.DateTimeFormat("id-ID", {
        year: "numeric",
        month: "2-digit",
        day: "2-digit",
        hour: "2-digit",
        minute: "2-digit",
    }).format(date);
}

// Show alert/notification
function showAlert(message, type = "success") {
    const alertHtml = `
    <div class="alert alert-${type}">
      ${message}
    </div>
  `;
    document.body.insertAdjacentHTML("afterbegin", alertHtml);

    setTimeout(() => {
        document.querySelector(".alert").remove();
    }, 3000);
}

// Add to cart functionality
function addToCart(productId, productName, price) {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    let item = cart.find((item) => item.id === productId);
    if (item) {
        item.quantity += 1;
    } else {
        cart.push({
            id: productId,
            name: productName,
            price: price,
            quantity: 1,
        });
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    showAlert(`${productName} ditambahkan ke keranjang`);
}

// Get cart items
function getCart() {
    return JSON.parse(localStorage.getItem("cart")) || [];
}

// Clear cart
function clearCart() {
    localStorage.removeItem("cart");
}

// Calculate total
function calculateTotal(items) {
    return items.reduce((total, item) => total + item.price * item.quantity, 0);
}

document.addEventListener("DOMContentLoaded", function () {
    // Initialize any needed scripts
    console.log("POS System loaded");
});
