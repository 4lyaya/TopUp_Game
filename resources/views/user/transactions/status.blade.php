@extends('layouts.user')

@section('title', 'Status Transaksi')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold gaming-title neon-text mb-2">Status Transaksi</h1>
            <p class="text-gray-400">Cek status pembelian Anda di sini</p>
        </div>

        <!-- Transaction Status Card -->
        <div class="gaming-card rounded-xl p-8 mb-6">
            <!-- Status Icon -->
            <div class="flex justify-center mb-6">
                @if ($transaction->status === 'pending')
                    <div class="relative">
                        <div
                            class="w-24 h-24 rounded-full bg-yellow-500/20 flex items-center justify-center animate-pulse-slow">
                            <i class="fa-solid fa-clock text-yellow-400 text-4xl"></i>
                        </div>
                        <div class="absolute inset-0 rounded-full bg-yellow-500/10 blur-md animate-ping opacity-75"></div>
                    </div>
                @elseif($transaction->status === 'paid')
                    <div class="relative">
                        <div class="w-24 h-24 rounded-full bg-green-500/20 flex items-center justify-center">
                            <i class="fa-solid fa-check-circle text-green-400 text-4xl"></i>
                        </div>
                        <div class="absolute inset-0 rounded-full bg-green-500/10 blur-md animate-ping opacity-75"></div>
                    </div>
                @else
                    <div class="relative">
                        <div class="w-24 h-24 rounded-full bg-red-500/20 flex items-center justify-center">
                            <i class="fa-solid fa-times-circle text-red-400 text-4xl"></i>
                        </div>
                        <div class="absolute inset-0 rounded-full bg-red-500/10 blur-md animate-ping opacity-75"></div>
                    </div>
                @endif
            </div>

            <!-- Transaction Code -->
            <div class="mb-6">
                <p class="text-sm text-gray-400 mb-1">Kode Transaksi</p>
                <div class="inline-flex items-center bg-dark/50 px-4 py-2 rounded-lg border border-primary/20">
                    <p class="text-lg font-semibold tracking-widest font-mono">{{ $transaction->transaction_code }}</p>
                    <button class="ml-2 text-gray-400 hover:text-primary transition-colors"
                        onclick="copyToClipboard('{{ $transaction->transaction_code }}')">
                        <i class="fa-solid fa-copy"></i>
                    </button>
                </div>
            </div>

            <!-- Transaction Amount -->
            <div class="mb-6">
                <p class="text-sm text-gray-400 mb-1">Total Bayar</p>
                <p class="text-3xl font-bold text-primary">Rp{{ number_format($transaction->amount, 2) }}</p>
            </div>

            <!-- Status Badge -->
            <div class="mb-8">
                <p class="text-sm text-gray-400 mb-2">Status</p>
                <div class="flex justify-center">
                    <span
                        class="inline-block px-4 py-2 rounded-full text-sm font-bold
                        @if ($transaction->status === 'pending') bg-yellow-500/20 text-yellow-400 border border-yellow-500/30
                        @elseif($transaction->status === 'paid') bg-green-500/20 text-green-400 border border-green-500/30
                        @else bg-red-500/20 text-red-400 border border-red-500/30 @endif">
                        @if ($transaction->status === 'pending')
                            <i class="fa-solid fa-hourglass-half mr-2"></i> Menunggu Pembayaran
                        @elseif($transaction->status === 'paid')
                            <i class="fa-solid fa-check-circle mr-2"></i> Pembayaran Berhasil
                        @else
                            <i class="fa-solid fa-times-circle mr-2"></i> Pembayaran Gagal
                        @endif
                    </span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-center gap-3">
                @if ($transaction->status === 'pending')
                    <a href="{{ route('user.transactions.pay', $transaction) }}"
                        class="px-5 py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button flex items-center justify-center">
                        <i class="fa-solid fa-credit-card mr-2"></i>Lanjutkan Pembayaran
                    </a>
                @endif

                <a href="{{ route('user.transactions.history') }}"
                    class="px-5 py-3 rounded-lg bg-dark border border-primary/30 text-primary font-bold hover:bg-primary/10 transition flex items-center justify-center">
                    <i class="fa-solid fa-list mr-2"></i>Lihat Riwayat
                </a>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="gaming-card rounded-xl p-6">
            <h3 class="font-bold gaming-title mb-3 flex items-center">
                <i class="fa-solid fa-circle-info text-primary mr-2"></i>
                Informasi Transaksi
            </h3>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center pb-3 border-b border-primary/10">
                    <span class="text-gray-400">Paket</span>
                    <span class="font-medium">{{ $transaction->purchaseHistory->topup->package_name }}</span>
                </div>

                <div class="flex justify-between items-center pb-3 border-b border-primary/10">
                    <span class="text-gray-400">Game</span>
                    <span class="font-medium">{{ $transaction->purchaseHistory->topup->game->name }}</span>
                </div>

                <div class="flex justify-between items-center pb-3 border-b border-primary/10">
                    <span class="text-gray-400">User ID</span>
                    <span class="font-medium">{{ $transaction->purchaseHistory->game_user_id }}</span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-gray-400">Waktu Transaksi</span>
                    <span class="font-medium">{{ $transaction->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Help Section -->
        <div class="mt-6 p-4 bg-blue-900/20 border border-blue-500/30 rounded-lg">
            <h3 class="font-bold text-blue-400 mb-2 flex items-center">
                <i class="fa-solid fa-question-circle mr-2"></i>
                Butuh Bantuan?
            </h3>
            <p class="text-sm text-blue-300/80">
                Jika Anda mengalami masalah dengan transaksi ini, silakan hubungi customer service kami.
            </p>
            <a href="#" class="inline-block mt-2 text-sm text-blue-400 hover:underline">
                <i class="fa-solid fa-headset mr-1"></i>Hubungi CS
            </a>
        </div>
    </div>
@endsection

@push('js')
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                // Create a temporary notification
                const notification = document.createElement('div');
                notification.className =
                    'fixed bottom-4 right-4 bg-primary text-black px-4 py-2 rounded-lg font-medium z-50';
                notification.innerHTML = '<i class="fa-solid fa-check mr-2"></i>Tersalin!';
                document.body.appendChild(notification);

                // Remove notification after 2 seconds
                setTimeout(() => {
                    notification.remove();
                }, 2000);
            }).catch(function(err) {
                console.error('Could not copy text: ', err);
            });
        }
    </script>
@endpush
