@extends('layout.main')

@section('content')
<div class="glass p-4 mb-5">
    <h2 class="mb-0">Kamar <span class="text-maroon">Eksklusif</span></h2>
    <p class="text-secondary mb-0">Reservasi kenyamanan Anda sekarang.</p>
</div>

<div class="row">
    @foreach($rooms as $index => $room)
    <div class="col-12 col-md-6 col-lg-4 mb-4">
        
        <div class="card h-100 glass border-0 card-hover-effect text-white">
            <div style="overflow: hidden; border-radius: 16px 16px 0 0;">
                <img src="{{ $room['img'] }}" class="card-img-top" style="height: 250px; object-fit: cover; transition: transform 0.5s;">
            </div>
            
            <div class="card-body d-flex flex-column">
                <h4 class="card-title fw-bold">{{ $room['name'] }}</h4>
                <p class="card-text text-light opacity-75 small">{{ $room['desc'] }}</p>
                
                <div class="mt-auto pt-3 border-top border-secondary">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fs-5 fw-bold text-maroon">{{ $room['price'] }}</span>
                        <button type="button" class="btn btn-neon btn-sm" data-bs-toggle="modal" data-bs-target="#bookModal{{ $loop->iteration }}">
                            Pesan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="bookModal{{ $loop->iteration }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass">
                <div class="modal-header">
                    <h5 class="modal-title">Booking: <span class="text-maroon">{{ $room['name'] }}</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="small text-secondary">Nama Lengkap</label>
                            <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="Masukkan nama Anda" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="small text-secondary">Check-in</label>
                                <input type="date" class="form-control bg-dark text-white border-secondary" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="small text-secondary">Durasi (Malam)</label>
                                <input type="number" min="1" value="1" class="form-control bg-dark text-white border-secondary">
                            </div>
                        </div>
                        <div class="d-grid mt-3">
                            <button type="button" class="btn btn-neon" data-bs-dismiss="modal" onclick="alert('Permintaan terkirim!')">
                                Konfirmasi Pemesanan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection