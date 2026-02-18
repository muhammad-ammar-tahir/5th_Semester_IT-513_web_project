//  <!-- js use for toogle -->

const menuBtn = document.getElementById("menuBtn");
const navMenu = document.getElementById("navMenu");

menuBtn.addEventListener("click", () => {
    navMenu.classList.toggle("hidden");

    // Icon toggle
    if (navMenu.classList.contains("hidden")) {
        menuBtn.textContent = "☰"; // hamburger
    } 
    else {
        menuBtn.textContent = "🞩"; // close
    }
});

document.addEventListener("DOMContentLoaded", () => {
   const btn = document.getElementById("submitBtn");
   if(btn){
      btn.addEventListener("click", () => {});
   }
});
