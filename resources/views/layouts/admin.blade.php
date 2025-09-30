<!DOCTYPE html>
<html lang="id" class="bg-black">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin') | TopUp Game</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- TailwindCSS v3 Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <!-- Flowbite -->
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />

    <!-- Custom config (warna gaming) -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00ff41', // hijau neon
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
        .main-content {
            flex: 1 0 auto;
        }

        /* Footer styling */
        footer {
            flex-shrink: 0;
        }

        /* Sidebar styling */
        .sidebar-link {
            position: relative;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .sidebar-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: linear-gradient(to bottom, #00ff41, #00d4ff);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .sidebar-link:hover::before,
        .sidebar-link.active::before {
            transform: translateX(0);
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, rgba(0, 255, 65, 0.2), rgba(0, 212, 255, 0.1));
            color: #00ff41;
        }
    </style>
</head>

<body class="bg-darker text-gray-100 cyber-grid">
    <div id="particles-js"></div>

    <!-- ============ HEADER ============ -->
    <header class="sticky top-0 z-40 bg-dark/80 backdrop-blur-lg border-b border-primary/30">
        <div class="flex items-center justify-between px-6 py-3">
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <i class="fa-solid fa-gamepad text-primary text-2xl floating-icon"></i>
                    <div class="absolute inset-0 rounded-full bg-primary/20 blur-md animate-pulse-slow"></div>
                </div>
                <span class="font-bold text-xl tracking-wider gaming-title neon-text">TOPUP<span
                        class="text-primary">GAME</span></span>
                <span class="ml-2 px-2 py-1 text-xs bg-gaming-purple/20 text-gaming-purple rounded-full">ADMIN</span>
            </div>
            <div class="flex items-center space-x-4">
                <div class="hidden sm:flex items-center space-x-2 text-sm">
                    <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center">
                        <i class="fa-solid fa-user-shield text-primary"></i>
                    </div>
                    <span class="font-medium">{{ auth()->user()->name }}</span>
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
    </header>

    <!-- ============ SIDEBAR + CONTENT ============ -->
    <div class="flex main-content">
        <!-- Sidebar -->
        <aside class="w-64 bg-dark/80 backdrop-blur border-r border-primary/20 min-h-screen p-5">
            <div class="mb-6 px-3 py-2">
                <h3 class="text-xs uppercase tracking-wider text-gray-500 mb-2">Admin Panel</h3>
                <div class="h-px w-full bg-primary/20"></div>
            </div>

            <nav class="space-y-2 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="sidebar-link flex items-center space-x-3 px-3 py-3 rounded-lg hover:bg-primary/10 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge text-primary w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="sidebar-link flex items-center space-x-3 px-3 py-3 rounded-lg hover:bg-primary/10 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users text-gaming-blue w-5"></i>
                    <span>Users</span>
                </a>
                <a href="{{ route('admin.games.index') }}"
                    class="sidebar-link flex items-center space-x-3 px-3 py-3 rounded-lg hover:bg-primary/10 {{ request()->routeIs('admin.games.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-gamepad text-gaming-purple w-5"></i>
                    <span>Games</span>
                </a>
                <a href="{{ route('admin.topups.index') }}"
                    class="sidebar-link flex items-center space-x-3 px-3 py-3 rounded-lg hover:bg-primary/10 {{ request()->routeIs('admin.topups.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-cart-plus text-gaming-pink w-5"></i>
                    <span>Top-ups</span>
                </a>
                <a href="{{ route('admin.payment-methods.index') }}"
                    class="sidebar-link flex items-center space-x-3 px-3 py-3 rounded-lg hover:bg-primary/10 {{ request()->routeIs('admin.payment-methods.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-credit-card text-yellow-400 w-5"></i>
                    <span>Payment</span>
                </a>
                <a href="{{ route('admin.transactions.index') }}"
                    class="sidebar-link flex items-center space-x-3 px-3 py-3 rounded-lg hover:bg-primary/10 {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-list text-gaming-blue w-5"></i>
                    <span>Transactions</span>
                </a>

                {{-- <div class="pt-4 mt-4 border-t border-primary/20">
                    <h3 class="text-xs uppercase tracking-wider text-gray-500 mb-2 px-3">System</h3>
                    <a href="{{ route('admin.settings') }}"
                        class="sidebar-link flex items-center space-x-3 px-3 py-3 rounded-lg hover:bg-primary/10 {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                        <i class="fa-solid fa-gear text-gray-400 w-5"></i>
                        <span>Settings</span>
                    </a>
                    <a href="{{ route('admin.logs') }}"
                        class="sidebar-link flex items-center space-x-3 px-3 py-3 rounded-lg hover:bg-primary/10 {{ request()->routeIs('admin.logs') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-lines text-gray-400 w-5"></i>
                        <span>Logs</span>
                    </a>
                </div> --}}
            </nav>
        </aside>

        <!-- Content -->
        <main class="flex-1 p-6 relative z-10">
            @yield('content')
        </main>
    </div>

    <!-- ============ FOOTER ============ -->
    <footer class="bg-dark/80 backdrop-blur border-t border-primary/20 text-center py-6 relative z-10">
        <div class="container mx-auto px-6">
            <p class="text-xs mb-3">&copy; <span id="year"></span> TopUpGame - Admin Panel. All rights reserved.
            </p>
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

    <!-- Alpine + Flowbite JS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();

        // Particles
        particlesJS('particles-js', {
            particles: {
                number: {
                    value: 60,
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

    @stack('js') {{-- untuk page-specific script --}}
</body>

</html>
