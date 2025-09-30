@extends('layouts.user')

@section('title', 'Checkout')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold gaming-title neon-text mb-2">Checkout</h1>
            <p class="text-gray-400">Konfirmasi pembelian Anda dan pilih metode pembayaran</p>
        </div>

        <!-- Purchase Summary Card -->
        <div class="gaming-card rounded-xl p-6 mb-6 transform transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold gaming-title flex items-center">
                    <i class="fa-solid fa-receipt text-primary mr-2"></i>
                    Ringkasan Pembelian
                </h2>
                <span class="text-xs px-2 py-1 bg-primary/10 rounded-full text-primary">
                    <i class="fa-solid fa-clock mr-1"></i>Menunggu Pembayaran
                </span>
            </div>

            <div class="space-y-3 mb-6">
                <div class="flex justify-between items-center pb-3 border-b border-primary/10">
                    <div class="flex items-center">
                        <i class="fa-solid fa-box text-gaming-blue mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-400">Paket</p>
                            <p class="font-medium">{{ $purchase->topup->package_name }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between items-center pb-3 border-b border-primary/10">
                    <div class="flex items-center">
                        <i class="fa-solid fa-gamepad text-gaming-purple mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-400">Game</p>
                            <p class="font-medium">{{ $purchase->topup->game->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between items-center pb-3 border-b border-primary/10">
                    <div class="flex items-center">
                        <i class="fa-solid fa-user text-primary mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-400">User ID</p>
                            <p class="font-medium">{{ $purchase->game_user_id }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <i class="fa-solid fa-server text-gaming-blue mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-400">Server ID</p>
                            <p class="font-medium">{{ $purchase->game_server_id ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-primary/20">
                <span class="text-lg font-medium">Total:</span>
                <span class="text-2xl font-bold text-primary">Rp{{ number_format($purchase->amount, 2) }}</span>
            </div>
        </div>

        <!-- Payment Method Form -->
        <div class="gaming-card rounded-xl p-6">
            <form action="{{ route('user.transactions.pay', $purchase) }}" method="POST">
                @csrf

                <!-- Payment Method Selection -->
                <div class="mb-6">
                    <label for="payment_method_id" class="block text-sm font-medium mb-3 flex items-center">
                        <i class="fa-solid fa-credit-card text-primary mr-2"></i>
                        Metode Pembayaran
                        <span class="text-red-400 ml-1">*</span>
                    </label>

                    <div class="space-y-3">
                        @foreach ($paymentMethods as $pm)
                            <label
                                class="flex items-center p-4 bg-dark/50 border border-primary/20 rounded-lg cursor-pointer hover:bg-primary/10 hover:border-primary transition-all">
                                <input type="radio" name="payment_method_id" value="{{ $pm->id }}" required
                                    class="w-4 h-4 text-primary bg-dark border-primary/30 focus:ring-primary focus:ring-2">
                                <div class="ml-3 flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-medium">{{ $pm->name }}</span>
                                        <span class="text-sm text-gray-400">{{ $pm->account_number }}</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $pm->description ?? 'Transfer langsung ke nomor rekening' }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    @error('payment_method_id')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- User Balance Info -->
                <div class="mb-6 p-4 bg-dark/50 rounded-lg border border-primary/20">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fa-solid fa-wallet text-yellow-400 mr-2"></i>
                            <span class="text-sm">Saldo Anda</span>
                        </div>
                        <span class="font-bold text-primary">Rp{{ number_format(auth()->user()->balance, 2) }}</span>
                    </div>
                </div>

                <!-- Payment Button -->
                <button type="submit"
                    class="w-full py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button flex items-center justify-center">
                    <i class="fa-solid fa-wallet mr-2"></i>Bayar Sekarang
                </button>
            </form>
        </div>

        <!-- Security Info -->
        <div class="mt-6 p-4 bg-green-900/20 border border-green-500/30 rounded-lg">
            <h3 class="font-bold text-green-400 mb-2 flex items-center">
                <i class="fa-solid fa-shield-halved mr-2"></i>
                Keamanan Terjamin
            </h3>
            <ul class="text-sm text-green-300/80 space-y-1">
                <li>• Transaksi Anda aman dan terenkripsi</li>
                <li>• Kami tidak menyimpan data pembayaran Anda</li>
                <li>• Garansi uang kembali jika transaksi gagal</li>
            </ul>
        </div>
    </div>
@endsection
