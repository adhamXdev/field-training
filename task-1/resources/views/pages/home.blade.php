<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <title>{{ app()->getLocale() === 'ar' ? 'Clearwave | مساحة عملك بوضوح' : 'Clearwave | Work Smarter' }}</title>

  <!--
  TemplateMo 622 Clearwave
  https://templatemo.com/tm-622-clearwave
  Free for personal and commercial use
  -->

  <!-- Arabic Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/templatemo-622-clearwave.css') }}" />

  
  <link rel="icon"
        type="image/svg+xml"
        href="{{ asset('favicon.svg') }}?v=5">


</head>
<body>

  

<!-- MOBILE MENU -->
<div class="mobile-menu"
     id="mobileMenu"
     role="dialog"
     aria-modal="true"
     aria-label="{{ __('site.nav_menu_label') }}">

    <a href="#screens">
        {{ __('site.app') }}
    </a>

    <a href="#features">
        {{ __('site.features') }}
    </a>

    <a href="#pricing">
        {{ __('site.pricing') }}
    </a>

    <a href="#testimonials">
        {{ __('site.reviews') }}
    </a>

    <a href="#integrations">
        {{ __('site.integrations') }}
    </a>

    <a href="#faq">
        {{ __('site.faq') }}
    </a>

    <!-- Language Switch -->
    <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getLocalizedURL(app()->getLocale() === 'ar' ? 'en' : 'ar', null, [], true) }}"
       class="mobile-language-switch">

        🌐 {{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}

    </a>

    <!-- CTA Button -->
    <a href="#" class="mobile-cta btn-primary">
        {{ __('site.start_trial') }}
    </a>

</div>


  <!-- ── 1. NAV ── -->
  <nav class="nav" id="mainNav" role="navigation" aria-label="Main navigation">
    <div class="nav-inner">
      <a href="#" class="nav-logo">clear<span>wave</span></a>
    <!-- --------------------------------------- -->
     <!-- ربطت القوائم الرئيسية عشان تتم ترجمتها-->
  <ul class="nav-links" role="list">
    <li><a href="#screens">{{ __('site.app') }}</a></li>
    <li><a href="#features">{{ __('site.features') }}</a></li>
    <li><a href="#pricing">{{ __('site.pricing') }}</a></li>
    <li><a href="#testimonials">{{ __('site.reviews') }}</a></li>
    <li><a href="#faq">{{ __('site.faq') }}</a></li>
  </ul>
        <!-- ---------------------------------------- -->
        <!-- <li><a href="#screens">App</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="#pricing">Pricing</a></li>
        <li><a href="#testimonials">Reviews</a></li>
        <li><a href="#faq">FAQ</a></li>
      </ul> -->
  <!-- ==========================================================     -->
<div class="nav-cta">
                 <!--  Language هينايهندسة  قمت باضافةالزر الخاص بتغيير اللغة   -->
                   <!-- ربطت المكتبات -->
    <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getLocalizedURL(app()->getLocale() === 'en' ? 'ar' : 'en', null, [], true) }}"
       class="btn-ghost"
       style="display: inline-flex; align-items: center; gap: 8px;">
                          <!-- SVG هينا الايقونة تبعت اللغة بصيغة   -->
        <img src="{{ asset('icons/globe.svg') }}"   
             alt="Language"
             width="20"
             height="20">

        <span>{{ app()->getLocale() === 'en' ? 'العربية' : 'English' }}</span>
    </a>

    <a href="#" class="btn-ghost">{{ __('site.sign_in') }}</a>
    <a href="#" class="btn-primary">{{ __('site.start_trial') }}</a>

