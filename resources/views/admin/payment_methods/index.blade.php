@extends('layouts.admin')

@section('title', 'Payment Methods')

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold gaming-title neon-text mb-2">Payment Methods</h1>
                    <p class="text-gray-400">Kelola semua metode pembayaran yang tersedia di platform</p>
                </div>

                <a href="{{ route('admin.payment-methods.create') }}"
                    class="px-4 py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button flex items-center">
                    <i class="fa-solid fa-plus mr-2"></i>Add Method
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Methods</p>
                        <p class="text-2xl font-bold gaming-title">{{ $methods->count() }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-gaming-blue/20 flex items-center justify-center">
                        <i class="fa-solid fa-credit-card text-2xl text-gaming-blue"></i>
                    </div>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Active Methods</p>
                        <p class="text-2xl font-bold gaming-title">{{ $methods->where('is_active', true)->count() }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-green-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-check-circle text-2xl text-green-400"></i>
                    </div>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Bank Transfer</p>
                        <p class="text-2xl font-bold gaming-title">{{ $methods->where('type', 'bank_transfer')->count() }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-gaming-purple/20 flex items-center justify-center">
                        <i class="fa-solid fa-university text-2xl text-gaming-purple"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="gaming-card rounded-xl p-5 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" placeholder="Cari metode pembayaran..."
                            class="w-full pl-10 pr-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                    </div>
                </div>
                <div class="flex gap-3">
                    <select
                        class="px-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <option>All Types</option>
                        <option>Bank Transfer</option>
                        <option>E-Wallet</option>
                        <option>Crypto</option>
                    </select>
                    <select
                        class="px-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <option>All Status</option>
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Payment Methods Table -->
        <div class="gaming-card rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-dark/50 border-b border-primary/20">
                        <tr>
                            <th class="px-4 py-3 text-left">#</th>
                            <th class="px-4 py-3 text-left">Name</th>
                            <th class="px-4 py-3 text-left">Type</th>
                            <th class="px-4 py-3 text-left">Account</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($methods as $m)
                            <tr class="border-b border-primary/10 hover:bg-primary/5 transition-colors">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <div
                                            class="w-10 h-10 rounded-lg bg-primary/20 flex items-center justify-center mr-3">
                                            @if ($m->type == 'bank_transfer')
                                                <i class="fa-solid fa-university text-primary"></i>
                                            @elseif ($m->type == 'e-wallet')
                                                <i class="fa-solid fa-wallet text-gaming-blue"></i>
                                            @else
                                                <i class="fa-solid fa-coins text-gaming-purple"></i>
                                            @endif
                                        </div>
                                        <span class="font-medium">{{ $m->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 bg-dark/50 rounded text-xs font-medium">
                                        {{ ucfirst(str_replace('_', ' ', $m->type)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-mono">{{ $m->account_number ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="px-2 py-1 rounded-full text-xs font-medium {{ $m->is_active ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                                        {{ $m->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('admin.payment-methods.edit', $m) }}"
                                            class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary hover:bg-primary/20 transition-colors"
                                            title="Edit">
                                            <i class="fa-solid fa-edit"></i>
                                        </a>
                                        <button
                                            class="w-8 h-8 rounded-lg bg-gaming-blue/10 flex items-center justify-center text-gaming-blue hover:bg-gaming-blue/20 transition-colors"
                                            title="Toggle Status">
                                            <i class="fa-solid fa-power-off"></i>
                                        </button>
                                        <form action="{{ route('admin.payment-methods.destroy', $m) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus metode pembayaran ini?')">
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
            @if ($methods->isEmpty())
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary/20 mb-4">
                        <i class="fa-solid fa-credit-card text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-lg font-bold gaming-title mb-2">No Payment Methods Found</h3>
                    <p class="text-gray-400 mb-6">There are no payment methods available at the moment.</p>
                    <a href="{{ route('admin.payment-methods.create') }}"
                        class="px-4 py-2 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button inline-flex items-center">
                        <i class="fa-solid fa-plus mr-2"></i>Add Your First Method
                    </a>
                </div>
            @endif

            <!-- Pagination -->
            @if (!$methods->isEmpty())
                <div class="px-4 py-3 bg-dark/50 border-t border-primary/20 flex items-center justify-between">
                    <div class="text-sm text-gray-400">
                        Showing <span class="text-gray-200">1</span> to <span class="text-gray-200">10</span> of <span
                            class="text-gray-200">{{ $methods->count() }}</span> results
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
