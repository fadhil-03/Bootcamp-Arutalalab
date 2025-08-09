<!DOCTYPE html>
<html>
<head>
    <title>Tambah Booking</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
            padding: 40px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
        }
        input[type="text"], input[type="number"], input[type="datetime-local"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn-submit {
            margin-top: 25px;
            width: 100%;
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #2980b9;
        }
        a {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Booking Baru</h2>
        @if ($errors->any())
    <div style="background-color: #ffe0e0; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color: red;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif



        {{-- <pre>
{{ print_r($rooms, true) }}
</pre> --}}
        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf

            <label for="user_id">User ID</label>
            <input type="number" name="user_id" id="user_id" required>

            <label for="room_id">Room ID</label>
            <select name="room_id" class="form-control" required>
                <option value="">Pilih Ruangan</option>
                @foreach($rooms as $room)
                    <option value="{{ $room['id'] }}">{{ $room['name'] }}</option>
                @endforeach
            </select>

            <label for="title">Judul</label>
            <input type="text" name="title" id="title" required>

            <label for="start_time">Waktu Mulai</label>
            <input type="datetime-local" name="start_time" value="{{ old('start_time') }}" required>

            <label for="end_time">Waktu Selesai</label>
            <input type="datetime-local" name="end_time" value="{{ old('end_time') }}" required>


            <button type="submit" class="btn-submit">Simpan Booking</button>
        </form>

        <a href="{{ route('bookings.index') }}">← Kembali ke Daftar Booking</a>
    </div>
</body>
</html>
