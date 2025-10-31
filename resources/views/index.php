<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page Radian Edu Solution</title>

    <!-- Tailwind & Alpine -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .fade-enter,
        .fade-leave {
            transition: opacity 1s ease;
        }

        .fade-enter-start,
        .fade-leave-end {
            opacity: 0;
        }

        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .fade-up.active {
            opacity: 1;
            transform: translateY(0);
        }

        .parallax {
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Glow halus di mobile */
        @media (max-width: 768px) {
            nav a:hover {
                text-shadow: 0 0 6px rgba(59, 130, 246, 0.5);
            }
        }
    </style>
</head>

<body class="bg-gray-900 text-white relative overflow-x-hidden">

    <!-- ✅ Navbar -->
    <nav x-data="{ navOpen: false, scrollY: 0, active: 'Beranda' }" x-init="
            window.addEventListener('scroll', () => {
                scrollY = window.scrollY;
                const sections = document.querySelectorAll('section[id]');
                let current = 'Beranda';
                sections.forEach(section => {
                    const top = section.offsetTop - 100;
                    const bottom = top + section.offsetHeight;
                    if (scrollY >= top && scrollY < bottom) {
                        current = section.getAttribute('id');
                    }
                });
                const mapping = {
                    'tentang': 'Tentang Kami',
                    'layanan': 'Layanan',
                    'testimoni': 'Testimoni',
                    'acara': 'Acara',
                    'kontak': 'Kontak'
                };
                active = mapping[current] || 'Beranda';
            });
        " :class="scrollY > 20 
            ? 'bg-black/70 shadow-lg backdrop-blur-md border-b border-white/10' 
            : 'bg-transparent border-transparent'" class="fixed w-full z-50 top-0 left-0 transition-all duration-500">

        <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">
            <!-- Logo -->
            <a href="#" class="flex items-center space-x-2 group">
                <img src="https://radianpriority.com/img/logo-radian.webp" alt="Logo"
                    class="h-12 transition-transform duration-300 group-hover:scale-105">
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8 text-white font-medium">
                <template x-for="link in [
                    { name: 'Beranda', href: '#' },
                    { name: 'Tentang Kami', href: '#tentang' },
                    { name: 'Layanan', href: '#layanan' },
                    { name: 'Testimoni', href: '#testimoni' },
                    { name: 'Acara', href: '#acara' },
                    { name: 'Kontak', href: '#kontak' }
                ]" :key="link.name">
                    <a :href="link.href" @click="navOpen = false"
                        class="relative after:absolute after:left-0 after:bottom-0 after:h-[2px] after:w-0 after:bg-gradient-to-r from-blue-400 to-purple-500 after:transition-all after:duration-300 hover:after:w-full transition-colors duration-300"
                        :class="active === link.name ? 'text-blue-400 after:w-full' : 'hover:text-blue-300'">
                        <span x-text="link.name"></span>
                    </a>
                </template>
            </div>

            <!-- Mobile Button -->
            <button @click="navOpen = !navOpen" class="md:hidden text-white focus:outline-none">
                <svg x-show="!navOpen" xmlns="http://www.w3.org/2000/svg"
                    class="h-8 w-8 transition-transform duration-300" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="navOpen" xmlns="http://www.w3.org/2000/svg"
                    class="h-8 w-8 rotate-180 transition-transform duration-300" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="navOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4"
            class="md:hidden bg-black/90 backdrop-blur-xl text-white px-6 py-6 space-y-3 border-t border-white/10 shadow-lg rounded-b-2xl">
            <template x-for="link in [
                { name: 'Beranda', href: '#' },
                { name: 'Tentang Kami', href: '#tentang' },
                { name: 'Layanan', href: '#layanan' },
                { name: 'Testimoni', href: '#testimoni' },
                { name: 'Acara', href: '#acara' },
                { name: 'Kontak', href: '#kontak' }
            ]" :key="link.name">
                <a :href="link.href" @click="navOpen = false" class="block px-4 py-3 rounded-xl font-medium text-base tracking-wide 
                    transition-all duration-300 relative overflow-hidden group"
                    :class="active === link.name ? 'text-blue-400 bg-white/10 shadow-inner' : 'hover:text-blue-300'">
                    <span x-text="link.name" class="relative z-10"></span>
                    <span
                        class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-purple-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></span>
                </a>
            </template>
        </div>
    </nav>

    <!-- ✅ Hero Carousel -->
    <section x-data="{ 
            activeSlide: 0, 
            slides: [
                {
                    image: 'https://radianpriority.com/img/supercamp.webp',
                    title: 'Radian Edu Solution',
                    subtitle: 'Lembaga Privat, Bimbel dan Supercamp Bergaransi dengan Pengajar, Metode serta Teknologi Terbaik Guna Menuju Masa Depan Cemerlang.',
                    button: 'Mulai Sekarang',
                    link: 'https://radianpriority.com/',
                    newTab: true
                },
                {
                    image: 'https://radianpriority.com/img/privat-rutin.webp',
                    title: 'Tingkatkan Wawasan dan Karier Bersama Webinar Inspiratif',
                    subtitle: 'Ikuti berbagai webinar interaktif seputar teknologi, bisnis, dan pengembangan diri yang dibawakan oleh para ahli di bidangnya.',
                    button: 'Lihat Jadwal Webinar',
                    link: '#acara',
                    newTab: false
                }
            ],
            interval: null,
            next() { this.activeSlide = (this.activeSlide + 1) % this.slides.length },
            prev() { this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length }
        }" x-init="
            interval = setInterval(() => next(), 6000);
            window.addEventListener('beforeunload', () => clearInterval(interval));
        " class="relative h-screen w-full overflow-hidden z-10">

        <!-- Slides -->
        <template x-for="(slide, index) in slides" :key="index">
            <div x-show="activeSlide === index" x-transition:enter="fade-enter"
                x-transition:enter-start="fade-enter-start" x-transition:leave="fade-leave"
                x-transition:leave-end="fade-leave-end"
                class="absolute inset-0 flex flex-col items-center justify-center text-center bg-cover bg-center parallax"
                :style="`background-image: url(${slide.image});`" x-cloak>

                <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/50 to-black/30"></div>

                <div class="relative z-10 px-6 max-w-3xl mx-auto"
                    x-effect="$el.querySelectorAll('.fade-up').forEach((el,i)=>{el.classList.remove('active'); setTimeout(()=>{el.classList.add('active');},i*300);})">
                    <h1 class="text-4xl md:text-6xl font-extrabold mb-6 fade-up leading-tight drop-shadow-lg"
                        x-text="slide.title"></h1>
                    <p class="text-lg md:text-2xl text-gray-200 mb-10 fade-up font-light leading-relaxed drop-shadow-md"
                        x-text="slide.subtitle"></p>
                    <a :href="slide.link" :target="slide.newTab ? '_blank' : '_self'"
                        class="bg-blue-600 text-white font-semibold px-8 py-3 rounded-full hover:bg-blue-700 transition transform hover:scale-105 fade-up shadow-lg"
                        x-text="slide.button"></a>
                </div>
            </div>
        </template>

        <!-- Indicators -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 flex space-x-3 z-20">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="activeSlide = index" :class="activeSlide === index ? 'bg-white w-4' : 'bg-white/50 w-3'"
                    class="h-3 rounded-full transition-all duration-300"></button>
            </template>
        </div>

        <!-- Navigation -->
        <button @click="prev()"
            class="absolute left-5 top-1/2 transform -translate-y-1/2 bg-white/20 hover:bg-white/40 text-white p-3 rounded-full backdrop-blur-md transition z-20">
            &#10094;
        </button>
        <button @click="next()"
            class="absolute right-5 top-1/2 transform -translate-y-1/2 bg-white/20 hover:bg-white/40 text-white p-3 rounded-full backdrop-blur-md transition z-20">
            &#10095;
        </button>
    </section>

    <!-- Tentang Kami -->
    <section id="tentang" class="relative py-24 bg-white text-black" x-data x-init="
