@extends('layouts.base')

@section('title', 'Periksa Status Antrian')

@section('content')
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
        max-width: 700px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Header */
    .header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 30px;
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
        margin-bottom: 15px;
    }

    .header-title {
        font-size: 1.8em;
        color: #333;
        margin-bottom: 8px;
    }

    .header-subtitle {
        font-size: 1em;
        color: #666;
    }

    /* Main Card */
    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        font-size: 1.1em;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }

    .form-input {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1em;
        transition: all 0.3s ease;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .submit-btn {
        width: 100%;
        padding: 16px 30px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 15px;
        font-size: 1.1em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        margin-bottom: 15px;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
    }

    .back-btn {
        width: 100%;
        padding: 16px 30px;
        background: #cbd5e0;
        color: #2d3748;
        border: none;
        border-radius: 15px;
        font-size: 1.1em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .back-btn:hover {
        background: #a0aec0;
        transform: translateY(-3px);
    }

    /* Info Box */
    .info-box {
        background: rgba(102, 126, 234, 0.1);
        border-left: 4px solid #667eea;
        border-radius: 10px;
        padding: 20px;
        margin-top: 30px;
    }

    .info-box-title {
        font-weight: bold;
        color: #667eea;
        margin-bottom: 12px;
        font-size: 1.1em;
    }

    .info-box-list {
        list-style: none;
        color: #666;
        font-size: 0.95em;
        line-height: 1.8;
    }

    .info-box-list li {
        padding: 6px 0;
        padding-left: 20px;
        position: relative;
    }

    .info-box-list li:before {
        content: "•";
        position: absolute;
        left: 0;
        color: #667eea;
        font-weight: bold;
        font-size: 1.5em;
    }

    .error-message {
        color: #ff6b6b;
        margin-top: 8px;
        font-size: 0.95em;
    }

    @media (max-width: 768px) {
        .header {
            padding: 20px;
            margin-bottom: 20px;
        }

        .logo {
            font-size: 1.8em;
        }

        .header-title {
            font-size: 1.4em;
        }

        .card {
            padding: 25px;
        }
    }
</style>

<div class="container">
    <!-- Header -->
    <div class="header">
        <div class="logo">
            <i class="fas fa-ticket-alt"></i> Antrian Lobby
        </div>
        <div class="header-title">Periksa Status Antrian</div>
        <div class="header-subtitle">Ketahui apakah nomor Anda sudah dipanggil</div>
    </div>

    <!-- Main Card -->
    <div class="card">
        <form method="POST" action="{{ route('kiosk.statusResult') }}">
            @csrf

            <!-- Queue Number Input -->
            <div class="form-group">
                <label for="queue_number" class="form-label">
                    <i class="fas fa-search" style="color: #667eea; margin-right: 8px;"></i>
                    Masukkan Nomor Antrian Anda
                </label>
                <input 
                    id="queue_number" 
                    name="queue_number" 
                    type="number" 
                    required 
                    min="1"
                    class="form-input"
                    placeholder="Contoh: 045"
                    value="{{ old('queue_number') }}"
                    autofocus
                >
                @error('queue_number')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">
                <i class="fas fa-check-circle" style="margin-right: 10px;"></i>
                Periksa Status
            </button>

            <!-- Back Button -->
            <a href="{{ route('kiosk.index') }}" class="back-btn">
                <i class="fas fa-arrow-left" style="margin-right: 8px;"></i>
                Kembali
            </a>
        </form>

        <!-- Info Box -->
        <div class="info-box">
            <div class="info-box-title">
                <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                Status Antrian Anda Bisa:
            </div>
            <ul class="info-box-list">
                <li><span style="color: #fca500; font-weight: bold;">⏳ Menunggu</span> - Nomor Anda belum dipanggil</li>
                <li><span style="color: #ff6b6b; font-weight: bold;">🔔 Sudah Dipanggil</span> - Silakan pergi ke counter</li>
                <li><span style="color: #22c55e; font-weight: bold;">✓ Sudah Dilayani</span> - Pelayanan Anda selesai</li>
                <li><span style="color: #999; font-weight: bold;">✗ Di-skip</span> - Silakan hubungi petugas</li>
            </ul>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
@endsection