</div>
<!-- ------------------------------------------------------ -->
      <button class="nav-hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <!-- ── 2. HERO ── -->
  <section class="hero">
    <div class="container">
      <div class="hero-inner">
        <div class="hero-content">
          <div class="hero-badge reveal">
            <div class="hero-badge-dot">✦</div>

              <span>{{ $hero->badge_before }} <strong>{{ $hero->badge_rank }}</strong> {{ $hero->badge_after }}</span>
          </div>
          <!-- ========================================================== -->
              <h1 class="hero-title reveal reveal-delay-1">
                  {{ $hero->title }}<br>
                  <em>{{ $hero->highlight }}</em>
              </h1>
            <!-- ========================================================== -->
          </h1>
          
            <p class="hero-sub reveal reveal-delay-2">
                {{ $hero->description }}
            </p>

           <!-- ======================================= -->
            <div class="hero-actions reveal reveal-delay-3">
                <a href="{{ $hero->button_url }}" class="btn-primary-lg">
                    {{ $hero->button_text }}
                    <span class="btn-arrow">→</span>
                </a>

                <a href="{{ $hero->demo_url }}" class="btn-outline-lg">
                    <span>▶</span>
                    {{ $hero->demo_text }}
                </a>
            </div>

            <!-- ======================================= -->

          <div class="hero-trust reveal reveal-delay-4">
            <div class="trust-item">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
              {{ $hero->trust_1 }}
            </div>
            <div class="trust-divider"></div>
            <div class="trust-item">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
              {{ $hero->trust_2 }}
            </div>
            <div class="trust-divider"></div>
            <div class="trust-item">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
              {{ $hero->trust_3 }}
            </div>
          </div>
        </div>
        
        <div class="hero-visual reveal reveal-delay-2">
            <div class="hero-dashboard">
                <div class="dashboard-bar">
                    <div class="db-dot"></div>
                    <div class="db-dot"></div>
                    <div class="db-dot"></div>
                </div>

                <div class="dashboard-body">
                    <div class="db-header">
                        <div class="db-title">
                            {{ $heroDashboard->title }}
                        </div>

                        <div class="db-tag">
                            {{ $heroDashboard->live }}
                        </div>
                    </div>

                    <div class="db-chart">
                        @foreach ($heroDashboard->chart_values as $index => $value)
                            <div
                                class="db-bar {{ in_array($index, [3, 5, 7]) ? 'active' : '' }}"
                                style="height:{{ (int) $value }}%">
                            </div>
                        @endforeach
                    </div>

                    <div class="db-stats">

                        <div class="db-stat">
                            <div class="db-stat-val">
                                {{ $heroDashboard->task_rate }}<span style="font-size:.9rem;color:var(--accent)">%</span>
                            </div>

                            <div class="db-stat-label">
                                {{ $heroDashboard->task_rate_label }}
                            </div>

                            <div class="db-stat-change">
                                {{ sprintf('%+d', $heroDashboard->task_rate_change) }}%
                            </div>
                        </div>

                        <div class="db-stat">
                            <div class="db-stat-val">
                                {{ $heroDashboard->active_users }}<span style="font-size:.9rem;color:var(--accent)">k</span>
                            </div>

                            <div class="db-stat-label">
                                {{ $heroDashboard->active_users_label }}
                            </div>

                            <div class="db-stat-change">
                                {{ sprintf('%+d', $heroDashboard->active_users_change) }}%
                            </div>
                        </div>

                        <div class="db-stat">
                            <div class="db-stat-val">
                                {{ $heroDashboard->saved_hours }}<span style="font-size:.9rem;color:var(--accent)">h</span>
                            </div>

                            <div class="db-stat-label">
                                {{ $heroDashboard->saved_label }}
                            </div>

                            <div class="db-stat-change">
                                {{ sprintf('%+d', $heroDashboard->saved_hours_change) }}%
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="hero-float-badge">
                <div class="float-badge-icon">✦</div>

                <div class="float-badge-text">
                    <strong>{{ $heroDashboard->integration }} </strong>
                    <span>{{ $heroDashboard->slack }}</span>
                </div>
            </div>

            <div class="hero-float-badge-2">
                <div class="float-badge-2-val">
                    {{ $heroDashboard->output_percentage < 0 ? '↓' : '↑' }}
                    {{ abs($heroDashboard->output_percentage) }}%
                </div>

                <div class="float-badge-2-label">
                    {{ $heroDashboard->output_label }}
                </div>
            </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ── 3. LOGO TICKER ── -->
  
<!-- LOGO TICKER -->
<div class="ticker-section">

    <div class="ticker-label">
        {{ __('site.ticker_label') }}
    </div>

    <div class="ticker-track-wrap">
        <div class="ticker-track" dir="ltr">

            @php
                $companies = [
                    'nexaflow',
                    'meridian',
                    'vanta',
                    'pulsar',
                    'arclight',
                    'korova',
                    'stratum',
                    'lumiq',
                ];
            @endphp

            {{-- Two identical sets for continuous animation --}}
            @foreach ([1, 2] as $set)

                @foreach ($companies as $company)

                    <div class="ticker-item">

                        <div class="ticker-item-icon">

                            <svg width="16"
                                 height="16"
                                 viewBox="0 0 24 24"
                                 fill="var(--accent)">

                                @switch($company)

                                    @case('nexaflow')
                                        <rect x="3" y="3"
                                              width="7" height="7" rx="1"/>
                                        <rect x="14" y="3"
                                              width="7" height="7" rx="1"/>
                                        <rect x="3" y="14"
                                              width="7" height="7" rx="1"/>
                                        <rect x="14" y="14"
                                              width="7" height="7" rx="1"/>
                                        @break

                                    @case('meridian')
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 7v5l3 3"
                                              fill="none"
                                              stroke="#fff"
                                              stroke-width="2"
                                              stroke-linecap="round"/>
                                        @break

                                    @case('vanta')
                                        <polygon points="12,2 22,20 2,20"/>
                                        @break

                                    @case('pulsar')
                                        <path d="M4 4h16v12H4z M8 20h8"/>
                                        @break

                                    @case('arclight')
                                        <circle cx="12" cy="7" r="4"/>
                                        <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>
                                        @break

                                    @case('korova')
                                        <rect x="2" y="7"
                                              width="20" height="14" rx="2"/>
                                        <path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>
                                        @break

                                    @case('stratum')
                                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                                        @break

                                    @case('lumiq')
                                        <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                                        @break

                                @endswitch

                            </svg>

                        </div>

                        <span dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                            {{ __('site.ticker_' . $company) }}
                        </span>

                    </div>

                    <div class="ticker-dot"></div>

                @endforeach

            @endforeach

        </div>
    </div>

