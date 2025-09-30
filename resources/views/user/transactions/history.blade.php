@extends('layouts.user')

@section('title', 'Riwayat Transaksi')

@section('content')
    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold gaming-title neon-text mb-2">Riwayat Transaksi</h1>
            <p class="text-gray-400">Lihat semua riwayat pembelian top-up game Anda</p>
        </div>

        <!-- Filter and Stats -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div class="flex flex-wrap gap-2">
                <button class="px-3 py-1.5 text-sm rounded-lg bg-primary text-black font-medium">Semua</button>
                <button
                    class="px-3 py-1.5 text-sm rounded-lg bg-dark border border-primary/30 text-gray-300 hover:bg-primary/10 transition">Pending</button>
                <button
                    class="px-3 py-1.5 text-sm rounded-lg bg-dark border border-primary/30 text-gray-300 hover:bg-primary/10 transition">Sukses</button>
                <button
                    class="px-3 py-1.5 text-sm rounded-lg bg-dark border border-primary/30 text-gray-300 hover:bg-primary/10 transition">Gagal</button>
            </div>

            <div class="gaming-card px-4 py-2 rounded-lg flex items-center gap-3">
                <div class="text-center">
                    <p class="text-xs text-gray-400">Total Transaksi</p>
                    <p class="font-bold text-primary">{{ $transactions->count() }}</p>
                </div>
                <div class="w-px h-8 bg-primary/20"></div>
                <div class="text-center">
                    <p class="text-xs text-gray-400">Total Pengeluaran</p>
                    <p class="font-bold text-primary">Rp{{ number_format($transactions->sum('amount'), 2) }}</p>
                </div>
            </div>
        </div>

        @if ($transactions->isEmpty())
            <div class="gaming-card rounded-xl p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary/20 mb-4">
                    <i class="fa-solid fa-inbox text-2xl text-primary"></i>
                </div>
                <h3 class="text-xl font-bold gaming-title mb-2">Belum Ada Transaksi</h3>
                <p class="text-gray-400 mb-6">Anda belum memiliki riwayat transaksi. Mulai lakukan top-up sekarang!</p>
                <a href="{{ route('user.topups.index') }}"
                    class="px-4 py-2 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button inline-block">
                    <i class="fa-solid fa-gamepad mr-2"></i>Top-up Sekarang
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($transactions as $tx)
                    <div
                        class="gaming-card rounded-xl p-5 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-lg">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-start gap-4">
                                <!-- Icon Status -->
                                <div class="flex-shrink-0">
                                    @if ($tx->status === 'pending')
                                        <div
                                            class="w-12 h-12 rounded-full bg-yellow-500/20 flex items-center justify-center">
                                            <i class="fa-solid fa-clock text-yellow-400 text-lg"></i>
                                        </div>
                                    @elseif($tx->status === 'paid')
                                        <div
                                            class="w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center">
                                            <i class="fa-solid fa-check-circle text-green-400 text-lg"></i>
                                        </div>
                                    @else
                                        <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center">
                                            <i class="fa-solid fa-times-circle text-red-400 text-lg"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Transaction Info -->
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <h3 class="font-bold gaming-title text-lg">
                                            {{ $tx->purchaseHistory->topup->package_name }}</h3>
                                        <span
                                            class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold
                                                @if ($tx->status === 'pending') bg-yellow-500/20 text-yellow-400
                                                @elseif($tx->status === 'paid') bg-green-500/20 text-green-400
                                                @else bg-red-500/20 text-red-400 @endif">
                                            {{ strtoupper($tx->status) }}
                                        </span>
                                    </div>
                                    <div class="flex flex-wrap gap-3 text-sm">
                                        <div class="flex items-center text-gray-400">
                                            <i class="fa-solid fa-gamepad text-primary mr-1"></i>
                                            <span>{{ $tx->purchaseHistory->topup->game->name }}</span>
                                        </div>
                                        <div class="flex items-center text-gray-400">
                                            <i class="fa-solid fa-calendar text-gaming-blue mr-1"></i>
                                            <span>{{ $tx->created_at->format('d M Y H:i') }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center mt-1 text-xs text-gray-500">
                                        <i class="fa-solid fa-barcode text-gaming-purple mr-1"></i>
                                        <span>Kode: <span
                                                class="tracking-wider font-mono">{{ $tx->transaction_code }}</span></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Amount and Actions -->
                            <div class="flex flex-col items-end gap-2">
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-primary">Rp{{ number_format($tx->amount, 2) }}</p>
                                    @if ($tx->status === 'paid')
                                        <p class="text-xs text-green-400">Berhasil diproses</p>
                                    @elseif($tx->status === 'pending')
                                        <p class="text-xs text-yellow-400">Menunggu pembayaran</p>
                                    @else
                                        <p class="text-xs text-red-400">Transaksi gagal</p>
                                    @endif
                                </div>

                                <div class="flex gap-2">
                                    @if ($tx->status === 'pending')
                                        <form action="{{ route('user.transactions.pay', $tx) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1.5 text-xs rounded-lg bg-primary text-black font-medium hover:bg-green-500 transition gaming-button">
                                                Bayar
                                            </button>
                                        </form>
                                    @endif
                                    <button
                                        class="px-3 py-1.5 text-xs rounded-lg bg-dark border border-primary/30 text-gray-300 hover:bg-primary/10 transition">
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                <div class="flex gap-2">
                    <button
                        class="w-10 h-10 rounded-lg bg-dark border border-primary/30 flex items-center justify-center text-gray-300 hover:bg-primary/10 transition">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button class="w-10 h-10 rounded-lg bg-primary text-black font-medium">1</button>
                    <button
                        class="w-10 h-10 rounded-lg bg-dark border border-primary/30 flex items-center justify-center text-gray-300 hover:bg-primary/10 transition">2</button>
                    <button
                        class="w-10 h-10 rounded-lg bg-dark border border-primary/30 flex items-center justify-center text-gray-300 hover:bg-primary/10 transition">3</button>
                    <button
                        class="w-10 h-10 rounded-lg bg-dark border border-primary/30 flex items-center justify-center text-gray-300 hover:bg-primary/10 transition">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        @endif
    </div>
@endsection
