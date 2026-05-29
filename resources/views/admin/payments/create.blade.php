<x-app-layout>

    <h2>Upload Bukti Pembayaran</h2>

    @if(session('success'))
        <div style="color:green">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="color:red">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('payments.store') }}"
        enctype="multipart/form-data"
    >
        @csrf

        <div>
            <label>ID Booking</label>
            <input
                type="number"
                name="booking_id"
                required
            >
        </div>

        <br>

        <div>
            <label>Metode</label>

            <select name="metode">
                <option value="Transfer BCA">
                    Transfer BCA
                </option>

                <option value="Transfer BRI">
                    Transfer BRI
                </option>
            </select>
        </div>

        <br>

        <div>
            <label>Bukti Transfer</label>

            <input
                type="file"
                name="bukti_transfer"
                required
            >
        </div>

        <br>

        <button type="submit">
            Upload
        </button>

    </form>

</x-app-layout>