<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />


<style>
  :root {
  --navbar-height: 80px;
}

/* ================= RESET ================= */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: system-ui, -apple-system, Segoe UI, Arial, sans-serif;
}

/* ================= BODY OFFSET ================= */
body {
  overflow-x: hidden;
}


/* ================= NAVBAR ================= */
#safe-navbar {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: var(--navbar-height);
  background: rgba(255,255,255,0.2);
  backdrop-filter: blur(14px);
  border-bottom: 1px solid rgba(255,255,255,0.3);
  z-index: 999999;
}


/* ================= INNER ================= */
#safe-navbar .nav-inner {
  max-width: 1200px;
  margin: auto;
  padding: 16px 22px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
}

/* ================= BRAND ================= */
#safe-navbar .brand {
  font-size: 22px;
  font-weight: 700;
  color: #111;
  text-decoration: none;
}

/* ================= TOGGLE ================= */
#safe-navbar .toggle {
  font-size: 26px;
  background: none;
  border: none;
  cursor: pointer;
  display: none;
}

/* ================= MENU ================= */
#safe-navbar .menu {
  display: flex;
  gap: 26px;
}

#safe-navbar .menu a {
  text-decoration: none;
  color: #111;
  font-weight: 500;
  padding: 6px 0;
}

/* ================= MOBILE ================= */
@media (max-width: 768px) {

  /* Toggle */
  #safe-navbar .toggle {
    display: block;
  }

  /* Anchor */
  #safe-navbar .nav-inner {
    position: relative;
  }

  /* MENU MOBILE (overlay, TIDAK nambah tinggi navbar) */
  #safe-navbar .menu {
    position: absolute;
    top: 100%;              /* ← ini KUNCI, bukan calc */
    left: 0;
    width: 100%;

    display: none;
    flex-direction: column;

    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(12px);

    padding: 10px 18px;     /* ← DIPERKECIL */
    gap: 10px;

    border-radius: 0 0 14px 14px;
    box-shadow: 0 14px 32px rgba(0,0,0,0.10);
  }

  #safe-navbar[data-open="1"] .menu {
    display: flex;
  }

  #safe-navbar .menu a {
    padding: 10px 0;        /* ← DIPERKECIL */
  }
}

</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<header id="safe-navbar" data-open="0">
  <div class="nav-inner">
    <a href="/" class="brand">MyPortofolio</a>

    <button class="toggle" id="safeToggle" aria-label="Toggle menu">☰</button>

    <nav class="menu" id="safeMenu">
      <a href="/">Home</a>
      <a href="#skills">Skills</a>
      <a href="#about">About</a>
      <a href="#projects">Projects</a>
    </nav>
  </div>
</header>



<!-- ================= SCRIPT ================= -->
<script>
(function () {
  try {
    const header = document.getElementById("safe-navbar");
    const toggle = document.getElementById("safeToggle");
    const menu = document.getElementById("safeMenu");

    if (!header || !toggle || !menu) return;

    toggle.addEventListener("click", function (e) {
      e.preventDefault();
      const open = header.getAttribute("data-open") === "1";
      header.setAttribute("data-open", open ? "0" : "1");
    });

    menu.querySelectorAll("a").forEach(link => {
      link.addEventListener("click", () => {
        header.setAttribute("data-open", "0");
      });
    });
  } catch (err) {
    console.warn("Navbar error:", err);
  }
})();


</script>

</body>
</html>
