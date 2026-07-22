// ============ GLOBAL DATA & VARIABLES ============
let basePrice = 0;
let pincodeStatus = "unchecked";

document.addEventListener("DOMContentLoaded", function() {
  const priceDisplay = document.getElementById('priceDisplay');
  if (priceDisplay) {
    basePrice = parseFloat(priceDisplay.getAttribute('data-base-price')) || 0;
  }

  // ============ PINCODE INPUTS ============
  const pinInput = document.getElementById("pincode");
  if (pinInput) {
    pinInput.addEventListener("input", function() {
      pincodeStatus = "unchecked";
      pinInput.style.borderColor = "";
      const result = document.getElementById("delivery-result");
      if (result) result.innerHTML = "";
    });
  }

  // ============ CHECKOUT PINCODE VALIDATION ============
  document.querySelectorAll(".action-buttons form").forEach(form => {
    form.addEventListener("submit", function(e) {
      const isOrderNow = form.querySelector('input[name="redirect_to_checkout"]') !== null;

      if (isOrderNow && pincodeStatus === "unchecked") {
        e.preventDefault();
        alert("❌ Please enter and check your delivery pincode first before placing an order.");
        if (pinInput) pinInput.focus();
      } else if (pincodeStatus === "unavailable") {
        e.preventDefault();
        const actionText = isOrderNow ? "order this product" : "add this product to the cart";
        alert("❌ Delivery is not available at your checked pincode. You cannot " + actionText + ".");
        if (pinInput) pinInput.focus();
      }
    });
  });

  // ============ ANIMATE RATING BARS ON SCROLL ============
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        document.querySelectorAll('.bar-fill').forEach(bar => {
          bar.style.width = bar.dataset.width;
        });
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.3 });

  const reviewsEl = document.querySelector('.reviews-overview');
  if (reviewsEl) observer.observe(reviewsEl);
});

// ============ THUMBNAIL CHANGE ============
function changeImage(el) {
  document.getElementById('product-image').src = el.src;
  document.querySelectorAll('.thumbnail-list img')
    .forEach(t => t.classList.remove('active-thumb'));
  el.classList.add('active-thumb');
}

// ============ QUANTITY PILL SELECTION ============
function selectQuantity(pill, multiplier) {
  document.querySelectorAll('.qty-pill')
    .forEach(p => p.classList.remove('active'));
  pill.classList.add('active');

  let newPrice = basePrice * multiplier;
  const priceDisplay = document.getElementById('priceDisplay');
  if (priceDisplay) {
    priceDisplay.innerHTML =
      `<span class="current-price">₹${newPrice}</span>
       <span class="original-price">₹${newPrice + 200}</span>
       <span class="discount-badge">20% OFF</span>`;
  }

  const orderWeightMultiplier = document.getElementById('orderWeightMultiplier');
  if (orderWeightMultiplier) {
    orderWeightMultiplier.value = multiplier;
  }
  const cartWeightMultiplier = document.getElementById('cartWeightMultiplier');
  if (cartWeightMultiplier) {
    cartWeightMultiplier.value = multiplier;
  }
}

// ============ PINCODE CHECK ============
function checkPincode() {
  let pincode = document.getElementById("pincode").value.trim();
  let result = document.getElementById("delivery-result");

  if (pincode.length !== 6 || isNaN(pincode)) {
    result.innerHTML = "⚠️ Please enter a valid 6-digit pincode";
    result.style.color = "#dc2626";
    pincodeStatus = "unchecked";
    return;
  }

  fetch("check_pincode.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "pincode=" + pincode
  })
  .then(res => res.text())
  .then(data => {
    if (data.trim() === "available") {
      result.innerHTML = "✅ Delivery available at this pincode!";
      result.style.color = "#16a34a";
      document.getElementById("pincode").style.borderColor = "#16a34a";
      pincodeStatus = "available";
    } else {
      result.innerHTML = "❌ Sorry, delivery not available here";
      result.style.color = "#dc2626";
      document.getElementById("pincode").style.borderColor = "#dc2626";
      pincodeStatus = "unavailable";
    }
  });
}

// ============ SIMILAR PRODUCTS SCROLL ============
function scrollProducts(dir) {
  const container = document.getElementById('productScroll');
  if (container) {
    container.scrollBy({ left: dir * 240, behavior: 'smooth' });
  }
}

// ============ RECENTLY VIEWED SCROLL ============
function scrollRecent(dir) {
  const container = document.getElementById('recentScroll');
  if (container) {
    container.scrollBy({ left: dir * 240, behavior: 'smooth' });
  }
}

// ============ BACK/FORWARD RELOAD ============
window.addEventListener("pageshow", function(event) {
  const navEntries = performance.getEntriesByType("navigation");
  if (
    event.persisted ||
    (navEntries.length > 0 && navEntries[0].type === "back_forward")
  ) {
    window.location.reload();
  }
});