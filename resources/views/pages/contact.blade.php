@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 data-aos="fade-down">Contact <span class="highlight">Us</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">We're here to answer any questions or organize a pickup.</p>
    </div>
</div>

<section class="section-padding bg-light-section">
    <div class="container" style="display: flex; gap: 50px; flex-wrap: wrap;">
        <div class="contact-info" data-aos="fade-right" style="flex: 1; min-width: 300px;">
            <h2>Get In <span class="text-accent">Touch</span></h2>
            <p style="margin-bottom: 30px;">Reach out to our friendly team today. Whether you have a question about our process or you're ready to sell, we are just a call or message away.</p>
            
            <div style="margin-bottom: 20px;">
                <h4 style="color: var(--secondary-color); margin-bottom: 5px;"><i class="fas fa-phone-alt highlight" style="width: 30px;"></i> Phone</h4>
                <p style="font-size: 1.2rem;"><strong>0800 123 456</strong></p>
            </div>
            <div style="margin-bottom: 20px;">
                <h4 style="color: var(--secondary-color); margin-bottom: 5px;"><i class="fas fa-envelope highlight" style="width: 30px;"></i> Email</h4>
                <p>info@carempire.co.nz</p>
            </div>
            <div style="margin-bottom: 20px;">
                <h4 style="color: var(--secondary-color); margin-bottom: 5px;"><i class="fas fa-map-marker-alt highlight" style="width: 30px;"></i> Service Area</h4>
                <p>Auckland, Hamilton, Tauranga, Rotorua, Taupo, Palmerston North, Wellington (Entire North Island)</p>
            </div>
            <div style="margin-bottom: 20px;">
                <h4 style="color: var(--secondary-color); margin-bottom: 5px;"><i class="fas fa-clock highlight" style="width: 30px;"></i> Hours</h4>
                <p>Monday - Sunday: 7:00 AM - 8:00 PM</p>
            </div>
        </div>
        
        <div class="contact-form-wrapper" data-aos="fade-left" data-aos-delay="200" style="flex: 1; min-width: 350px; background: var(--bg-light); padding: 40px; border-radius: var(--border-radius-card);">
            <h3 class="mb-4" style="color: var(--secondary-color); margin-bottom: 20px;">Send a Message</h3>
            <form action="{{ route('inquiry.store') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="contact">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="text" name="phone" placeholder="Your Phone Number" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Your Email Address">
                </div>
                <div class="form-group">
                    <textarea name="message" rows="5" placeholder="How can we help you?" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
</section>
@endsection
