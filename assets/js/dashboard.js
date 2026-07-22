// ==========================================
// MULTI-ADDRESS MANAGEMENT SYSTEM SCRIPTS
// ==========================================
document.addEventListener('DOMContentLoaded', function() {
  const addNewAddrBtn = document.getElementById('addNewAddrBtn');
  const addressFormContainer = document.getElementById('addressFormContainer');
  const addressFormTitle = document.getElementById('addressFormTitle');
  const cancelAddrBtn = document.getElementById('cancelAddrBtn');
  const defaultCheckboxContainer = document.getElementById('defaultCheckboxContainer');

  // Fields
  const formAddressId = document.getElementById('form_address_id');
  const formPincode = document.getElementById('form_pincode');
  const formState = document.getElementById('form_state');
  const formCity = document.getElementById('form_city');
  const formHouseNo = document.getElementById('form_house_no');
  const formRoadName = document.getElementById('form_road_name');
  const formLandmark = document.getElementById('form_landmark');
  const typeHome = document.getElementById('type_home');
  const typeWork = document.getElementById('type_work');
  const typeOffice = document.getElementById('type_office');
  const formIsDefault = document.getElementById('form_is_default');

  function resetForm() {
    if (formAddressId) formAddressId.value = '';
    if (formPincode) formPincode.value = '';
    if (formState) formState.value = '';
    if (formCity) formCity.value = '';
    if (formHouseNo) formHouseNo.value = '';
    if (formRoadName) formRoadName.value = '';
    if (formLandmark) formLandmark.value = '';
    if (typeHome) typeHome.checked = true;
    if (formIsDefault) formIsDefault.checked = false;
    if (defaultCheckboxContainer) defaultCheckboxContainer.style.display = 'block';
  }

  if (addNewAddrBtn) {
    addNewAddrBtn.addEventListener('click', function() {
      resetForm();
      if (addressFormTitle) addressFormTitle.textContent = 'Add New Address';
      if (addressFormContainer) {
        addressFormContainer.style.display = 'block';
        addressFormContainer.scrollIntoView({ behavior: 'smooth' });
      }
    });
  }

  if (cancelAddrBtn) {
    cancelAddrBtn.addEventListener('click', function() {
      if (addressFormContainer) addressFormContainer.style.display = 'none';
    });
  }

  // Edit button click handlers
  document.querySelectorAll('.edit-addr-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      resetForm();
      const id = this.getAttribute('data-id');
      const pincode = this.getAttribute('data-pincode');
      const state = this.getAttribute('data-state');
      const city = this.getAttribute('data-city');
      const house = this.getAttribute('data-house');
      const road = this.getAttribute('data-road');
      const landmark = this.getAttribute('data-landmark');
      const type = this.getAttribute('data-type');
      const isDef = this.getAttribute('data-default') === '1';

      if (formAddressId) formAddressId.value = id;
      if (formPincode) formPincode.value = pincode;
      if (formState) formState.value = state;
      if (formCity) formCity.value = city;
      if (formHouseNo) formHouseNo.value = house;
      if (formRoadName) formRoadName.value = road;
      if (formLandmark) formLandmark.value = landmark;

      if (type === 'Home' && typeHome) typeHome.checked = true;
      else if (type === 'Work' && typeWork) typeWork.checked = true;
      else if (type === 'Office' && typeOffice) typeOffice.checked = true;

      if (formIsDefault) formIsDefault.checked = isDef;
      if (defaultCheckboxContainer) {
        if (isDef) {
          defaultCheckboxContainer.style.display = 'none';
        } else {
          defaultCheckboxContainer.style.display = 'block';
        }
      }

      if (addressFormTitle) addressFormTitle.textContent = 'Edit Address';
      if (addressFormContainer) {
        addressFormContainer.style.display = 'block';
        addressFormContainer.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  // Coupon timers initial run and interval
  setInterval(updateCouponTimers, 1000);
  updateCouponTimers();
});

// ======================
// PROFILE PICTURE CROPPER
// ======================
let cropper;
const imgInput = document.getElementById('imageInput');
if (imgInput) {
  imgInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(event) {
      const img = document.getElementById('cropImage');
      if (img) {
        img.src = event.target.result;
        document.getElementById('cropModal').style.display = 'flex';

        if (cropper) cropper.destroy();

        setTimeout(() => {
          cropper = new Cropper(img, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 0.8,
            responsive: true
          });
        }, 200);
      }
    };
    reader.readAsDataURL(file);
  });
}

function doneCrop() {
  if (cropper) {
    const canvas = cropper.getCroppedCanvas({
      width: 300,
      height: 300
    });
    const croppedInput = document.getElementById('cropped_image');
    if (croppedInput) croppedInput.value = canvas.toDataURL('image/png');
    document.getElementById('cropModal').style.display = 'none';
  }
}

function closeModal() {
  const cropModal = document.getElementById('cropModal');
  if (cropModal) cropModal.style.display = 'none';
  const croppedInput = document.getElementById('cropped_image');
  if (croppedInput) croppedInput.value = '';
}

// ======================
// CANCEL ORDER
// ======================
function cancelOrder(orderId, btn) {
  if (!confirm("Are you sure you want to cancel this order?")) {
    return;
  }

  btn.disabled = true;
  btn.innerText = "Cancelling...";

  fetch("cancel_order.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded"
      },
      body: "order_id=" + encodeURIComponent(orderId)
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert(data.message || "Could not cancel order.");
        btn.disabled = false;
        btn.innerText = "Cancel Order";
      }
    })
    .catch(() => {
      alert("Something went wrong. Please try again.");
      btn.disabled = false;
      btn.innerText = "Cancel Order";
    });
}

// ======================
// COUPON COUNTDOWN TIMER
// ======================
function updateCouponTimers() {
  document.querySelectorAll('.coupon-timer').forEach(el => {
    const expireTime = parseInt(el.dataset.expire);
    const now = Math.floor(Date.now() / 1000);
    const diff = expireTime - now;

    if (diff <= 0) {
      location.reload();
    } else {
      const hours = Math.floor(diff / 3600);
      const minutes = Math.floor((diff % 3600) / 60);
      const seconds = diff % 60;
      el.innerHTML = `<i class="bi bi-clock-history"></i> Expires in: ${hours}h ${minutes}m ${seconds}s`;
    }
  });
}

// ======================
// COPY COUPON TO CLIPBOARD
// ======================
function copyCouponCode(code, btn) {
  navigator.clipboard.writeText(code).then(() => {
    const originalHTML = btn.innerHTML;
    btn.innerHTML = `<i class="bi bi-check-lg"></i> Copied!`;
    btn.style.color = '#10b981';
    setTimeout(() => {
      btn.innerHTML = originalHTML;
      btn.style.color = '#d97706';
    }, 2000);
  }).catch(err => {
    console.error("Failed to copy code: ", err);
  });
}