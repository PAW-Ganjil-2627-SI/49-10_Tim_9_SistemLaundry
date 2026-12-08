<x-field name="kode_servis" label="Kode layanan" maxlength="30" :value="$service->kode_servis ?? null" autofocus />
<x-field name="nama_servis" label="Nama layanan" maxlength="100" :value="$service->nama_servis ?? null" />
<x-field name="jenis_paket" label="Jenis paket" type="select"
    :options="\App\Models\Service::PACKAGE_TYPES" :value="$service->jenis_paket ?? null" />
<div class="field-grid">
    <x-field name="harga" label="Tarif (Rp)" type="number" min="0" max="2147483647" step="1"
        :value="$service->harga ?? null" />
    <x-field name="estimasi_menit" label="Estimasi waktu (menit)" type="number" min="1" max="2147483647" step="1"
        help="Contoh 90 menit untuk 1 jam 30 menit." :value="$service->estimasi_menit ?? null" />
</div>
