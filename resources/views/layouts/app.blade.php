@extends('layouts.base')

@section('body')
<div class="workspace">
    <aside class="sidebar">
        <x-brand />
        <nav class="sidebar-nav" aria-label="Navigasi utama">
            <x-nav-link route-name="dashboard" active="dashboard" icon="home" label="Dashboard" />
            <x-nav-link route-name="service.index" active="service.*" icon="tag" label="Layanan" />
            @if (auth()->user()->isStaff())
                <x-nav-link route-name="customer.index" active="customer.*" icon="people" label="Pelanggan" />
                <x-nav-link route-name="mesin.index" active="mesin.*" icon="machine" label="Mesin" />
            @endif
        </nav>
        <form class="sidebar-logout" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-link" type="submit"><x-icon name="logout" /> <span>Keluar</span></button>
        </form>
    </aside>

    <div class="workspace-main">
        <header class="topbar">
            <span class="topbar-title">@yield('section-label', 'Dashboard')</span>
            <div class="account">
                <span class="avatar" aria-hidden="true">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
                <div>
                    <span class="account-name">{{ auth()->user()->name }}</span>
                    <span class="account-role">{{ auth()->user()->roleLabel() }}</span>
                </div>
            </div>
        </header>
        <main class="content" id="main-content">
            @if (session('success'))
                <p class="notice notice-success" role="status"><x-icon name="check" /> {{ session('success') }}</p>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@endsection
