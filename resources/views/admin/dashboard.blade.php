@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold gaming-title neon-text mb-2">Admin Dashboard</h1>
            <p class="text-gray-400">Selamat datang di panel administrasi TopUpGame</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="gaming-card rounded-xl p-6 transform transition-all duration-300 hover:scale-105">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-primary/20 flex items-center justify-center">
                        <i class="fa-solid fa-users text-2xl text-primary"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400">Total Users</p>
                        <p class="text-3xl font-bold gaming-title">{{ $totalUsers }}</p>
                    </div>
                </div>
                <div class="flex items-center text-sm">
                    <i class="fa-solid fa-arrow-up text-green-400 mr-1"></i>
                    <span class="text-green-400">12.5%</span>
                    <span class="text-gray-500 ml-1">dari bulan lalu</span>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-6 transform transition-all duration-300 hover:scale-105">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-gaming-purple/20 flex items-center justify-center">
                        <i class="fa-solid fa-gamepad text-2xl text-gaming-purple"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400">Total Games</p>
                        <p class="text-3xl font-bold gaming-title">{{ $totalGames }}</p>
                    </div>
                </div>
                <div class="flex items-center text-sm">
                    <i class="fa-solid fa-arrow-up text-green-400 mr-1"></i>
                    <span class="text-green-400">5.2%</span>
                    <span class="text-gray-500 ml-1">dari bulan lalu</span>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-6 transform transition-all duration-300 hover:scale-105">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-gaming-pink/20 flex items-center justify-center">
                        <i class="fa-solid fa-cart-plus text-2xl text-gaming-pink"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400">Total Topups</p>
                        <p class="text-3xl font-bold gaming-title">{{ $totalTopups }}</p>
                    </div>
                </div>
                <div class="flex items-center text-sm">
                    <i class="fa-solid fa-arrow-up text-green-400 mr-1"></i>
                    <span class="text-green-400">18.7%</span>
                    <span class="text-gray-500 ml-1">dari bulan lalu</span>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-6 transform transition-all duration-300 hover:scale-105">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-gaming-blue/20 flex items-center justify-center">
                        <i class="fa-solid fa-list text-2xl text-gaming-blue"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400">Total Transactions</p>
                        <p class="text-3xl font-bold gaming-title">{{ $totalTransactions }}</p>
                    </div>
                </div>
                <div class="flex items-center text-sm">
                    <i class="fa-solid fa-arrow-up text-green-400 mr-1"></i>
                    <span class="text-green-400">22.3%</span>
                    <span class="text-gray-500 ml-1">dari bulan lalu</span>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid md:grid-cols-2 gap-6 mb-8">
            <!-- Revenue Chart -->
            <div class="gaming-card rounded-xl p-6">
                <h3 class="text-lg font-bold gaming-title mb-4 flex items-center">
                    <i class="fa-solid fa-chart-line text-primary mr-2"></i>
                    Pendapatan Bulanan
                </h3>
                <div class="h-64 flex items-end justify-between space-x-2">
                    <div class="flex-1 bg-primary/20 rounded-t hover:bg-primary/30 transition-colors relative group">
                        <div class="h-3/5"></div>
                        <div
                            class="absolute inset-x-0 bottom-0 text-center text-xs opacity-0 group-hover:opacity-100 transition-opacity pb-1">
                            Jan</div>
                    </div>
                    <div class="flex-1 bg-primary/20 rounded-t hover:bg-primary/30 transition-colors relative group">
                        <div class="h-2/5"></div>
                        <div
                            class="absolute inset-x-0 bottom-0 text-center text-xs opacity-0 group-hover:opacity-100 transition-opacity pb-1">
                            Feb</div>
                    </div>
                    <div class="flex-1 bg-primary/20 rounded-t hover:bg-primary/30 transition-colors relative group">
                        <div class="h-4/5"></div>
                        <div
                            class="absolute inset-x-0 bottom-0 text-center text-xs opacity-0 group-hover:opacity-100 transition-opacity pb-1">
                            Mar</div>
                    </div>
                    <div class="flex-1 bg-primary/20 rounded-t hover:bg-primary/30 transition-colors relative group">
                        <div class="h-3/5"></div>
                        <div
                            class="absolute inset-x-0 bottom-0 text-center text-xs opacity-0 group-hover:opacity-100 transition-opacity pb-1">
                            Apr</div>
                    </div>
                    <div class="flex-1 bg-primary/20 rounded-t hover:bg-primary/30 transition-colors relative group">
                        <div class="h-full"></div>
                        <div
                            class="absolute inset-x-0 bottom-0 text-center text-xs opacity-0 group-hover:opacity-100 transition-opacity pb-1">
                            May</div>
                    </div>
                    <div class="flex-1 bg-primary/20 rounded-t hover:bg-primary/30 transition-colors relative group">
                        <div class="h-4/5"></div>
                        <div
                            class="absolute inset-x-0 bottom-0 text-center text-xs opacity-0 group-hover:opacity-100 transition-opacity pb-1">
                            Jun</div>
                    </div>
                </div>
            </div>

            <!-- Popular Games -->
            <div class="gaming-card rounded-xl p-6">
                <h3 class="text-lg font-bold gaming-title mb-4 flex items-center">
                    <i class="fa-solid fa-fire text-gaming-pink mr-2"></i>
                    Game Populer
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <span class="text-lg font-bold mr-2">1</span>
                            <div>
                                <p class="font-medium">Mobile Legends</p>
                                <div class="w-32 h-1 bg-gray-700 rounded-full mt-1">
                                    <div class="h-full bg-primary rounded-full" style="width: 85%"></div>
                                </div>
                            </div>
                        </div>
                        <span class="text-sm text-gray-400">85%</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <span class="text-lg font-bold mr-2">2</span>
                            <div>
                                <p class="font-medium">Free Fire</p>
                                <div class="w-32 h-1 bg-gray-700 rounded-full mt-1">
                                    <div class="h-full bg-gaming-purple rounded-full" style="width: 70%"></div>
                                </div>
                            </div>
                        </div>
                        <span class="text-sm text-gray-400">70%</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <span class="text-lg font-bold mr-2">3</span>
                            <div>
                                <p class="font-medium">PUBG Mobile</p>
                                <div class="w-32 h-1 bg-gray-700 rounded-full mt-1">
                                    <div class="h-full bg-gaming-pink rounded-full" style="width: 60%"></div>
                                </div>
                            </div>
                        </div>
                        <span class="text-sm text-gray-400">60%</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <span class="text-lg font-bold mr-2">4</span>
                            <div>
                                <p class="font-medium">Genshin Impact</p>
                                <div class="w-32 h-1 bg-gray-700 rounded-full mt-1">
                                    <div class="h-full bg-gaming-blue rounded-full" style="width: 45%"></div>
                                </div>
                            </div>
                        </div>
                        <span class="text-sm text-gray-400">45%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="gaming-card rounded-xl p-6">
            <h3 class="text-lg font-bold gaming-title mb-4 flex items-center">
                <i class="fa-solid fa-clock text-gaming-blue mr-2"></i>
                Aktivitas Terkini
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-primary/20">
                            <th class="text-left py-2 px-4">Waktu</th>
                            <th class="text-left py-2 px-4">User</th>
                            <th class="text-left py-2 px-4">Aktivitas</th>
                            <th class="text-left py-2 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-primary/10 hover:bg-primary/5">
                            <td class="py-3 px-4">2 jam yang lalu</td>
                            <td class="py-3 px-4">user123</td>
                            <td class="py-3 px-4">Top-up Mobile Legends</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Success</span>
                            </td>
                        </tr>
                        <tr class="border-b border-primary/10 hover:bg-primary/5">
                            <td class="py-3 px-4">5 jam yang lalu</td>
                            <td class="py-3 px-4">player456</td>
                            <td class="py-3 px-4">Top-up Free Fire</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Success</span>
                            </td>
                        </tr>
                        <tr class="border-b border-primary/10 hover:bg-primary/5">
                            <td class="py-3 px-4">1 hari yang lalu</td>
                            <td class="py-3 px-4">gamer789</td>
                            <td class="py-3 px-4">Registrasi akun baru</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded-full text-xs bg-blue-500/20 text-blue-400">New</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-4 text-center">
                <a href="#" class="text-primary hover:underline text-sm">Lihat semua aktivitas</a>
            </div>
        </div>
    </div>
@endsection
