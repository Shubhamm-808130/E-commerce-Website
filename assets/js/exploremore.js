// VIEW MODE DYNAMIC HANDLER
function setViewMode(mode) {
  const container = document.getElementById('productsContainer');
  const btnGrid = document.getElementById('btn-grid');
  const btnList = document.getElementById('btn-list');

  if (!container || !btnGrid || !btnList) return;

  if (mode === 'grid') {
    container.classList.remove('list-view');
    btnGrid.classList.add('active');
    btnList.classList.remove('active');
    localStorage.setItem('explore_view_mode', 'grid');
  } else {
    container.classList.add('list-view');
    btnGrid.classList.remove('active');
    btnList.classList.add('active');
    localStorage.setItem('explore_view_mode', 'list');
  }
}

// Load saved preferences
document.addEventListener("DOMContentLoaded", () => {
  const savedMode = localStorage.getItem('explore_view_mode') || 'grid';
  setViewMode(savedMode);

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