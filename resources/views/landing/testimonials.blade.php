@extends('landing.layouts.app')

@section('content')
            <!-- ========================= [ hero section all separate start ] ========================= -->
            <div class="bg-container hero-data-bottom">
                <div class="services-home-hero testimonial-bg">
                    <div class="title-of-hero">
                        <p>Testimoni</p>
                        <span><a href="{{ route('home') }}">Beranda</a> - Testimoni</span>
                    </div>
                </div>
            </div>
            <!-- ========================= [ hero section all separate Exit ] ========================= -->
            <!-- ========================= [ Testimonials section all separate Start ] ========================= -->
            <div class="blog-sec">
                <div class="about-data">
                    <div class="container">
                        <div class="success-detail fade_down">
                            <div class="box-data-design">
                                <div class="dot-data"></div>
                                <p class="title-font">Testimoni</p>
                            </div>
                            <h2 class="title-about">
                                Member Kami Memberikan <span>Ulasan Positif</span>
                            </h2>
                        </div>
                        <div class="testimonial-main row testimonial-seprate">
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Daftar Mudah dan Tanpa Ribet!</p>
                                    <p class="desc-title-testimonial">“Proses pendaftaran membership sangat mudah dan cepat. Stafnya
                                        ramah dan profesional serta membantu dari awal sampai selesai.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Sinta Rahayu</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Alat Lengkap dan Selalu Terawat!</p>
                                    <p class="desc-title-testimonial">“Sejak konsultasi pertama sampai latihan berjalan, semuanya
                                        tertata dengan baik. Alatnya lengkap dan bersih, jadi latihan
                                        terasa nyaman!”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Budi Santoso</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Suasana Gym Nyaman dan Bersih!</p>
                                    <p class="desc-title-testimonial">“Suasana gymnya sangat nyaman dan bersih. Latihan jadi
                                        menyenangkan, tidak membosankan, dan hasilnya terasa nyata!”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Dewi Lestari</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Perjalanan Sehat yang Terarah!</p>
                                    <p class="desc-title-testimonial">“Saya kagum betapa efisien semuanya ditangani. Mereka membantu di
                                        setiap langkah, sehingga memulai hidup sehat jadi terasa mudah.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Andi Pratama</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Pelayanan Melebihi Harapan!</p>
                                    <p class="desc-title-testimonial">“Pelayanannya melebihi harapan. Dari pendaftaran sampai
                                        perpanjangan membership, semuanya berjalan lancar tanpa kendala.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Maya Putri</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Harga Terjangkau, Fasilitas Lengkap!</p>
                                    <p class="desc-title-testimonial">“Dengan harga paket yang terjangkau, fasilitasnya sangat lengkap.
                                        Sebanding dengan yang saya dapatkan setiap bulan.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Rizky Ramadhan</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Loker dan Ruang Ganti Bersih!</p>
                                    <p class="desc-title-testimonial">“Lokernya aman dan ruang gantinya bersih. Saya jadi lebih
                                        tenang menyimpan barang saat berolahraga, apalagi kamar mandinya
                                        juga rapi.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Fitri Handayani</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Perpanjangan Paket Sangat Cepat!</p>
                                    <p class="desc-title-testimonial">“Memperpanjang membership ternyata sangat cepat. Tidak perlu antre
                                        lama, cukup beberapa langkah dan masa aktif langsung diperbarui.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Agus Setiawan</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Nyaman Berolahraga Setiap Hari!</p>
                                    <p class="desc-title-testimonial">“Gymnya luas dan tidak sesak. Saya bisa berolahraga dengan tenang
                                        kapan pun datang, karena alatnya selalu tersedia dan tidak perlu
                                        antre.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Nadia Safitri</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Area Cardio yang Lengkap!</p>
                                    <p class="desc-title-testimonial">“Mesin cardio-nya banyak dan semuanya berfungsi dengan baik. Tidak
                                        perlu menunggu lama untuk bergiliran.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Hendra Wijaya</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Sauna yang Menyegarkan!</p>
                                    <p class="desc-title-testimonial">“Setelah latihan, bersantai di sauna terasa sangat menyegarkan.
                                        Otot jadi lebih rileks keesokan harinya.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Lestari Ningsih</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Kartu Member yang Sangat Praktis!</p>
                                    <p class="desc-title-testimonial">“Kartu membernya praktis dan jelas menampilkan masa berlaku. Saya
                                        selalu tahu kapan harus memperpanjang.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Dimas Kurniawan</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Staf Ramah dan Cepat Tanggap!</p>
                                    <p class="desc-title-testimonial">“Stafnya ramah dan selalu cepat membantu setiap pertanyaan saya
                                        tentang paket dan pembayaran.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Putri Anggraini</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Pembayaran Mudah dan Jelas!</p>
                                    <p class="desc-title-testimonial">“Proses pembayaran sangat jelas dan mudah. Bukti bayar
                                        diverifikasi dengan cepat, jadi membership langsung aktif.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Eko Prasetyo</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Pilihan Paket Sesuai Kebutuhan!</p>
                                    <p class="desc-title-testimonial">“Pilihan paketnya beragam, jadi saya bisa memilih yang sesuai
                                        dengan anggaran dan kebutuhan saya.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Rina Marlina</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="data-spot-testimonial">
                            <div class="button load-more d-inline-flex">
                                <span class="btn-text">Muat Lebih Banyak</span>
                                <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ========================= [ Testimonials section all separate Exit ] ========================= -->
@endsection