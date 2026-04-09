@extends('layouts.app')

@section('content')
<section class="section-padding bg-dark-section" style="min-height: 80vh;">
    <div class="container">
        <div class="section-heading text-center" data-aos="fade-up">
            <h2>Recent <span class="highlight">Inquiries</span></h2>
            <p>List of all customers waiting for a cash quote</p>
            <div class="mt-3">
                <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="padding: 10px 25px; font-size: 0.9rem;">
                        <i class="fas fa-sign-out-alt"></i> Logout Now
                    </button>
                </form>
            </div>
        </div>
        
        <div class="glassmorphism p-4" data-aos="fade-up" data-aos-delay="200">
            @if($inquiries->isEmpty())
                <p class="text-center">No inquiries found yet. Try submitting the form on the home page!</p>
            @else
                <div class="table-responsive">
                    <table class="inquiry-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Vehicle / Message</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inquiries as $inquiry)
                                <tr>
                                    <td class="text-muted">{{ $inquiry->created_at->format('d M, H:i') }}</td>
                                    <td>
                                        <span class="type-badge {{ $inquiry->type ?? 'quote' }}">
                                            {{ ucfirst($inquiry->type ?? 'quote') }}
                                        </span>
                                    </td>
                                    <td><strong>{{ $inquiry->name }}</strong></td>
                                    <td>
                                        <div class="contact-details">
                                            <span><i class="fas fa-phone"></i> {{ $inquiry->phone }}</span>
                                            @if($inquiry->email)
                                                <span class="text-muted" style="font-size: 0.8rem;"><i class="fas fa-envelope"></i> {{ $inquiry->email }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if(($inquiry->type ?? 'quote') === 'quote')
                                            <div class="car-info">
                                                <span class="year">{{ $inquiry->car_year }}</span>
                                                <span class="make-model">{{ $inquiry->car_make }} {{ $inquiry->car_model }}</span>
                                                <span class="badge-condition mt-1">{{ $inquiry->car_condition }}</span>
                                            </div>
                                        @else
                                            <div class="message-preview" title="{{ $inquiry->message }}">
                                                {{ Str::limit($inquiry->message, 50) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn-api-small">View</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        
        <div class="mt-5 text-center">
            <a href="{{ route('home') }}" class="btn btn-outline-light">Back to Home</a>
        </div>
    </div>
</section>

<style>
    .inquiry-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
        color: var(--text-light);
    }
    .inquiry-table th {
        text-align: left;
        padding: 15px;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        opacity: 0.6;
    }
    .inquiry-table td {
        padding: 20px 15px;
        background: rgba(255, 255, 255, 0.03);
    }
    .inquiry-table tr td:first-child {
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }
    .inquiry-table tr td:last-child {
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }
    .car-info {
        display: flex;
        flex-direction: column;
    }
    .year {
        font-size: 0.8rem;
        opacity: 0.7;
    }
    .badge-condition {
        background: var(--primary-color);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .btn-api-small {
        background: transparent;
        border: 1px solid var(--glass-border);
        color: #fff;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-api-small:hover {
        background: var(--primary-color);
        border-color: var(--primary-color);
    }
    .type-badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .type-badge.quote {
        background: rgba(255, 170, 0, 0.2);
        color: var(--accent-color);
        border: 1px solid rgba(255, 170, 0, 0.3);
    }
    .type-badge.contact {
        background: rgba(0, 170, 255, 0.2);
        color: #00aaff;
        border: 1px solid rgba(0, 170, 255, 0.3);
    }
    .contact-details {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .contact-details i {
        width: 16px;
        color: var(--primary-color);
    }
    .message-preview {
        font-size: 0.9rem;
        opacity: 0.8;
        line-height: 1.4;
        max-width: 250px;
    }
    .table-responsive {
        overflow-x: auto;
    }
</style>
@endsection