</div>


  <!-- ── 5. 3D PHONE CAROUSEL ── -->
  <section class="carousel-section" id="screens">
    <div class="container">
     
  <div class="carousel-header">

    <div class="section-label reveal">
        {{ __('site.mobile_label') }}
    </div>

    <h2 class="section-title reveal reveal-delay-1">
        {{ __('site.mobile_title') }}<br>
        <em>{{ __('site.mobile_highlight') }}</em>
    </h2>

    <p class="section-sub reveal reveal-delay-2">
        {{ __('site.mobile_description') }}
    </p>

</div>

    </div>
    <div class="carousel-zoom">
      <button class="zoom-btn" id="zoomOut" aria-label="Zoom out">−</button>
      <div class="zoom-pips" id="zoomPips"></div>
      <button class="zoom-btn" id="zoomIn" aria-label="Zoom in">+</button>
    </div>

    <div class="carousel-stage" id="carouselStage">
      <div class="carousel-track" id="carouselTrack">

        <!-- Phone screens: 5 different screen designs + extras for looping -->
        <!-- We will render 7 cards and cycle positions -->

        <div class="phone-card" data-pos="left2" data-index="0">
          <div class="phone-shell">
            <div class="phone-screen">
              <img src="{{ asset('images/tm-622-screen-01.jpg') }}" alt="App screen 1" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy" />
            </div>
          </div>

        </div>

        <div class="phone-card" data-pos="left1" data-index="1">
          <div class="phone-shell">
            <div class="phone-screen">
              <img src="{{ asset('images/tm-622-screen-02.jpg') }}" alt="App screen 2" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy" />
            </div>
          </div>

        </div>

        <div class="phone-card" data-pos="center" data-index="2">
          <div class="phone-shell">
            <div class="phone-screen">
              <img src="{{ asset('images/tm-622-screen-03.jpg') }}" alt="App screen 3" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy" />
            </div>
          </div>

        </div>

        <div class="phone-card" data-pos="right1" data-index="3">
          <div class="phone-shell">
            <div class="phone-screen">
              <img src="{{ asset('images/tm-622-screen-04.jpg') }}" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy" />
            </div>
          </div>

        </div>

        <div class="phone-card" data-pos="right2" data-index="4">
          <div class="phone-shell">
            <div class="phone-screen">
              <img src="{{ asset('images/tm-622-screen-05.jpg') }}" alt="App screen 5" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy" />
            </div>
          </div>

        </div>

      </div>
    </div>

    <div style="display:flex;align-items:center;justify-content:center;gap:24px;width:100%;margin-top:48px;">
      <button class="carousel-btn" id="carouselPrev" aria-label="Previous screen">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      </button>
      <div class="carousel-dots" id="carouselDots"></div>
      <button class="carousel-btn" id="carouselNext" aria-label="Next screen">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </button>
    </div>
  </section>

  <!-- ── 4. FEATURES ── -->

