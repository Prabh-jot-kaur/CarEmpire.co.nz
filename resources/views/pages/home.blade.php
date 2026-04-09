@extends('layouts.app')

@section('title', 'Cash for Cars Auckland & Car Wreckers NZ | Carempire')
@section('meta_description', 'Get top cash for cars in Auckland, Wellington and across NZ. Carempire offers free car removal and same-day pickup for all unwanted vehicles.')

@section('content')
<!-- Hero Section -->
<section class="hero">
    
    
    <div class="blur-blob" style="background: var(--primary-color); width: 600px; height: 600px; top: -100px; left: -100px;"></div>
    <div class="blur-blob" style="background: var(--accent-color); width: 400px; height: 400px; bottom: -50px; right: -50px; opacity: 0.3;"></div>
    
    <div class="container hero-content">
        <div class="hero-text" data-aos="fade-right">
            <h1>Top Paying <span class="text-gradient">Cash For Cars</span> <br> & Car Wreckers NZ</h1>
            <p>Get the best cash offers for your old, broken, or scrap cars. We provide free car removal and same-day pickup across Auckland, Hamilton, and Wellington.</p>
            <div class="hero-features">
                <span><i class="fas fa-bolt"></i> Instant Quotes</span>
                <span><i class="fas fa-truck"></i> Free Towing</span>
                <span><i class="fas fa-clock"></i> Same Day Pickup</span>
            </div>
        </div>
        <div class="hero-form-wrapper" data-aos="fade-left" data-aos-delay="200">
            <div class="hero-form glassmorphism">
                <h3>Get a Free Cash Quote</h3>
                <form action="{{ route('inquiry.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="quote">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="phone" placeholder="Phone Number" required>
                    </div>
                    <div class="form-row">
                        <input type="text" name="car_make" placeholder="Make (e.g. Toyota)">
                        <input type="text" name="car_model" placeholder="Model">
                    </div>
                    <div class="form-row">
                        <input type="text" name="car_year" placeholder="Year">
                        <select name="car_condition">
                            <option value="">Select Condition</option>
                            <option value="Good">Good/Running</option>
                            <option value="Damaged">Damaged/Accident</option>
                            <option value="Not Running">Not Running/Broken</option>
                            <option value="Scrap/Junk">Scrap/Junk/Rusty</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Get Cash Offer Now <i class="fas fa-arrow-right"></i></button>
                    <p class="form-microtext"><i class="fas fa-lock"></i> Your information is secure.</p>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="how-it-works bg-pattern-grid">
    <div class="container">
        <div class="section-heading text-center" data-aos="fade-up">
            <h2>The Smarter Way <span class="highlight">To Sell Your Car For Cash</span></h2>
            <p>Our localized 3-step car removal process is available in Auckland, Wellington, Hamilton, and Tauranga.</p>
        </div>
        
        <div class="steps-container">
            <div class="step-row" data-aos="fade-up">
                <div class="step-content">
                    <span class="text-accent h6 font-weight-bold">STEP 01</span>
                    <h3 class="mt-2">Get a Free Quote</h3>
                    <p>Tell us about your car online or give us a quick call. We give you a fair cash offer in minutes.</p>
                </div>
                <div class="step-visual">
                    <div class="step-icon-box shadow-lg"><i class="fas fa-phone-alt"></i></div>
                    <div class="step-dot"></div>
                </div>
            </div>

            <div class="step-row" data-aos="fade-up">
                <div class="step-content">
                    <span class="text-accent h6 font-weight-bold">STEP 02</span>
                    <h3 class="mt-2">Quick Free Pickup</h3>
                    <p>We come to your place anywhere from Auckland to Wellington and tow your car away for free.</p>
                </div>
                <div class="step-visual">
                    <div class="step-icon-box shadow-lg"><i class="fas fa-truck-pickup"></i></div>
                    <div class="step-dot"></div>
                </div>
            </div>

            <div class="step-row" data-aos="fade-up">
                <div class="step-content">
                    <span class="text-accent h6 font-weight-bold">STEP 03</span>
                    <h3 class="mt-2">Get Paid Cash</h3>
                    <p>We handle all the paperwork and pay you full cash on the spot before we take the car. Simple!</p>
                </div>
                <div class="step-visual">
                    <div class="step-icon-box shadow-lg"><i class="fas fa-hand-holding-usd"></i></div>
                    <div class="step-dot"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="vehicles-mosaic section-padding">
    <div class="container">
        <div class="section-heading text-center" data-aos="fade-up">
            <h2>What <span class="highlight">We Buy</span></h2>
            <p>We buy and recycle all types of vehicles for top cash.</p>
        </div>

        <div class="mosaic-grid">
            <div class="mosaic-card wide" data-aos="zoom-in-up">
                <img src="{{asset('assets/images/cashcar.png')}}" alt="Cash for cars Auckland - Leading car wreckers offering top dollar for unwanted vehicles" class="mosaic-img">
                <div class="mosaic-overlay">
                    <h3>Cash For Cars</h3>
                    <p>We offer the highest market value for any vehicle, running or not. Our appraisal process is transparent and ultra-fast.</p>
                    <a href="{{ route('sell-your-car') }}" class="btn-primary-small">Learn More</a>
                </div>
            </div>
            <div class="mosaic-card narrow" data-aos="zoom-in-up" data-aos-delay="100">
                <img src="{{asset('assets/images/carremoval.jpg')}}" alt="Free scrap car removal Wellington and North Island" class="mosaic-img">
                <div class="mosaic-overlay">
                    <h3>Free Removal</h3>
                    <p>Global recovery network covering every major city across the North Island.</p>
                </div>
            </div>
            <div class="mosaic-card narrow" data-aos="zoom-in-up" data-aos-delay="200">
                <img src="{{asset('assets/images/carwrack.png')}}" alt="Expert car wreckers NZ - Sustainable recycling" class="mosaic-img">
                <div class="mosaic-overlay">
                    <h3>Advanced Wreckers</h3>
                    <p>Eco-friendly dismantling system focused on maximizing recycling efficiency.</p>
                </div>
            </div>
            <div class="mosaic-card wide" data-aos="zoom-in-up" data-aos-delay="300">
                <img src="{{asset('assets/images/accident-car.jpg')}}" alt="Accident damaged cars bought for cash in New Zealand" class="mosaic-img">
                <div class="mosaic-overlay">
                    <h3>Accident & Junk</h3>
                    <p>Significant cash payouts even for severe accident-damaged, non-repairable, or completely junk vehicles.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="specializations bg-dark-section overflow-hidden">
    <div class="container">
        <div class="spec-3d-layout">
            <div class="spec-content-layer" data-aos="fade-right">
                <div class="spec-tag">Reliable & National</div>
                <h2 class="display-4 font-weight-bold mb-4">Car Wreckers <br> <span class="text-accent">Auckland to Wellington</span></h2>
                <p class="lead mb-5 opacity-80">We operate a massive fleet of retrieval vehicles across Auckland, Hamilton, and Wellington, ensuring we can reach you faster than anyone else.</p>
                
                <div class="spec-features-pods">
                    <div class="spec-pod">
                        <div class="pod-icon"><i class="fas fa-check-circle"></i></div>
                        <div class="pod-text">
                            <h4>All Makes & Models</h4>
                            <p>From European imports to Japanese classics and domestic titans.</p>
                        </div>
                    </div>
                    <div class="spec-pod">
                        <div class="pod-icon"><i class="fas fa-leaf"></i></div>
                        <div class="pod-text">
                            <h4>Eco-System Disposal</h4>
                            <p>95% of every vehicle is recycled and returned to the supply chain.</p>
                        </div>
                    </div>
                </div>
                
                <div class="spec-actions">
                    <a href="{{ route('about') }}" class="btn btn-primary">Our Mission <i class="fas fa-arrow-right ml-2"></i></a>
                    <div class="trust-pill"><i class="fas fa-shield-alt"></i> Fully Licensed</div>
                </div>
            </div>
            <div class="spec-visual-3d" data-aos="zoom-in-left" data-aos-delay="300">
                <div class="location-hub-container">
                    <div class="location-hub-header">
                        <span class="live-indicator"><span class="pulse"></span> LIVE RECOVERY FEED</span>
                        <h3>Our Local Hubs</h3>
                    </div>
                    <div class="location-hub-grid">
                        <div class="hub-card glassmorphism">
                            <i class="fas fa-city"></i>
                            <div class="hub-info">
                                <h4>Auckland</h4>
                                <span>24/7 Car Removal</span>
                            </div>
                        </div>
                        <div class="hub-card glassmorphism">
                            <i class="fas fa-warehouse"></i>
                            <div class="hub-info">
                                <h4>Hamilton</h4>
                                <span>Fast Local Pickup</span>
                            </div>
                        </div>
                        <div class="hub-card glassmorphism">
                            <i class="fas fa-ship"></i>
                            <div class="hub-info">
                                <h4>Tauranga</h4>
                                <span>Top Cash Offers</span>
                            </div>
                        </div>
                        <div class="hub-card glassmorphism">
                            <i class="fas fa-mountain"></i>
                            <div class="hub-info">
                                <h4>Wellington</h4>
                                <span>Region-wide Coverage</span>
                            </div>
                        </div>
                    </div>
                    <div class="location-hub-footer">
                        <p class="small opacity-70 mb-4">Over 50+ recovery points across New Zealand.</p>
                        <a href="{{ route('locations') }}" class="btn-outline-light btn-sm">View All Locations <i class="fas fa-external-link-alt ml-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Us Summary -->
<!-- <section class="about-summary section-padding bg-white-section">
    <div class="container about-flex">
        <div class="about-img" data-aos="fade-right">
            <img src="https://images.unsplash.com/photo-1580273916550-e323be2ae537?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="About Carempire" class="rounded-img shadow-lg">
        </div>
        <div class="about-text" data-aos="fade-left" data-aos-delay="200">
            <h2>About <span class="highlight">Carempire</span></h2>
            <p>With years of experience in the auto wrecking industry, Carempire is dedicated to providing a hassle-free, fast, and highly rewarding way to get rid of your unwanted vehicles.</p>
            <p>We pride ourselves on our eco-friendly recycling processes and our commitment to customer satisfaction. When you choose us, you're choosing reliability, top payouts, and environmental responsibility. Your junk car is recycled properly, reducing the carbon footprint.</p>
            <a href="{{ route('about') }}" class="btn btn-primary mt-3">Read Our Full Story</a>
        </div>
    </div>
</section> -->

<!-- FAQ Section -->
<section class="faq-section section-padding bg-light-section">
    <div class="container">
        <div class="section-heading text-center" data-aos="fade-up">
            <span class="text-accent h6 font-weight-bold">GOT QUESTIONS?</span>
            <h2>Frequently Asked <span class="highlight">Questions</span></h2>
            <p>Everything you need to know about selling your car with Carempire</p>
        </div>

        <div class="faq-grid" data-aos="fade-up">
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>How much will I get for my car?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>The amount depends on your car's make, model, year, and condition. We typically pay between <strong>$200 and $10,000+</strong>. Cars in good running condition fetch the most, but we also pay top dollar for scrap, rusty, and accident-damaged vehicles. Get a free quote today for an exact figure!</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Is the car removal really free?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>Yes, 100% free! We never charge for towing or pickup. Our team comes to your location anywhere from Auckland to Wellington and removes the vehicle at no cost to you. The cash offer we quote is exactly what you get — no hidden fees.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Do you buy written-off or accident-damaged cars?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>Absolutely! We specialize in buying vehicles in all conditions including write-offs, flood-damaged, fire-damaged, non-running, and completely wrecked cars. If anything, these are the vehicles we deal with most — we see value where others don't.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>How quickly can you pick up my car?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>We offer <strong>same-day pickup</strong> in most cases! Once you accept our cash offer, we schedule a pickup time that suits you. Our fleet operates Monday to Sunday, 7am–8pm, across the entire North Island.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>What documents do I need?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>You'll typically need your <strong>photo ID</strong> and the <strong>vehicle registration papers</strong>. Don't have the papers? Contact us — we can often work around missing documents. We handle all NZTA paperwork for you.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Do you buy cars that don't start or have no WOF?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>Yes! WOF, registration, or whether the car runs makes no difference to us. We buy non-runners, cars with engines seized, flat tyres — any condition at all. Our trucks are equipped to tow or flat-deck any type of vehicle.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Which areas do you service?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>We cover the <strong>entire North Island</strong> — Auckland, North Shore, Manukau, Hamilton, Waikato, Tauranga, Bay of Plenty, Rotorua, Taupo, Palmerston North, and Wellington. If you're unsure, just give us a call and we'll let you know!</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <p style="color: var(--text-muted); margin-bottom: 20px;">Still have questions? We're happy to help!</p>
            <a href="{{ route('contact') }}" class="btn btn-primary">Ask Us Anything <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- Testimonials -->

