<!DOCTYPE html>
<html lang="id" class="bg-black">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Auth') | TopUp Game</title>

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

        .gaming-input {
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(0, 255, 65, 0.3);
            transition: all 0.3s;
        }

        .gaming-input:focus {
            border-color: #00ff41;
            box-shadow: 0 0 10px rgba(0, 255, 65, 0.5);
        }

        .cyber-grid {
            background-image:
                linear-gradient(rgba(0, 255, 65, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 65, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .auth-bg {
            background: radial-gradient(circle at center, rgba(0, 255, 65, 0.1) 0%, transparent 70%);
        }

        #particles-js {
            position: absolute;
            inset: 0;
            z-index: 0;
        }
    </style>
</head>

<body class="bg-darker text-gray-100 flex items-center justify-center min-h-screen cyber-grid">
    <div id="particles-js"></div>

    <div class="w-full max-w-md z-10">
        <!-- Logo and Title -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center mb-4">
                <div class="relative">
                    <i class="fa-solid fa-gamepad text-primary text-4xl floating-icon"></i>
                    <div class="absolute inset-0 rounded-full bg-primary/20 blur-md animate-pulse-slow"></div>
                </div>
            </div>
            <h1 class="text-3xl font-bold gaming-title">
                TOPUP<span class="text-primary neon-text">GAME</span>
            </h1>
            <p class="text-gray-400 mt-2">@yield('auth-subtitle', 'Masuk ke akun Anda')</p>
        </div>

        <!-- Auth Card -->
        <div class="gaming-card rounded-xl p-8">
            @yield('content')
        </div>

        <!-- Auth Footer -->
        <div class="text-center mt-6 text-gray-400 text-sm">
            @yield('auth-footer')
        </div>
    </div>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <script>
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
</body>

</html>
