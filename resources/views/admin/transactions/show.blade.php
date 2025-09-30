@extends('layouts.admin')

@section('title', 'Detail Transaksi')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold gaming-title neon-text mb-2">Detail Transaksi</h1>
                    <p class="text-gray-400">Lihat informasi lengkap transaksi</p>
                </div>
                <a href="{{ route('admin.transactions.index') }}"
                    class="px-4 py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button flex items-center">
                    <i class="fa-solid fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>

        <!-- Transaction Status Card -->
        <div class="gaming-card rounded-xl p-6 mb-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold gaming-title mb-1">Informasi Transaksi</h2>
                    <p class="text-sm text-gray-400">Kode: <span
                            class="font-mono text-primary">{{ $transaction->transaction_code }}</span></p>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold text-primary">Rp{{ number_format($transaction->amount, 2) }}</div>
                    <span
                        class="inline-block px-3 py-1 rounded-full text-xs font-semibold mt-2
                        @if ($transaction->status === 'pending') bg-yellow-500/20 text-yellow-400
                        @elseif($transaction->status === 'paid') bg-green-500/20 text-green-400
                        @else bg-red-500/20 text-red-400 @endif">
                        {{ strtoupper($transaction->status) }}
                    </span>
                </div>
            </div>

            <!-- Transaction Details Grid -->
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div>
                    <div class="mb-5">
                        <div class="flex items-center mb-2">
                            <i class="fa-solid fa-user text-gaming-blue mr-2"></i>
                            <p class="text-sm text-gray-400">User</p>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center mr-3">
                                <i class="fa-solid fa-user text-primary text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium">{{ $transaction->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $transaction->user->email }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="flex items-center mb-2">
                            <i class="fa-solid fa-gamepad text-gaming-purple mr-2"></i>
                            <p class="text-sm text-gray-400">Game</p>
                        </div>
                        <div class="flex items-center">
                            @if ($transaction->purchaseHistory->topup->game->icon)
                                <img src="{{ Storage::url($transaction->purchaseHistory->topup->game->icon) }}"
                                    alt="{{ $transaction->purchaseHistory->topup->game->name }}"
                                    class="w-8 h-8 object-contain mr-3">
                            @else
                                <div class="w-8 h-8 rounded-lg bg-primary/20 flex items-center justify-center mr-3">
                                    <i class="fa-solid fa-gamepad text-primary text-xs"></i>
                                </div>
                            @endif
                            <p class="font-medium">{{ $transaction->purchaseHistory->topup->game->name }}</p>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="flex items-center mb-2">
                            <i class="fa-solid fa-cube text-gaming-pink mr-2"></i>
                            <p class="text-sm text-gray-400">Paket</p>
                        </div>
                        <p class="font-medium">{{ $transaction->purchaseHistory->topup->package_name }}</p>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div class="mb-5">
                        <div class="flex items-center mb-2">
                            <i class="fa-solid fa-id-card text-yellow-400 mr-2"></i>
                            <p class="text-sm text-gray-400">User ID Game</p>
                        </div>
                        <p class="font-medium">{{ $transaction->purchaseHistory->game_user_id }}</p>
                    </div>

                    <div class="mb-5">
                        <div class="flex items-center mb-2">
                            <i class="fa-solid fa-server text-gaming-blue mr-2"></i>
                            <p class="text-sm text-gray-400">Server ID</p>
                        </div>
                        <p class="font-medium">{{ $transaction->purchaseHistory->game_server_id ?? '-' }}</p>
                    </div>

                    <div class="mb-5">
                        <div class="flex items-center mb-2">
                            <i class="fa-solid fa-credit-card text-primary mr-2"></i>
                            <p class="text-sm text-gray-400">Metode Pembayaran</p>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-lg bg-primary/20 flex items-center justify-center mr-3">
                                @if ($transaction->paymentMethod->type == 'bank_transfer')
                                    <i class="fa-solid fa-university text-primary text-sm"></i>
                                @elseif ($transaction->paymentMethod->type == 'e-wallet')
                                    <i class="fa-solid fa-wallet text-gaming-blue text-sm"></i>
                                @elseif ($transaction->paymentMethod->type == 'pulsa')
                                    <i class="fa-solid fa-mobile-screen text-gaming-purple text-sm"></i>
                                @else
                                    <i class="fa-solid fa-credit-card text-gaming-pink text-sm"></i>
                                @endif
                            </div>
                            <p class="font-medium">{{ $transaction->paymentMethod->name }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Update Form -->
            <div class="border-t border-primary/20 pt-4 mt-4">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Update Status</p>
                        <p class="text-xs text-gray-500">Ubah status transaksi jika ada perubahan</p>
                    </div>
                    <form action="{{ route('admin.transactions.updateStatus', $transaction) }}" method="POST"
                        class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                        @csrf @method('PATCH')
                        <select name="status"
                            class="px-4 py-2 rounded-lg bg-dark border border-primary/30 text-gray-100 focus:outline-none focus:ring-2 focus:ring-primary appearance-none">
                            <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="paid" {{ $transaction->status == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="failed" {{ $transaction->status == 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button flex items-center justify-center">
                            <i class="fa-solid fa-sync mr-2"></i>Update Status
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Timestamps Card -->
        <div class="gaming-card rounded-xl p-6">
            <h3 class="text-lg font-bold gaming-title mb-4 flex items-center">
                <i class="fa-solid fa-clock text-gaming-blue mr-2"></i>
                Informasi Waktu
            </h3>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <div class="flex items-center mb-2">
                        <i class="fa-solid fa-calendar-plus text-green-400 mr-2"></i>
                        <p class="text-sm text-gray-400">Dibuat pada</p>
                    </div>
                    <p class="font-medium">{{ $transaction->created_at->format('d M Y H:i:s') }}</p>
                    <p class="text-xs text-gray-500">{{ $transaction->created_at->diffForHumans() }}</p>
                </div>

                @if ($transaction->updated_at != $transaction->created_at)
                    <div>
                        <div class="flex items-center mb-2">
                            <i class="fa-solid fa-calendar-check text-gaming-purple mr-2"></i>
                            <p class="text-sm text-gray-400">Terakhir diperbarui</p>
                        </div>
                        <p class="font-medium">{{ $transaction->updated_at->format('d M Y H:i:s') }}</p>
                        <p class="text-xs text-gray-500">{{ $transaction->updated_at->diffForHumans() }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex flex-wrap gap-3">
            <button
                class="px-4 py-2 rounded-lg bg-dark border border-primary/30 text-primary font-bold hover:bg-primary/10 transition flex items-center">
                <i class="fa-solid fa-print mr-2"></i>Cetak
            </button>
            <button
                class="px-4 py-2 rounded-lg bg-dark border border-primary/30 text-primary font-bold hover:bg-primary/10 transition flex items-center">
                <i class="fa-solid fa-download mr-2"></i>Download
            </button>
            <button
                class="px-4 py-2 rounded-lg bg-dark border border-primary/30 text-primary font-bold hover:bg-primary/10 transition flex items-center">
                <i class="fa-solid fa-share mr-2"></i>Bagikan
            </button>
        </div>
    </div>
@endsection
