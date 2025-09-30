@extends('layouts.admin')

@section('title', 'Edit Payment Method')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('admin.payment-methods.index') }}"
                    class="text-primary hover:text-gaming-blue transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold gaming-title neon-text">Edit Payment Method</h1>
            </div>
            <p class="text-gray-400">Perbarui informasi metode pembayaran</p>
        </div>

        <!-- Payment Method Info Card -->
        <div class="gaming-card rounded-xl p-6 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-lg bg-primary/20 flex items-center justify-center">
                    @if ($paymentMethod->type == 'bank_transfer')
                        <i class="fa-solid fa-university text-2xl text-primary"></i>
                    @elseif ($paymentMethod->type == 'e-wallet')
                        <i class="fa-solid fa-wallet text-2xl text-gaming-blue"></i>
                    @elseif ($paymentMethod->type == 'pulsa')
                        <i class="fa-solid fa-mobile-screen text-2xl text-gaming-purple"></i>
                    @else
                        <i class="fa-solid fa-credit-card text-2xl text-gaming-pink"></i>
                    @endif
                </div>
                <div>
                    <h3 class="text-lg font-bold gaming-title">{{ $paymentMethod->name }}</h3>
                    <p class="text-sm text-gray-400">Type: {{ ucfirst(str_replace('_', ' ', $paymentMethod->type)) }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span
                            class="text-xs px-2 py-1 {{ $paymentMethod->is_active ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }} rounded-full">
                            <i
                                class="fa-solid fa-circle text-xs mr-1"></i>{{ $paymentMethod->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        @if ($paymentMethod->account_number)
                            <span class="text-xs text-gray-500">
                                <i class="fa-solid fa-hashtag mr-1"></i>{{ $paymentMethod->account_number }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="gaming-card rounded-xl p-6">
            <form method="POST" action="{{ route('admin.payment-methods.update', $paymentMethod->id) }}">
                @csrf @method('PATCH')

                <!-- Name Field -->
                <div class="mb-5">
                    <label for="name" class="block text-sm font-medium mb-2 flex items-center">
                        <i class="fa-solid fa-credit-card text-gaming-blue mr-2"></i>
                        Name
                        <span class="text-red-400 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input id="name" name="name" type="text" value="{{ old('name', $paymentMethod->name) }}"
                            required class="w-full pl-10 pr-3 py-3 gaming-input rounded-lg focus:outline-none text-gray-100"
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
                            <option value="e-wallet" {{ $paymentMethod->type == 'e-wallet' ? 'selected' : '' }}>E-Wallet
                            </option>
                            <option value="bank" {{ $paymentMethod->type == 'bank' ? 'selected' : '' }}>Bank Transfer
                            </option>
                            <option value="pulsa" {{ $paymentMethod->type == 'pulsa' ? 'selected' : '' }}>Pulsa</option>
                            <option value="crypto" {{ $paymentMethod->type == 'crypto' ? 'selected' : '' }}>Cryptocurrency
                            </option>
                            <option value="qris" {{ $paymentMethod->type == 'qris' ? 'selected' : '' }}>QRIS</option>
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
                            value="{{ old('account_number', $paymentMethod->account_number) }}"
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
                <div class="mb-5">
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
                    <p class="text-xs text-gray-500 mt-1">Optimal size: 200x100px. Format: JPG, PNG. Kosongkan jika tidak
                        ingin mengubah logo.</p>
                    @error('logo')
                        <div class="text-red-400 text-xs mt-1 flex items-center">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Active Status -->
                <div class="mb-6">
                    <label class="flex items-center cursor-pointer">
                        <div class="relative">
                            <input id="is_active" name="is_active" type="checkbox" value="1"
                                {{ $paymentMethod->is_active ? 'checked' : '' }} class="sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                            </div>
                        </div>
                        <span class="ml-3 text-sm font-medium flex items-center">
                            <i class="fa-solid fa-power-off text-yellow-400 mr-2"></i>
                            Active Status
                        </span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1">Matikan untuk menyembunyikan metode pembayaran dari user</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit"
                        class="flex-1 px-4 py-3 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button flex items-center justify-center">
                        <i class="fa-solid fa-save mr-2"></i>Update Payment Method
                    </button>
                    <a href="{{ route('admin.payment-methods.index') }}"
                        class="flex-1 px-4 py-3 rounded-lg bg-dark border border-primary/30 text-primary font-bold hover:bg-primary/10 transition flex items-center justify-center">
                        <i class="fa-solid fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Additional Actions -->
        <div class="mt-6 p-4 bg-red-900/20 border border-red-500/30 rounded-lg">
            <h3 class="font-bold text-red-400 mb-2 flex items-center">
                <i class="fa-solid fa-exclamation-triangle mr-2"></i>
                Danger Zone
            </h3>
            <p class="text-sm text-red-300/80 mb-3">
                Once you delete a payment method, all associated transactions will be affected.
            </p>
            <form action="{{ route('admin.payment-methods.destroy', $paymentMethod) }}" method="POST" class="inline"
                onsubmit="return confirm('Apakah Anda yakin ingin menghapus metode pembayaran ini? Semua transaksi terkait akan terpengaruh.')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-red-500/20 border border-red-500/30 text-red-400 font-medium hover:bg-red-500/30 transition flex items-center">
                    <i class="fa-solid fa-trash mr-2"></i>Delete Payment Method
                </button>
            </form>
        </div>
    </div>
@endsection
