@extends('layouts.app')

@section('title', 'Get Cash for Cars Auckland & Wellington - Instant Quote | Carempire')
@section('meta_description', 'Sell your car for top cash today. Our interactive valuation tool provides instant quotes for vehicles in any condition across Auckland and Wellington.')

@section('content')
<div class="page-header bg-pattern-dots">
    <div class="container">
        <h1 data-aos="fade-down">Sell Your <span class="text-accent">Vehicle</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">The #1 rated car removal service in New Zealand</p>
    </div>
</div>

<section class="section-padding bg-light-section bg-pattern-grid">
    <div class="container quote-journey-container">
        
        <!-- Interactive Progress Bar -->
        <div class="quote-step-bar" data-aos="fade-down">
            <div class="q-step active">
                <div class="step-num">1</div>
                <span>Your Info</span>
            </div>
            <div class="q-step">
                <div class="step-num">2</div>
                <span>Car Details</span>
            </div>
            <div class="q-step">
                <div class="step-num">3</div>
                <span>Get Offer</span>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="sell-form-wrapper shadow-lg p-5 bg-white rounded-lg" data-aos="fade-up">
                    <form action="{{ route('inquiry.store') }}" method="POST">
                        @csrf
                        
                        <!-- Progress Indicator -->
                        <div class="progress mb-4" style="height: 6px; background: rgba(0,0,0,0.05); border-radius: 10px; overflow: hidden;">
                            <div id="form-progress-bar" class="progress-bar bg-primary" role="progressbar" style="width: 33%; transition: var(--transition-smooth);" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                        <!-- Form Step 1: Personal Info -->
                        <div class="form-step" id="step1">
                            <h3 class="mb-4">1. Personal Information</h3>
                            <div class="form-group mb-4">
                                <label class="small font-weight-bold">FULL NAME</label>
                                <input type="text" name="name" id="name_input" placeholder="Enter your full name" required class="form-control-lg">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="small font-weight-bold">PHONE NUMBER</label>
                                    <input type="text" name="phone" id="phone_input" placeholder="Best number to reach you" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="small font-weight-bold">EMAIL (OPTIONAL)</label>
                                    <input type="email" name="email" placeholder="For your digital quote">
                                </div>
                            </div>
                            <div class="text-right">
                                <button type="button" class="btn btn-primary" onclick="nextStep(2)">Next Step <i class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Form Step 2: Car Info -->
                        <div class="form-step" id="step2" style="display: none;">
                            <h3 class="mb-4">2. Vehicle Specifications</h3>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="small font-weight-bold">CAR MAKE</label>
                                    <input type="text" name="car_make" id="make_input" placeholder="e.g. Toyota">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="small font-weight-bold">CAR MODEL</label>
                                    <input type="text" name="car_model" id="model_input" placeholder="e.g. Corolla">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="small font-weight-bold">YEAR</label>
                                    <input type="text" name="car_year" placeholder="e.g. 2012">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="small font-weight-bold">CURRENT CONDITION</label>
                                    <select name="car_condition">
                                        <option value="">Choose Condition...</option>
                                        <option value="Good">Good / Running</option>
                                        <option value="Damaged">Damaged / Needs Work</option>
                                        <option value="Not Running">Not Running / Broken</option>
                                        <option value="Scrap/Junk">Scrap / Junk / Rusty</option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline" onclick="nextStep(1)"><i class="fas fa-arrow-left"></i> Back</button>
                                <button type="button" class="btn btn-primary" onclick="nextStep(3)">Next Step <i class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Form Step 3: Final Details -->
                        <div class="form-step" id="step3" style="display: none;">
                            <h3 class="mb-4">3. Final Details</h3>
                            <div class="form-group mb-4">
                                <label class="small font-weight-bold">TELL US MORE (OPTIONAL)</label>
                                <textarea name="message" rows="4" placeholder="Any specific damage, location or parts missing?"></textarea>
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline" onclick="nextStep(2)"><i class="fas fa-arrow-left"></i> Back</button>
                                <button type="submit" class="btn btn-primary btn-lg px-5">Get My Cash Offer <i class="fas fa-magic ml-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Trust Stats Section -->
        <div class="section-padding-sm" style="margin-top: 100px; padding-top: 100px; border-top: 1px solid rgba(0,0,0,0.05);">
            <div class="section-heading text-center mb-5" data-aos="fade-up">
                <h2>Why New Zealand <span class="highlight">Chooses Us</span></h2>
                <p>Leading the industry with transparency and speed.</p>
            </div>
            <div class="trust-stats">
                <div class="stat-card" data-aos="zoom-in">
                    <h3>50k+</h3>
                    <p>Cars Recycled</p>
                </div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="100">
                    <h3>100%</h3>
                    <p>Free Removal</p>
                </div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="200">
                    <h3>$3k+</h3>
                    <p>Avg. Payout</p>
                </div>
            </div>
        </div>

        <!-- Visual Timeline -->
        <div class="process-timeline-wrapper py-5">
            <div class="section-heading text-center" data-aos="fade-up">
                <h2>What Happens <span class="highlight">Next?</span></h2>
            </div>
            <div class="process-timeline">
                <div class="timeline-item" data-aos="fade-right">
                    <i class="fas fa-paper-plane"></i>
                    <h4>Submit Info</h4>
                    <p>Fill the form above in 60 seconds.</p>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <i class="fas fa-phone-volume"></i>
                    <h4>Get Quote</h4>
                    <p>We'll call you with a fair offer.</p>
                </div>
                <div class="timeline-item" data-aos="fade-left">
                    <i class="fas fa-money-check-alt"></i>
                    <h4>Collect Cash</h4>
                    <p>We pick up the car and pay you.</p>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script>
    function nextStep(step) {
        // Simple validation for Step 1
        if (step === 2 && document.getElementById('step1').style.display !== 'none') {
            if (!document.getElementById('name_input').value || !document.getElementById('phone_input').value) {
                alert('Please fill in your name and phone number.');
                return;
            }
        }

        // Hide all steps
        document.querySelectorAll('.form-step').forEach(s => s.style.display = 'none');
        // Show target step
        document.getElementById('step' + step).style.display = 'block';

        // Update Progress Bar
        const progress = (step / 3) * 100;
        document.getElementById('form-progress-bar').style.width = progress + '%';

        document.querySelectorAll('.q-step').forEach((qs, index) => {
            if (index + 1 <= step) {
                qs.classList.add('active');
            } else {
                qs.classList.remove('active');
            }
        });
        
        window.scrollTo({ top: document.querySelector('.quote-step-bar').offsetTop - 150, behavior: 'smooth' });
    }
</script>
@endpush
