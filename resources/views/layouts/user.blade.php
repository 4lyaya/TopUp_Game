<!DOCTYPE html>
<html lang="id" class="bg-black">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'User') | TopUp Game</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />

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
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .gaming-title {
            font-family: 'Orbitron', 'sans-serif';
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

        .cyber-grid {
            background-image:
                linear-gradient(rgba(0, 255, 65, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 65, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        #particles-js {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        /* Ensure main content expands to push footer down */
        main {
            flex: 1 0 auto;
        }

        /* Footer styling */
        footer {
            flex-shrink: 0;
        }

        /* Navbar styling */
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #00ff41, #00d4ff);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .nav-link.active {
            color: #00ff41;
        }
    </style>
</head>

<body class="bg-darker text-gray-100 cyber-grid">
    <div id="particles-js"></div>

    <!-- ------- Header ------- -->
    <header class="sticky top-0 z-40 bg-dark/80 backdrop-blur-lg border-b border-primary/30">
        <div class="flex flex-col sm:flex-row items-center justify-between px-6 py-3">
            <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-3 mb-3 sm:mb-0">
                <div class="relative">
                    <i class="fa-solid fa-gamepad text-primary text-2xl floating-icon"></i>
                    <div class="absolute inset-0 rounded-full bg-primary/20 blur-md animate-pulse-slow"></div>
                </div>
                <span class="font-bold text-xl tracking-wider gaming-title neon-text">TOPUP<span
                        class="text-primary">GAME</span></span>
            </a>

            <div class="flex flex-col sm:flex-row items-center space-y-3 sm:space-y-0 sm:space-x-6 w-full sm:w-auto">
                <div class="flex items-center space-x-4">
                    <div
                        class="flex items-center space-x-2 text-sm bg-dark/50 px-3 py-2 rounded-lg border border-primary/20">
                        <i class="fa-solid fa-coins text-yellow-400"></i>
                        <span class="font-medium">Rp {{ number_format(auth()->user()->balance, 2) }}</span>
                    </div>
                    <div class="hidden sm:flex items-center space-x-2 text-sm">
                        <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center">
                            <i class="fa-solid fa-user text-primary"></i>
                        </div>
                        <span class="font-medium">{{ auth()->user()->name }}</span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button
                        class="px-4 py-2 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Navigation Bar -->
        <nav class="border-t border-primary/20 bg-dark/60 backdrop-blur">
            <div class="px-6 py-2">
                <div class="flex justify-center gap-1 md:gap-4">
                    <a href="{{ route('user.dashboard') }}"
                        class="nav-link px-3 py-2 rounded-md text-sm font-medium flex items-center @if (request()->is('user/dashboard')) active @endif">
                        <i class="fa-solid fa-home mr-2"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('user.topups.index') }}"
                        class="nav-link px-3 py-2 rounded-md text-sm font-medium flex items-center @if (request()->is('user/topups*')) active @endif">
                        <i class="fa-solid fa-gamepad mr-2"></i>
                        <span>Top-up Game</span>
                    </a>
                    <a href="{{ route('user.transactions.history') }}"
                        class="nav-link px-3 py-2 rounded-md text-sm font-medium flex items-center @if (request()->is('user/transactions*')) active @endif">
                        <i class="fa-solid fa-clock-rotate-left mr-2"></i>
                        <span>Riwayat</span>
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- ------- Content ------- -->
    <main class="p-6 relative z-10">
        @yield('content')
    </main>

    <!-- ------- Footer ------- -->
    <footer class="bg-dark/80 backdrop-blur border-t border-primary/20 text-center py-6 relative z-10">
        <div class="container mx-auto px-6">
            <p class="text-xs mb-3">&copy; <span id="year"></span> TopUpGame - All rights reserved.</p>
            <div class="flex justify-center space-x-4">
                <a href="#" class="text-primary hover:text-gaming-blue transition">
                    <i class="fab fa-facebook"></i>
                </a>
                <a href="#" class="text-primary hover:text-gaming-blue transition">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="text-primary hover:text-gaming-pink transition">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="text-primary hover:text-gaming-purple transition">
                    <i class="fab fa-discord"></i>
                </a>
            </div>
        </div>
    </footer>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();

        // Particles
        particlesJS('particles-js', {
            particles: {
                number: {
                    value: 80,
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
    </script>
    @stack('js')
</body>

</html>
