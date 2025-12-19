<section class="py-5" style="background-color: #1635BD; margin-top: -1px;"> 
    <style>
        .card-jenjang {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            cursor: pointer;
        }
        .card-jenjang:hover {
            transform: translateY(-10px); /* Efek naik ke atas */
            box-shadow: 0 1rem 3rem rgba(0,0,0,0.3) !important; /* Bayangan makin tebal */
        }
    </style>

    <div class="container py-4 px-lg-5">
        
        <div class="text-center mb-5">
            <h2 class="fw-bold text-white mb-4">2 Jenjang Sekolah di Baitul Insan</h2>
        </div>

        <div class="row g-4 justify-content-center">
            
            <div class="col-md-5">
                <a href="#" class="text-decoration-none d-block h-100">
                    <div class="card card-jenjang h-100 border-0 bg-transparent">
                        
                        <div class="position-relative overflow-hidden rounded-top-4" style="height: 250px;">
                            <img src="{{ asset('img/tk-img.jpg') }}" 
                                 alt="TK Baitul Insan" 
                                 class="w-100 h-100"
                                 style="object-fit: cover; object-position: top center;">
                        </div>

                        <div class="card-body p-4 bg-white rounded-bottom-4 text-start shadow-sm">
                            <h4 class="fw-bold text-dark mb-2">TK Baitul Insan</h4>
                            <p class="text-secondary mb-0" style="font-size: 0.9rem; line-height: 1.5;">
                                Lembaga pendidikan Islam terpadu yang membentuk karakter profetik sejak usia dini.
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-5">
                <a href="#" class="text-decoration-none d-block h-100">
                    <div class="card card-jenjang h-100 border-0 bg-transparent">
                        
                        <div class="position-relative overflow-hidden rounded-top-4" style="height: 250px;">
                            <img src="{{ asset('img/sd-img.jpg') }}" 
                                 alt="SD IT Baitul Insan" 
                                 class="w-100 h-100"
                                 style="object-fit: cover; object-position: top center;">
                        </div>

                        <div class="card-body p-4 bg-white rounded-bottom-4 text-start shadow-sm">
                            <h4 class="fw-bold text-dark mb-2">SD IT Baitul Insan</h4>
                            <p class="text-secondary mb-0" style="font-size: 0.9rem; line-height: 1.5;">
                                Sekolah Islam terpadu yang menguatkan nilai profetik sambil mengembangkan kecerdasan dan akhlak siswa.
                            </p>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</section>