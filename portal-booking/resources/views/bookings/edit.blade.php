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
        select {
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
        /* TAMBAHAN: Style untuk error jadwal bentrok */
        .alert-conflict {
            background-color: #ffebee;
            border: 1px solid #f44336;
            color: #c62828;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .alert-conflict strong {
            display: block;
            margin-bottom: 5px;
            font-size: 16px;
        }
        .alert-errors {
            background-color: #ffe0e0;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .alert-errors ul {
            margin: 0;
            padding-left: 20px;
        }
        .alert-errors li {
            color: red;
        }

        /* TAMBAHAN BARU: Style untuk detail ruangan dinamis */
        .room-details {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            display: none;
            transition: opacity 0.3s ease-in-out;
        }
        .room-details h3 {
            margin: 0 0 15px 0;
            color: #495057;
            font-size: 18px;
        }
        .room-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .detail-item {
            display: flex;
            flex-direction: column;
        }
        .detail-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .detail-value {
            color: #212529;
            font-size: 16px;
            font-weight: 500;
        }
        .facility-tag {
            display: inline-block;
            background-color: #e3f2fd;
            color: #1976d2;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            margin: 2px 4px 2px 0;
            font-weight: 500;
        }
        .no-facilities {
            color: #6c757d;
            font-style: italic;
            font-size: 14px;
        }
        @media (max-width: 600px) {
            .room-details-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Booking</h2>

        {{-- TAMBAHAN BARU: Error khusus untuk jadwal bentrok --}}
        @if($errors->has('time_conflict'))
            <div class="alert-conflict">
                <strong>⚠️ Jadwal Bentrok!</strong>
                {{ $errors->first('time_conflict') }}
            </div>
        @endif

        {{-- TAMBAHAN: Error validasi lainnya --}}
        @if ($errors->any())
            <div class="alert-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        {{-- Skip time_conflict error karena sudah ditampilkan di atas --}}
                        @if(!str_contains($error, 'Ruangan tidak tersedia'))
                            <li>{{ $error }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="user_id">User ID</label>
            <input type="number" name="user_id" value="{{ old('user_id', $booking->user_id) }}" required>

            <label for="room_id">Room ID</label>
            {{-- UBAH: Dari input number menjadi dropdown dengan data dinamis --}}
            @if(isset($rooms) && count($rooms) > 0)
                <select name="room_id" id="room_id" required>
                    <option value="">Pilih Ruangan</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room['id'] }}" 
                                data-capacity="{{ $room['capacity'] ?? 0 }}"
                                data-facilities="{{ json_encode($room['facilities'] ?? []) }}"
                                {{ (old('room_id', $booking->room_id) == $room['id']) ? 'selected' : '' }}>
                            {{ $room['name'] }}
                        </option>
                    @endforeach
                </select>
            @else
                {{-- Fallback jika tidak ada data rooms --}}
                <input type="number" name="room_id" value="{{ old('room_id', $booking->room_id) }}" required>
            @endif

            {{-- TAMBAHAN BARU: Section untuk menampilkan detail ruangan --}}
            @if(isset($rooms) && count($rooms) > 0)
                <div id="room-details" class="room-details">
                    <h3>📋 Detail Ruangan</h3>
                    <div class="room-details-grid">
                        <div class="detail-item">
                            <span class="detail-label">Kapasitas</span>
                            <span class="detail-value">
                                <span id="room-capacity">0</span> orang
                            </span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Fasilitas</span>
                            <div id="room-facilities" class="detail-value">
                                <!-- Fasilitas akan ditampilkan di sini -->
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <label for="title">Judul</label>
            <input type="text" name="title" value="{{ old('title', $booking->title) }}" required>

            <label for="start_time">Waktu Mulai</label>
            <input type="datetime-local" name="start_time" value="{{ old('start_time', date('Y-m-d\TH:i', strtotime($booking->start_time))) }}" required>

            <label for="end_time">Waktu Selesai</label>
            <input type="datetime-local" name="end_time" value="{{ old('end_time', date('Y-m-d\TH:i', strtotime($booking->end_time))) }}" required>

            <button type="submit" class="btn-update">Update Booking</button>
        </form>

        <a href="{{ route('bookings.index') }}">← Kembali ke Daftar Booking</a>
    </div>

    {{-- TAMBAHAN BARU: JavaScript untuk fitur detail ruangan dinamis --}}
    @if(isset($rooms) && count($rooms) > 0)
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const roomSelect = document.getElementById('room_id');
        const roomDetails = document.getElementById('room-details');
        const roomCapacity = document.getElementById('room-capacity');
        const roomFacilities = document.getElementById('room-facilities');

        // Function untuk menampilkan detail ruangan
        function showRoomDetails() {
            const selectedOption = roomSelect.options[roomSelect.selectedIndex];
            
            if (selectedOption.value === '') {
                roomDetails.style.display = 'none';
                return;
            }

            const capacity = selectedOption.getAttribute('data-capacity');
            const facilities = JSON.parse(selectedOption.getAttribute('data-facilities') || '[]');

            roomCapacity.textContent = capacity || '0';

            roomFacilities.innerHTML = '';
            if (facilities && facilities.length > 0) {
                facilities.forEach(facility => {
                    const facilityTag = document.createElement('span');
                    facilityTag.className = 'facility-tag';
                    facilityTag.textContent = facility;
                    roomFacilities.appendChild(facilityTag);
                });
            } else {
                roomFacilities.innerHTML = '<span class="no-facilities">Tidak ada fasilitas khusus</span>';
            }

            roomDetails.style.display = 'block';
            roomDetails.style.opacity = '0';
            setTimeout(() => {
                roomDetails.style.opacity = '1';
            }, 10);
        }

        // Event listener untuk perubahan dropdown ruangan
        roomSelect.addEventListener('change', showRoomDetails);

        // Tampilkan detail ruangan yang sudah dipilih saat load
        if (roomSelect.value !== '') {
            showRoomDetails();
        }

        // Validasi waktu di frontend
        const startTimeInput = document.querySelector('input[name="start_time"]');
        const endTimeInput = document.querySelector('input[name="end_time"]');

        function validateTimes() {
            if (startTimeInput.value && endTimeInput.value) {
                const startTime = new Date(startTimeInput.value);
                const endTime = new Date(endTimeInput.value);
                
                if (endTime <= startTime) {
                    endTimeInput.setCustomValidity('Waktu selesai harus setelah waktu mulai');
                } else {
                    endTimeInput.setCustomValidity('');
                }
            }
        }

        startTimeInput.addEventListener('change', validateTimes);
        endTimeInput.addEventListener('change', validateTimes);
    });
    </script>
    @endif
</body>
</html>