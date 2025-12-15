{{-- <style>
/* Offset aman untuk fixed navbar */
body { padding-top: 80px; overflow-x: hidden; }

/* Navbar (isolated) */
#main-navbar.main-navbar{
  position: fixed !important;
  top: 0; left: 0;
  width: 100%;
  background: rgba(255,255,255,0.2);
  backdrop-filter: blur(14px);
  border-bottom: 1px solid rgba(255,255,255,0.3);
  z-index: 999999 !important;
}

/* Layout */
#main-navbar .mn-inner{
  max-width: 1200px;
  margin: auto;
  padding: 16px 22px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap; /* penting biar mobile turun rapi */
}

#main-navbar .mn-brand{
  font-size: 22px;
  font-weight: 700;
  color: #111;
  text-decoration: none;
  white-space: nowrap;
}

/* Toggle */
#main-navbar .mn-toggle{
  font-size: 26px;
  background: none;
  border: 0;
  cursor: pointer;
  display: none;
  padding: 6px 10px;
}

/* Menu desktop */
#main-navbar .mn-menu{
  display: flex;
  gap: 26px;
  align-items: center;
}

#main-navbar .mn-menu a{
  text-decoration: none;
  color: #111;
  font-weight: 500;
  padding: 6px 4px;
}

/* Mobile: paksa menu benar-benar bisa dibuka/tutup */
@media (max-width: 768px){
  #main-navbar .mn-toggle{ display: block; }

  /* default: tutup (kebal konflik CSS lain) */
  #main-navbar .mn-menu{
    display: none !important;
    width: 100%;
    flex-direction: column;
    align-items: flex-start;
    gap: 0;
    margin-top: 14px;
  }

  /* jika header open: tampil */
  #main-navbar[data-open="1"] .mn-menu{
    display: flex !important;
  }

  #main-navbar .mn-menu a{
    width: 100%;
    padding: 12px 0;
  }
}
</style> --}}