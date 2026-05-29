<x-app-layout>
    <x-slot name="header">
        <h2>Daftar PlayStation</h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('playstations.create') }}">
            Tambah PlayStation
        </a>

        <table border="1">
            <tr>
                <th>No PS</th>
                <th>Tipe</th>
                <th>Harga/Jam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            @foreach($playstations as $ps)
            <tr>
                <td>{{ $ps->nomor_ps }}</td>
                <td>{{ $ps->tipe_ps }}</td>
                <td>{{ $ps->harga_per_jam }}</td>
                <td>{{ $ps->status }}</td>

                <td>
                    <a href="/owner/playstations/{{ $ps->id }}/edit">
                        Edit
                    </a>

                    <form
                        action="/owner/playstations/{{ $ps->id }}"
                        method="POST"
                        style="display:inline;"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>