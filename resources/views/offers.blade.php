@extends('Layout.layout')
@section('title','Offer page')
@section('content')

    <!-- Offers Hero Section -->
    <section class="offers-hero-section">
        <div class="offers-hero-background"></div>
        <div class="offers-hero-overlay"></div>
        <div class="offers-hero-pattern"></div>
        <div class="container">
            <div class="offers-hero-content">
                <div class="offers-hero-badge">
                    <i class="fas fa-gem"></i>
                    <span>{{ __('messages.limited_time_discounts') }}</span>
                </div>
                <h1 class="offers-hero-title">{{ __('messages.best_deals') }}</h1>
                <div class="offers-hero-underline"></div>
                <p class="offers-hero-subtitle">{{ __('messages.limited_time_discounts_subtitle') }}</p>
                <div class="offers-hero-stats">
                    <div class="hero-stat-item">
                        <div class="stat-number">30%</div>
                        <div class="stat-label">{{ __('messages.max_discount') }}</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="stat-number">100+</div>
                        <div class="stat-label">{{ __('messages.vehicles_available') }}</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">{{ __('messages.support_24_7') }}</div>
                    </div>
                </div>
                <div class="offers-hero-cta">
                    <a href="https://wa.me/971507921096?text=Hello%20Silverway%20Transport!%20I%20am%20interested%20in%20your%20special%20offers.%20Please%20provide%20more%20information." target="_blank" rel="noopener noreferrer" class="hero-whatsapp-btn">
                        <i class="fab fa-whatsapp"></i>
                        <span>{{ __('messages.chat_with_us') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Special Transport Rental Offers Section -->
    <section class="special-offers-main-section">
        <div class="container">
            <div class="offers-section-header">
                <h2 class="offers-section-title">{{ __('messages.special_transport_offers') }}</h2>
                <div class="offers-section-underline"></div>
                <p class="offers-section-subtitle">{{ __('messages.limited_time_deals') }}</p>
            </div>

            <div class="special-offers-grid">
                @forelse($specialTransportOffers as $offer)
                    <div class="special-offer-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 + 100 }}">
                        <div class="special-offer-badge">{{ $offer->discount_percentage }}% OFF</div>
                        <div class="special-offer-icon-wrapper">
                            <div class="special-offer-icon trailer-icon">
                                @if($offer->image)
                                    {!! file_get_contents(storage_path('app/public/' . $offer->image)) !!}
                                @else
                                    <i class="fas fa-truck"></i>
                                @endif
                            </div>
                        </div>
                        <div class="special-offer-content">
                            <h3>{{ $offer->title }}</h3>
                            <div class="offer-info-row">
                                <i class="fas fa-tag"></i>
                                <span><strong>{{ __('messages.service_type') }}:</strong> {{ $offer->category }}</span>
                            </div>
                            <div class="offer-info-row">
                                <i class="fas fa-percent"></i>
                                <span><strong>{{ __('messages.discount') }}:</strong> {{ $offer->discount_percentage }}% off</span>
                            </div>
                            <div class="offer-info-row">
                                <i class="fas fa-calendar-alt"></i>
                                <span><strong>{{ __('messages.valid_till') }}:</strong> {{ $offer->end_date->format('d F Y') }}</span>
                            </div>
                            <div class="offer-info-row">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><strong>{{ __('messages.coverage') }}:</strong> {{ __('messages.all_uae_emirates') }}</span>
                            </div>
                            <div class="offer-benefits-box">
                                <h4>{{ __('messages.special_benefits') }}:</h4>
                                <div class="offer-description">{!! nl2br(e($offer->description)) !!}</div>
                            </div>
                            <div class="special-offer-actions">
                                <a href="https://wa.me/971507921096?text=Hello%20Silverway%20Transport!%20I%20am%20interested%20in%20{{ urlencode($offer->title) }}.%20Please%20provide%20more%20information." target="_blank" rel="noopener noreferrer" class="special-offer-btn primary">
                                    <i class="fab fa-whatsapp"></i>
                                    <span>{{ __('messages.avail_offer') }}</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="no-offers-message">
                        <p>{{ __('messages.no_special_offers') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Seasonal Offers Section -->
    <section class="seasonal-offers-section">
        <div class="container">
            <div class="offers-section-header">
                <h2 class="offers-section-title">{{ __('messages.seasonal_festive_promotions') }}</h2>
                <div class="offers-section-underline"></div>
                <p class="offers-section-subtitle">{{ __('messages.special_deals_special_occasions') }}</p>
            </div>

            <div class="seasonal-offers-grid">
                @forelse($seasonalOffers as $offer)
                    <div class="seasonal-offer-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 + 100 }}">
                        <div class="seasonal-badge">{{ $offer->discount_percentage }}% OFF</div>
                        <div class="seasonal-offer-icon-wrapper">
                            <div class="seasonal-offer-icon eid-icon">
                                @if($offer->image)
                                    {!! file_get_contents(storage_path('app/public/' . $offer->image)) !!}
                                @else
                                    <i class="fas fa-star"></i>
                                @endif
                            </div>
                        </div>
                        <div class="seasonal-offer-content">
                            <h3>{{ $offer->title }}</h3>
                            <div class="offer-description">{!! nl2br(e($offer->description)) !!}</div>
                            <div class="seasonal-benefits">
                                <div class="seasonal-benefit-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>{{ $offer->discount_percentage }}% discount</span>
                                </div>
                                <div class="seasonal-benefit-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Special seasonal rates</span>
                                </div>
                            </div>
                            <div class="seasonal-validity">
                                <i class="fas fa-calendar-check"></i>
                                <span>Valid till {{ $offer->end_date->format('d F Y') }}</span>
                            </div>
                            <a href="https://wa.me/971507921096?text=Hello%20Silverway%20Transport!%20I%20am%20interested%20in%20{{ urlencode($offer->title) }}.%20Please%20provide%20more%20information." target="_blank" rel="noopener noreferrer" class="seasonal-offer-btn">
                                <i class="fab fa-whatsapp"></i>
                                <span>Avail Offer</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="no-offers-message">
                        <p>{{ __('messages.no_seasonal_offers') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Combo & Corporate Offers Section -->
    <section class="combo-corporate-section">
        <div class="container">
            <div class="offers-section-header">
                <h2 class="offers-section-title">{{ __('messages.combo_corporate_offers') }}</h2>
                <div class="offers-section-underline"></div>
                <p class="offers-section-subtitle">{{ __('messages.special_deals_bulk_bookings') }}</p>
            </div>

            <div class="combo-offers-grid">
                @forelse($comboCorporateOffers as $offer)
                    <div class="combo-offer-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 + 100 }}">
                        <div class="combo-badge">{{ $offer->discount_percentage }}% OFF</div>
                        <div class="combo-offer-icon-wrapper">
                            <div class="combo-offer-icon corporate-combo-icon">
                                @if($offer->image)
                                    {!! file_get_contents(storage_path('app/public/' . $offer->image)) !!}
                                @else
                                    <i class="fas fa-building"></i>
                                @endif
                            </div>
                            <div class="combo-offer-icon-bg"></div>
                        </div>
                        <div class="combo-offer-content">
                            <h3>{{ $offer->title }}</h3>
                            <div class="offer-description">{!! nl2br(e($offer->description)) !!}</div>
                            <div class="combo-benefits">
                                <div class="combo-benefit-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>{{ $offer->discount_percentage }}% discount</span>
                                </div>
                                <div class="combo-benefit-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Special combo rates</span>
                                </div>
                                <div class="combo-benefit-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Flexible terms</span>
                                </div>
                                <div class="combo-benefit-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Priority support</span>
                                </div>
                            </div>
                            <div class="combo-validity">
                                <i class="fas fa-calendar-check"></i>
                                <span>Valid till {{ $offer->end_date->format('d F Y') }}</span>
                            </div>
                            <a href="https://wa.me/971507921096?text=Hello%20Silverway%20Transport!%20I%20am%20interested%20in%20{{ urlencode($offer->title) }}.%20Please%20provide%20more%20information." target="_blank" rel="noopener noreferrer" class="combo-offer-btn">
                                <i class="fab fa-whatsapp"></i>
                                <span>Avail Offer</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="combo-offer-overlay"></div>
                    </div>
                @empty
                    <div class="no-offers-message">
                        <p>{{ __('messages.no_combo_offers') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Terms & Conditions Section -->
    <section class="terms-conditions-section">
        <div class="container">
            <div class="terms-header">
                <h2 class="offers-section-title">{{ __('messages.terms_conditions') }}</h2>
                <div class="offers-section-underline"></div>
            </div>
            <div class="terms-grid">
                <div class="term-item">
                    <div class="term-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h4>{{ __('messages.subject_to_availability') }}</h4>
                    <p>{{ __('messages.subject_to_availability_text') }}</p>
                </div>

                <div class="term-item">
                    <div class="term-icon">
                        <i class="fas fa-gas-pump"></i>
                    </div>
                    <h4>{{ __('messages.fuel_toll_charges') }}</h4>
                    <p>{{ __('messages.fuel_toll_charges_text') }}</p>
                </div>

                <div class="term-item">
                    <div class="term-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h4>{{ __('messages.advance_booking_required') }}</h4>
                    <p>{{ __('messages.advance_booking_required_text') }}</p>
                </div>

                <div class="term-item">
                    <div class="term-icon">
                        <i class="fas fa-user-lock"></i>
                    </div>
                    <h4>{{ __('messages.offer_non_transferable') }}</h4>
                    <p>{{ __('messages.offer_non_transferable_text') }}</p>
                </div>
            </div>
            <div class="terms-note">
                <i class="fas fa-exclamation-triangle"></i>
                <p><strong>{{ __('messages.note') }}:</strong> {{ __('messages.note_text') }}</p>
            </div>
        </div>
    </section>

    <!-- Strong Call-to-Action Section -->
    <section class="strong-cta-section">
        <div class="cta-background-gradient"></div>
        <div class="container-full">
            <div class="strong-cta-content">
                <div class="cta-main-text">
                    <h2>{{ __('messages.ready_to_avail') }}</h2>
                    <p>{{ __('messages.dont_miss_out') }}</p>
                </div>

                <div class="cta-actions-grid">
                    <a href="tel:+971507921096" class="cta-action-card phone-cta">
                        <div class="cta-action-icon-wrapper">
                            <div class="cta-action-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="cta-icon-pulse"></div>
                        </div>
                        <div class="cta-action-content">
                            <h3>{{ __('messages.call_now') }}</h3>
                            <p>{{ __('messages.speak_directly') }}</p>
                            <div class="cta-action-number">+971 50 792 1096</div>
                        </div>
                        <div class="cta-action-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>

                    <a href="https://wa.me/971507921096?text=Hello%20Silverway%20Transport!%20I%20am%20interested%20in%20your%20special%20offers.%20Please%20provide%20more%20information." target="_blank" rel="noopener noreferrer" class="cta-action-card whatsapp-cta">
                        <div class="cta-action-icon-wrapper">
                            <div class="cta-action-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div class="cta-icon-pulse"></div>
                        </div>
                        <div class="cta-action-content">
                            <h3>{{ __('messages.whatsapp_now') }}</h3>
                            <p>{{ __('messages.get_instant_response') }}</p>
                            <div class="cta-action-number">{{ __('messages.chat_with_us') }}</div>
                        </div>
                        <div class="cta-action-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                </div>

                <div class="cta-features">
                    <div class="cta-feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ __('messages.instant_response') }}</span>
                    </div>
                    <div class="cta-feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ __('messages.best_rates_guaranteed') }}</span>
                    </div>
                    <div class="cta-feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ __('messages.availability_24_7') }}</span>
                    </div>
                    <div class="cta-feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ __('messages.free_consultation') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
