<!DOCTYPE html>
<html>
<head>
    <title>Edit Booking</title>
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
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.08);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            margin-top: 15px;
            display: block;
            font-weight: 600;
        }
        input[type="text"], input[type="number"], input[type="datetime-local"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn-update {
            background-color: #2ecc71;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            margin-top: 20px;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-update:hover {
            background-color: #27ae60;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #3498db;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Booking</h2>

        <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="user_id">User ID</label>
            <input type="number" name="user_id" value="{{ $booking->user_id }}" required>

            <label for="room_id">Room ID</label>
            <input type="number" name="room_id" value="{{ $booking->room_id }}" required>

            <label for="title">Judul</label>
            <input type="text" name="title" value="{{ $booking->title }}" required>

            <label for="start_time">Waktu Mulai</label>
            <input type="datetime-local" name="start_time" value="{{ date('Y-m-d\TH:i', strtotime($booking->start_time)) }}" required>

            <label for="end_time">Waktu Selesai</label>
            <input type="datetime-local" name="end_time" value="{{ date('Y-m-d\TH:i', strtotime($booking->end_time)) }}" required>

            <button type="submit" class="btn-update">Update Booking</button>
        </form>

        <a href="{{ route('bookings.index') }}">← Kembali ke Daftar Booking</a>
    </div>
</body>
</html>
