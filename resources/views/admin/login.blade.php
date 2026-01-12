@extends('layout.main')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-5 col-lg-4">
        
        <div class="glass p-5 text-center shadow-lg position-relative" style="overflow: hidden;">
            
            <div style="position: absolute; top: -50px; left: -50px; width: 100px; height: 100px; background: var(--primary); filter: blur(60px); opacity: 0.6;"></div>
            
            <h2 class="fw-bold mb-1">ROXXURY</h2>
            <p class="text-maroon letter-spacing-2 small mb-4">ADMINISTRATION</p>

            <form action="{{ route('admin.dashboard') }}" method="POST">
                @csrf
                
                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control bg-transparent text-white border-0 border-bottom border-secondary rounded-0 shadow-none" id="floatingInput" placeholder="name@example.com" style="border-radius: 0 !important;">
                    <label for="floatingInput" class="text-secondary">Email Address</label>
                </div>

                <div class="form-floating mb-4">
                    <input type="password" name="password" class="form-control bg-transparent text-white border-0 border-bottom border-secondary rounded-0 shadow-none" id="floatingPassword" placeholder="Password" style="border-radius: 0 !important;">
                    <label for="floatingPassword" class="text-secondary">Password</label>
                </div>

                <button type="submit" class="btn-neon w-100 mt-2">
                    Masuk Dashboard
                </button>

                <p class="mt-4 text-muted small">
                    Authorized Personnel Only.<br>Access is monitored.
                </p>
            </form>
        </div>
    </div>
</div>

<style>
    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-control:not(:placeholder-shown) ~ label {
        color: var(--primary) !important;
        opacity: 1;
    }
    .form-control:focus {
        border-color: var(--primary) !important;
        background-color: rgba(255,255,255,0.05) !important;
    }
</style>
@endsection