<x-field name="nama_customer" label="Nama pelanggan" maxlength="100" :value="$customer->nama_customer ?? null" autofocus />
<x-field name="no_hp" label="Nomor HP" type="tel" maxlength="20" :value="$customer->no_hp ?? null" />
<x-field name="alamat" label="Alamat" type="textarea" :value="$customer->alamat ?? null" />
<x-field name="catatan_penanganan" label="Catatan penanganan khusus" type="textarea" maxlength="2000"
    :required="false" help="Opsional. Contoh cuci terpisah atau hindari pengering."
    :value="$customer->catatan_penanganan ?? null" />
