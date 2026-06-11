@extends('layouts.app')

@section('content')
<style>
    /* Top Bar Styling */
    .top-bar-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: transparent;
        margin-bottom: 24px;
        padding: 10px 0;
    }
    .top-bar-left .breadcrumb {
        font-size: 13px;
        color: #8392ab;
        margin-bottom: 4px;
        font-weight: 500;
        background: transparent;
        padding: 0;
    }
    .top-bar-left h5 {
        font-size: 18px;
        font-weight: 700;
        color: #344767;
        margin: 0;
    }
    .top-bar-right {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .btn-vehicle-type {
        background-color: #1e1e2d;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        cursor: pointer;
    }
    .btn-enter-vehicle {
        background: linear-gradient(135deg, #d4145a 0%, #fbb03b 100%);
        background: linear-gradient(135deg, #e100ff 0%, #7f00ff 100%);
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        box-shadow: 0 4px 10px rgba(225, 0, 255, 0.3);
        cursor: pointer;
    }
    .btn-signout {
        color: #8392ab;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .btn-signout:hover {
        color: #344767;
    }

    /* Clock Card */
    .clock-card {
        background: linear-gradient(135deg, #151d3b 0%, #1a2a40 40%, #0d3b4e 100%);
        border-radius: 20px;
        padding: 30px;
        color: #fff;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        position: relative;
        overflow: hidden;
    }
    .clock-card::before {
        content: '';
        position: absolute;
        top: -20%;
        left: -20%;
        width: 140%;
        height: 140%;
        background: radial-gradient(circle at 70% 80%, rgba(10, 180, 160, 0.3) 0%, rgba(20, 30, 80, 0) 50%),
                    radial-gradient(circle at 20% 20%, rgba(100, 40, 150, 0.4) 0%, rgba(20, 30, 80, 0) 40%);
        pointer-events: none;
        z-index: 0;
    }
    .clock-card-icon {
        font-size: 32px;
        margin-bottom: 15px;
        color: #a0c4ff;
        z-index: 1;
        text-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    .clock-day {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 5px;
        z-index: 1;
    }
    .clock-date {
        font-size: 12px;
        color: #c9d6ea;
        margin-bottom: 20px;
        z-index: 1;
    }
    .clock-time {
        font-size: 32px;
        font-weight: 800;
        letter-spacing: 2px;
        font-family: 'Courier New', Courier, monospace;
        z-index: 1;
    }
    .clock-day {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 5px;
        z-index: 1;
    }
    .clock-date {
        font-size: 12px;
        color: #a0a5b1;
        margin-bottom: 20px;
        z-index: 1;
    }
    .clock-time {
        font-size: 32px;
        font-weight: 800;
        letter-spacing: 2px;
        font-family: 'Courier New', Courier, monospace;
        z-index: 1;
    }

    /* Location Card */
    .loc-card {
        background: #fff;
        border-radius: 20px;
        padding: 25px 15px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .loc-icon-box {
        width: 70px;
        height: 70px;
        background: linear-gradient(180deg, #ff007f 0%, #7f00ff 100%);
        border-radius: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        box-shadow: 0 8px 20px rgba(127, 0, 255, 0.3);
    }
    .loc-icon-box i {
        color: #1e1e2d;
        font-size: 20px;
        margin-bottom: 8px;
    }
    .loc-icon-circle {
        width: 16px;
        height: 16px;
        background-color: #1e1e2d;
        border-radius: 50%;
    }
    .loc-title {
        font-size: 16px;
        font-weight: 700;
        color: #344767;
        margin-bottom: 15px;
    }
    .loc-caps-total {
        font-size: 12px;
        color: #8392ab;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        justify-content: center;
        gap: 12px;
    }
    .loc-caps-total i {
        color: #a0a5b1;
    }
    .loc-caps-rem {
        font-size: 14px;
        font-weight: 700;
        display: flex;
        justify-content: center;
        gap: 12px;
    }
    .loc-caps-rem .green { color: #82d616; }
    .loc-caps-rem .red { color: #ea0606; }
    
    /* Bottom Layout */
    .form-panel {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        height: 100%;
    }
    .form-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .form-panel-title {
        font-size: 18px;
        font-weight: 700;
        color: #cb0c9f; /* Pink text */
        margin: 0;
    }
    .form-panel-title span {
        color: #8392ab;
        font-weight: 500;
        font-size: 14px;
    }
    .btn-exit-vehicle {
        background-color: #1e1e2d;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-exit-vehicle:hover {
        background-color: #000;
    }

    .tickets-panel {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        height: 100%;
    }
    .tickets-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .tickets-title {
        font-size: 14px;
        font-weight: 700;
        color: #344767;
        margin: 0;
    }
    .btn-view-all {
        border: 1px solid #cb0c9f;
        color: #cb0c9f;
        background: transparent;
        padding: 6px 16px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        cursor: pointer;
        text-decoration: none;
    }
    .btn-view-all:hover {
        background: #cb0c9f;
        color: #fff;
    }

    /* Floating Inputs */
    .input-box {
        border: 1px solid #d2d6da;
        border-radius: 10px;
        padding: 10px 15px;
        position: relative;
        background: #fff;
        margin-bottom: 15px;
    }
    .input-box.pink-border {
        border-color: #cb0c9f;
    }
    .input-label {
        font-size: 11px;
        color: #8392ab;
        font-weight: 600;
        position: absolute;
        top: 8px;
        left: 15px;
    }
    .input-box select, .input-box input {
        border: none;
        width: 100%;
        padding-top: 20px;
        padding-bottom: 5px;
        font-size: 14px;
        color: #495057;
        outline: none;
        background: transparent;
        font-weight: 500;
    }
</style>

<!-- Alerts -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Sukses!</strong> {{ session('success') }}
        @if(session('ticket_url'))
            <a href="{{ session('ticket_url') }}" target="_blank" class="ms-2 btn btn-sm btn-dark"><i class="fa-solid fa-print me-1"></i> Cetak Tiket</a>
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Top Bar -->
<div class="top-bar-custom">
    <div class="top-bar-left">
        <div class="breadcrumb">Pages / Transaction</div>
        <h5>Transaction</h5>
    </div>
    <div class="top-bar-right">
        @foreach($vehicleTypes as $type)
            <button class="btn-vehicle-type">{{ strtoupper($type->jenis) }}</button>
        @endforeach
        <button class="btn-enter-vehicle" data-bs-toggle="modal" data-bs-target="#enterVehicleModal">
            + ENTER VEHICLE
        </button>
        <a href="#" class="btn-signout">
            <i class="fa-solid fa-user"></i> Sign Out
        </a>
    </div>
</div>

<!-- Middle Row (Cards) -->
<div class="row mb-4">
    <!-- Clock Card -->
    <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
        <div class="clock-card">
            <i class="fa-solid fa-building-circle-check clock-card-icon"></i>
            <div class="clock-day" id="liveDay">Monday</div>
            <div class="clock-date" id="liveDate">8 December 2025</div>
            <div class="clock-time" id="liveTime">10:50:35</div>
        </div>
    </div>
    
    <!-- Location Cards -->
    @foreach($locations as $location)
    @php
        $capMotor = $location->getRemainingCapacity('motorcycle');
        $capCar = $location->getRemainingCapacity('car');
        $capTruck = $location->getRemainingCapacity('other');
        
        $maxMotor = $location->max_motorcycle ?? 0;
        $maxCar = $location->max_car ?? 0;
        $maxTruck = $location->max_other ?? 0;
    @endphp
    <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
        <div class="loc-card">
            <div class="loc-icon-box">
                <i class="fa-solid fa-building-columns"></i>
                <div class="loc-icon-circle"></div>
            </div>
            <div class="loc-title">{{ $location->location_name }}</div>
            
            <!-- Total Capacity (Grey) -->
            <div class="loc-caps-total">
                <span><i class="fa-solid fa-motorcycle"></i> {{ $maxMotor }}</span>
                <span><i class="fa-solid fa-car"></i> {{ $maxCar }}</span>
                <span><i class="fa-solid fa-truck"></i> {{ $maxTruck }}</span>
            </div>
            
            <!-- Remaining Capacity (Colored) -->
            <div class="loc-caps-rem">
                <span class="{{ $capMotor > 0 ? 'green' : 'red' }}"><i class="fa-solid fa-motorcycle"></i> {{ $capMotor }}</span>
                <span class="{{ $capCar > 0 ? 'green' : 'red' }}"><i class="fa-solid fa-car"></i> {{ $capCar }}</span>
                <span class="{{ $capTruck > 0 ? 'green' : 'red' }}"><i class="fa-solid fa-truck"></i> {{ $capTruck }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Bottom Row (Forms & Tickets) -->
<div class="row">
    <!-- Left: Transaction Input Form -->
    <div class="col-lg-8 mb-4 mb-lg-0">
        <div class="form-panel">
            <form action="{{ route('transactions.store-exit') }}" method="POST" id="exitForm">
                @csrf
                <div class="form-panel-header">
                    <h5 class="form-panel-title">Transaction <span>Input Form</span></h5>
                    <button type="submit" class="btn-exit-vehicle">+ EXIT VEHICLE</button>
                </div>
                
                <div class="row">
                    <!-- Ticket Number -->
                    <div class="col-md-6">
                        <div class="input-box pink-border">
                            <span class="input-label">Ticket Number</span>
                            <select name="transaction_id" id="transaction_id" required>
                                <option value="">Select or type ticket...</option>
                                @foreach($parkedTransactions as $pt)
                                    <option value="{{ $pt->id }}">{{ $pt->no_tiket }} ({{ $pt->location->location_name }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <!-- Police Number -->
                    <div class="col-md-6">
                        <div class="input-box">
                            <span class="input-label">Police Number</span>
                            <input type="text" name="plate_number" id="plate_number" placeholder="Enter police number..." required class="text-uppercase">
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Right: Tickets Panel -->
    <div class="col-lg-4">
        <div class="tickets-panel">
            <div class="tickets-panel-header">
                <h6 class="tickets-title">Tickets</h6>
                <a href="{{ route('transactions.view-all') }}" class="btn-view-all">VIEW ALL</a>
            </div>
            <div class="tickets-panel-body mt-3">
                @forelse($recentTransactions as $tx)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <div class="text-muted" style="font-size: 11px;">{{ $tx->masuk->format('Y-m-d H:i:s') }}</div>
                            <div style="font-size: 13px; font-weight: 600; color: #344767;">#{{ $tx->no_tiket }}</div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="text-muted" style="font-size: 13px;">
                                {{ $tx->total_bayar ? 'Rp ' . number_format($tx->total_bayar, 0, ',', '.') : '-' }}
                            </span>
                            <a href="{{ route('transactions.print_ticket', $tx->id) }}" target="_blank" class="text-dark text-decoration-none d-flex align-items-center gap-1" style="font-size: 12px; font-weight: 600;">
                                <i class="fa-solid fa-file-pdf"></i> PDF
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mt-3 text-center">Belum ada tiket.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="enterVehicleModal" tabindex="-1" aria-labelledby="enterVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold" id="enterVehicleModalLabel" style="color: #344767;">Entry Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('transactions.store-entry') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="input-box pink-border mb-3">
                        <span class="input-label">Pilih Lokasi (Gedung)</span>
                        <select name="location_id" required>
                            <option value="">-- Pilih --</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}">{{ $location->location_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-box">
                        <span class="input-label">Jenis Kendaraan</span>
                        <select name="vehicle_type_id" required>
                            <option value="">-- Pilih --</option>
                            @foreach($vehicleTypes as $type)
                                <option value="{{ $type->id }}">{{ ucfirst($type->jenis) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-enter-vehicle rounded-pill px-4" style="box-shadow: none;">CETAK TIKET</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        function updateClock() {
            const now = new Date();
            const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            
            $('#liveDay').text(days[now.getDay()]);
            $('#liveDate').text(now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear());
            
            const timeStr = String(now.getHours()).padStart(2, '0') + ':' + 
                            String(now.getMinutes()).padStart(2, '0') + ':' + 
                            String(now.getSeconds()).padStart(2, '0');
            $('#liveTime').text(timeStr);
        }
        setInterval(updateClock, 1000);
        updateClock();

        @if(session('exit_success'))
            Swal.fire({
                title: 'Transaksi Berhasil',
                html: `
                    <p>Total Lama Parkir: <b>{{ session('duration') }} Menit</b></p>
                    <h3 class="text-danger">Total Bayar: Rp {{ session('total_fee') }}</h3>
                `,
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#cb0c9f'
            });
        @endif
    });
</script>
@endsection
