@extends('layouts.app')

@section('title', 'Local Car wreckers - Auckland, Wellington, Hamilton | Carempire')
@section('meta_description', 'Need car removal in Auckland, Wellington, or Hamilton? Carempire provides fast, free car wrecking services throughout the North Island. Get top cash today!')

@section('content')
<div class="page-header bg-pattern-dots">
    <div class="container">
        <h1 data-aos="fade-down">Car Wreckers <span class="text-accent">Service Locations</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">Professional Car Removal Across the Entire North Island</p>
    </div>
</div>

<section class="section-padding bg-pattern-grid">
    <div class="container text-center">
        <div class="section-heading" data-aos="fade-up">
            <h2>We Come to <span class="highlight">You</span></h2>
            <p>From the top of the North Island down to Wellington, our tow trucks are ready to pick up your vehicle.</p>
        </div>
        
        <div class="location-grid mt-5">
            <div class="location-card-v2" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-city"></i>
                <h4>Auckland</h4>
                <p>24/7 Car Removal across all suburbs. Get paid cash on the spot.</p>
            </div>
            <div class="location-card-v2" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-warehouse"></i>
                <h4>Hamilton</h4>
                <p>Waikato's leading car wreckers. Free towing from Raglan to Huntly.</p>
            </div>
            <div class="location-card-v2" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-ship"></i>
                <h4>Tauranga</h4>
                <p>Bay of Plenty coverage. We buy any car, truck, or van today.</p>
            </div>
            <div class="location-card-v2" data-aos="fade-up" data-aos-delay="400">
                <i class="fas fa-hot-tub"></i>
                <h4>Rotorua</h4>
                <p>Central Lakes specialists. Fast pickup and top cash offers.</p>
            </div>
            <div class="location-card-v2" data-aos="fade-up" data-aos-delay="500">
                <i class="fas fa-mountain"></i>
                <h4>Taupo</h4>
                <p>Serving the Great Lake region. Reliable same-day service.</p>
            </div>
            <div class="location-card-v2" data-aos="fade-up" data-aos-delay="600">
                <i class="fas fa-landmark"></i>
                <h4>Wellington</h4>
                <p>Capital city removals. From Porirua to Upper Hutt, we’ve got you covered.</p>
            </div>
        </div>
        
        <div class="mt-5 pt-4" data-aos="fade-up">
            <div class="locations-cta-box">
                <h3 class="mb-3">Not on the list? Don't worry!</h3>
                <p class="lead mb-4">Give us a call at <a href="tel:0800123456" class="text-accent font-weight-bold">0800 123 456</a> – we likely cover your area too.</p>
                <div class="cta-feature-row">
                    <span><i class="fas fa-truck-moving"></i> 100% Free Towing</span>
                    <span><i class="fas fa-map-marked-alt"></i> Entire North Island</span>
                </div>
                <a href="{{ route('sell-your-car') }}" class="btn btn-primary btn-lg mt-4">Get An Instant Quote</a>
            </div>
        </div>
    </div>
</section>
@endsection