<section class="testimonials section-padding bg-pattern-dots">
    <div class="container">
        <div class="section-heading text-center" data-aos="fade-up">
            <h2>What Our <span class="highlight">Customers Say</span></h2>
            <p>Trusted by thousands across New Zealand</p>
        </div>
        
        <div class="testimonial-slider-container" data-aos="fade-up">
            <button class="slider-arrow prev"><i class="fas fa-chevron-left"></i></button>
            <div class="testimonial-grid-slider">
                <div class="testimonial-card-v2">
                    <div class="stars mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p>"Called them in the morning, by afternoon my Corolla was gone and I had cash. Great service!"</p>
                    <h5 class="text-accent">- Sarah J, Auckland</h5>
                </div>
                <div class="testimonial-card-v2">
                    <div class="stars mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p>"Got a much better price for my broken Ute than what the dealer offered. Fast and easy."</p>
                    <h5 class="text-accent">- Mike T, Hamilton</h5>
                </div>
                <div class="testimonial-card-v2">
                    <div class="stars mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p>"The team was super professional. Towing was completely free. Will definitely use them again."</p>
                    <h5 class="text-accent">- Emma W, Wellington</h5>
                </div>
            </div>
            <button class="slider-arrow next"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
</section>
<!-- Brand Ticker -->
<section class="brand-ticker-section">
    <div class="ticker-wrapper">
        <div class="ticker-item">Toyota</div>
        <div class="ticker-item">Nissan</div>
        <div class="ticker-item">Mazda</div>
        <div class="ticker-item">Honda</div>
        <div class="ticker-item">Mitsubishi</div>
        <div class="ticker-item">BMW</div>
        <div class="ticker-item">Mercedes</div>
        <div class="ticker-item">Ford</div>
        <div class="ticker-item">Hyundai</div>
        <!-- Duplicated for seamless loop -->
        <div class="ticker-item">Toyota</div>
        <div class="ticker-item">Nissan</div>
        <div class="ticker-item">Mazda</div>
        <div class="ticker-item">Honda</div>
        <div class="ticker-item">Mitsubishi</div>
        <div class="ticker-item">BMW</div>
        <div class="ticker-item">Mercedes</div>
        <div class="ticker-item">Ford</div>
        <div class="ticker-item">Hyundai</div>
    </div>
