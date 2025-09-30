@extends('layouts.admin')

@section('title', 'Transactions')

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold gaming-title neon-text mb-2">Transactions</h1>
            <p class="text-gray-400">Kelola semua transaksi yang terjadi di platform</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Transactions</p>
                        <p class="text-2xl font-bold gaming-title">{{ $transactions->count() }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-gaming-blue/20 flex items-center justify-center">
                        <i class="fa-solid fa-receipt text-2xl text-gaming-blue"></i>
                    </div>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Pending</p>
                        <p class="text-2xl font-bold gaming-title">{{ $transactions->where('status', 'pending')->count() }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-yellow-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-clock text-2xl text-yellow-400"></i>
                    </div>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Completed</p>
                        <p class="text-2xl font-bold gaming-title">{{ $transactions->where('status', 'paid')->count() }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-green-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-check-circle text-2xl text-green-400"></i>
                    </div>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Revenue</p>
                        <p class="text-2xl font-bold gaming-title">
                            Rp{{ number_format($transactions->where('status', 'paid')->sum('amount'), 2) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-primary/20 flex items-center justify-center">
                        <i class="fa-solid fa-coins text-2xl text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="gaming-card rounded-xl p-5 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" placeholder="Cari transaksi..."
                            class="w-full pl-10 pr-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                    </div>
                </div>
                <div class="flex gap-3">
                    <select
                        class="px-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <option>All Status</option>
                        <option>Pending</option>
                        <option>Paid</option>
                        <option>Failed</option>
                    </select>
                    <select
                        class="px-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <option>Sort by: Newest</option>
                        <option>Sort by: Oldest</option>
                        <option>Sort by: Amount</option>
                    </select>
                    <button
                        class="px-4 py-2 bg-dark border border-primary/30 rounded-lg text-gray-300 hover:bg-primary/10 transition">
                        <i class="fa-solid fa-download mr-2"></i>Export
                    </button>
                </div>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="gaming-card rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-dark/50 border-b border-primary/20">
                        <tr>
                            <th class="px-4 py-3 text-left">#</th>
                            <th class="px-4 py-3 text-left">Code</th>
                            <th class="px-4 py-3 text-left">User</th>
                            <th class="px-4 py-3 text-left">Package</th>
                            <th class="px-4 py-3 text-left">Amount</th>
                            <th class="px-4 py-3 text-left">Date</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $tx)
                            <tr class="border-b border-primary/10 hover:bg-primary/5 transition-colors">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="font-mono text-xs bg-dark/50 px-2 py-1 rounded">{{ $tx->transaction_code }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <div
                                            class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center mr-2">
                                            <i class="fa-solid fa-user text-primary text-xs"></i>
                                        </div>
                                        <span>{{ $tx->user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div>
                                        <span class="font-medium">{{ $tx->purchaseHistory->topup->package_name }}</span>
                                        <p class="text-xs text-gray-500">{{ $tx->purchaseHistory->topup->game->name }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-primary font-semibold">Rp{{ number_format($tx->amount, 2) }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-xs text-gray-500">{{ $tx->created_at->format('d M Y, H:i') }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('admin.transactions.updateStatus', $tx) }}" method="POST"
                                        class="flex items-center">
                                        @csrf @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                            class="text-xs px-2 py-1 rounded {{ $tx->status == 'pending' ? 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30' : ($tx->status == 'paid' ? 'bg-green-500/20 text-green-400 border-green-500/30' : 'bg-red-500/20 text-red-400 border-red-500/30') }}">
                                            <option value="pending" {{ $tx->status == 'pending' ? 'selected' : '' }}>
                                                Pending</option>
                                            <option value="paid" {{ $tx->status == 'paid' ? 'selected' : '' }}>Paid
                                            </option>
                                            <option value="failed" {{ $tx->status == 'failed' ? 'selected' : '' }}>Failed
                                            </option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('admin.transactions.show', $tx) }}"
                                            class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary hover:bg-primary/20 transition-colors"
                                            title="View Details">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <button
                                            class="w-8 h-8 rounded-lg bg-gaming-blue/10 flex items-center justify-center text-gaming-blue hover:bg-gaming-blue/20 transition-colors"
                                            title="Resend Notification">
                                            <i class="fa-solid fa-bell"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Empty State -->
            @if ($transactions->isEmpty())
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary/20 mb-4">
                        <i class="fa-solid fa-receipt text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-lg font-bold gaming-title mb-2">No Transactions Found</h3>
                    <p class="text-gray-400 mb-6">There are no transactions available at the moment.</p>
                </div>
            @endif

            <!-- Pagination -->
            @if (!$transactions->isEmpty())
                <div class="px-4 py-3 bg-dark/50 border-t border-primary/20 flex items-center justify-between">
                    <div class="text-sm text-gray-400">
                        Showing <span class="text-gray-200">1</span> to <span class="text-gray-200">10</span> of <span
                            class="text-gray-200">{{ $transactions->count() }}</span> results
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
