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