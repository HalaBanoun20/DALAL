@extends('layouts.app')

@section('title', 'Contact Us - Dalal23')

@section('meta_description', 'Get in touch with Dalal23. We would love to hear from you. Reach out via phone, email, or visit our store.')

@section('content')
    {{-- Page Header --}}
    <section class="page-header page-header--sm">
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1 class="page-header-title">Get In Touch</h1>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol class="breadcrumbs-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><span aria-current="page">Contact</span></li>
                </ol>
            </nav>
        </div>
    </section>

    {{-- Contact Section --}}
    <section class="section section-contact">
        <div class="container">
            <div class="contact-intro">
                <p class="contact-intro-text">We would love to hear from you. Whether you have a question about our products, need assistance with an order, or simply want to share your fragrance story, our team is here to help.</p>
            </div>

            <div class="contact-layout">
                {{-- Contact Info Cards --}}
                <div class="contact-info">
                    <div class="contact-cards">
                        <div class="contact-card">
                            <div class="contact-card-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-card-body">
                                <h4 class="contact-card-title">Visit Us</h4>
                                <p class="contact-card-text">
                                    123 Avenue des Perfums<br>
                                    Casablanca 20000<br>
                                    Morocco
                                </p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="contact-card-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="contact-card-body">
                                <h4 class="contact-card-title">Call Us</h4>
                                <p class="contact-card-text">
                                    <a href="tel:+212522123456">+212 5 22 12 34 56</a><br>
                                    <a href="tel:+212661234567">+212 6 61 23 45 67</a>
                                </p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="contact-card-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-card-body">
                                <h4 class="contact-card-title">Email Us</h4>
                                <p class="contact-card-text">
                                    <a href="mailto:hello@dalal23.ma">hello@dalal23.ma</a><br>
                                    <a href="mailto:support@dalal23.ma">support@dalal23.ma</a>
                                </p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="contact-card-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-card-body">
                                <h4 class="contact-card-title">Working Hours</h4>
                                <p class="contact-card-text">
                                    Monday – Friday: 9:00 AM – 8:00 PM<br>
                                    Saturday: 10:00 AM – 6:00 PM<br>
                                    Sunday: Closed
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Social --}}
                    <div class="contact-social">
                        <span class="contact-social-label">Follow Us</span>
                        <div class="contact-social-icons">
                            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                        </div>
                    </div>
                </div>

                {{-- Contact Form --}}
                <div class="contact-form-wrapper">
                    <div class="contact-form-card">
                        <h3 class="contact-form-title">Send Us a Message</h3>
                        <p class="contact-form-text">Fill out the form below and we will get back to you within 24 hours.</p>

                        <form action="#" method="POST" class="contact-form">
                            @csrf

                            <div class="form-group">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Your full name" value="{{ old('name') }}" required>
                                @error('name')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                       placeholder="your@email.com" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="subject" class="form-label">Subject</label>
                                <select name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" required>
                                    <option value="" disabled {{ !old('subject') ? 'selected' : '' }}>Select a subject</option>
                                    <option value="general" {{ old('subject') === 'general' ? 'selected' : '' }}>General Inquiry</option>
                                    <option value="order" {{ old('subject') === 'order' ? 'selected' : '' }}>Order Support</option>
                                    <option value="product" {{ old('subject') === 'product' ? 'selected' : '' }}>Product Question</option>
                                    <option value="wholesale" {{ old('subject') === 'wholesale' ? 'selected' : '' }}>Wholesale Inquiry</option>
                                    <option value="other" {{ old('subject') === 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('subject')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="message" class="form-label">Message</label>
                                <textarea name="message" id="message" rows="6" class="form-control @error('message') is-invalid @enderror"
                                          placeholder="Tell us how we can help you..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-gold btn-block">
                                Send Message <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Map --}}
            <div class="contact-map">
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d106376.2865605673!2d-7.632403366942225!3d33.57310883415088!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7cd5c3e26d58b%3A0x8f1d3c8b6e5f1b2!2sCasablanca%2C%20Morocco!5e0!3m2!1sen!2s!4v1"
                        width="100%"
                        height="400"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Dalal23 Location">
                    </iframe>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            var successMessage = $('.alert-success').length;
            if (successMessage) {
                setTimeout(function () {
                    $('.alert-success').fadeOut(500);
                }, 5000);
            }
        });
    </script>
@endpush
