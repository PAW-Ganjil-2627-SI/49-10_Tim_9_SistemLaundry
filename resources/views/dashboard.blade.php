@extends('layouts.app')

@section('content')
<section class="dashboard-hero">
    <div class="hero-copy">
        @if (auth()->user()->isStaff())
            <p class="hero-date"><x-icon name="calendar" /> {{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
            <h1>Ringkasan operasional</h1>
            <p>Lihat layanan, data pelanggan, dan inventaris mesin laundry.</p>
        @else
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <p>Lihat tarif layanan dan data kontak akun Anda.</p>
        @endif
    </div>
</section>

@if (auth()->user()->isStaff())
    <section class="metrics" aria-label="Ringkasan modul">
        <x-metric route-name="service.index" icon="tag" label="Layanan" :value="$serviceCount" description="Katalog dan tarif laundry" />
        <x-metric route-name="customer.index" icon="people" label="Pelanggan" :value="$customerCount" description="Kontak pelanggan terdaftar" />
        <x-metric route-name="mesin.index" icon="machine" label="Mesin" :value="$machineCount" description="Peralatan dalam inventaris" />
    </section>
@endif

<div class="dashboard-grid">
    <section class="surface">
        <div class="panel-header">
            <h2>{{ auth()->user()->isStaff() ? 'Layanan terbaru' : 'Katalog layanan' }}</h2>
            <a class="text-link" href="{{ route('service.index') }}">Lihat semua <x-icon name="arrow-right" /></a>
        </div>
        <div class="table-scroll">
            <table>
                <thead><tr><th scope="col">Layanan</th><th scope="col">Tarif</th></tr></thead>
                <tbody>
                    @forelse ($recentServices as $service)
                        <tr>
                            <td>
                                <a class="record-link" href="{{ route('service.show', $service) }}">{{ $service->nama_servis }}</a>
                                <small class="table-meta">{{ $service->kode_servis }}</small>
                            </td>
                            <td class="money">Rp {{ number_format($service->harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td class="table-empty" colspan="2">Belum ada layanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    @if (auth()->user()->isStaff())
        <section class="surface">
            <div class="panel-header">
                <h2>Mesin terbaru</h2>
                <a class="text-link" href="{{ route('mesin.index') }}">Lihat semua <x-icon name="arrow-right" /></a>
            </div>
            <ul class="machine-list">
                @forelse ($recentMachines as $mesin)
                    <li>
                        <a href="{{ route('mesin.show', $mesin) }}">
                            <span class="machine-icon"><x-icon name="machine" /></span>
                            <span class="machine-name"><strong>{{ $mesin->merek }} {{ $mesin->model }}</strong><small>{{ $mesin->kode_mesin }}</small></span>
                            <x-icon name="chevron" />
                        </a>
                    </li>
                @empty
                    <li class="table-empty">Belum ada mesin.</li>
                @endforelse
            </ul>
        </section>
    @else
        <section class="surface">
            <div class="panel-header"><h2>Data kontak saya</h2></div>
            <dl class="data-fields profile-fields">
                <div><dt>Nama</dt><dd>{{ $profile?->nama_customer ?? auth()->user()->name }}</dd></div>
                <div><dt>Email</dt><dd>{{ auth()->user()->email }}</dd></div>
                <div><dt>Nomor HP</dt><dd>{{ $profile?->no_hp ?? '—' }}</dd></div>
                <div><dt>Alamat</dt><dd>{{ $profile?->alamat ?? '—' }}</dd></div>
            </dl>
        </section>
    @endif
</div>
@endsection
