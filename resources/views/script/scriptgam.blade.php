<!-- ========== LIBRARY JS ========== -->

<!-- AOS Animation Library -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- Vanilla Tilt -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.2/vanilla-tilt.min.js"></script>

<!-- Typed JS -->
<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>

<!-- Font Awesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>



<!-- ========== SCRIPT INITIALIZATION ========== -->
<script>
       
  window.addEventListener("load", function () {
    document.documentElement.style.visibility = "visible";
    document.documentElement.style.opacity = "1";

    setTimeout(() => {
        AOS.refreshHard();
    }, 400);
});

// AOS INIT RESPONSIVE
// AOS.init({
//     duration: 900,
//     once: true,
//     offset: window.innerWidth < 768 ? 40 : 120,
//     easing: 'ease-in-out',
//     disableMutationObserver: true,
// });
AOS.init({
  duration: 900,
  once: true,
  offset: window.innerWidth < 768 ? 60 : 120,
  easing: 'ease-in-out'
});


// Refresh AOS on scroll for mobile only
if (window.innerWidth < 768) {
    window.addEventListener("scroll", () => AOS.refresh());
}


    // Vanilla Tilt
    VanillaTilt.init(document.querySelectorAll("[data-tilt]"), {
        max: 8,
        speed: 400,
    });

    // Typed.js (ANTI DOUBLE)
    if (document.querySelector("#typing")) {
        if (window.typedInstance) {
            window.typedInstance.destroy();
        }

        window.typedInstance = new Typed("#typing", {
            strings: [
                "Informatics Engineering Student",
                "IT Network Enthusiast"
            ],
            typeSpeed: 60,
            backSpeed: 40,
            loop: true,
        });
    }

    // Progress bar on scroll
    window.addEventListener("scroll", function () {
        document.querySelectorAll(".progress-bar-fill").forEach(bar => {
            const percent = bar.getAttribute("data-percent");
            const position = bar.getBoundingClientRect().top;
            const screenHeight = window.innerHeight;

            if (position < screenHeight - 50) {
                bar.style.width = percent + "%";
            }
        });
    });



 


// document.addEventListener("DOMContentLoaded", () => {
//   const toggle = document.getElementById("navToggle");
//   const menu = document.getElementById("navMenu");

//   console.log("toggle:", toggle, "menu:", menu);

//   if (!toggle || !menu) return;

//   toggle.addEventListener("click", (e) => {
//     e.preventDefault();
//     menu.classList.toggle("show");
//   });
// });




</script>
