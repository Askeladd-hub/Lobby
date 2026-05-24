@extends('layouts.base')

@section('title', 'Antrian Tidak Ditemukan')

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
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        min-height: 100vh;
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .content {
        text-align: center;
        width: 100%;
    }

    /* Error Icon */
    .error-icon {
        font-size: 5em;
        margin-bottom: 30px;
    }

    /* Error Card */
    .error-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 25px;
        padding: 50px 40px;
        margin-bottom: 30px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .error-title {
        font-size: 2em;
        font-weight: bold;
        color: #ff6b6b;
        margin-bottom: 15px;
    }

    .error-message {
        font-size: 1.1em;
        color: #666;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .queue-number-display {
        font-size: 2.5em;
        font-weight: bold;
        color: #667eea;
        margin: 15px 0;
    }

    .divider {
        height: 2px;
        background: #e0e0e0;
        margin: 25px 0;
    }

    .reason-title {
        font-size: 1.1em;
        color: #666;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .reason-list {
        text-align: left;
        list-style: none;
        color: #666;
        font-size: 0.95em;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .reason-list li {
        padding: 8px 0;
        padding-left: 25px;
        position: relative;
    }

    .reason-list li:before {
        content: "•";
        position: absolute;
        left: 0;
        color: #ff6b6b;
        font-weight: bold;
        font-size: 1.3em;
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

    .btn-retry {
        background: linear-gradient(45deg, #667eea, #764ba2);
    }

    .btn-retry:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-new {
        background: linear-gradient(45deg, #48dbfb, #0abde3);
    }

    .btn-new:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(74, 219, 251, 0.4);
    }

    /* Help Box */
    .help-box {
        background: rgba(255, 255, 255, 0.95);
        border-left: 4px solid #667eea;
        border-radius: 10px;
        padding: 20px;
        margin-top: 30px;
    }

    .help-title {
        font-weight: bold;
        color: #667eea;
        margin-bottom: 10px;
        font-size: 1em;
    }

    .help-text {
        color: #666;
        font-size: 0.95em;
        line-height: 1.6;
    }

    /* Footer */
    .footer-text {
        color: rgba(255, 255, 255, 0.9);
        margin-top: 25px;
        font-size: 0.95em;
    }

    @media (max-width: 768px) {
        .error-card {
            padding: 35px 25px;
        }

        .error-title {
            font-size: 1.5em;
        }

        .queue-number-display {
            font-size: 2em;
        }

        .button-group {
            grid-template-columns: 1fr;
        }

        .error-icon {
            font-size: 3.5em;
        }
    }
</style>

<div class="container">
    <div class="content">
        <!-- Error Icon -->
        <div class="error-icon">❌</div>

        <!-- Error Card -->
        <div class="error-card">
            <div class="error-title">Antrian Tidak Ditemukan</div>

            <div class="error-message">
                Nomor antrian <span class="queue-number-display">{{ $queueNumber }}</span> tidak ditemukan untuk hari ini.
            </div>

            <div class="divider"></div>

            <div class="reason-title">
                <i class="fas fa-lightbulb" style="margin-right: 8px; color: #667eea;"></i>
                Kemungkinan Penyebab:
            </div>
            <ul class="reason-list">
                <li>Nomor antrian yang Anda masukkan tidak sesuai atau salah</li>
                <li>Antrian sudah dihapus atau tidak ada untuk hari ini</li>
                <li>Silakan cek kembali slip antrian Anda dengan teliti</li>
                <li>Jika perlu bantuan, hubungi petugas customer service</li>
            </ul>
        </div>

        <!-- Buttons -->
        <div class="button-group">
            <a href="{{ route('kiosk.checkStatus') }}" class="btn btn-retry">
                <i class="fas fa-sync-alt" style="margin-right: 6px;"></i> Coba Lagi
            </a>
            <a href="{{ route('kiosk.index') }}" class="btn btn-new">
                <i class="fas fa-plus" style="margin-right: 6px;"></i> Ambil Baru
            </a>
        </div>

        <!-- Help Box -->
        <div class="help-box">
            <div class="help-title">
                <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                Butuh Bantuan?
            </div>
            <div class="help-text">
                Jika Anda yakin telah memasukkan nomor dengan benar, silakan hubungi petugas di customer service atau bagian informasi lobby.
            </div>
        </div>

        <!-- Footer -->
        <div class="footer-text">
            <i class="fas fa-phone-alt" style="margin-right: 8px;"></i>
            Tim support siap membantu Anda
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
@endsection
