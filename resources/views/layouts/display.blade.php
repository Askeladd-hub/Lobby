<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="5">
    <title>Display Antrian</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(135deg, #0B1F4B 0%, #1a3a7a 100%);
            color: #f5a623;
            font-family: 'Arial', sans-serif;
        }

        .display-header {
            background-color: #0B1F4B;
            border-bottom: 4px solid #f5a623;
            padding: 20px;
            text-align: center;
        }

        .display-header h1 {
            font-size: 2.5rem;
            margin: 0;
            font-weight: bold;
        }

        .display-time {
            font-size: 1.2rem;
            margin-top: 10px;
            color: #a0aec0;
        }

        .current-queue {
            background-color: #1a3a7a;
            border: 3px solid #f5a623;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            margin: 30px auto;
            max-width: 500px;
        }

        .current-queue .number {
            font-size: 5rem;
            font-weight: bold;
            color: #f5a623;
            line-height: 1;
        }

        .current-queue .label {
            font-size: 1.2rem;
            color: #cbd5e0;
            margin-top: 10px;
        }

        .current-queue .guest-name {
            font-size: 2rem;
            color: #f5a623;
            margin-top: 20px;
        }

        .current-queue .service-name {
            font-size: 1.5rem;
            color: #a0aec0;
            margin-top: 10px;
        }

        .upcoming-section {
            background-color: #1a3a7a;
            border-radius: 10px;
            padding: 30px;
            margin: 30px auto;
            max-width: 900px;
        }

        .upcoming-section h2 {
            font-size: 1.8rem;
            color: #f5a623;
            margin-bottom: 20px;
            border-bottom: 2px solid #f5a623;
            padding-bottom: 10px;
        }

        .upcoming-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
        }

        .upcoming-item {
            background-color: #0B1F4B;
            border: 2px solid #f5a623;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }

        .upcoming-item .number {
            font-size: 3rem;
            font-weight: bold;
            color: #f5a623;
        }

        .upcoming-item .guest-name {
            font-size: 1rem;
            color: #cbd5e0;
            margin-top: 10px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .upcoming-item .service-name {
            font-size: 0.85rem;
            color: #a0aec0;
            margin-top: 5px;
        }

        .no-queue {
            text-align: center;
            color: #a0aec0;
            font-size: 1.2rem;
            padding: 40px;
        }

        @media (max-width: 1024px) {
            .upcoming-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .upcoming-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="display-header">
        <h1>🏫 Sistem Antrian Lobby</h1>
        <div class="display-time">
            <span id="current-time"></span>
        </div>
    </div>

    <div style="padding: 20px;">
        @if($currentQueue)
            <div class="current-queue">
                <div class="label">Nomor Yang Dipanggil</div>
                <div class="number">{{ $currentQueue->queue_number }}</div>
                <div class="guest-name">{{ $currentQueue->display_name }}</div>
                <div class="service-name">📍 {{ $currentQueue->service->name }}</div>
            </div>
        @else
            <div class="no-queue">
                <div style="font-size: 5rem; margin-bottom: 20px;">⏳</div>
                <div>Belum ada antrian yang dipanggil</div>
            </div>
        @endif

        @if($upcomingQueues->count() > 0)
            <div class="upcoming-section">
                <h2>📊 Antrian Berikutnya ({{ $upcomingQueues->count() }})</h2>
                <div class="upcoming-grid">
                    @foreach($upcomingQueues as $queue)
                        <div class="upcoming-item">
                            <div class="number">{{ $queue->queue_number }}</div>
                            <div class="guest-name" title="{{ $queue->display_name }}">{{ $queue->display_name }}</div>
                            <div class="service-name">{{ $queue->service->name }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div style="text-align: center; margin-top: 40px; color: #a0aec0; font-size: 0.9rem;">
            <p>Estimasi waktu tunggu: <strong style="color: #f5a623;">{{ $estimatedWaitTime }} menit</strong></p>
            <p style="margin-top: 10px; font-size: 0.8rem;">Halaman akan di-refresh otomatis setiap 5 detik</p>
        </div>
    </div>

    <script>
        function updateTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('current-time').textContent = `${hours}:${minutes}:${seconds}`;
        }

        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html>
