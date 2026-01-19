<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Manajemen Data Buku</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Icons"/>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <aside class="w-64 bg-gray-800 text-white flex flex-col fixed left-0 top-0 bottom-0 overflow-y-auto">
            <div class="p-4 text-center text-lg font-bold bg-gradient-to-r from-blue-600 to-purple-600 text-white">
                @if(Auth::user()->email == 'fika1717@gmail.com')
                    <i class="fas fa-cog mr-2"></i>Admin Panel
                @else
                    <i class="fas fa-book mr-2"></i>User Panel
                @endif
            </div>
            <nav class="flex-1">
                <ul class="space-y-2 p-4">
                    <li>
                        <a href="{{ route('home.index') }}"
                           class="custom_a {{ request()->routeIs('home.*') ? 'custom_menu' : '' }}">
                            <span class="material-icons">dashboard</span>
                            <span class="ml-3">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#"
                           class="custom_a">
                            <span class="material-icons">person</span>
                            <span class="ml-3">Profil: {{ Auth::user()->name }}</span>
                        </a>
                    </li>
                    @if(Auth::user()->email == 'fika1717@gmail.com')
                    <li>
                        <a href="{{ route('kategori.index') }}"
                           class="custom_a {{ request()->routeIs('kategori.*') ? 'custom_menu' : '' }}">
                            <span class="material-icons">summarize</span>
                            <span class="ml-3">Kategori</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('penerbit.index') }}"
                           class="custom_a {{ request()->routeIs('penerbit.*') ? 'custom_menu' : '' }}">
                            <span class="material-icons">newspaper</span>
                            <span class="ml-3">Penerbit</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('buku.index') }}"
                           class="custom_a {{ request()->routeIs('buku.*') ? 'custom_menu' : '' }}">
                            <span class="material-icons">menu_book</span>
                            <span class="ml-3">Buku</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </nav>
            @if (Auth::check())
                <div class="p-4 text-center">
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded transition-colors duration-200">Keluar</button>
                    </form>
                </div>
            @endif
        </aside>
        <div class="flex-1 ml-64 flex flex-col min-h-screen">
            <header class="bg-white shadow flex items-center justify-between p-4 sticky top-0 z-10">
                <h1 class="text-xl font-bold">Dashboard</h1>
            </header>
            <main class="flex-1 p-6 overflow-y-auto">
                <div class="bg-white rounded shadow p-4">
