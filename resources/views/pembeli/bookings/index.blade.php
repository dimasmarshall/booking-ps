<x-app-layout>

<h2>Daftar Booking Saya</h2>

<a href="/pembeli/bookings/create">
    Buat Booking
</a>

<table border="1">

<tr>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Durasi</th>
    <th>Total</th>
    <th>Status</th>
</tr>

@foreach($bookings as $booking)

<tr>
    <td>{{ $booking->tanggal }}</td>
    <td>{{ $booking->jam_mulai }}</td>
    <td>{{ $booking->durasi }}</td>
    <td>{{ $booking->total_harga }}</td>
    <td>{{ $booking->status }}</td>
</tr>

@endforeach

</table>

</x-app-layout>