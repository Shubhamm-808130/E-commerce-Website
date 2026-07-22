function scrollRecent(direction) {
  const container = document.getElementById('recentScroll');
  if (container) {
    container.scrollBy({
      left: direction * 300,
      behavior: 'smooth'
    });
  }
}

function scrollSuggest(direction) {
  const container = document.getElementById('suggestScroll');
  if (container) {
    container.scrollBy({
      left: direction * 300,
      behavior: 'smooth'
    });
  }
}

// Add to Cart handler inside details list if any cart buttons exist
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".sbs-cart-btn, .cart-btn").forEach(btn => {
    btn.addEventListener("click", (e) => {
      // If it is inside a form, don't double execute, let the form submit.
      // But if it is a button with data-id (like in Exploremore), do fetch.
      const form = btn.closest("form");
      if (form) return;

      e.preventDefault();
      e.stopPropagation();
      let productId = btn.dataset.id;
      if (productId) {
        fetch("add-to-cart.php", {
            method: "POST",
            headers: {
              "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "product_id=" + productId
          })
          .then(() => {
            window.location.href = "cart.php";
          });
      }
    });
  });
});