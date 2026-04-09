@extends('layouts.app')

@section('content')
<section class="hero" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--bg-dark-base);">
    <div class="blur-blob" style="background: var(--primary-color); width: 400px; height: 400px; top: 10%; left: 10%; opacity: 0.2;"></div>
    <div class="blur-blob" style="background: var(--accent-color); width: 300px; height: 300px; bottom: 10%; right: 10%; opacity: 0.1;"></div>

    <div class="container">
        <div class="hero-form-wrapper mx-auto" style="max-width: 450px; margin: 0 auto;" data-aos="zoom-in">
            <div class="hero-form glassmorphism" style="border: 1px solid rgba(255,255,255,0.1);">
                <div class="text-center mb-4">
                    <span class="logo" style="font-size: 1.8rem;"><span class="logo-accent">Admin</span> Gate</span>
                    <p class="text-muted mt-2">Enter password to access dashboard</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger" style="background: rgba(230, 32, 32, 0.1); border: 1px solid var(--primary-color); color: #ff9999; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 0.9rem; text-align: center;">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <input type="password" name="password" placeholder="Enter Admin Password" required autofocus style="text-align: center; border-radius: 50px;">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Unlock Dashboard <i class="fas fa-unlock"></i></button>
                </form>
                
                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" class="text-muted small"><i class="fas fa-arrow-left"></i> Back to Website</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
