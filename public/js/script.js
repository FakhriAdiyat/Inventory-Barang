document.addEventListener("DOMContentLoaded", function () {
  const navbarNav = document.querySelector(".navbar-nav");
  const navbarMenu = document.getElementById("navbar-menu");

  navbarMenu.addEventListener("click", function (e) {
    e.preventDefault();
    navbarNav.classList.toggle("active"); // Show / hide menu
  });

  // Klik di luar menu → tutup menu
  document.addEventListener("click", function (e) {
    if (!navbarNav.contains(e.target) && !navbarMenu.contains(e.target)) {
      navbarNav.classList.remove("active");
    }
  });
});
