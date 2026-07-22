document.addEventListener("DOMContentLoaded", () => {
  // ADD TO CART FETCH SCRIPT
  document.querySelectorAll(".cart-btn").forEach(btn => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();
      let productId = btn.dataset.id;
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
    });
  });
});