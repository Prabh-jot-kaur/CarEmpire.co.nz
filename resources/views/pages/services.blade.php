@extends('layouts.app')

@section('title', 'Expert Car Removal & Wrecking Services NZ | Carempire')
@section('meta_description', 'Professional car removal and eco-friendly wrecking services across NZ. Get the best cash offers for your unwanted, scrap, or junk cars today.')

@section('content')
<div class="page-header bg-pattern-dots">
    <div class="container">
        <h1 data-aos="fade-down">Car Removal & <span class="text-accent">Wrecking Services</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">Top Cash for Cars and Professional Vehicle Disposal in New Zealand</p>
    </div>
</div>

<section class="section-padding bg-pattern-grid">
    <div class="container">
        <!-- Layered Feature 1 -->
        <div class="layered-feature" data-aos="fade-up">
            <div class="feature-text">
                <span class="text-accent h6 font-weight-bold">PRIMARY SERVICE</span>
                <h2>Cash For <span class="highlight">All Cars</span></h2>
                <p>We provide the most competitive cash offers for vehicles in any condition. Whether it's a high-mileage commuter or a totaled wreck, we see the value where others don't.</p>
                <ul class="check-list-v2 mb-4">
                    <li><i class="fas fa-check"></i> Highest Market Payouts</li>
                    <li><i class="fas fa-check"></i> Instant Quotes Online</li>
                    <li><i class="fas fa-check"></i> All Makes & Models Accepted</li>
                </ul>
                <a href="{{ route('sell-your-car') }}" class="btn btn-primary">Get Your Quote</a>
            </div>
            <div class="feature-image">
                <img src="{{asset('assets/images/cashcar.png')}}" alt="Cash for cars Auckland - Professional vehicle appraisal and instant cash payment">
            </div>
        </div>

        <!-- Layered Feature 2 -->
        <div class="layered-feature" data-aos="fade-up">
            <div class="feature-text">
                <span class="text-accent h6 font-weight-bold">FREE LOGISTICS</span>
                <h2>Effortless <span class="highlight">Removal</span></h2>
                <p>Selling a car shouldn't be a chore. We handle the entire removal process, from coordinating the tow truck to managing all the NZTA paperwork.</p>
                <ul class="check-list-v2 mb-4">
                    <li><i class="fas fa-check"></i> 100% Free Towing Service</li>
                    <li><i class="fas fa-check"></i> We Handle All Paperwork</li>
                    <li><i class="fas fa-check"></i> Same-Day Pickup Available</li>
                </ul>
                <a href="tel:0800123456" class="btn btn-outline">Call 0800 123 456</a>
            </div>
            <div class="feature-image">
                <img src="{{asset('assets/images/carremoval.jpg')}}" alt="Free car removal Wellington - Hassle-free towing and car disposal service">
            </div>
        </div>

        <!-- Layered Feature 3 -->
        <div class="layered-feature" data-aos="fade-up">
            <div class="feature-text">
                <span class="text-accent h6 font-weight-bold">ECO-FRIENDLY</span>
                <h2>Expert <span class="highlight">Auto Wrecking</span></h2>
                <p>Our state-of-the-art dismantling facility ensures that every vehicle is recycled responsibly. We extract usable parts and dispose of fluids safely, protecting New Zealand's environment.</p>
                <ul class="check-list-v2 mb-4">
                    <li><i class="fas fa-check"></i> Green Recycling Practices</li>
                    <li><i class="fas fa-check"></i> Quality Used Auto Parts</li>
                    <li><i class="fas fa-check"></i> Fluid & Battery Disposal</li>
                </ul>
            </div>
            <div class="feature-image">
                <img src="{{asset('assets/images/carwrack.png')}}" alt="Sustainable Wrecking">
            </div>
        </div>
    </div>
</section>
@endsection