$nextTick(() => {
    const title = $el.querySelector('.fade-title');
    const sections = $el.querySelectorAll('.fade-up-section');

    const titleObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                title.classList.add('active');
                titleObserver.unobserve(entry.target);

                // Setelah judul muncul, munculkan elemen lain satu per satu
                setTimeout(() => {
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if(entry.isIntersecting){
                                const index = Array.from(sections).indexOf(entry.target);
                                setTimeout(() => entry.target.classList.add('active'), index * 250);
                                observer.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.2 });
                    sections.forEach(section => observer.observe(section));
                }, 400);
            }
        });
    }, { threshold: 0.2 });

    titleObserver.observe(title);
});
">
        <div class="container mx-auto px-6 flex flex-col gap-10">
            <h2 class="text-3xl md:text-4xl font-bold fade-title text-center opacity-0 transform translate-y-8">
                Tentang Kami
            </h2>

            <div class="flex flex-col md:flex-row items-center gap-10">
                <!-- Gambar -->
                <div class="md:w-1/2 flex justify-center fade-up-section opacity-0 transform translate-y-8">
                    <img src="https://radianpriority.com/img/ABOUT.webp" alt="Tentang Kami"
                        class="w-4/5 md:w-5/6 lg:w-4/5 rounded-2xl shadow-lg hover:scale-105 transition-transform duration-500">
                </div>

                <!-- Deskripsi -->
                <div
                    class="md:w-1/2 space-y-6 fade-up-section opacity-0 transform translate-y-8 text-justify leading-relaxed">
                    <p class="text-lg">
                        <span class="font-semibold text-blue-700">Radian Edu Solution</span> adalah lembaga yang
                        berfokus pada
                        pengembangan solusi pendidikan modern berbasis teknologi. Kami berkomitmen menghadirkan metode
                        pembelajaran
                        yang inovatif, efektif, dan relevan dengan kebutuhan dunia pendidikan saat ini.
                    </p>
                    <p class="text-lg">
                        Dengan motto <span class="font-semibold">“Best Partner for Accelerating Your Growth”</span>,
                        Radian hadir
                        sebagai mitra terbaik bagi sekolah dan lembaga pendidikan untuk mempercepat transformasi menuju
                        institusi
                        unggulan yang berdaya saing tinggi.
                    </p>
                    <p class="text-lg">
                        Melalui berbagai program seperti pelatihan guru, sistem pembelajaran digital, hingga webinar
                        edukatif, kami
                        membantu meningkatkan kualitas pembelajaran sekaligus memperluas wawasan seluruh insan
                        pendidikan di Indonesia.
                    </p>

                    <a href="https://radianedu.com/"
                        class="inline-block bg-blue-600 text-white px-6 py-3 rounded-full hover:bg-blue-700 transition font-semibold">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>

        <!-- Animasi -->
        <style>
            .fade-title {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.8s ease-out;
            }

            .fade-title.active {
                opacity: 1;
                transform: translateY(0);
            }

            .fade-up-section {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.8s ease-out;
            }

            .fade-up-section.active {
                opacity: 1;
                transform: translateY(0);
            }
        </style>
    </section>

    <section id="layanan" class="bg-gray-50 py-24">
        <div class="max-w-6xl mx-auto px-6 text-center">

            <!-- Judul Section -->
            <h2 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mb-4 opacity-0 translate-y-8 transition-all duration-1000 ease-out"
                id="layanan-title">
                Layanan Kami
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto mb-16 opacity-0 translate-y-8 transition-all duration-1000 ease-out delay-200"
                id="layanan-subtitle">
                Kami menyediakan berbagai layanan pendidikan terbaik untuk membantu siswa meraih prestasi akademik dan
                masa depan yang gemilang.
            </p>

            <!-- Grid Layanan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-10">

                <!-- Privat Rutin -->
                <div class="bg-white rounded-2xl shadow-md p-8 hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2 hover:border-cyan-400 border border-transparent opacity-0 translate-y-8"
                    data-animate>
                    <div class="flex justify-center mb-6">
                        <div
                            class="bg-cyan-100 text-cyan-600 p-4 rounded-full transition-all duration-500 hover:bg-gradient-to-r hover:from-cyan-400 hover:to-blue-500 hover:text-white">
                            <!-- Ikon Privat Rutin -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 14c3.866 0 7 1.567 7 3.5V20H5v-2.5C5 15.567 8.134 14 12 14zM12 12a4 4 0 100-8 4 4 0 000 8z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Privat Rutin</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Belajar intensif bersama tutor profesional yang siap membimbingmu secara personal sesuai
                        kebutuhan.
                    </p>
                </div>

                <!-- Tryout Online -->
                <div class="bg-white rounded-2xl shadow-md p-8 hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2 hover:border-cyan-400 border border-transparent opacity-0 translate-y-8"
                    data-animate>
                    <div class="flex justify-center mb-6">
                        <div
                            class="bg-cyan-100 text-cyan-600 p-4 rounded-full transition-all duration-500 hover:bg-gradient-to-r hover:from-cyan-400 hover:to-blue-500 hover:text-white">
                            <!-- Ikon Laptop Tryout -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 12h18v2H3v-2zm8-8h5m-5 4h3m-7 0h.01M8 9h.01" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Tryout Online</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Uji kemampuanmu dengan simulasi ujian berbasis komputer dan dapatkan hasil analisis yang akurat.
                    </p>
                </div>

                <!-- Bimbingan UTBK -->
                <div class="bg-white rounded-2xl shadow-md p-8 hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2 hover:border-cyan-400 border border-transparent opacity-0 translate-y-8"
                    data-animate>
                    <div class="flex justify-center mb-6">
                        <div
                            class="bg-cyan-100 text-cyan-600 p-4 rounded-full transition-all duration-500 hover:bg-gradient-to-r hover:from-cyan-400 hover:to-blue-500 hover:text-white">
                            <!-- Ikon Buku (UTBK) -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 19.5A2.5 2.5 0 016.5 17H20M4 4.5A2.5 2.5 0 016.5 2H20v20H6.5A2.5 2.5 0 014 19.5V4.5z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Bimbingan UTBK</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Siapkan diri menghadapi UTBK dengan bimbingan intensif, strategi belajar efektif, dan latihan
                        soal terarah.
                    </p>
                </div>

                <!-- Konsultasi Pendidikan -->
                <div class="bg-white rounded-2xl shadow-md p-8 hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2 hover:border-cyan-400 border border-transparent opacity-0 translate-y-8"
                    data-animate>
                    <div class="flex justify-center mb-6">
                        <div
                            class="bg-cyan-100 text-cyan-600 p-4 rounded-full transition-all duration-500 hover:bg-gradient-to-r hover:from-cyan-400 hover:to-blue-500 hover:text-white">
                            <!-- Ikon Chat -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 10h8m-8 4h5m7-6v8a2 2 0 01-2 2H8l-4 4V6a2 2 0 012-2h12a2 2 0 012 2z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Konsultasi Pendidikan</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Diskusikan rencana belajar dan pilihan jurusan terbaik bersama konsultan pendidikan kami.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <script>
        // Animasi fade-up untuk section Layanan
        const layananElements = document.querySelectorAll('[data-animate]');
        const layananTitle = document.getElementById('layanan-title');
        const layananSubtitle = document.getElementById('layanan-subtitle');

        const observerLayanan = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('opacity-0', 'translate-y-8');
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                }
            });
        }, { threshold: 0.2 });

        [layananTitle, layananSubtitle, ...layananElements].forEach(el => observerLayanan.observe(el));
    </script>





    <!-- Testimonial Section -->
    <section id="testimoni" class="relative py-24 bg-white text-gray-900" x-data x-init="
