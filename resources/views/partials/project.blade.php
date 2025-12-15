


<!-- Tilt JS (Efek 3D Keren) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.2/vanilla-tilt.min.js"></script>

<section id="projects" class="py-5" style="background: linear-gradient(135deg, #f8f9fa, #eef2f7);">
    <div class="container">

        <!-- TITLE -->
        <div class="text-center mb-5" data-aos="fade-down">
            <h2 class="fw-bold project-title">My Projects</h2>
            <p class="text-muted">Beberapa project yang pernah saya kerjakan</p>
        </div>


        <!-- PROJECT CARD 1 -->
        <div class="project-card mb-5" data-aos="fade-right">
            <div class="row g-4 align-items-center">

                <!-- IMAGE -->
                <div class="col-md-5">
                    <div class="project-img-wrapper" data-tilt data-tilt-max="8" data-tilt-speed="300">
                        <img src="{{ asset('image/aa6.png') }}" class="project-img" alt="Project 1" height="100px" 
                        class="project-img img-fluid" 
     alt="Project">
                    </div>
                </div>

                <!-- TEXT -->
                <div class="col-md-7">
                    <h3 class="fw-bold mb-2">Shop Website (Web)</h3>
                    <p class="text-muted">
                        Website shopping modern dengan layout responsif, Database dengan Mysql. Dibuat menggunakan Laravel + Bootstrap 5.
                    </p>

                    <ul class="project-tech">
                        <li>Laravel</li>
                        <li>Bootstrap</li>
                        <li>Mysql</li>
                    </ul>

                    <a href="https://youtu.be/uj-Dwwm3eUs?si=Ups_jCIoni-cBPq4" target="_blank" class="btn-view">View In Youtube (Project Sedang progress Hosting)</a>
                </div>

            </div>
        </div>


        <!-- PROJECT CARD 2 – Reverse Layout -->
        <div class="project-card mb-5" data-aos="fade-left">
            <div class="row g-4 align-items-center flex-md-row-reverse">

                <!-- IMAGE -->
                 <div class="col-md-5">
                    <div class="project-img-wrapper" data-tilt data-tilt-max="8" data-tilt-speed="300">
                        <img src="{{ asset('image/mikrotik.jpg') }}" class="project-img" alt="Project 1" height="100px" 
                        class="project-img img-fluid" 
     alt="Project">
                    </div>
                </div>

                <!-- TEXT -->
                <div class="col-md-7" id="nettrik">
                    <h3 class="fw-bold mb-2">Mikrotik (Networking)</h3>
                    <p class="text-muted">
                        Menyelesaikan project membuat access point dari mikrotik, membuat hotspot, serta pembagian jaringan melalui kabel
                    </p>

                    <ul class="project-tech">
                        <li>Wireless</li>
                        <li>Hotspot</li></li>
                        <li>Routing</li>
                    </ul>

                    <a href="/projectmikrotik" target="_blank" class="btn-view">View Project</a>
                </div>

            </div>
        </div>


        <!-- PROJECT CARD 3 -->
        <div class="project-card mb-5" data-aos="fade-right">
            <div class="row g-4 align-items-center">

                <!-- IMAGE -->
                 <div class="col-md-5">
                    <div class="project-img-wrapper" data-tilt data-tilt-max="8" data-tilt-speed="300">
                        <img src="{{ asset('image/latian.png') }}" class="project-img" alt="Project 1" height="100px" 
                        class="project-img img-fluid" 
     alt="Project">
                    </div>
                </div>

                <!-- TEXT -->
                <div class="col-md-7" id="neting">
                    <h3 class="fw-bold mb-2">Routing & Switching (Networking)</h3>
                    <p class="text-muted">
                        Menyelesaikan Project latihan hingga 4 router
                    </p>

                    <ul class="project-tech">
                        <li>Routing</li>
                        <li>Dynamic Routing</li>
                        <li>DHCP</li>
                    </ul>

                    <a href="/projectrouting" target="_blank" class="btn-view">View Project</a>
                </div>

            </div>
        </div>

    </div>
</section>


<!-- --------------- CSS ---------------- -->



<!-- --------------- JS ---------------- -->
