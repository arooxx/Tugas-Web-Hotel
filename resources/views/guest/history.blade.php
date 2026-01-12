@extends('layout.main')

@section('content')
<div class="glass p-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Riwayat <span class="text-maroon">Perjalanan</span></h2>
        <span class="badge bg-dark border border-secondary">Member: Silver</span>
    </div>
    
    <div class="table-responsive">
        <table class="table table-glass align-middle">
            <thead>
                <tr class="text-secondary text-uppercase small" style="letter-spacing: 1px;">
                    <th>No. Invoice</th>
                    <th>Tanggal Check-in</th>
                    <th>Tipe Kamar</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($history as $h)
                <tr>
                    <td class="fw-bold text-maroon">{{ $h['id'] }}</td>
                    <td>{{ $h['date'] }}</td>
                    <td>{{ $h['room'] }}</td>
                    <td>{{ $h['total'] }}</td>
                    <td>
                        @if($h['status'] == 'Lunas')
                            <span class="status-lunas">Lunas</span>
                        @elseif($h['status'] == 'Selesai')
                            <span class="status-selesai">Selesai</span>
                        @else
                            <span class="badge bg-secondary">{{ $h['status'] }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="mt-4 text-center text-secondary small">
        <p>* Silakan hubungi resepsionis jika terdapat kesalahan data.</p>
    </div>
</div>
@endsection