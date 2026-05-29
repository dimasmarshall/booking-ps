<x-app-layout>
    <h2>Tambah PlayStation</h2>

    <form action="{{ route('playstations.store') }}" method="POST">
        @csrf

        <div>
            <label>Nomor PS</label>
            <input type="text" name="nomor_ps">
        </div>

        <div>
            <label>Tipe PS</label>
            <input type="text" name="tipe_ps">
        </div>

        <div>
            <label>Harga per Jam</label>
            <input type="number" name="harga_per_jam">
        </div>

        <button type="submit">
            Simpan
        </button>
    </form>
</x-app-layout>