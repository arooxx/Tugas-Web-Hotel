@extends('layout.main')

@section('content')
<div class="glass p-4 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-0">Dashboard <span class="text-maroon">Manager</span></h2>
        <small class="text-secondary">System Control Panel v1.0</small>
    </div>
    <button class="btn btn-sm btn-danger rounded-pill px-4">Logout</button>
</div>

<div class="row mb-4">
    <div class="col-12 col-md-4 mb-3">
        <div class="glass p-4 text-center card-hover-effect">
            <h6 class="text-secondary small text-uppercase" style="letter-spacing: 2px;">Total Rooms</h6>
            <h1 class="text-white fw-bold display-5 mt-2">120</h1>
        </div>
    </div>
    
    <div class="col-12 col-md-4 mb-3">
        <div class="glass p-4 text-center card-hover-effect">
            <h6 class="text-secondary small text-uppercase" style="letter-spacing: 2px;">Pending Request</h6>
            <h1 class="text-maroon fw-bold display-5 mt-2">5</h1>
        </div>
    </div>
    
    <div class="col-12 col-md-4 mb-3">
        <div class="glass p-4 text-center card-hover-effect">
            <h6 class="text-secondary small text-uppercase" style="letter-spacing: 2px;">Revenue</h6>
            <h1 class="text-success fw-bold display-5 mt-2">$24k</h1>
        </div>
    </div>
</div>

<div class="glass p-4">
    <h4 class="mb-4 pb-2 border-bottom border-secondary">Pesanan Masuk Terbaru</h4>
    <div class="table-responsive">
        <table class="table table-glass align-middle">
            <thead>
                <tr class="text-maroon text-uppercase small">
                    <th>Nama Tamu</th>
                    <th>Detail Kamar</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td class="fw-bold">{{ $order['guest'] }}</td>
                    <td>
                        <div class="fw-bold">{{ $order['room'] }}</div>
                        <small class="text-muted">{{ $order['checkin'] }}</small>
                    </td>
                    <td>
                        @if($order['status'] == 'Confirmed')
                            <span class="status-confirmed">Confirmed</span>
                        @elseif($order['status'] == 'Pending')
                            <span class="status-pending">Pending</span>
                        @elseif($order['status'] == 'Cancelled')
                            <span class="status-cancelled">Cancelled</span>
                        @else
                            <span class="badge bg-secondary">{{ $order['status'] }}</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($order['status'] == 'Pending')
                            <button class="btn btn-sm btn-success rounded-circle" title="Terima">&#10003;</button>
                            <button class="btn btn-sm btn-danger rounded-circle" title="Tolak">&#10005;</button>
                        @elseif($order['status'] == 'Confirmed')
                            <button class="btn btn-sm btn-primary rounded-pill px-3" style="font-size: 0.75rem;">Check Out</button>
                        @elseif($order['status'] == 'Cancelled')
                            <button class="btn btn-sm btn-outline-secondary rounded-circle" title="Hapus">&#128465;</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection