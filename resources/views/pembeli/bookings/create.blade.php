<x-app-layout>

<h2>Buat Booking</h2>

@if ($errors->any())
    <div style="color:red; margin-bottom:10px;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="/pembeli/bookings">
    @csrf

    <label>PlayStation</label>

    <select name="playstation_id">
        @foreach($playstations as $ps)
            <option value="{{ $ps->id }}">
                {{ $ps->nomor_ps }}
                -
                {{ $ps->tipe_ps }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Tanggal</label>
    <input type="date" name="tanggal">

    <br><br>

    <label>Jam Mulai</label>
    <input type="time" name="jam_mulai">

    <br><br>

    <label>Durasi (Jam)</label>
    <input type="number" name="durasi">

    <br><br>

    <button type="submit">
        Booking
    </button>

</form>

</x-app-layout>