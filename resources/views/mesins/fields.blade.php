<x-field name="kode_mesin" label="Kode mesin" maxlength="50" :value="$mesin->kode_mesin ?? null" autofocus />
<x-field name="merek" label="Merek" maxlength="100" :value="$mesin->merek ?? null" />
<x-field name="model" label="Model" maxlength="100" :value="$mesin->model ?? null" />
<div class="field-grid">
    <x-field name="jenis_mesin" label="Jenis mesin" type="select"
        :options="\App\Models\Mesin::MACHINE_TYPES" :value="$mesin->jenis_mesin ?? null" />
    <x-field name="kapasitas_kg" label="Kapasitas (kg)" type="number" min="0.01" max="999999.99" step="0.01"
        :value="$mesin->kapasitas_kg ?? null" />
</div>
<x-field name="status_operasional" label="Status operasional" type="select"
    :options="\App\Models\Mesin::OPERATIONAL_STATUSES" :value="$mesin->status_operasional ?? null" />
