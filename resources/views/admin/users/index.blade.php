@extends('layouts.admin')

@section('title', 'Users')

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold gaming-title neon-text mb-2">Users</h1>
                    <p class="text-gray-400">Kelola semua pengguna terdaftar di platform</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        class="px-4 py-2 rounded-lg bg-primary text-black font-bold hover:bg-green-500 transition gaming-button flex items-center">
                        <i class="fa-solid fa-plus mr-2"></i>Tambah User
                    </button>
                    <button
                        class="px-4 py-2 rounded-lg bg-dark border border-primary/30 text-primary font-bold hover:bg-primary/10 transition flex items-center">
                        <i class="fa-solid fa-file-export mr-2"></i>Export Data
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Users</p>
                        <p class="text-2xl font-bold gaming-title">{{ $users->count() }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-gaming-blue/20 flex items-center justify-center">
                        <i class="fa-solid fa-users text-2xl text-gaming-blue"></i>
                    </div>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">New This Month</p>
                        <p class="text-2xl font-bold gaming-title">24</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-gaming-purple/20 flex items-center justify-center">
                        <i class="fa-solid fa-user-plus text-2xl text-gaming-purple"></i>
                    </div>
                </div>
            </div>

            <div class="gaming-card rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Active Users</p>
                        <p class="text-2xl font-bold gaming-title">186</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-green-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-user-check text-2xl text-green-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="gaming-card rounded-xl p-5 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" placeholder="Cari user..."
                            class="w-full pl-10 pr-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                    </div>
                </div>
                <div class="flex gap-3">
                    <select
                        class="px-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <option>All Status</option>
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>
                    <select
                        class="px-4 py-2 bg-dark border border-primary/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-gray-100">
                        <option>Sort by: Newest</option>
                        <option>Sort by: Oldest</option>
                        <option>Sort by: Name</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="gaming-card rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-dark/50 border-b border-primary/20">
                        <tr>
                            <th class="px-4 py-3 text-left">#</th>
                            <th class="px-4 py-3 text-left">User</th>
                            <th class="px-4 py-3 text-left">Email</th>
                            <th class="px-4 py-3 text-left">Balance</th>
                            <th class="px-4 py-3 text-left">Joined</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr class="border-b border-primary/10 hover:bg-primary/5 transition-colors">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <div
                                            class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center mr-3">
                                            <i class="fa-solid fa-user text-primary text-sm"></i>
                                        </div>
                                        <span class="font-medium">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-400">{{ $user->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-primary font-semibold">Rp{{ number_format($user->balance, 2) }}</span>
                                </td>
                                <td class="px-4 py-3 text-gray-400">{{ $user->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400">
                                        Active
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                            class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary hover:bg-primary/20 transition-colors"
                                            title="Edit">
                                            <i class="fa-solid fa-edit"></i>
                                        </a>
                                        <button
                                            class="w-8 h-8 rounded-lg bg-gaming-purple/10 flex items-center justify-center text-gaming-purple hover:bg-gaming-purple/20 transition-colors"
                                            title="View Details">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                        <button
                                            class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center text-red-400 hover:bg-red-500/20 transition-colors"
                                            title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-4 py-3 bg-dark/50 border-t border-primary/20 flex items-center justify-between">
                <div class="text-sm text-gray-400">
                    Showing <span class="text-gray-200">1</span> to <span class="text-gray-200">10</span> of <span
                        class="text-gray-200">{{ $users->count() }}</span> results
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
        </div>
    </div>
@endsection
