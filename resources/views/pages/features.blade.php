@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 data-aos="fade-down">Why <span class="highlight">Choose Us?</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">The Carempire Advantage</p>
    </div>
</div>

<section class="section-padding bg-light-section">
    <div class="container text-center">
        <div class="section-heading" data-aos="fade-up">
            <h2>Our <span class="text-accent">Features</span></h2>
            <p>What sets us apart from regular car buyers and dealers</p>
        </div>
        
        <div class="steps-grid">
            <div class="step-card" data-aos="fade-up" data-aos-delay="100">
                <div class="step-icon" style="background: var(--secondary-color); color: white;"><i class="fas fa-hand-holding-usd"></i></div>
                <h4>Best Price Guarantee</h4>
                <p>We actively monitor the scrap metal and used auto parts markets to ensure you get the absolute highest payout possible for your vehicle.</p>
            </div>
            <div class="step-card" data-aos="fade-up" data-aos-delay="200">
                <div class="step-icon" style="background: var(--secondary-color); color: white;"><i class="fas fa-bolt"></i></div>
                <h4>Fast & Hassle-Free</h4>
                <p>No more dealing with tire kickers online. One call, one offer, and we handle all the paperwork and towing on the same day.</p>
            </div>
            <div class="step-card" data-aos="fade-up" data-aos-delay="300">
                <div class="step-icon" style="background: var(--secondary-color); color: white;"><i class="fas fa-leaf"></i></div>
                <h4>Eco-Friendly Recycling</h4>
                <p>We drain all fluids safely and recycle up to 80% of the vehicle, ensuring we leave a positive impact on New Zealand's environment.</p>
            </div>
            <div class="step-card" data-aos="fade-up" data-aos-delay="100">
                <div class="step-icon" style="background: var(--secondary-color); color: white;"><i class="fas fa-globe-oceania"></i></div>
                <h4>Wide Coverage</h4>
                <p>Our fleet operates from Auckland, through Hamilton and Taupo, right down to Wellington. Wherever you are, we can reach you.</p>
            </div>
            <div class="step-card" data-aos="fade-up" data-aos-delay="200">
                <div class="step-icon" style="background: var(--secondary-color); color: white;"><i class="fas fa-car-crash"></i></div>
                <h4>Any Make or Model</h4>
                <p>Toyota, Nissan, Ford, Holden, BMW, or completely unidentifiable wreckage—we buy them all in any possible condition.</p>
            </div>
            <div class="step-card" data-aos="fade-up" data-aos-delay="300">
                <div class="step-icon" style="background: var(--secondary-color); color: white;"><i class="fas fa-smile"></i></div>
                <h4>Friendly Local Team</h4>
                <p>We are a 100% Kiwi-owned business with a team of professional, polite drivers who make the process stress-free and pleasant.</p>
            </div>
        </div>
        
        <div class="mt-4 pt-4" data-aos="zoom-in" style="margin-top: 50px;">
            <a href="{{ route('sell-your-car') }}" class="btn btn-primary btn-lg mt-3">Ready to sell? Get a quote</a>
        </div>
    </div>
</section>
@endsection
