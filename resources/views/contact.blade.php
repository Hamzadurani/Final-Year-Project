
@extends('Layout.layout')
@section('title','Home page')
@section('content')
    <!-- Contact Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <div class="contact-hero-content">
                <h1>{{ __('messages.get_in_touch') }}</h1>
                <p>{{ __('messages.get_in_touch_subtitle') }}</p>
            </div>
        </div>
    </section>

    <!-- Contact Main Section -->
    <section class="contact-main-section">
        <div class="container">
            <div class="contact-layout">
                <!-- Left Side - Get in Touch -->
                <div class="contact-info-side">
                    <div class="contact-info-content">
                        <!-- <h2>Get in Touch</h2>
                        <p>We're here to assist you with all your transport and logistics needs. Feel free to contact us for bookings, inquiries, or partnership opportunities.</p> -->

                        <div class="contact-details">
                            <div class="contact-detail-item">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-detail-content">
                                    <h4>{{ __('messages.office_address') }}</h4>
                                    <p>Al Jazzeem 3 St Musaffah M-37, Abu Dhabi - United Arab Emirates</p>
                                </div>
                            </div>

                            <div class="contact-detail-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="contact-detail-content">
                                    <h4>{{ __('messages.phone_number') }}</h4>
                                    <p>{{ __('messages.for_buses_cars') }} +97150-7921096<br> {{ __('messages.for_heavy_equipments') }} +97150-1455912</p>
                                </div>
                            </div>

                            <div class="contact-detail-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-detail-content">
                                    <h4>{{ __('messages.email_address') }}</h4>
                                    <p>silverwaytransportuae@gmail.com</p>
                                </div>
                            </div>

                            <div class="contact-detail-item">
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="contact-detail-content">
                                    <h4>{{ __('messages.business_hours') }}</h4>
                                    <p>{{ __('messages.monday_saturday') }}<br>{{ __('messages.sunday_closed') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Contact Form -->
                <div class="contact-form-side">
                    <div class="contact-form-container">
                        <div class="contact-form-header">
                            <h2>{{ __('messages.send_us_a_message') }}</h2>
                            <p>{{ __('messages.send_us_a_message_subtitle') }}</p>
                        </div>

                        <form class="contact-form" id="contactForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="fullName">{{ __('messages.full_name') }} *</label>
                                    <input type="text" id="fullName" name="fullName" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">{{ __('messages.email_address_form') }} *</label>
                                    <input type="email" id="email" name="email" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone">{{ __('messages.phone_number_form') }} *</label>
                                    <input type="tel" id="phone" name="phone" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject">{{ __('messages.subject') }}</label>
                                    <select id="subject" name="subject">
                                        <option value="">{{ __('messages.select_a_subject') }}</option>
                                        <option value="booking">{{ __('messages.vehicle_booking') }}</option>
                                        <option value="inquiry">{{ __('messages.general_inquiry') }}</option>
                                        <option value="partnership">{{ __('messages.partnership') }}</option>
                                        <option value="support">{{ __('messages.customer_support') }}</option>
                                        <option value="other">{{ __('messages.other') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="message">{{ __('messages.message') }} *</label>
                                <textarea id="message" name="message" rows="6" placeholder="{{ __('messages.message_placeholder') }}" required></textarea>
                            </div>

                            <button type="submit" class="submit-btn">
                                <i class="fas fa-paper-plane"></i>
                                {{ __('messages.send_message') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endsection
