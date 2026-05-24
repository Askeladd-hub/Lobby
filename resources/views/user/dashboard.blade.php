@extends('layouts.base')

@section('title', 'User Dashboard - Ambil Nomor Antrian')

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
        max-width: 1000px;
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
        font-size: 2em;
        color: #333;
        margin-bottom: 10px;
    }

    .header-subtitle {
        font-size: 1.1em;
        color: #666;
    }

    .user-info {
        font-size: 1.2em;
        color: #667eea;
        font-weight: bold;
        margin-top: 10px;
    }

    /* Main Content */
    .main-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }

    .card-title {
        color: #667eea;
        margin-bottom: 30px;
        font-size: 1.8em;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Service Buttons */
    .service-section {
        margin-bottom: 40px;
    }

    .service-label {
        font-size: 1.3em;
        font-weight: bold;
        color: #333;
        margin-bottom: 20px;
        display: block;
    }

    .service-buttons {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .service-btn {
        padding: 25px 15px;
        border: 2px solid transparent;
        border-radius: 15px;
        font-size: 1.1em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        color: white;
        text-align: center;
    }

    .service-btn:nth-child(1) { background: linear-gradient(45deg, #ff6b6b, #ee5a52); }
    .service-btn:nth-child(2) { background: linear-gradient(45deg, #48dbfb, #0abde3); }
    .service-btn:nth-child(3) { background: linear-gradient(45deg, #feca57, #ff9ff3); }
    .service-btn:nth-child(4) { background: linear-gradient(45deg, #10ac84, #1dd1a1); }
    .service-btn:nth-child(n+5) { background: linear-gradient(45deg, #667eea, #764ba2); }

    .service-btn:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }

    .service-btn.selected {
        border: 2px solid white;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }

    .service-btn i {
        display: block;
        font-size: 2em;
        margin-bottom: 10px;
    }

    /* Submit Button */
    .submit-btn {
        width: 100%;
        padding: 18px 30px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 15px;
        font-size: 1.2em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
    }

    .submit-btn:active {
        transform: translateY(-1px);
    }

    /* Divider */
    .divider {
        display: flex;
        align-items: center;
        margin: 40px 0;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        height: 2px;
        background: #e0e0e0;
    }

    .divider-text {
        padding: 0 20px;
        color: #999;
        font-weight: bold;
    }

    /* Check Status Section */
    .check-status-section {
        text-align: center;
    }

    .check-status-text {
        font-size: 1.1em;
        color: #666;
        margin-bottom: 20px;
    }

    .check-status-btn {
        display: inline-block;
        padding: 15px 40px;
        background: linear-gradient(45deg, #48dbfb, #0abde3);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: bold;
        font-size: 1.1em;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(74, 219, 251, 0.4);
    }

    .check-status-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(74, 219, 251, 0.6);
    }

    /* Info Box */
    .info-box {
        background: rgba(102, 126, 234, 0.1);
        border-left: 4px solid #667eea;
        padding: 20px;
        border-radius: 10px;
        margin-top: 30px;
    }

    .info-box-title {
        font-weight: bold;
        color: #667eea;
        margin-bottom: 10px;
        font-size: 1.1em;
    }

    .info-box-text {
        color: #666;
        line-height: 1.6;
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

    /* Responsive */
    @media (max-width: 768px) {
        .header {
            padding: 20px;
            margin-bottom: 20px;
        }

        .logo {
            font-size: 1.8em;
        }

        .header-title {
            font-size: 1.5em;
        }

        .main-card {
            padding: 25px;
            margin-bottom: 20px;
        }

        .service-buttons {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .service-btn {
            padding: 20px 10px;
            font-size: 0.95em;
        }

        .service-btn i {
            font-size: 1.5em;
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

    <!-- Header -->
    <div class="header">
        <div class="logo">
            <i class="fas fa-ticket-alt"></i> Antrian Lobby
        </div>
        <div class="header-title">Dashboard User</div>
        <div class="header-subtitle">Sekolah Anda - Layanan Lobby</div>
        <div class="user-info">
            <i class="fas fa-user"></i> Selamat datang, {{ auth()->user()->name }}
        </div>
    </div>

    <!-- Notifications -->
    @if(isset($notifications) && $notifications->count() > 0)
        <div class="main-card" style="margin-bottom:20px;">
            <h4 style="color:#667eea; margin-bottom:10px;">Notifikasi</h4>
            <ul>
                @foreach($notifications as $note)
                    <li style="margin-bottom:6px; color:#333;">{{ $note->data['message'] ?? 'Anda dipanggil.' }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Form Card -->
    <div class="main-card">
        <h3 class="card-title">
            <i class="fas fa-plus-circle" style="color: #667eea; font-size: 1.5em;"></i>
            Ambil Nomor Antrian Anda
        </h3>

        <form id="userForm" method="POST" action="{{ route('user.takeQueue') }}">
            @csrf

            <!-- Service Selection -->
            <div class="service-section">
                <label class="service-label">
                    <i class="fas fa-stethoscope" style="color: #667eea; margin-right: 8px;"></i>
                    Pilih Jenis Layanan
                </label>
                <div class="service-buttons">
                    @foreach($services as $service)
                        <button type="button" class="service-btn" onclick="selectService(this, {{ $service->id }})">
                            <i class="fas fa-{{ getServiceIcon($service->name) }}"></i>
                            {{ $service->name }}
                        </button>
                    @endforeach
                </div>
                <input type="hidden" name="service_id" id="service_id" required>
                @error('service_id')
                    <div style="color: #ff6b6b; margin-top: 10px; font-size: 0.95em;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">
                <i class="fas fa-check-circle" style="margin-right: 10px;"></i>
                Ambil Nomor Antrian
            </button>
        </form>

        <!-- Divider -->
        <div class="divider">
            <span class="divider-text">atau</span>
        </div>

        <!-- Check Status Section -->
        <div class="check-status-section">
            <div class="check-status-text">
                <i class="fas fa-question-circle" style="color: #667eea; margin-right: 8px;"></i>
                Sudah memiliki nomor antrian?
            </div>
            <a href="{{ route('kiosk.checkStatus') }}" class="check-status-btn">
                <i class="fas fa-search"></i> Periksa Status Antrian Anda
            </a>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <div class="info-box-title">
                <i class="fas fa-lightbulb"></i> Informasi Penting
            </div>
            <div class="info-box-text">
                Setelah mengambil nomor antrian, silakan mencatat baik-baik nomor Anda. Nomor akan ditampilkan di layar display saat Anda dipanggil.
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script>
    let selectedService = null;

    function selectService(element, serviceId) {
        // Remove previous selection
        document.querySelectorAll('.service-btn').forEach(btn => {
            btn.classList.remove('selected');
        });

        // Add selection to clicked button
        element.classList.add('selected');
        document.getElementById('service_id').value = serviceId;
        selectedService = serviceId;
    }

    document.getElementById('userForm').addEventListener('submit', function(e) {
        if (!selectedService) {
            e.preventDefault();
            alert('Silakan pilih jenis layanan terlebih dahulu.');
            return;
        }
    });
</script>
@endsection