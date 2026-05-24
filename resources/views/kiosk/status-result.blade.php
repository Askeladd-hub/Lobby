@extends('layouts.base')

@section('title', 'Status Antrian Anda')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .waiting .container { background: linear-gradient(135deg, #fca500 0%, #ff9ff3 100%); }
    .called .container { background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%); }
    .served .container { background: linear-gradient(135deg, #22c55e 0%, #10ac84 100%); }
    .skipped .container { background: linear-gradient(135deg, #cbd5e0 0%, #a0aec0 100%); }

    .content {
        text-align: center;
        width: 100%;
    }

    /* Status Icon */
    .status-icon {
        font-size: 5em;
        margin-bottom: 25px;
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    .status-icon.static {
        animation: none;
    }

    /* Status Card */
    .status-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 25px;
        padding: 50px 40px;
        margin-bottom: 30px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .queue-badge {
        font-size: 1.1em;
        color: #666;
        margin-bottom: 10px;
    }

    .queue-number {
        font-size: 6em;
        font-weight: bold;
        background: linear-gradient(45deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 15px 0;
        line-height: 1;
    }

    .divider {
        height: 2px;
        background: #e0e0e0;
        margin: 25px 0;
    }

    .service-name {
        font-size: 1.3em;
        color: #667eea;
        font-weight: bold;
        margin: 20px 0;
    }

    .guest-name {
        font-size: 1.2em;
        color: #666;
        margin: 10px 0;
    }

    .status-display {
        display: inline-block;
        padding: 15px 30px;
        border-radius: 50px;
        font-weight: bold;
        font-size: 1.2em;
        margin: 20px 0;
    }

    .status-waiting {
        background: rgba(252, 165, 0, 0.2);
        color: #b8860b;
    }

    .status-called {
        background: rgba(255, 107, 107, 0.2);
        color: #c41e3a;
    }

    .status-served {
        background: rgba(34, 197, 94, 0.2);
        color: #15803d;
    }

    .status-skipped {
        background: rgba(107, 114, 128, 0.2);
        color: #4b5563;
    }

    .status-message {
        font-size: 1.1em;
        color: #666;
        margin-top: 20px;
        line-height: 1.6;
    }

    .operator-info {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 2px solid #e0e0e0;
    }

    .operator-label {
        font-size: 0.95em;
        color: #999;
    }

    .operator-name {
        font-size: 1.4em;
        font-weight: bold;
        color: #667eea;
        margin-top: 8px;
    }

    /* Buttons */
    .button-group {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 15px;
        margin-top: 30px;
    }

    .btn {
        padding: 14px 20px;
        border: none;
        border-radius: 12px;
        font-size: 0.95em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        color: white;
    }

    .btn-check {
        background: linear-gradient(45deg, #48dbfb, #0abde3);
    }

    .btn-check:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(74, 219, 251, 0.4);
    }

    .btn-new {
        background: linear-gradient(45deg, #feca57, #ff9ff3);
        color: #333;
    }

    .btn-new:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(254, 202, 87, 0.4);
    }

    /* Last Updated */
    .last-updated {
        color: rgba(255, 255, 255, 0.9);
        margin-top: 25px;
        font-size: 0.95em;
    }

    @media (max-width: 768px) {
        .status-card {
            padding: 35px 25px;
        }

        .queue-number {
            font-size: 4.5em;
        }

        .button-group {
            grid-template-columns: 1fr;
        }

        .status-icon {
            font-size: 3.5em;
        }
    }
</style>

<div class="waiting container">
    <div class="content">
        <!-- Status Icon -->
        <div class="status-icon">⏳</div>

        <!-- Status Card -->
        <div class="status-card">
            <div class="queue-badge">Nomor Antrian Anda</div>
            <div class="queue-number">{{ str_pad($queue->queue_number, 3, '0', STR_PAD_LEFT) }}</div>

            <div class="divider"></div>

            <div class="service-name">{{ $queue->service->name }}</div>
            <div class="guest-name">{{ $queue->display_name }}</div>

            <div class="divider"></div>

            <div class="status-display status-{{ $queue->status }}">
                @if ($queue->status === 'waiting')
                    ⏳ Menunggu Dipanggil
                @elseif ($queue->status === 'called')
                    🔔 Sudah Dipanggil
                @elseif ($queue->status === 'served')
                    ✅ Sudah Dilayani
                @elseif ($queue->status === 'skipped')
                    ⚠️ Di-skip
                @endif
            </div>

            <div class="divider"></div>

            <div class="status-message">{{ $statusMessage }}</div>

            @if ($queue->status === 'called' && $queue->operator)
                <div class="operator-info">
                    <div class="operator-label">Dilayani di Counter</div>
                    <div class="operator-name">{{ $queue->operator->name }}</div>
                </div>
            @endif
        </div>

        <!-- Buttons -->
        <div class="button-group">
            @if ($queue->status === 'called')
                <a href="{{ route('kiosk.index') }}" class="btn btn-new">
                    <i class="fas fa-plus" style="margin-right: 6px;"></i> Nomor Baru
                </a>
            @else
                <a href="{{ route('kiosk.checkStatus') }}" class="btn btn-check">
                    <i class="fas fa-sync" style="margin-right: 6px;"></i> Periksa Lagi
                </a>
                <a href="{{ route('kiosk.index') }}" class="btn btn-new">
                    <i class="fas fa-plus" style="margin-right: 6px;"></i> Nomor Baru
                </a>
            @endif
        </div>

        <!-- Last Updated -->
        <div class="last-updated">
            Terakhir diperbarui: {{ $queue->updated_at->format('H:i:s') }}
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script>
    // Change container class based on status
    const status = '{{ $queue->status }}';
    const container = document.querySelector('.container');
    container.parentElement.classList.remove('waiting');
    container.parentElement.classList.add(status);

    // Remove animation for served/skipped
    if (status === 'served' || status === 'skipped') {
        document.querySelector('.status-icon').classList.add('static');
    }
</script>
@endsection
