<!DOCTYPE html>
<html>
<head>
    <title>Booking Ruang Rapat</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f8f8;
            padding: 40px;
        }
        h1 {
            color: #2c3e50;
            text-align: center;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .btn {
            background-color: #3498db;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 6px;
        }
        .btn:hover {
            background-color: #2980b9;
        }
        table {
            width: 100%;
            background-color: white;
            border-collapse: collapse;
            border: 1px solid #ccc;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        .success {
            color: green;
            margin-bottom: 15px;
        }
        form {
            display: inline;
        }
        .btn-danger {
            background-color: #e74c3c;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-danger:hover {
            background-color: #c0392b;
        }
        .btn-edit {
            background-color: #f1c40f;
            color: black;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn-edit:hover {
            background-color: #d4ac0d;
        }
    </style>
</head>
<body>

    <h1>Booking Ruang Rapat</h1>

    <div class="top-bar">
        <a href="{{ route('bookings.create') }}" class="btn">+ Tambah Booking</a>
    </div>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>User ID</th>
                <th>Room ID</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->title }}</td>
                    <td>{{ $booking->user_id }}</td>
                    <td>{{ $booking->room_id }}</td>
                    <td>{{ $booking->start_time }}</td>
                    <td>{{ $booking->end_time }}</td>
                    <td>
                        <a href="{{ route('bookings.edit', $booking->id) }}" class="btn-edit">Edit</a>
                        <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data booking.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
