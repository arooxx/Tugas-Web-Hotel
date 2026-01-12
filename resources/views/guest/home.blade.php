@extends('layout.main')

@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height: 70vh;">
    <div class="text-center p-5 glass" style="max-width: 800px;">
        <h5 class="text-uppercase letter-spacing-2 mb-3 text-maroon" style="letter-spacing: 5px;">The Ultimate Experience</h5>
        <h1 class="display-1 fw-bold mb-4">ROXXURY</h1>
        <p class="lead text-light mb-5">
            Temukan kemewahan dalam kegelapan. Sebuah hotel eksklusif di jantung kota 
            yang menawarkan privasi tanpa batas dan kenyamanan status bintang lima.
        </p>
        
        <a href="{{ route('rooms') }}" class="btn-neon text-decoration-none">
            Book Your Stay
        </a>
    </div>
</div>
@endsection