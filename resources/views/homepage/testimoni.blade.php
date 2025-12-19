<section class="py-5 text-center" style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);">
    
    <style>
        /* Mengubah kecepatan dan gaya animasi carousel biar lebih smooth */
        .carousel-item {
            transition: transform 1s cubic-bezier(0.25, 0.46, 0.45, 0.94); /* Durasi 1 detik, gerakan luwes */
        }
    </style>

    <div class="container py-4">
        
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <h2 class="fw-bold mb-2" style="color: #000;">Ulasan Orangtua Siswa <br> Tentang Kami</h2>
                <p class="text-secondary mb-5">
                    Tulis ulasan anda untuk menjadikan kami lebih baik lagi
                </p>

                <div id="carouselTestimoniSmooth" class="carousel slide mb-5" data-bs-ride="carousel">
                    
                    <div class="carousel-inner">
                        
                        <div class="carousel-item active">
                            <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white mx-2"> <div class="mb-3">
                                    <img src="{{ asset('img/testi-1.jpg') }}" alt="User 1" 
                                         class="rounded-circle shadow-sm object-fit-cover" 
                                         style="width: 80px; height: 80px; border: 3px solid #fff;">
                                </div>
                                <h5 class="fw-bold mb-1">Aisyah Al - Jufry</h5>
                                <div class="text-warning mb-3">★★★★★</div>
                                <p class="text-muted lh-lg fst-italic">
                                    "SD IT Baitul Insan ini sekolah yang sangat bagus! Lingkungannya bersih, guru-gurunya ramah, dan anak-anak belajar dengan senang. Sekolah ini benar-benar mendidik dengan hati."
                                </p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white mx-2">
                                <div class="mb-3">
                                    <img src="{{ asset('img/testi-2.jpg') }}" alt="User 2" 
                                         class="rounded-circle shadow-sm object-fit-cover" 
                                         style="width: 80px; height: 80px; border: 3px solid #fff;">
                                </div>
                                <h5 class="fw-bold mb-1">Bunda Rizky</h5>
                                <div class="text-warning mb-3">★★★★★</div>
                                <p class="text-muted lh-lg fst-italic">
                                    "Alhamdulillah, sejak sekolah di sini anak saya jadi lebih rajin sholat dan hafalannya lancar. Program tahfidz-nya sangat membantu perkembangan karakter anak."
                                </p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white mx-2">
                                <div class="mb-3">
                                    <img src="{{ asset('img/testi-3.jpg') }}" alt="User 3" 
                                         class="rounded-circle shadow-sm object-fit-cover" 
                                         style="width: 80px; height: 80px; border: 3px solid #fff;">
                                </div>
                                <h5 class="fw-bold mb-1">Pak Hermawan</h5>
                                <div class="text-warning mb-3">★★★★★</div>
                                <p class="text-muted lh-lg fst-italic">
                                    "Fasilitas lengkap dan komunikasinya sangat baik dengan orang tua. Kami selalu dilibatkan dalam perkembangan anak. Sangat merekomendasikan Baitul Insan."
                                </p>
                            </div>
                        </div>

                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselTestimoniSmooth" data-bs-slide="prev" style="width: 10%; margin-left: -50px;">
                        <span class="carousel-control-prev-icon p-3 rounded-circle bg-primary bg-opacity-75 shadow" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselTestimoniSmooth" data-bs-slide="next" style="width: 10%; margin-right: -50px;">
                        <span class="carousel-control-next-icon p-3 rounded-circle bg-primary bg-opacity-75 shadow" aria-hidden="true"></span>
                    </button>

                </div>

                <div>
                    <a href="#" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow position-relative" style="transition: transform 0.2s;">
                        Beri Ulasan <i class="ms-2">✎</i>
                    </a>
                </div>

            </div>
        </div>

    </div>
</section>