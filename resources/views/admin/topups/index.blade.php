@extends('layouts.admin')

@section('title', 'Top-ups')

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold gaming-title neon-text mb-2">Top-ups</h1>
                    <p class="text-gray-400">Kelola semua paket top-up yang tersedia di platform</p>
                </div>

                <a href="{{ route('admin.topups.create') }}"
                    class="px-4 py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button flex items-center">
                    <i class="fa-solid fa-plus mr-2"></i>Add Top-up
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Top-ups</p>
                        <p class="text-2xl font-bold gaming-title">{{ $topups->count() }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-gaming-pink/20 flex items-center justify-center">
                        <i class="fa-solid fa-cart-plus text-2xl text-gaming-pink"></i>
                    </div>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Avg. Price</p>
                        <p class="text-2xl font-bold gaming-title">Rp{{ number_format($topups->avg('price'), 2) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-yellow-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-coins text-2xl text-yellow-400"></i>
                    </div>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Popular Package</p>
                        <p class="text-xs font-bold gaming-title truncate max-w-[120px]"
                            title="{{ $topups->sortByDesc('purchases_count')->first()->package_name ?? 'N/A' }}">
                            {{ $topups->sortByDesc('purchases_count')->first()->package_name ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-gaming-blue/20 flex items-center justify-center">
                        <i class="fa-solid fa-fire text-2xl text-gaming-blue"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="gaming-card rounded-xl p-5 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" placeholder="Cari top-up..."
                            class="w-full pl-10 pr-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                    </div>
                </div>
                <div class="flex gap-3">
                    {{-- <select
                        class="px-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <option>All Games</option>
                        @foreach ($games as $game)
                            <option>{{ $game->name }}</option>
                        @endforeach
                    </select> --}}
                    <select
                        class="px-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <option>Sort by: Newest</option>
                        <option>Sort by: Oldest</option>
                        <option>Sort by: Price (Low to High)</option>
                        <option>Sort by: Price (High to Low)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Top-ups Table -->
        <div class="gaming-card rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-dark/50 border-b border-primary/20">
                        <tr>
                            <th class="px-4 py-3 text-left">#</th>
                            <th class="px-4 py-3 text-left">Game</th>
                            <th class="px-4 py-3 text-left">Package</th>
                            <th class="px-4 py-3 text-left">Price</th>
                            <th class="px-4 py-3 text-left">Purchases</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($topups as $topup)
                            <tr class="border-b border-primary/10 hover:bg-primary/5 transition-colors">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        @if ($topup->game->icon)
                                            <img src="{{ Storage::url($topup->game->icon) }}" alt="{{ $topup->game->name }}"
                                                class="w-8 h-8 object-contain mr-2">
                                        @else
                                            <div
                                                class="w-8 h-8 rounded-lg bg-primary/20 flex items-center justify-center mr-2">
                                                <i class="fa-solid fa-gamepad text-primary text-xs"></i>
                                            </div>
                                        @endif
                                        <span class="font-medium">{{ $topup->game->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div>
                                        <span class="font-medium">{{ $topup->package_name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-primary font-semibold">Rp{{ number_format($topup->price, 2) }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 bg-primary/10 text-primary rounded-full text-xs">
                                        {{ $topup->purchases_count ?? 0 }} purchases
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('admin.topups.edit', $topup) }}"
                                            class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary hover:bg-primary/20 transition-colors"
                                            title="Edit">
                                            <i class="fa-solid fa-edit"></i>
                                        </a>
                                        <button
                                            class="w-8 h-8 rounded-lg bg-gaming-blue/10 flex items-center justify-center text-gaming-blue hover:bg-gaming-blue/20 transition-colors"
                                            title="View Details">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                        <form action="{{ route('admin.topups.destroy', $topup) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus top-up ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center text-red-400 hover:bg-red-500/20 transition-colors"
                                                title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Empty State -->
            @if ($topups->isEmpty())
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary/20 mb-4">
                        <i class="fa-solid fa-cart-plus text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-lg font-bold gaming-title mb-2">No Top-ups Found</h3>
                    <p class="text-gray-400 mb-6">There are no top-up packages available at the moment.</p>
                    <a href="{{ route('admin.topups.create') }}"
                        class="px-4 py-2 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button inline-flex items-center">
                        <i class="fa-solid fa-plus mr-2"></i>Add Your First Top-up
                    </a>
                </div>
            @endif

            <!-- Pagination -->
            @if (!$topups->isEmpty())
                <div class="px-4 py-3 bg-dark/50 border-t border-primary/20 flex items-center justify-between">
                    <div class="text-sm text-gray-400">
                        Showing <span class="text-gray-200">1</span> to <span class="text-gray-200">10</span> of <span
                            class="text-gray-200">{{ $topups->count() }}</span> results
                    </div>
                    <div class="flex space-x-2">
                        <button
                            class="w-8 h-8 rounded-lg bg-dark border border-primary/30 flex items-center justify-center text-gray-300 hover:bg-primary/10 transition-colors">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </button>
                        <button
                            class="w-8 h-8 rounded-lg bg-primary text-black flex items-center justify-center font-medium">1</button>
                        <button
                            class="w-8 h-8 rounded-lg bg-dark border border-primary/30 flex items-center justify-center text-gray-300 hover:bg-primary/10 transition-colors">2</button>
                        <button
                            class="w-8 h-8 rounded-lg bg-dark border border-primary/30 flex items-center justify-center text-gray-300 hover:bg-primary/10 transition-colors">3</button>
                        <button
                            class="w-8 h-8 rounded-lg bg-dark border border-primary/30 flex items-center justify-center text-gray-300 hover:bg-primary/10 transition-colors">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
