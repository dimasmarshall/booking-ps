<x-app-layout>

<h2>Edit PlayStation</h2>

<form method="POST"
      action="/owner/playstations/{{ $playstation->id }}">
    @csrf
    @method('PUT')

    <input
        type="text"
        name="nomor_ps"
        value="{{ $playstation->nomor_ps }}"
    >

    <br><br>

    <input
        type="text"
        name="tipe_ps"
        value="{{ $playstation->tipe_ps }}"
    >

    <br><br>

    <input
        type="number"
        name="harga_per_jam"
        value="{{ $playstation->harga_per_jam }}"
    >

    <br><br>

    <button type="submit">
        Update
    </button>

</form>

</x-app-layout>