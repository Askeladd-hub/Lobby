@extends('layouts.base')

@section('title', 'Nomor Antrian Anda')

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
        background: linear-gradient(135deg, #22c55e 0%, #10ac84 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .content {
        text-align: center;
        width: 100%;
    }

    /* Success Icon */
    .success-icon {
        font-size: 6em;
        margin-bottom: 30px;
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    /* Ticket Card */
    .ticket-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 25px;
        padding: 50px 40px;
        margin-bottom: 30px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .ticket-label {
        font-size: 1.2em;
        color: #666;
        margin-bottom: 15px;
    }

    .queue-number-display {
        font-size: 7em;
        font-weight: bold;
        background: linear-gradient(45deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 20px 0;
        line-height: 1;
    }

    .divider {
        height: 2px;
        background: #e0e0e0;
        margin: 30px 0;
    }

    .info-row {
        margin: 25px 0;
    }

    .info-label {
        font-size: 1.1em;
        color: #666;
        margin-bottom: 8px;
    }

    .info-value {
        font-size: 1.8em;
        font-weight: bold;
        color: #667eea;
    }

    .status-badge {
        display: inline-block;
        padding: 12px 30px;
        background: rgba(102, 126, 234, 0.15);
        color: #667eea;
        border-radius: 50px;
        font-weight: bold;
        font-size: 1.1em;
        margin-top: 15px;
    }

    /* Action Buttons */
    .button-group {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 30px;
    }

    .btn {
        padding: 16px 25px;
        border: none;
        border-radius: 12px;
        font-size: 1em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        color: white;
    }

    .btn-print {
        background: linear-gradient(45deg, #48dbfb, #0abde3);
    }

    .btn-print:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(74, 219, 251, 0.4);
    }

    .btn-check {
        background: linear-gradient(45deg, #667eea, #764ba2);
    }

    .btn-check:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    .btn-again {
        background: linear-gradient(45deg, #feca57, #ff9ff3);
        color: #333;
    }

    .btn-again:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(254, 202, 87, 0.4);
    }

    /* Instructions */
    .instructions-box {
        background: rgba(255, 255, 255, 0.95);
        border-left: 5px solid #667eea;
        border-radius: 15px;
        padding: 25px;
        margin-top: 30px;
        text-align: left;
    }

    .instructions-title {
        font-weight: bold;
        font-size: 1.2em;
        color: #667eea;
        margin-bottom: 15px;
    }

    .instructions-list {
        list-style: none;
        color: #666;
    }

    .instructions-list li {
        padding: 8px 0;
        padding-left: 25px;
        position: relative;
    }

    .instructions-list li:before {
        content: "✓";
        position: absolute;
        left: 0;
        color: #22c55e;
        font-weight: bold;
        font-size: 1.2em;
    }

    /* Footer Text */
    .footer-text {
        color: rgba(255, 255, 255, 0.95);
        margin-top: 30px;
        font-size: 1.1em;
    }

    /* Logout Button */
    .logout-btn {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 10px 20px;
        background: linear-gradient(45deg, #ff6b6b, #ee5a52);
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .logout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
    }

    @media print {
        body {
            background: white;
        }

        .container {
            background: white;
            min-height: auto;
        }

        .button-group,
        .instructions-box,
        .footer-text,
        .logout-btn {
            display: none;
        }

        .ticket-card {
            box-shadow: none;
            border: 1px solid #ccc;
        }

        .queue-number-display {
            color: black !important;
            -webkit-text-fill-color: black !important;
            background: none !important;
        }

        .ticket-label,
        .info-label,
        .info-value,
        .status-badge {
            color: black !important;
        }

        .status-badge {
            background: #f0f0f0 !important;
        }
    }

    @media (max-width: 768px) {
        .ticket-card {
            padding: 35px 25px;
        }

        .queue-number-display {
            font-size: 5em;
        }

        .button-group {
            grid-template-columns: 1fr;
        }

        .instructions-box {
            margin-top: 20px;
        }
    }
</style>

<div class="container">
    <!-- Logout Button -->
    <a href="{{ route('logout') }}" class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <div class="content">
        <!-- Success Icon -->
        <div class="success-icon">✅</div>

        <!-- Ticket Card -->
        <div class="ticket-card">
            <div class="ticket-label">Nomor Antrian Anda</div>
            <div class="queue-number-display">{{ str_pad($queueNumber, 3, '0', STR_PAD_LEFT) }}</div>

            <div class="divider"></div>

            <div class="info-row">
                <div class="info-label">Layanan</div>
                <div class="info-value">{{ $serviceName }}</div>
            </div>

            <div class="divider"></div>

            <div class="info-row">
                <div class="info-label">Status Antrian</div>
                <div class="status-badge">⏳ Menunggu untuk dipanggil</div>
            </div>

            <div class="divider"></div>

            <div class="info-row">
                <div class="info-label">Estimasi Waktu Tunggu</div>
                <div class="info-value">{{ $estimatedWaitTime }} menit</div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="button-group">
            <button onclick="window.print()" class="btn btn-print">
                <i class="fas fa-print" style="margin-right: 8px;"></i> Cetak Slip
            </button>
            <a href="{{ route('kiosk.checkStatus') }}" class="btn btn-check">
                <i class="fas fa-search" style="margin-right: 8px;"></i> Cek Status
            </a>
            <a href="{{ route('user.dashboard') }}" class="btn btn-again">
                <i class="fas fa-plus" style="margin-right: 8px;"></i> Ambil Lagi
            </a>
        </div>

        <!-- Instructions -->
        <div class="instructions-box">
            <div class="instructions-title">
                <i class="fas fa-lightbulb" style="margin-right: 10px;"></i>Langkah Selanjutnya
            </div>
            <ul class="instructions-list">
                <li>Catat dan ingat baik-baik nomor antrian Anda</li>
                <li>Cetak slip dengan tombol di atas (opsional)</li>
                <li>Tunggu di ruang tunggu yang telah disediakan</li>
                <li>Pantau layar display untuk nomor Anda dipanggil</li>
                <li>Datangi counter saat nomor Anda ditampilkan</li>
            </ul>
        </div>

        <!-- Footer Text -->
        <div class="footer-text">
            <i class="fas fa-monitor" style="margin-right: 8px;"></i>
            Pantau layar display di lobby untuk mengetahui kapan nomor Anda dipanggil
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
@endsection