// =========================================
// ADMIN DARK MODE — shared across all admin pages
// Preference is stored in localStorage under one key, so toggling it
// on any single admin page (e.g. Dashboard) applies it everywhere else too.
// =========================================

(function () {
  const STORAGE_KEY = "admin_dark_mode";

  window.isAdminDarkMode = function () {
    return localStorage.getItem(STORAGE_KEY) === "true";
  };

  window.setAdminDarkMode = function (on) {
    localStorage.setItem(STORAGE_KEY, on ? "true" : "false");
    document.documentElement.classList.toggle("dark-mode", on);
  };

  // Apply saved preference immediately (this script is loaded in <head>,
  // before <body> is parsed, so there's no flash of light mode).
  document.documentElement.classList.toggle("dark-mode", window.isAdminDarkMode());
})();

// Dynamically highlight active admin sidebar link based on current URL
document.addEventListener("DOMContentLoaded", function() {
  let currentPage = window.location.pathname.split("/").pop().toLowerCase();
  if (currentPage === "" || currentPage === "index.php") {
    currentPage = "dashboard.php";
  }

  // Sub-pages mapping to parent sidebar options
  const subPageMap = {
    "add_product.php": "products.php",
    "edit_product.php": "products.php",
    "change_password.php": "admin_profile.php",
    "forgot_password.php": "admin_profile.php",
    "reset_password.php": "admin_profile.php",
    "profile.php": "admin_profile.php"
  };

  const targetPage = subPageMap[currentPage] || currentPage;

  const sidebarLinks = document.querySelectorAll(".sidebar a");
  sidebarLinks.forEach(link => {
    const hrefAttr = link.getAttribute("href");
    if (!hrefAttr) return;
    const linkPage = hrefAttr.split("/").pop().toLowerCase();
    
    if (linkPage === targetPage) {
      link.classList.add("active");
    } else {
      link.classList.remove("active");
    }
  });
});