</section>

<!-- Live Feed Container -->
<div class="live-feed-container" id="live-purchase-feed"></div>

@push('scripts')
<script>
    const purchases = [
        { name: "John", city: "Auckland", car: "Toyota Corolla", amount: "$850" },
        { name: "Mike", city: "Hamilton", car: "Nissan Tiida", amount: "$1,200" },
        { name: "Sarah", city: "Wellington", car: "BMW 320i", amount: "$3,400" },
        { name: "Emma", city: "Tauranga", car: "Mazda Axela", amount: "$900" },
        { name: "David", city: "North Shore", car: "Mitsubishi Lancer", amount: "$1,500" }
    ];

    function showRandomPurchase() {
        const feed = document.getElementById('live-purchase-feed');
        const p = purchases[Math.floor(Math.random() * purchases.length)];
        
        const card = document.createElement('div');
        card.className = 'live-activity-card';
        card.innerHTML = `
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>${p.name}</strong> from ${p.city} sold their ${p.car} for <span class="stat">${p.amount}</span>
            </div>
        `;
        
        feed.appendChild(card);
        setTimeout(() => card.classList.add('active'), 100);
        
        setTimeout(() => {
            card.classList.remove('active');
            setTimeout(() => card.remove(), 600);
        }, 5000);
    }

    setInterval(showRandomPurchase, 8000);
    setTimeout(showRandomPurchase, 2000);
</script>
@endpush

@push('scripts')
<script>
    // FAQ Accordion
    function toggleFaq(btn) {
        const item = btn.closest('.faq-item');
        const isActive = item.classList.contains('active');
        // Close all open items
        document.querySelectorAll('.faq-item.active').forEach(el => el.classList.remove('active'));
        // Open this one if it wasn't already open
        if (!isActive) item.classList.add('active');
    }
</script>
@endpush
@endsection
