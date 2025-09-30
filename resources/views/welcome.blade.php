<!DOCTYPE html>
<html lang="id" class="scroll-smooth bg-black">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TopUp Game - Welcome</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    {{-- Tailwind v3 --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Font Awesome 6 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    {{-- AOS --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    {{-- Flowbite --}}
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.3.0/dist/flowbite.min.css" rel="stylesheet" />

    {{-- Custom theme --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00ff41',
                        dark: '#0d0d0d',
                        'darker': '#050505',
                        'gaming-blue': '#00d4ff',
                        'gaming-purple': '#b300ff',
                        'gaming-pink': '#ff0099'
                    },
                    fontFamily: {
                        'orbitron': ['Orbitron', 'sans-serif'],
                        'rajdhani': ['Rajdhani', 'sans-serif']
                    },
                    animation: {
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'counter': 'counter 2s ease-out forwards',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 3s ease-in-out infinite',
                        'gradient': 'gradient 8s ease infinite',
                        'neon': 'neon 1.5s ease-in-out infinite alternate'
                    },
                    keyframes: {
                        glow: {
                            '0%': {
                                boxShadow: '0 0 5px #00ff41, 0 0 10px #00ff41'
                            },
                            '100%': {
                                boxShadow: '0 0 20px #00ff41, 0 0 40px #00ff41'
                            }
                        },
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-10px)'
                            }
                        },
                        gradient: {
                            '0%, 100%': {
                                'background-position': '0% 50%'
                            },
                            '50%': {
                                'background-position': '100% 50%'
                            }
                        },
                        neon: {
                            '0%': {
                                textShadow: '0 0 5px #00ff41, 0 0 10px #00ff41, 0 0 15px #00ff41, 0 0 20px #00ff41'
                            },
                            '100%': {
                                textShadow: '0 0 10px #00ff41, 0 0 20px #00ff41, 0 0 30px #00ff41, 0 0 40px #00ff41'
                            }
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Rajdhani', sans-serif;
            overflow-x: hidden;
        }

        .gaming-title {
            font-family: 'Orbitron', sans-serif;
        }

        .text-glow {
            text-shadow: 0 0 5px #00ff41, 0 0 10px #00ff41;
        }

        .neon-border {
            box-shadow: 0 0 10px #00ff41, inset 0 0 10px rgba(0, 255, 65, 0.1);
            border: 1px solid #00ff41;
        }

        .neon-text {
            animation: neon 1.5s ease-in-out infinite alternate;
        }

        .gaming-gradient {
            background: linear-gradient(45deg, #00ff41, #00d4ff, #b300ff, #ff0099);
            background-size: 400% 400%;
            animation: gradient 8s ease infinite;
        }

        .gaming-card {
            background: linear-gradient(135deg, rgba(0, 255, 65, 0.1), rgba(0, 212, 255, 0.1));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 255, 65, 0.3);
            transition: all 0.3s ease;
        }

        .gaming-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 255, 65, 0.3);
            border-color: #00ff41;
        }

        .gaming-button {
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .gaming-button:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            z-index: -1;
            transition: left 0.7s;
        }

        .gaming-button:hover:before {
            left: 100%;
        }

        .gaming-stats {
            position: relative;
            overflow: hidden;
        }

        .gaming-stats:after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(0, 255, 65, 0.2) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.5s;
        }

        .gaming-stats:hover:after {
            opacity: 1;
        }

        #particles-js {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .hero-bg {
            background: radial-gradient(circle at center, rgba(0, 255, 65, 0.1) 0%, transparent 70%);
        }

        .floating-icon {
            animation: float 3s ease-in-out infinite;
        }

        .cyber-grid {
            background-image:
                linear-gradient(rgba(0, 255, 65, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 65, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .gaming-input {
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(0, 255, 65, 0.3);
            transition: all 0.3s;
        }

        .gaming-input:focus {
            border-color: #00ff41;
            box-shadow: 0 0 10px rgba(0, 255, 65, 0.5);
        }
    </style>
</head>

<body class="bg-darker text-gray-100 cyber-grid">
    <div id="particles-js"></div>

    {{-- Navbar --}}
    <nav x-data="{ open: false }" class="relative z-20 bg-dark/80 backdrop-blur-lg border-b border-primary/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-3">
                    <div class="relative">
                        <i class="fa-solid fa-gamepad text-primary text-2xl floating-icon"></i>
                        <div class="absolute inset-0 rounded-full bg-primary/20 blur-md animate-pulse-slow"></div>
                    </div>
                    <span class="font-bold text-xl tracking-widest gaming-title">TOPUP<span
                            class="text-primary neon-text">GAME</span></span>
                </div>
                <div class="hidden md:flex space-x-4">
                    <a href="#features" class="px-3 py-2 rounded hover:bg-primary/10 transition font-medium">Fitur</a>
                    <a href="#stats" class="px-3 py-2 rounded hover:bg-primary/10 transition font-medium">Statistik</a>
                    <a href="#faq" class="px-3 py-2 rounded hover:bg-primary/10 transition font-medium">FAQ</a>
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 rounded border border-primary text-primary hover:bg-primary hover:text-black transition font-medium gaming-button">Login</a>
                    <a href="{{ route('register') }}"
                        class="px-4 py-2 rounded bg-primary text-black font-semibold hover:bg-green-500 transition font-bold gaming-button">Register</a>
                </div>
                <button @click="open = !open" class="md:hidden text-primary focus:outline-none">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
            </div>
            <div x-show="open" x-transition class="md:hidden bg-dark border-t border-primary/30 mt-2">
                <div class="px-2 pt-2 pb-4 space-y-2">
                    <a href="#features" @click="open = false"
                        class="block px-3 py-2 rounded hover:bg-primary/10 font-medium">Fitur</a>
                    <a href="#stats" @click="open = false"
                        class="block px-3 py-2 rounded hover:bg-primary/10 font-medium">Statistik</a>
                    <a href="#faq" @click="open = false"
                        class="block px-3 py-2 rounded hover:bg-primary/10 font-medium">FAQ</a>
                    <hr class="border-primary/20">
                    <a href="{{ route('login') }}" @click="open = false"
                        class="block px-3 py-2 rounded border border-primary text-primary hover:bg-primary hover:text-black transition font-medium gaming-button">Login</a>
                    <a href="{{ route('register') }}" @click="open = false"
                        class="block px-3 py-2 rounded bg-primary text-black font-semibold hover:bg-green-500 transition font-bold gaming-button">Register</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section id="hero"
        class="relative z-10 min-h-screen flex items-center justify-center text-center px-6 hero-bg">
        <div>
            <h1 id="hero-title"
                class="text-4xl md:text-7xl font-extrabold text-transparent bg-clip-text gaming-gradient gaming-title neon-text mb-4">
                TopUp Game Instan
            </h1>
            <p id="hero-sub" class="mt-4 text-lg md:text-xl text-gray-300 max-w-2xl mx-auto">
                Diamond, Coins, Voucher & banyak lagi. Pembayaran lengkap, proses kilat, harga terjangkau!
            </p>
            <div id="hero-btn" class="mt-8 flex justify-center space-x-4">
                <a href="#features"
                    class="px-6 py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition inline-block animate-glow gaming-button">
                    <i class="fa-solid fa-rocket mr-2"></i>Jelajahi Sekarang
                </a>
                <a href="#games"
                    class="px-6 py-3 rounded-lg border border-primary text-primary font-bold hover:bg-primary/10 transition inline-block gaming-button">
                    <i class="fa-solid fa-gamepad mr-2"></i>Lihat Game
                </a>
            </div>

            <!-- Game Icons -->
            <div class="mt-12 flex justify-center space-x-6">
                <div class="floating-icon" style="animation-delay: 0.2s;">
                    <div class="w-14 h-14 rounded-full flex items-center justify-center" style="background:#171A21;">
                        <i class="fab fa-steam text-2xl text-white"></i>
                    </div>
                </div>
                <div class="floating-icon" style="animation-delay: 0.5s;">
                    <div class="w-14 h-14 rounded-full flex items-center justify-center" style="background:#107C10;">
                        <i class="fab fa-xbox text-2xl text-white"></i>
                    </div>
                </div>
                <div class="floating-icon" style="animation-delay: 0.8s;">
                    <div class="w-14 h-14 rounded-full flex items-center justify-center" style="background:#003791;">
                        <i class="fab fa-playstation text-2xl text-white"></i>
                    </div>
                </div>
                <div class="floating-icon" style="animation-delay: 1.4s;">
                    <div class="w-14 h-14 rounded-full flex items-center justify-center" style="background:#34A853;">
                        <i class="fab fa-google-play text-2xl text-white"></i>
                    </div>
                </div>
            </div>
            {{-- <div class="floating-icon" style="animation-delay: 1.1s;">
                <i class="fab fa-nintendo-switch text-3xl text-gaming-red"></i>
            </div> --}}
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="relative z-10 px-6 py-20">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl md:text-5xl font-bold text-center text-primary mb-12 gaming-title neon-text"
                data-aos="fade-up">Kenapa Pilih Kami?</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="gaming-card rounded-xl p-6 text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary/20 mb-4">
                        <i class="fa-solid fa-bolt text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 gaming-title">Proses Kilat</h3>
                    <p class="text-gray-400">Top-up otomatis dalam hitungan detik.</p>
                </div>
                <div class="gaming-card rounded-xl p-6 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary/20 mb-4">
                        <i class="fa-solid fa-shield-halved text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 gaming-title">Aman & Terpercaya</h3>
                    <p class="text-gray-400">Transaksi tercatat & terpercaya 100%.</p>
                </div>
                <div class="gaming-card rounded-xl p-6 text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary/20 mb-4">
                        <i class="fa-solid fa-tags text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 gaming-title">Harga Bersaing</h3>
                    <p class="text-gray-400">Lebih murah & promo setiap hari.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section id="stats" class="relative z-10 px-6 py-20 bg-black/50">
        <div class="max-w-5xl mx-auto text-center">
            <h2 class="text-3xl md:text-5xl font-bold text-primary mb-12 gaming-title neon-text" data-aos="fade-up">
                Statistik Kami</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="gaming-stats p-4 rounded-lg bg-dark/50 border border-primary/20" data-aos="fade-up"
                    data-aos-delay="100">
                    <div class="text-3xl md:text-5xl font-bold text-primary gaming-title" data-target="12345">0</div>
                    <div class="text-gray-400 mt-2">Transaksi</div>
                </div>
                <div class="gaming-stats p-4 rounded-lg bg-dark/50 border border-primary/20" data-aos="fade-up"
                    data-aos-delay="200">
                    <div class="text-3xl md:text-5xl font-bold text-primary gaming-title" data-target="99">0</div>
                    <div class="text-gray-400 mt-2">% Sukses</div>
                </div>
                <div class="gaming-stats p-4 rounded-lg bg-dark/50 border border-primary/20" data-aos="fade-up"
                    data-aos-delay="300">
                    <div class="text-3xl md:text-5xl font-bold text-primary gaming-title" data-target="50">0</div>
                    <div class="text-gray-400 mt-2">Game</div>
                </div>
                <div class="gaming-stats p-4 rounded-lg bg-dark/50 border border-primary/20" data-aos="fade-up"
                    data-aos-delay="400">
                    <div class="text-3xl md:text-5xl font-bold text-primary gaming-title" data-target="24">0</div>
                    <div class="text-gray-400 mt-2">Jam Online</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Games --}}
    <section id="games" class="relative z-10 px-6 py-20">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl md:text-5xl font-bold text-center text-primary mb-12 gaming-title neon-text"
                data-aos="fade-up">Game Populer</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="gaming-card rounded-xl p-4 text-center" data-aos="fade-up" data-aos-delay="100">
                    <div
                        class="w-16 h-16 mx-auto bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mb-3">
                        <i class="fab fa-github text-white text-2xl"></i>
                    </div>
                    <h3 class="font-semibold gaming-title">Mobile Legends</h3>
                </div>
                <div class="gaming-card rounded-xl p-4 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div
                        class="w-16 h-16 mx-auto bg-gradient-to-br from-red-500 to-orange-500 rounded-lg flex items-center justify-center mb-3">
                        <i class="fab fa-youtube text-white text-2xl"></i>
                    </div>
                    <h3 class="font-semibold gaming-title">Delta Force</h3>
                </div>
                <div class="gaming-card rounded-xl p-4 text-center" data-aos="fade-up" data-aos-delay="300">
                    <div
                        class="w-16 h-16 mx-auto bg-gradient-to-br from-green-500 to-teal-500 rounded-lg flex items-center justify-center mb-3">
                        <i class="fab fa-whatsapp text-white text-2xl"></i>
                    </div>
                    <h3 class="font-semibold gaming-title">PUBG Mobile</h3>
                </div>
                <div class="gaming-card rounded-xl p-4 text-center" data-aos="fade-up" data-aos-delay="400">
                    <div
                        class="w-16 h-16 mx-auto bg-gradient-to-br from-yellow-500 to-red-500 rounded-lg flex items-center justify-center mb-3">
                        <i class="fab fa-amazon text-white text-2xl"></i>
                    </div>
                    <h3 class="font-semibold gaming-title">Genshin Impact</h3>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="relative z-10 px-6 py-20 bg-black/50">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-3xl md:text-5xl font-bold text-center text-primary mb-12 gaming-title neon-text"
                data-aos="fade-up">FAQ</h2>
            <div class="space-y-4" data-aos="fade-up" data-aos-delay="200">
                @foreach (['Bagaimana cara top-up?' => 'Pilih game → paket → bayar → otomatis masuk.', 'Berapa lama prosesnya?' => 'Rata-rata 30 detik setelah pembayaran.', 'Apakah aman?' => '100% tercatat & garansi uang kembali jika gagal.', 'Metode pembayaran apa saja?' => 'Semua e-wallet, bank & pulsa.'] as $q => $a)
                    <div x-data="{ open: false }" class="gaming-card rounded-xl">
                        <button @click="open = !open"
                            class="w-full px-5 py-4 text-left flex items-center justify-between">
                            <span class="font-semibold gaming-title">{{ $q }}</span>
                            <i :class="open ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'"
                                class="text-primary"></i>
                        </button>
                        <div x-show="open" x-transition class="px-5 pb-4 text-gray-300">
                            {{ $a }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="relative z-10 px-6 py-20 text-center">
        <div class="max-w-3xl mx-auto" data-aos="zoom-in">
            <h2 class="text-3xl md:text-5xl font-bold text-primary mb-4 gaming-title neon-text">Siap Bergabung?</h2>
            <p class="text-gray-300 mb-8 text-lg">Daftar sekarang & nikmati kemudahan top-up game dalam 1 klik!</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('register') }}"
                    class="px-8 py-4 rounded-lg bg-primary text-black font-bold text-lg hover:bg-green-500 transition inline-block animate-glow gaming-button">
                    <i class="fa-solid fa-user-plus mr-2"></i>Daftar Sekarang
                </a>
                <a href="#features"
                    class="px-8 py-4 rounded-lg border border-primary text-primary font-bold text-lg hover:bg-primary/10 transition inline-block gaming-button">
                    <i class="fa-solid fa-info-circle mr-2"></i>Lihat Fitur
                </a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="relative z-10 bg-dark border-t border-primary/20 text-center text-xs py-6">
        &copy; <span id="year"></span> TopUpGame. All rights reserved.
        <div class="mt-2 flex justify-center space-x-4">
            <a href="#" class="text-primary hover:text-gaming-blue transition"><i
                    class="fab fa-facebook"></i></a>
            <a href="#" class="text-primary hover:text-gaming-blue transition"><i
                    class="fab fa-twitter"></i></a>
            <a href="#" class="text-primary hover:text-gaming-pink transition"><i
                    class="fab fa-instagram"></i></a>
            <a href="#" class="text-primary hover:text-gaming-purple transition"><i
                    class="fab fa-discord"></i></a>
        </div>
    </footer>

    {{-- Scripts --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.3.0/dist/flowbite.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <script>
        AOS.init({
            once: true,
            duration: 800
        });

        // Counter animasi
        const counters = document.querySelectorAll('[data-target]');
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const update = () => {
                const current = +counter.innerText;
                const increment = target / 200;
                if (current < target) {
                    counter.innerText = Math.ceil(current + increment);
                    setTimeout(update, 10);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            ScrollTrigger.create({
                trigger: counter,
                start: 'top 90%',
                onEnter: update,
                once: true
            });
        });

        // GSAP hero
        const tl = gsap.timeline({
            defaults: {
                opacity: 0,
                y: 50,
                ease: 'power3.out'
            }
        });
        tl.from('#hero-title', {
                duration: 1,
                scale: 0.8,
                textShadow: '0 0 30px #00ff41'
            })
            .from('#hero-sub', {
                duration: 0.8
            }, '-=0.4')
            .from('#hero-btn', {
                duration: 0.8,
                scale: 0.8
            }, '-=0.3')
            .from('.floating-icon', {
                duration: 0.6,
                y: 30,
                opacity: 0,
                stagger: 0.2
            }, '-=0.5');

        // Particles
        particlesJS('particles-js', {
            particles: {
                number: {
                    value: 100,
                    density: {
                        enable: true,
                        value_area: 800
                    }
                },
                color: {
                    value: ["#00ff41", "#00d4ff", "#b300ff", "#ff0099"]
                },
                shape: {
                    type: "circle",
                    stroke: {
                        width: 0,
                        color: "#000000"
                    }
                },
                opacity: {
                    value: 0.5,
                    random: true,
                    anim: {
                        enable: true,
                        speed: 1,
                        opacity_min: 0.1,
                        sync: false
                    }
                },
                size: {
                    value: 3,
                    random: true,
                    anim: {
                        enable: true,
                        speed: 2,
                        size_min: 0.1,
                        sync: false
                    }
                },
                line_linked: {
                    enable: true,
                    distance: 150,
                    color: "#00ff41",
                    opacity: 0.2,
                    width: 1
                },
                move: {
                    enable: true,
                    speed: 2,
                    direction: "none",
                    random: true,
                    straight: false,
                    out_mode: "out",
                    bounce: false,
                }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: {
                        enable: true,
                        mode: "repulse"
                    },
                    onclick: {
                        enable: true,
                        mode: "push"
                    },
                    resize: true
                }
            },
            retina_detect: true
        });

        // Dynamic year
        document.getElementById('year').textContent = new Date().getFullYear();

        // Parallax effect for sections
        gsap.utils.toArray("section").forEach(section => {
            gsap.to(section, {
                backgroundPosition: `50% ${innerHeight / 2}px`,
                ease: "none",
                scrollTrigger: {
                    trigger: section,
                    start: "top bottom",
                    end: "bottom top",
                    scrub: true
                }
            });
        });
    </script>
</body>

</html>
