let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Update cart count (header)
function updateCartCount() {
  let countElement = document.getElementById("cart-count");

  if (!countElement) return;

  if (cart.length === 0) {
    countElement.style.display = "none";
  } else {
    countElement.style.display = "inline";
    countElement.innerText = cart.length;
  }
}

// Add to cart (GLOBAL)
function addToCart(name, price) {
  cart.push({ name, price });
  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();
  alert("Item added to cart!");
}

// Remove item (for cart page)
function removeItem(index) {
  cart.splice(index, 1);
  localStorage.setItem("cart", JSON.stringify(cart));
  location.reload();
}

// Go to cart page
function goToCart() {
  window.location.href = "/Laddoo/cart.php";
}

// Auto load
document.addEventListener("DOMContentLoaded", updateCartCount);