<section class="features-section" id="features">
    <div class="container">

        <div class="features-header">
            <div class="section-label reveal">
                {{ __('site.features_label') }}
            </div>

            <h2 class="section-title reveal reveal-delay-1">
                {{ __('site.features_heading_start') }}
                <em>{{ __('site.features_heading_accent') }}</em><br>
                {{ __('site.features_heading_end') }}
            </h2>

            <p class="section-sub reveal reveal-delay-2">
                {{ __('site.features_description') }}
            </p>
        </div>

        <!-- Feature 1 -->
        <div class="feature-row">
            <div class="feature-content reveal">
                <div class="feature-number">
                    {{ __('site.feature_1_number') }}
                </div>

                <h3 class="feature-title">
                    {{ __('site.feature_1_title') }}
                </h3>

                <p class="feature-desc">
                    {{ __('site.feature_1_description') }}
                </p>

                <div class="feature-checklist">
                    <div class="feature-check">
                        <div class="check-icon">✓</div>
                        <span>{{ __('site.feature_1_point_1') }}</span>
                    </div>

                    <div class="feature-check">
                        <div class="check-icon">✓</div>
                        <span>{{ __('site.feature_1_point_2') }}</span>
                    </div>

                    <div class="feature-check">
                        <div class="check-icon">✓</div>
                        <span>{{ __('site.feature_1_point_3') }}</span>
                    </div>
                </div>
            </div>

            <div class="feature-visual reveal reveal-delay-1">
                <div class="feature-visual-inner">
                    <div class="fv-row">
                        <div class="fv-card">
                            <div class="fv-card-label">
                                {{ __('site.feature_1_monthly_revenue') }}
                            </div>
                            <div class="fv-card-val">$84.2k</div>
                            <div class="fv-card-bar">
                                <div class="fv-card-bar-fill" style="width:72%"></div>
                            </div>
                        </div>

                        <div class="fv-card">
                            <div class="fv-card-label">
                                {{ __('site.feature_1_active_users') }}
                            </div>
                            <div class="fv-card-val">12,481</div>
                            <div class="fv-card-bar">
                                <div class="fv-card-bar-fill" style="width:88%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="fv-card">
                        <div class="fv-card-label">
                            {{ __('site.feature_1_recent_activity') }}
                        </div>

                        <div class="fv-list" style="margin-top:8px">
                            <div class="fv-list-item">
                                <span class="fv-list-name">
                                    {{ __('site.feature_1_activity_1') }}
                                </span>
                                <span class="fv-pill green">
                                    {{ __('site.feature_1_activity_1_status') }}
                                </span>
                            </div>

                            <div class="fv-list-item">
                                <span class="fv-list-name">
                                    {{ __('site.feature_1_activity_2') }}
                                </span>
                                <span class="fv-pill blue">
                                    {{ __('site.feature_1_activity_2_status') }}
                                </span>
                            </div>

                            <div class="fv-list-item">
                                <span class="fv-list-name">
                                    {{ __('site.feature_1_activity_3') }}
                                </span>
                                <span class="fv-pill dim">
                                    {{ __('site.feature_1_activity_3_status') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feature 2 -->
        <div class="feature-row reverse">
            <div class="feature-content reveal">
                <div class="feature-number">
                    {{ __('site.feature_2_number') }}
                </div>

                <h3 class="feature-title">
                    {{ __('site.feature_2_title') }}<br>
                    <em>{{ __('site.feature_2_title_accent') }}</em>
                </h3>

                <p class="feature-desc">
                    {{ __('site.feature_2_description') }}
                </p>

                <div class="feature-checklist">
                    <div class="feature-check">
                        <div class="check-icon">✓</div>
                        <span>{{ __('site.feature_2_point_1') }}</span>
                    </div>

                    <div class="feature-check">
                        <div class="check-icon">✓</div>
                        <span>{{ __('site.feature_2_point_2') }}</span>
                    </div>

                    <div class="feature-check">
                        <div class="check-icon">✓</div>
                        <span>{{ __('site.feature_2_point_3') }}</span>
                    </div>
                </div>
            </div>

            <div class="feature-visual reveal reveal-delay-1">
                <div class="feature-visual-inner">
                    <div class="fv-card">
                        <div class="fv-card-label">
                            {{ __('site.feature_2_active_automations') }}
                        </div>

                        <div class="fv-list" style="margin-top:8px">
                            <div class="fv-list-item">
                                <span class="fv-list-name">
                                    {{ __('site.feature_2_flow_1') }}
                                </span>
                                <span class="fv-pill green">
                                    {{ __('site.feature_2_status_running') }}
                                </span>
                            </div>

                            <div class="fv-list-item">
                                <span class="fv-list-name">
                                    {{ __('site.feature_2_flow_2') }}
                                </span>
                                <span class="fv-pill green">
                                    {{ __('site.feature_2_status_running') }}
                                </span>
                            </div>

                            <div class="fv-list-item">
                                <span class="fv-list-name">
                                    {{ __('site.feature_2_flow_3') }}
                                </span>
                                <span class="fv-pill blue">
                                    {{ __('site.feature_2_status_active') }}
                                </span>
                            </div>

                            <div class="fv-list-item">
                                <span class="fv-list-name">
                                    {{ __('site.feature_2_flow_4') }}
                                </span>
                                <span class="fv-pill dim">
                                    {{ __('site.feature_2_status_paused') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="fv-row">
                        <div class="fv-card fv-wide">
                            <div class="fv-card-label">
                                {{ __('site.feature_2_hours_saved') }}
                            </div>
                            <div class="fv-card-val">148h</div>
                            <div class="fv-card-bar">
                                <div class="fv-card-bar-fill" style="width:91%"></div>
                            </div>
                        </div>

                        <div class="fv-card">
                            <div class="fv-card-label">
                                {{ __('site.feature_2_flows') }}
                            </div>
                            <div class="fv-card-val">24</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feature 3 -->
        <div class="feature-row">
            <div class="feature-content reveal">
                <div class="feature-number">
                    {{ __('site.feature_3_number') }}
                </div>

                <h3 class="feature-title">
                    {{ __('site.feature_3_title') }}<br>
                    {{ __('site.feature_3_title_link') }}
                    <em>{{ __('site.feature_3_title_accent') }}</em>
                </h3>

                <p class="feature-desc">
                    {{ __('site.feature_3_description') }}
                </p>

                <div class="feature-checklist">
                    <div class="feature-check">
                        <div class="check-icon">✓</div>
                        <span>{{ __('site.feature_3_point_1') }}</span>
                    </div>

                    <div class="feature-check">
                        <div class="check-icon">✓</div>
                        <span>{{ __('site.feature_3_point_2') }}</span>
                    </div>

                    <div class="feature-check">
                        <div class="check-icon">✓</div>
                        <span>{{ __('site.feature_3_point_3') }}</span>
                    </div>
                </div>
            </div>

            <div class="feature-visual reveal reveal-delay-1">
                <div class="feature-visual-inner">
                    <div class="fv-row">
                        <div class="fv-card fv-wide">
                            <div class="fv-card-label">
                                {{ __('site.feature_3_online_now') }}
                            </div>

                            <div style="display:flex;gap:-4px;margin-top:6px">
                                <div style="width:28px;height:28px;border-radius:50%;background:var(--accent);border:2px solid var(--surface);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff">A</div>
                                <div style="width:28px;height:28px;border-radius:50%;background:var(--accent-mid);border:2px solid var(--surface);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;margin-left:-6px">K</div>
                                <div style="width:28px;height:28px;border-radius:50%;background:#5A6B66;border:2px solid var(--surface);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;margin-left:-6px">M</div>
                                <div style="width:28px;height:28px;border-radius:50%;background:var(--bg-alt);border:2px solid var(--surface);display:flex;align-items:center;justify-content:center;font-size:9px;color:var(--text-2);margin-left:-6px">+5</div>
                            </div>
                        </div>

                        <div class="fv-card">
                            <div class="fv-card-label">
                                {{ __('site.feature_3_open_tasks') }}
                            </div>
                            <div class="fv-card-val">37</div>
                        </div>
                    </div>

                    <div class="fv-card">
                        <div class="fv-card-label">
                            {{ __('site.feature_3_recent_comments') }}
                        </div>

                        <div class="fv-list" style="margin-top:8px">
                            <div class="fv-list-item">
                                <span class="fv-list-name">
                                    {{ __('site.feature_3_comment_1') }}
                                </span>
                                <span class="fv-pill green">
                                    {{ __('site.feature_3_status_resolved') }}
                                </span>
                            </div>

                            <div class="fv-list-item">
                                <span class="fv-list-name">
                                    {{ __('site.feature_3_comment_2') }}
                                </span>
                                <span class="fv-pill blue">
                                    {{ __('site.feature_3_status_open') }}
                                </span>
                            </div>

                            <div class="fv-list-item">
                                <span class="fv-list-name">
                                    {{ __('site.feature_3_comment_3') }}
                                </span>
                                <span class="fv-pill green">
                                    {{ __('site.feature_3_status_done') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
   
  <!-- ── 6. STATS ── -->
  <section class="stats-section">
    <div class="container">
      <div class="stats-grid">
        <div class="stat-card reveal">
          <div class="stat-rule"></div>
          <div class="stat-value"><span class="stat-num" data-target="50">0</span><span class="stat-suffix">k+</span></div>
          <div class="stat-label">{{ __('site.stat_teams_label') }}</div>
          <div class="stat-sublabel">{{ __('site.stat_teams_sub') }}</div>
        </div>
        <div class="stat-card reveal reveal-delay-1">
          <div class="stat-rule"></div>
          <div class="stat-value"><span class="stat-num" data-target="34">0</span><span class="stat-suffix">%</span></div>
          <div class="stat-label">{{ __('site.stat_productivity_label') }}</div>
          <div class="stat-sublabel">{{ __('site.stat_productivity_sub') }}</div>
        </div>
        <div class="stat-card reveal reveal-delay-2">
          <div class="stat-rule"></div>
          <div class="stat-value"><span class="stat-num" data-target="99" data-decimal="9">0</span><span class="stat-suffix">%</span></div>
          <div class="stat-label">{{ __('site.stat_uptime_label') }}</div>
          <div class="stat-sublabel">{{ __('site.stat_uptime_sub') }}</div>
        </div>
        <div class="stat-card reveal reveal-delay-3">
          <div class="stat-rule"></div>
          <div class="stat-value"><span class="stat-num" data-target="18">0</span><span class="stat-suffix">h</span></div>
          <div class="stat-label">
            {{ __('site.stat_hours_label') }}
            </div>
          <div class="stat-sublabel"> 
                {{ __('site.stat_hours_sub') }}
                </div>
        </div>
      </div>
    </div>
  </section>

          <!-- ===============── 7. PRICING =================── -->

    <!-- PRICING SECTION -->

                      <!-- PRICING SECTION -->
<section class="pricing-section" id="pricing"
         data-locale="{{ app()->getLocale() }}">

    <div class="container">

                  <!-- Heading -->
        <div class="pricing-header">
            <div class="section-label reveal">
                {{ __('site.pricing_label') }}
            </div>

            <h2 class="section-title reveal reveal-delay-1">
                {{ __('site.pricing_heading_start') }}
                <em>{{ __('site.pricing_heading_accent') }}</em>
                {{ __('site.pricing_heading_end') }}
            </h2>

            <p class="section-sub reveal reveal-delay-2">
                {{ __('site.pricing_description') }}
            </p>
        </div>

                     <!-- Monthly / Annual Toggle -->
        <div class="pricing-toggle reveal">

            <span class="toggle-label active" id="monthlyLabel">
                {{ __('site.pricing_monthly') }}
            </span>

            <div class="toggle-switch"
                 id="pricingToggle"
                 role="switch"
                 aria-checked="false"
                 tabindex="0"
                 aria-label="{{ __('site.pricing_toggle_accessible') }}">
            </div>

            <span class="toggle-label" id="annualLabel">
                {{ __('site.pricing_annual') }}
            </span>

            <div class="toggle-badge">
                {{ __('site.pricing_save') }}
            </div>
        </div>

                <!-- الخطط متوفرةمن قاعدة البيانات -->
        <div class="pricing-grid">

            @foreach ($plans as $plan)

                <div
                    class="pricing-card {{ $plan->is_popular ? 'featured' : '' }} reveal {{ $loop->index === 1 ? 'reveal-delay-1' : ($loop->index === 2 ? 'reveal-delay-2' : '') }}"

                    data-monthly-price="{{ $plan->monthly_price }}"
                    data-annual-monthly-price="{{ $plan->annual_monthly_price }}"
                    data-annual-note-template="{{ __('site.pricing_billed_annually', ['total' => '__TOTAL__']) }}"
                >

                    @if ($plan->is_popular)
                        <div class="pricing-badge">
                            {{ __('site.pricing_most_popular') }}
                        </div>
                    @endif

                    <!-- ترجمة اسماء الخطط  -->
                    <div class="pricing-tier">
                        {{ $plan->name }}
                    </div>

                    <!-- الاسعار  -->
                    <div class="pricing-price">

                        <span class="price-currency">$</span>

                        <span class="price-amount">
                            {{ (float) $plan->monthly_price }}
                        </span>

                        <span class="price-period">
                            {{ __('site.pricing_period') }}
                        </span>

                    </div>

                    <!-- ترجمة ملاحظة الفوترة السنوية -->
                    <div class="price-annual-note">
                        &nbsp;
                    </div>

                    <!-- ترجمة الوصف -->
                    <p class="pricing-desc">
                        {{ $plan->description }}
                    </p>

                    <div class="pricing-divider"></div>

                             <!-- ترجمة الميزات  -->
                    <div class="pricing-features">

                        @foreach ($plan->features ?? [] as $feature)

                            <div class="pricing-feature">
                                <div class="pricing-check">✓</div>

                                <span>{{ $feature }}</span>
                            </div>

                        @endforeach

                    </div>

                    <!-- تشغيل الزر -->
                    <a href="#" class="pricing-cta">
                        @if ($plan->slug === 'enterprise')
                            {{ __('site.pricing_contact_sales') }}
                        @else
                            {{ __('site.start_trial') }}
                        @endif
                    </a>

                </div>

            @endforeach

        </div>

    </div>

</section>

  

  <!-- ── 8. TESTIMONIALS ── -->
  
<!-- TESTIMONIALS -->
<section class="testimonials-section" id="testimonials">
    <div class="container">

        <div class="testimonials-header">

            <div class="section-label reveal">
                {{ __('site.testimonials_label') }}
            </div>

            <h2 class="section-title reveal reveal-delay-1">
                {{ __('site.testimonials_heading_start') }}
                <em>{{ __('site.testimonials_heading_accent') }}</em>
                {{ __('site.testimonials_heading_end') }}
            </h2>

            <p class="section-sub reveal reveal-delay-2">
                {{ __('site.testimonials_description') }}
            </p>

        </div>

        <div class="testimonials-grid">

            <!-- Review 1 -->
            <div class="testimonial-card tall reveal">
                <div class="testimonial-stars">
                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                </div>

                <p class="testimonial-quote">
                    "{{ __('site.testimonial_1_quote') }}"
                </p>

                <div class="testimonial-author">
                    <div class="author-avatar">SL</div>
                    <div>
                        <div class="author-name">
                            {{ __('site.testimonial_1_name') }}
                        </div>
                        <div class="author-role">
                            {{ __('site.testimonial_1_role') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="testimonial-card reveal reveal-delay-1">
                <div class="testimonial-stars">
                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                </div>

                <p class="testimonial-quote">
                    "{{ __('site.testimonial_2_quote') }}"
                </p>

                <div class="testimonial-author">
                    <div class="author-avatar">MR</div>
                    <div>
                        <div class="author-name">
                            {{ __('site.testimonial_2_name') }}
                        </div>
                        <div class="author-role">
                            {{ __('site.testimonial_2_role') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="testimonial-card reveal reveal-delay-2">
                <div class="testimonial-stars">
                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                </div>

                <p class="testimonial-quote">
                    "{{ __('site.testimonial_3_quote') }}"
                </p>

                <div class="testimonial-author">
                    <div class="author-avatar">PK</div>
                    <div>
                        <div class="author-name">
                            {{ __('site.testimonial_3_name') }}
                        </div>
                        <div class="author-role">
                            {{ __('site.testimonial_3_role') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 4 -->
            <div class="testimonial-card reveal reveal-delay-1">
                <div class="testimonial-stars">
                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                </div>

                <p class="testimonial-quote">
                    "{{ __('site.testimonial_4_quote') }}"
                </p>

                <div class="testimonial-author">
                    <div class="author-avatar">TW</div>
                    <div>
                        <div class="author-name">
                            {{ __('site.testimonial_4_name') }}
                        </div>
                        <div class="author-role">
                            {{ __('site.testimonial_4_role') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 5 -->
            <div class="testimonial-card reveal reveal-delay-2">
                <div class="testimonial-stars">
                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                </div>

                <p class="testimonial-quote">
                    "{{ __('site.testimonial_5_quote') }}"
                </p>

                <div class="testimonial-author">
                    <div class="author-avatar">AN</div>
                    <div>
                        <div class="author-name">
                            {{ __('site.testimonial_5_name') }}
                        </div>
                        <div class="author-role">
                            {{ __('site.testimonial_5_role') }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


  <!-- ── 9. INTEGRATIONS ── -->

<!-- INTEGRATIONS -->
<section class="integrations-section" id="integrations">
    <div class="container">

        <div class="integrations-header">

            <div class="section-label reveal">
                {{ __('site.integrations_label') }}
            </div>

            <h2 class="section-title reveal reveal-delay-1">
                {{ __('site.integrations_heading_start') }}<br>
                <em>{{ __('site.integrations_heading_accent') }}</em>
            </h2>

            <p class="section-sub reveal reveal-delay-2">
                {{ __('site.integrations_description') }}
            </p>

        </div>

        
<div class="integrations-grid">

    @php
        $integrations = [
            'slack',
            'google_sheets',
            'google_drive',
            'zapier',
            'stripe',
            'github',
            'notion',
            'mailchimp',
            'hubspot',
            'airtable',
            'intercom',
            'salesforce',
            'figma',
            'linear',
            'jira',
            'webflow',
        ];
    @endphp

    @foreach ($integrations as $integration)

        <div class="integration-tile reveal {{ ($loop->index % 4) === 0 ? '' : 'reveal-delay-' . ($loop->index % 4) }}">

            <div class="integration-name">
                {{ __('site.integration_' . $integration) }}
            </div>

        </div>

    @endforeach

</div>


    </div>
</section>


  <!-- ── 10. FAQ ── -->
  
<!-- FAQ SECTION -->
<section class="faq-section" id="faq">
    <div class="container">

        <div class="faq-inner">

            <!-- FAQ Heading -->
            <div class="faq-sidebar reveal">

                <div class="section-label">
                    {{ __('site.faq_label') }}
                </div>

                <h2 class="section-title">
                    {{ __('site.faq_heading_start') }}<br>
                    <em>{{ __('site.faq_heading_accent') }}</em>
                </h2>

                <p class="section-sub">
                    {{ __('site.faq_description') }}
                </p>

                <!-- Expand / Collapse All -->
                <button
                    class="faq-toggle-all"
                    id="faqToggleAll"
                    data-expand-label="{{ __('site.faq_expand_all') }}"
                    data-collapse-label="{{ __('site.faq_collapse_all') }}"
                >
                    <span id="faqToggleIcon">+</span>
                    {{ __('site.faq_expand_all') }}
                </button>

            </div>

            <!-- FAQ Questions -->
           
            <div class="faq-list reveal reveal-delay-1" id="faqList">
                @foreach ($faqs as $faq)
                    <div class="faq-item">
                        <div class="faq-question" tabindex="0" role="button" aria-expanded="false">
                            {{ $faq->question }}
                            <div class="faq-icon">+</div>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>


        </div>

    </div>
</section>


  <!-- ── 11. CTA BANNER ── -->

<!-- CTA SECTION -->
<section class="cta-section">
    <div class="container">

        <div class="cta-inner reveal">

            <div class="cta-content">

                <div class="cta-label">
                    {{ __('site.cta_label') }}
                </div>

                <h2 class="cta-title">
                    {{ __('site.cta_title') }}<br>
                    <em>{{ __('site.cta_highlight') }}</em>
                </h2>

                <p class="cta-sub">
                    {{ __('site.cta_description') }}
                </p>

            </div>

            <div class="cta-actions">

                <a href="#" class="btn-cta-primary">
                    {{ __('site.start_trial') }}
                    <span>→</span>
                </a>

                <a href="#" class="btn-cta-ghost">
                    {{ __('site.cta_schedule_demo') }}
                </a>

            </div>

        </div>

    </div>
</section>


  <!-- ── 12. FOOTER ── -->
  

<!-- FOOTER -->
<footer class="footer">
    <div class="container">

        <div class="footer-grid">

            <!-- Brand -->
            <div class="footer-brand">

                <a href="#"
                   class="nav-logo">
                    clear<span style="color:var(--accent-light)">wave</span>
                </a>

                <p class="footer-brand-desc">
                    {{ __('site.footer_brand_description') }}
                </p>

                <!-- Social Media -->
                <div class="footer-socials">

                    <a href="#"
                       class="social-btn"
                       aria-label="{{ __('site.footer_twitter') }}">
                        <svg width="14" height="14"
                             viewBox="0 0 24 24"
                             fill="currentColor">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </a>

                    <a href="#"
                       class="social-btn"
                       aria-label="{{ __('site.footer_linkedin') }}">
                        <svg width="14" height="14"
                             viewBox="0 0 24 24"
                             fill="currentColor">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </a>

                    <a href="#"
                       class="social-btn"
                       aria-label="{{ __('site.footer_youtube') }}">
                        <svg width="15" height="15"
                             viewBox="0 0 24 24"
                             fill="currentColor">
                            <path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </a>

                    <a href="#"
                       class="social-btn"
                       aria-label="{{ __('site.footer_tiktok') }}">
                        <svg width="13" height="13"
                             viewBox="0 0 24 24"
                             fill="currentColor">
                            <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                        </svg>
                    </a>

                </div>
            </div>

            <!-- Product -->
            <div>
                <div class="footer-col-label">
                    {{ __('site.footer_product') }}
                </div>

                <div class="footer-links">
                    <a href="#features">
                        {{ __('site.footer_features') }}
                    </a>

                    <a href="#screens">
                        {{ __('site.footer_mobile_app') }}
                    </a>

                    <a href="#pricing">
                        {{ __('site.footer_pricing') }}
                    </a>

                    <a href="#integrations">
                        {{ __('site.footer_integrations') }}
                    </a>

                    <a href="#">
                        {{ __('site.footer_changelog') }}
                    </a>
                </div>
            </div>

            <!-- Company -->
            <div>
                <div class="footer-col-label">
                    {{ __('site.footer_company') }}
                </div>

                <div class="footer-links">
                    <a href="#">
                        {{ __('site.footer_about') }}
                    </a>

                    <a href="#">
                        {{ __('site.footer_blog') }}
                    </a>

                    <a href="#">
                        {{ __('site.footer_careers') }}
                    </a>

                    <a href="#">
                        {{ __('site.footer_press_kit') }}
                    </a>

                    <a href="#">
                        {{ __('site.footer_status') }}
                    </a>
                </div>
            </div>

            <!-- Support -->
            <div>
                <div class="footer-col-label">
                    {{ __('site.footer_support') }}
                </div>

                <div class="footer-links">
                    <a href="#">
                        {{ __('site.footer_help_center') }}
                    </a>

                    <a href="#">
                        {{ __('site.footer_documentation') }}
                    </a>

                    <a href="#">
                        {{ __('site.footer_security') }}
                    </a>

                    <a href="#">
                        {{ __('site.footer_contact') }}
                    </a>

                    <a href="#">
                        {{ __('site.footer_community') }}
                    </a>
                </div>
            </div>

        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">

            <div class="footer-copy">
                {{ __('site.footer_copyright') }}

                <a rel="nofollow"
                   href="https://templatemo.com"
                   target="_blank">
                    TemplateMo
                </a>
            </div>

            <div class="footer-legal">

                <a href="#">
                    {{ __('site.footer_privacy') }}
                </a>

                <a href="#">
                    {{ __('site.footer_terms') }}
                </a>

                <a href="#">
                    {{ __('site.footer_cookies') }}
                </a>

            </div>

        </div>

    </div>
</footer>

  <script src="{{ asset('js/templatemo-622-clearwave.js') }}"></script>

@if (app()->getLocale() === 'ar')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const arabicDigits = '٠١٢٣٤٥٦٧٨٩';

    function convertText(node) {
        if (node.nodeType !== Node.TEXT_NODE) return;

        if (node.parentElement?.closest('script, style, textarea, code')) {
            return;
        }

        const original = node.nodeValue;

        const translated = original
            .replace(/[0-9]/g, digit => arabicDigits[Number(digit)])
            .replace(/([٠-٩])\.([٠-٩])/g, '$1٫$2')
            .replace(/%/g, '٪');

        if (original !== translated) {
            node.nodeValue = translated;
        }
    }

    function convertSection(element) {
        const walker = document.createTreeWalker(
            element,
            NodeFilter.SHOW_TEXT
        );

        let node;
        while ((node = walker.nextNode())) {
            convertText(node);
        }
    }

    convertSection(document.body);

    const observer = new MutationObserver(mutations => {
        mutations.forEach(mutation => {
            if (mutation.type === 'characterData') {
                convertText(mutation.target);
            } else {
                mutation.addedNodes.forEach(node => {
                    if (node.nodeType === Node.TEXT_NODE) {
                        convertText(node);
                    } else if (node.nodeType === Node.ELEMENT_NODE) {
                        convertSection(node);
                    }
                });
            }
        });
    });

    observer.observe(document.body, {
        childList: true,
        characterData: true,
        subtree: true
    });
});
</script>
@endif

</body>
</html>
