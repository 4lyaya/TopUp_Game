@extends('layouts.admin')

@section('title', 'Add Payment Method')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('admin.payment-methods.index') }}"
                    class="text-primary hover:text-gaming-blue transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold gaming-title neon-text">Add Payment Method</h1>
            </div>
            <p class="text-gray-400">Tambah metode pembayaran baru untuk platform</p>
        </div>

        <!-- Form Card -->
        <div class="gaming-card rounded-xl p-6">
            <form method="POST" action="{{ route('admin.payment-methods.store') }}">
                @csrf

                <!-- Name Field -->
                <div class="mb-5">
                    <label for="name" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-credit-card text-gaming-blue mr-2"></i>
                        Name
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input id="name" name="name" type="text" required
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="e.g., GoPay, BCA, OVO">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-tag"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Nama metode pembayaran yang akan ditampilkan</p>
                    @error('name')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Type Field -->
                <div class="mb-5">
                    <label for="type" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-list text-gaming-purple mr-2"></i>
                        Type
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <select id="type" name="type" required
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100 appearance-none">
                            <option value="" disabled selected>Pilih tipe metode</option>
                            <option value="e-wallet">E-Wallet</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="pulsa">Pulsa</option>
                            <option value="crypto">Cryptocurrency</option>
                            <option value="qris">QRIS</option>
                        </select>
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-layer-group"></i>
                        </span>
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Pilih kategori metode pembayaran</p>
                    @error('type')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Account Number Field -->
                <div class="mb-5">
                    <label for="account_number" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-hashtag text-yellow-400 mr-2"></i>
                        Account Number / Phone
                    </label>
                    <div class="relative">
                        <input id="account_number" name="account_number" type="text"
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
                            placeholder="e.g., 1234 5678 8900 atau 0812 3456 7890">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Nomor rekening atau nomor telepon (opsional)</p>
                    @error('account_number')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Logo Field -->
                <div class="mb-6">
                    <label for="logo" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-image text-gaming-pink mr-2"></i>
                        Logo
                    </label>
                    <div class="relative">
                        <input id="logo" name="logo" type="file" accept="image/*"
                            class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100 file:mr-3 file:px-3 file:py-1 file:rounded file:border-0 file:bg-primary file:text-black">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-upload"></i>
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Optimal size: 200x100px. Format: JPG, PNG (opsional)</p>
                    @error('logo')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit"
                        class="flex-1 px-4 py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button flex items-center justify-center">
                        <i class="fa-solid fa-plus mr-2"></i>Create Payment Method
                    </button>
                    <a href="{{ route('admin.payment-methods.index') }}"
                        class="flex-1 px-4 py-3 rounded-lg bg-dark border border-primary/30 text-primary font-bold hover:bg-primary/10 transition flex items-center justify-center">
                        <i class="fa-solid fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Tips Section -->
        <div class="mt-6 p-4 bg-blue-900/20 border border-blue-500/30 rounded-lg">
            <h3 class="font-bold text-blue-400 mb-2 flex items-center">
                <i class="fa-solid fa-lightbulb mr-2"></i>
                Tips
            </h3>
            <ul class="text-sm text-blue-300/80 space-y-1">
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-blue-400 mr-2 mt-0.5"></i>
                    <span>Pilih tipe metode pembayaran yang sesuai dengan kebutuhan user</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-blue-400 mr-2 mt-0.5"></i>
                    <span>Untuk e-wallet dan pulsa, gunakan nomor telepon yang valid</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-blue-400 mr-2 mt-0.5"></i>
                    <span>Logo yang jelas akan meningkatkan kepercayaan user</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-blue-400 mr-2 mt-0.5"></i>
                    <span>Pastikan nomor rekening atau telepon aktif dan dapat dihubungi</span>
                </li>
            </ul>
        </div>
    </div>
@endsection