$nextTick(() => {
    const title = $el.querySelector('.fade-title');
    const testimonials = $el.querySelectorAll('.fade-up-testimoni');

    // Fade-in judul terlebih dahulu
    const titleObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                title.classList.add('active');
                titleObserver.unobserve(entry.target);

                // Delay sebelum kartu muncul satu per satu
                setTimeout(() => {
                    const observerTestimonials = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                const index = Array.from(testimonials).indexOf(entry.target);
                                setTimeout(() => entry.target.classList.add('active'), index * 250);
                                observerTestimonials.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.2 });
                    testimonials.forEach(card => observerTestimonials.observe(card));
                }, 400); // jeda sebelum animasi kartu mulai
            }
        });
    }, { threshold: 0.2 });

    titleObserver.observe(title);
});
">
        <div class="container mx-auto px-6 text-center">
            <h3 class="text-3xl md:text-4xl font-bold mb-12 fade-title opacity-0 transform translate-y-8">
                Apa Kata <span class="text-blue-700">Alumni Radian?</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <template x-for="testimoni in [
                {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/Frame-6.webp', nama:'Sekar', jurusan:'UI - FKG', isi:'Alhamdulillah dengan bergabung bersama Radian bisa membantu saya untuk mencari jurusan impian saya yaitu Psikologi Kedokteran Gigi UI.'},
                {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/Frame-10.webp', nama:'NaDhif', jurusan:'IPB - Sekolah Bisnis', isi:'Belajar di Radian benar-benar membantu saya memahami soal-soal UTBK dan melatih kecepatan berpikir.'},
                {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/Frame-5.webp', nama:'Mikhi', jurusan:'UI - Kedokteran', isi:'Radian membantu saya mempersiapkan diri menghadapi UTBK dengan metode belajar yang menyenangkan.'},
                {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/Frame-9.webp', nama:'Ajriya', jurusan:'UI - Teknik Komputer', isi:'Kelasnya interaktif dan mentornya sangat suportif, saya jadi lebih percaya diri menghadapi UTBK.'},
                {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/Frame-21-1-2048x2048.webp', nama:'Ikhsan', jurusan:'UNPAD - Hubungan Internasional', isi:'Materi Radian sangat terstruktur dan membantu saya mencapai target nilai.'},
                {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/Frame-23-3-2048x2048.webp', nama:'Kevin', jurusan:'UNAIR - Kedokteran', isi:'Belajar di Radian sangat efektif, dengan bimbingan mentor saya bisa lolos ke universitas impian.'}
            ]" :key="testimoni.nama">
                    <blockquote
                        class="fade-up-testimoni opacity-0 transform translate-y-10 bg-white border border-gray-200 rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-700 ease-out flex flex-col justify-between">
                        <svg xmlns='http://www.w3.org/2000/svg' class='h-8 w-8 text-blue-600 mb-3' fill='currentColor'
                            viewBox='0 0 24 24'>
                            <path
                                d='M9.17 6A6 6 0 0 0 3 12v6h6v-6H6c0-1.66 1.34-3 3-3V6zm11 0a6 6 0 0 0-6 6v6h6v-6h-3c0-1.66 1.34-3 3-3V6z' />
                        </svg>
                        <p class="text-gray-700 mb-4 italic leading-relaxed" x-text="`“${testimoni.isi}”`"></p>
                        <footer class="flex items-center gap-3 mt-4">
                            <img :src="testimoni.img" alt="Foto siswa"
                                class="w-12 h-12 rounded-full object-cover ring-2 ring-blue-100">
                            <div class="text-left">
                                <div class="font-semibold text-gray-900" x-text="testimoni.nama"></div>
                                <div class="text-xs text-blue-600" x-text="testimoni.jurusan"></div>
                            </div>
                        </footer>
                    </blockquote>
                </template>
            </div>
        </div>

        <!-- Animasi -->
        <style>
            .fade-title {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.8s ease-out;
            }

            .fade-title.active {
                opacity: 1;
                transform: translateY(0);
            }

            .fade-up-testimoni {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.8s ease-out;
            }

            .fade-up-testimoni.active {
                opacity: 1;
                transform: translateY(0);
            }
        </style>
    </section>



    <!-- Acara Webinar -->
    <section id="acara" class="relative py-24 bg-gradient-to-b from-blue-50 to-blue-100 text-black" x-data="{
        showAll: false,
        webinars: [
            {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/lainnya-scaled.webp', title:'AI & Masa Depan Dunia Kerja', date:'25 November 2025', speaker:'Dr. Sinta Wijaya', desc:'Pelajari bagaimana AI mengubah cara kita bekerja.'},
            {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/lainnya-scaled.webp', title:'Cybersecurity di Era Digital', date:'5 Desember 2025', speaker:'Ir. Fadli Rahman', desc:'Strategi menjaga keamanan data.'},
            {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/lainnya-scaled.webp', title:'Inovasi Startup 2025', date:'10 Desember 2025', speaker:'Budi Santoso', desc:'Menjelajahi tren dan peluang bisnis.'},
            {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/lainnya-scaled.webp', title:'Digital Marketing 2025', date:'15 Desember 2025', speaker:'Rina Marlina', desc:'Bangun strategi marketing digital yang efektif.'},
            {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/lainnya-scaled.webp', title:'Desain UX Modern', date:'20 Desember 2025', speaker:'Ahmad Yusuf', desc:'Bagaimana desain UX meningkatkan konversi bisnis.'},
            {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/lainnya-scaled.webp', title:'Pemanfaatan Cloud 2025', date:'25 Desember 2025', speaker:'Andi Setiawan', desc:'Gunakan cloud untuk skalabilitas bisnis modern.'},
            {img:'https://privatjogja.radianpriority.com/wp-content/uploads/2023/12/lainnya-scaled.webp', title:'Manajemen Produk Digital', date:'28 Desember 2025', speaker:'Dewi Anggraini', desc:'Pelajari strategi pengelolaan produk digital.'}
        ],
        toggleShowAll() {
            this.showAll = !this.showAll;
        }
    }">

        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Acara</h2>
            <p class="max-w-2xl mx-auto mb-12">
                Ikuti acara webinar eksklusif kami untuk mempelajari strategi digital, teknologi modern,
                serta peluang bisnis bersama para profesional di bidangnya.
            </p>

            <!-- Grid Card -->
            <div class="grid md:grid-cols-3 gap-8">
                <template x-for="(webinar, index) in (showAll ? webinars : webinars.slice(0, 6))" :key="index">
                    <div
                        class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transform hover:-translate-y-2 transition duration-700">
                        <img :src="webinar.img" class="w-full h-48 object-cover" alt="">
                        <div class="p-6 text-left">
                            <h3 class="text-xl font-bold mb-2" x-text="webinar.title"></h3>
                            <p class="text-sm text-gray-600 mb-2">
                                📅 <span x-text="webinar.date"></span> | 🎙️ <span x-text="webinar.speaker"></span>
                            </p>
                            <p class="mb-6" x-text="webinar.desc"></p>
                            <a href="https://api.whatsapp.com/send/?phone=6287881597603&text=Hai%2C+saya+melihat+informasi+tentang+program+Radian..."
                                class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-full font-semibold shadow-md transition duration-300">
                                Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Tombol toggle -->
            <template x-if="webinars.length > 6">
                <div class="mt-12">
                    <button @click="toggleShowAll()"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-full font-semibold shadow-lg transition duration-300 transform hover:scale-105">
                        <span x-text="showAll ? 'Tampilkan Lebih Sedikit' : 'Lihat Semua Acara'"></span>
                    </button>
                </div>
            </template>
        </div>
    </section>


    <!-- Animasi tambahan -->
    <style>
        .fade-up-section {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease-out;
        }

        .fade-up-section.active {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-up-card {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease-out;
        }

        .fade-up-card.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>

    <!-- Script Alpine tambahan -->
    <script>
        function initAnimations() {
            // Untuk judul dan deskripsi
            const sections = document.querySelectorAll('.fade-up-section');
            const observerSections = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        observerSections.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });
            sections.forEach(el => observerSections.observe(el));

            // Untuk card (awal)
            refreshAnimations();
        }

        function refreshAnimations() {
            const cards = document.querySelectorAll('.fade-up-card');
            const observerCards = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const index = Array.from(cards).indexOf(entry.target);
                        setTimeout(() => entry.target.classList.add('active'), index * 150);
                        observerCards.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });
            cards.forEach(card => observerCards.observe(card));
        }
    </script>




    <section id="kontak" class="py-24 bg-white text-gray-800" x-data x-init="
  const cards = $el.querySelectorAll('.fade-up-card');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const index = Array.from(cards).indexOf(entry.target);
        setTimeout(() => entry.target.classList.add('active'), index * 200);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });
  cards.forEach(card => observer.observe(card));
">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-2 fade-up-card">Hubungi Kami</h2>
            <div class="w-24 h-1 bg-cyan-400 mx-auto mb-6 rounded fade-up-card"></div>
            <p class="max-w-2xl mx-auto mb-12 text-gray-600 fade-up-card">
                Punya pertanyaan lain? Silahkan hubungi kami melalui kontak di bawah ini.
            </p>

            <!-- Grid 2x2 -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 max-w-5xl mx-auto">

                <!-- Alamat -->
                <div
                    class="bg-gray-50 p-8 rounded-xl shadow hover:shadow-lg transition flex flex-col items-center fade-up-card">
                    <div class="text-cyan-400 mb-4">
                        <!-- Ikon Lokasi -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 11c1.38 0 2.5-1.12 2.5-2.5S13.38 6 12 6s-2.5 1.12-2.5 2.5S10.62 11 12 11z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">Alamat</h3>
                    <p class="text-gray-600">Jl. Gambir No.8A, Kocoran, Caturtunggal, Kec. Depok, Kabupaten Sleman,
                        Daerah Istimewa Yogyakarta 55281</p>
                </div>

                <!-- WhatsApp -->
                <div
                    class="bg-gray-50 p-8 rounded-xl shadow hover:shadow-lg transition flex flex-col items-center fade-up-card">
                    <div class="text-cyan-400 mb-4">
                        <!-- Ikon WhatsApp -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" viewBox="0 0 24 24"
                            fill="currentColor">
                            <path
                                d="M16.705 14.332c-.267-.133-1.583-.783-1.83-.872-.248-.09-.43-.133-.61.134-.182.267-.7.872-.857 1.05-.157.18-.315.2-.583.067-.266-.134-1.122-.413-2.137-1.316-.79-.705-1.324-1.574-1.48-1.841-.156-.267-.017-.412.117-.545.12-.12.266-.315.4-.472.134-.157.178-.268.267-.445.089-.178.045-.334-.022-.467-.067-.134-.61-1.47-.836-2.016-.22-.528-.445-.456-.61-.466l-.52-.01c-.178 0-.467.066-.713.333-.246.267-.934.912-.934 2.223 0 1.311.957 2.577 1.09 2.754.133.178 1.884 2.88 4.568 4.037.639.275 1.138.44 1.528.563.642.205 1.225.176 1.687.107.514-.078 1.583-.647 1.806-1.272.223-.625.223-1.16.156-1.272-.067-.112-.245-.178-.512-.311z" />
                            <path
                                d="M12.004 2C6.488 2 2 6.487 2 12.002c0 2.114.555 4.064 1.603 5.806L2 22l4.334-1.564c1.662.91 3.534 1.386 5.67 1.386h.002c5.515 0 10.002-4.487 10.002-10.002C22.006 6.487 17.52 2 12.004 2zm0 17.836c-1.803 0-3.504-.488-4.998-1.411l-.358-.213-2.577.931.888-2.647-.234-.408a8.064 8.064 0 01-1.26-4.086c0-4.46 3.63-8.09 8.089-8.09 4.46 0 8.09 3.63 8.09 8.09 0 4.46-3.63 8.09-8.09 8.09z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">WhatsApp</h3>
                    <p class="text-gray-600">+62 895 2640 1260</p>
                </div>

                <!-- Surat Elektronik (Email) -->
                <div
                    class="bg-gray-50 p-8 rounded-xl shadow hover:shadow-lg transition flex flex-col items-center fade-up-card">
                    <div class="text-cyan-400 mb-4">
                        <!-- Ikon Amplop -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 8l9 6 9-6M4 6h16a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">Surat Elektronik</h3>
                    <p class="text-gray-600">radian@gmail.com</p>
                </div>

                <!-- Jam Pelayanan -->
                <div
                    class="bg-gray-50 p-8 rounded-xl shadow hover:shadow-lg transition flex flex-col items-center fade-up-card">
                    <div class="text-cyan-400 mb-4">
                        <!-- Ikon Jam -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">Jam Pelayanan</h3>
                    <p class="text-gray-600">Senin - Jumat  </p>
                    <p class="text-gray-600">8:00 - 17:00</p>
                </div>
            </div>
        </div>

        <!-- Animasi CSS -->
        <style>
            .fade-up-card {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.8s ease-out;
            }

            .fade-up-card.active {
                opacity: 1;
                transform: translateY(0);
            }
        </style>
    </section>

    <footer id="footer" class="bg-black text-white py-16 opacity-0 translate-y-8 transition-all duration-1000 ease-out">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-12">

            <!-- Kolom 1: Info Utama -->
            <div>
                <h3 class="text-2xl font-bold mb-4 text-white">Radian Edu Solution</h3>
                <p class="text-gray-400 leading-relaxed mb-4">
                    Jl. Gambir No.8A, Kocoran, Caturtunggal, Kec. Depok, Kabupaten Sleman,<br>
                    Daerah Istimewa Yogyakarta 55281
                </p>
                <p class="text-gray-300"><span class="font-semibold text-white">Phone:</span> +62 895 2640 1260</p>
                <p class="text-gray-300"><span class="font-semibold text-white">Email:</span> radian@gmail.com</p>
            </div>

            <!-- Kolom 2: Tautan -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Tautan</h4>
                <ul class="space-y-3 text-gray-400">
                    <li><a href="#" class="hover:text-cyan-400 transition"><span class="text-cyan-400">›</span>
                            Beranda</a></li>
                    <li><a href="#tentang" class="hover:text-cyan-400 transition"><span class="text-cyan-400">›</span>
                            Tentang Kami</a></li>
                    <li><a href="#testimoni" class="hover:text-cyan-400 transition"><span class="text-cyan-400">›</span>
                            Testimoni</a></li>
                    <li><a href="#acara" class="hover:text-cyan-400 transition"><span class="text-cyan-400">›</span>
                            Acara</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Program & Layanan -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Program & Layanan</h4>
                <ul class="space-y-3 text-gray-400">
                    <li><a href="#layanan" class="hover:text-cyan-400 transition"><span class="text-cyan-400">›</span>
                            Privat
                            Rutin</a></li>
                    <li><a href="#layanan" class="hover:text-cyan-400 transition"><span class="text-cyan-400">›</span>
                            Tryout
                            Online</a></li>
                    <li><a href="#layanan" class="hover:text-cyan-400 transition"><span class="text-cyan-400">›</span>
                            Bimbingan UTBK</a></li>
                    <li><a href="#layanan" class="hover:text-cyan-400 transition"><span class="text-cyan-400">›</span>
                            Konsultasi Pendidikan</a></li>
                </ul>
            </div>

            <!-- Kolom 4: Ikuti Kami -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Ikuti Kami</h4>
                <p class="text-gray-400 mb-5">
                    Jangan lupa follow akun resmi kami untuk mendapatkan update acara dan promo terbaru.
                </p>
                <div class="flex items-center gap-4">
                    <a href="https://www.instagram.com/radianprivat?igsh=Z2k1bGI0MWRhYnZw" target="_blank"
                        class="border border-gray-600 rounded-full p-2.5 hover:border-cyan-400 hover:text-cyan-400 transition">
                        <!-- Ikon Instagram -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zM12 9a3 3 0 110 6 3 3 0 010-6zm4.5-.25a.75.75 0 110-1.5.75.75 0 010 1.5z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Garis bawah -->
        <div class="mt-12 border-t border-gray-800 pt-6 text-center text-gray-500 text-sm">
            © 2025 Radian Edu Solution. All rights reserved.
        </div>
    </footer>

    <script>
        // Efek fade-in dan sedikit fade-up saat footer masuk viewport
        const footer = document.getElementById('footer');
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    footer.classList.remove('opacity-0', 'translate-y-8');
                    footer.classList.add('opacity-100', 'translate-y-0');
                }
            });
        }, { threshold: 0.2 });

        observer.observe(footer);
    </script>


</body>

</html>