@extends('layouts.app')

@section('title', 'About Carempire - NZ\'s Most Trusted Car Wreckers')
@section('meta_description', 'Learn why Carempire is New Zealand\'s first choice for car wrecking and removal. We pride ourselves on eco-friendly recycling and top cash payouts.')

@section('content')
<div class="page-header bg-pattern-dots">
    <div class="container">
        <h1 data-aos="fade-down">About <span class="highlight">Carempire</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">The most trusted vehicle recycling team in New Zealand.</p>
    </div>
</div>

<section class="section-padding bg-pattern-grid">
    <div class="container">
        <!-- Branded Asset Banner -->
        <div class="branded-yard-banner" data-aos="zoom-in">
            <img src="{{asset('assets/images/Car-Wreckers.webp')}}" alt="Carempire Professional Yard">
            <div class="banner-overlay-glass">
                <div class="logo-text">CAR<span>EMPIRE</span></div>
                <p>New Zealand's #1 Car Wrecking Network</p>
            </div>
        </div>

        <div class="section-heading text-center" data-aos="fade-up">
            <span class="text-accent h6 font-weight-bold">OUR MISSION</span>
            <h2>Sustainability Meets <span class="highlight">Precision</span></h2>
            <p>We are redefining the vehicle recycling industry with state-of-the-art dismantling and a commitment to the environment.</p>
        </div>

        <div class="mission-grid">
            <div class="mission-card" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-microchip"></i>
                <h3>Advanced Dismantling</h3>
                <p>We use precision tools to ensure every usable part is recovered, reducing waste and maximizing value for our customers.</p>
            </div>
            <div class="mission-card" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-recycle"></i>
                <h3>Eco-Certified</h3>
                <p>Our yards follow strict environmental protocols, ensuring 95% of every vehicle is either reused or responsibly recycled.</p>
            </div>
            <div class="mission-card" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-handshake"></i>
                <h3>Trusted Network</h3>
                <p>Spanning from Auckland to Wellington, our logistical network ensures same-day service and instant cash payouts.</p>
            </div>
        </div>

        <!-- Secondary Process Feature -->
        <div class="layered-feature mt-5 pt-5" data-aos="fade-up" style="margin-top: 150px !important;">
            <div class="feature-text">
                <span class="text-accent h6 font-weight-bold">THE PROCESS</span>
                <h2>Industrial <span class="highlight">Efficiency</span></h2>
                <p>Our wrecking process is engineered for speed. Once a vehicle enters our yard, our team of experts begins a multi-stage dismantling process focusing on mechanical recovery and fluid management.</p>
                <p>This industrial approach is why we can offer higher cash payouts than average scrap yards—we see value where others see junk.</p>
                <a href="{{ route('sell-your-car') }}" class="btn btn-primary mt-4">Start Your Quote</a>
            </div>
            <div class="feature-image">
                <img src="{{asset('assets/images/wracking.webp')}}" alt="Carempire Wrecking Process - Industrial Recovery" class="shadow-lg">
            </div>
        </div>
    </div>
</section>
@endsection
