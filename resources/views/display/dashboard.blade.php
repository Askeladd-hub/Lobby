<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Antrian Lobby - Sistem Antrian Digital</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            text-align: center;
        }

        .logo {
            font-size: 2.5em;
            font-weight: bold;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .status-now {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            display: inline-block;
            font-size: 1.3em;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(255,107,107,0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .status-info {
            margin-top: 10px;
            font-size: 1.1em;
            color: #666;
        }

        .status-guest-name {
            font-size: 1.4em;
            font-weight: bold;
            color: #667eea;
            margin-top: 5px;
        }

        /* Main Content */
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card h3 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.5em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Waiting Queue Numbers */
        .waiting-numbers {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .queue-badge {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px 10px;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
            font-size: 1.2em;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .queue-badge:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
        }

        /* Service Buttons */
        .service-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }

        .service-btn {
            padding: 20px;
            border: none;
            border-radius: 15px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            color: white;
        }

        .service-btn:nth-child(1) { background: linear-gradient(45deg, #ff6b6b, #ee5a52); }
        .service-btn:nth-child(2) { background: linear-gradient(45deg, #48dbfb, #0abde3); }
        .service-btn:nth-child(3) { background: linear-gradient(45deg, #feca57, #ff9ff3); }
        .service-btn:nth-child(4) { background: linear-gradient(45deg, #10ac84, #1dd1a1); }
        .service-btn:nth-child(n+5) { background: linear-gradient(45deg, #667eea, #764ba2); }

        .service-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .ticket {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            margin-top: 20px;
            display: none;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .ticket-number {
            font-size: 3em;
            font-weight: bold;
        }

        /* History */
        .history-list {
            max-height: 300px;
            overflow-y: auto;
            margin-top: 15px;
        }

        .history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            margin-bottom: 10px;
            background: #f8f9ff;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .history-number {
            font-weight: bold;
            color: #667eea;
            font-size: 1.1em;
        }

        .history-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: bold;
        }

        .history-status.served {
            background-color: rgba(34, 197, 94, 0.2);
            color: #15803D;
        }

        .history-status.skipped {
            background-color: rgba(239, 68, 68, 0.2);
            color: #7F1D1D;
        }

        .history-time {
            font-size: 0.9em;
            color: #999;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr;
            }

            .status-now {
                font-size: 1.1em;
                padding: 12px 25px;
            }

            .logo {
                font-size: 1.8em;
            }
        }

        /* Scrollbar */
        .history-list::-webkit-scrollbar {
            width: 8px;
        }

        .history-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .history-list::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 3em;
            margin-bottom: 10px;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                <i class="fas fa-ticket-alt"></i> Antrian Lobby
            </div>
            @if ($currentQueue)
                <div class="status-now">
                    <i class="fas fa-user-check"></i> {{ str_pad($currentQueue->queue_number, 3, '0', STR_PAD_LEFT) }}
                </div>
                <div class="status-info">
                    {{ $currentQueue->service->name }} • Sekarang dilayani
                </div>
                <div class="status-guest-name">
                    {{ $currentQueue->display_name }}
                </div>
            @else
                <div class="status-now" style="background: linear-gradient(45deg, #cbd5e0, #a0aec0);">
                    <i class="fas fa-pause-circle"></i> Belum ada antrian
                </div>
                <div class="status-info">
                    Menunggu pelayanan dimulai
                </div>
            @endif
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Waiting Queue Display -->
            <div class="card">
                <h3><i class="fas fa-list-ol"></i> Antrian Menunggu</h3>
                @if ($waitingQueues->count() > 0)
                    <div class="waiting-numbers">
                        @foreach ($waitingQueues as $queue)
                            <div class="queue-badge" title="{{ $queue->display_name }} - {{ $queue->service->name }}">
                                {{ str_pad($queue->queue_number, 3, '0', STR_PAD_LEFT) }}
                            </div>
                        @endforeach
                    </div>
                    <div style="margin-top: 20px; padding: 15px; background: #f0f4ff; border-radius: 10px; text-align: center;">
                        <strong style="color: #667eea;">{{ $waitingQueues->count() }} antrian menunggu</strong>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-check-circle"></i>
                        <p>Tidak ada antrian menunggu</p>
                    </div>
                @endif
            </div>

            <!-- Take Number Section -->
            <div class="card">
                <h3><i class="fas fa-plus-circle"></i> Ambil Nomor Antrian</h3>
                <div style="text-align: center;">
                    <div class="service-buttons">
                        @foreach ($services as $service)
                            <button class="service-btn" onclick="takeNumber({{ $service->id }}, '{{ $service->name }}')">
                                <i class="fas fa-{{ getServiceIcon($service->name) }}"></i><br>{{ $service->name }}
                            </button>
                        @endforeach
                    </div>
                    <div id="ticketDisplay" class="ticket">
                        <div style="font-size: 1.2em; margin-bottom: 10px;">Nomor Antrian Anda:</div>
                        <div class="ticket-number" id="ticketNumber"></div>
                        <div style="margin-top: 15px; font-size: 1.1em;">
                            Simpan baik-baik nomor ini!
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- History -->
        <div class="card">
            <h3><i class="fas fa-history"></i> Riwayat Antrian (10 Terakhir)</h3>
            @if ($history->count() > 0)
                <div class="history-list" id="historyList">
                    @foreach ($history as $item)
                        <div class="history-item">
                            <div>
                                <span class="history-number">
                                    <i class="fas fa-ticket-alt"></i> {{ str_pad($item->queue_number, 3, '0', STR_PAD_LEFT) }}
                                </span>
                                <span style="margin-left: 15px; color: #666;">
                                    {{ $item->display_name }}
                                </span>
                            </div>
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <span class="history-status {{ $item->status }}">
                                    @if ($item->status === 'served')
                                        <i class="fas fa-check-circle"></i> Selesai
                                    @else
                                        <i class="fas fa-times-circle"></i> Di-skip
                                    @endif
                                </span>
                                <span class="history-time">{{ $item->updated_at->format('H:i:s') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada riwayat antrian</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Ambil nomor antrian via AJAX
        function takeNumber(serviceId, serviceName) {
            fetch('{{ route('api.take-queue') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    service_id: serviceId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const ticketNum = String(data.queue_number).padStart(3, '0');
                    document.getElementById('ticketNumber').textContent = ticketNum;
                    document.getElementById('ticketDisplay').style.display = 'block';

                    // Scroll to ticket
                    document.getElementById('ticketDisplay').scrollIntoView({ behavior: 'smooth' });

                    // Auto hide ticket after 10 seconds
                    setTimeout(() => {
                        document.getElementById('ticketDisplay').style.display = 'none';
                    }, 10000);

                    // Show notification
                    showNotification(ticketNum, serviceName);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function showNotification(ticketNum, serviceName) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #667eea, #764ba2);
                color: white;
                padding: 20px 30px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                z-index: 1000;
                transform: translateX(400px);
                transition: transform 0.5s ease;
                font-weight: bold;
                font-size: 1.1em;
            `;
            notification.innerHTML = `
                <div><i class="fas fa-check-circle" style="margin-right: 10px;"></i>Nomor ${ticketNum} berhasil diambil!</div>
                <div style="font-size: 0.9em; margin-top: 5px; opacity: 0.9;">Layanan: ${serviceName}</div>
            `;

            document.body.appendChild(notification);

            // Animate in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);

            // Animate out
            setTimeout(() => {
                notification.style.transform = 'translateX(400px)';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 500);
            }, 4000);
        }

        // Live update setiap 5 detik
        setInterval(() => {
            fetch('{{ route('api.queue-data') }}')
                .then(response => response.json())
                .then(data => {
                    updateDisplay(data);
                });
        }, 5000);

        function updateDisplay(data) {
            // Update ini bisa diimplementasikan untuk real-time updates
            // Untuk sekarang, page refresh dilakukan via meta refresh atau Blade
        }
    </script>
</body>
</html>
