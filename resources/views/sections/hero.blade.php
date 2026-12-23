{{-- ===== HERO SECTION ===== --}}
@php
    $c = $content ?? collect();
    $heroTitle = $c->get('title')->content_value ?? __('sections.hero.title');
    $heroSubtitle = $c->get('subtitle')->content_value ?? __('sections.hero.subtitle');
    $heroDesc = $c->get('description')->content_value ?? __('sections.hero.description');
    $badgeText = $c->get('badge_text')->content_value ?? __('sections.hero.badge');
    $ctaText = $c->get('cta_text')->content_value ?? __('sections.hero.cta');
    $ctaUrl = $c->get('cta_url')->content_value ?? '/client/register';
    $stat1Icon = $c->get('stat_1_icon')->content_value ?? 'ri-shield-user-line';
    $stat1Text = $c->get('stat_1_text')->content_value ?? __('sections.hero.stat_1');
    $stat2Icon = $c->get('stat_2_icon')->content_value ?? 'ri-speed-line';
    $stat2Text = $c->get('stat_2_text')->content_value ?? __('sections.hero.stat_2');
    $callout1Icon = $c->get('callout_1_icon')->content_value ?? 'ri-gift-line';
    $callout1Text = $c->get('callout_1_text')->content_value ?? __('sections.hero.callout_1');
    $callout2Icon = $c->get('callout_2_icon')->content_value ?? 'ri-lock-line';
    $callout2Text = $c->get('callout_2_text')->content_value ?? __('sections.hero.callout_2');
@endphp
<section class="hero">
    <div class="hero__orb hero__orb--1"></div>
    <div class="hero__orb hero__orb--2"></div>
    <div class="hero__orb hero__orb--3"></div>
    <div class="container">
        <div class="hero__inner">
            <div>
                <div class="hero__badge"><i class="ri-shield-check-line"></i> {{ $badgeText }}</div>
                {{-- The headline is the one string on this page allowed to
                     carry markup: the Turkish and English values both wrap
                     their second half in <span> for the accent colour that
                     .hero__title span sets. It reaches here from the site
                     content editor or from sections.hero.title, and both of
                     those are operator-writable, so it goes through the same
                     allow-list the public guide pages use rather than through
                     a raw echo. See App\Support\InlineMarkup. --}}
                <h1 class="hero__title">{{ inline_markup($heroTitle) }}</h1>
                <p class="hero__title-sub">{{ $heroSubtitle }}</p>
                <p class="hero__desc">{{ $heroDesc }}</p>
                <div class="hero__stats">
                    <div class="hero__stat"><i class="{{ $stat1Icon }}"></i> {{ $stat1Text }}</div>
                    <div class="hero__stat"><i class="{{ $stat2Icon }}"></i> {{ $stat2Text }}</div>
                </div>
                <a href="{{ $ctaUrl }}" class="btn-accent" style="font-size: 16px; padding: 16px 36px;">
                    {{ $ctaText }} <i class="ri-arrow-right-line"></i>
                </a>
            </div>
            <div class="hero__visual">
                <div class="hero__mockup" aria-hidden="true">
                    <div class="hero__mockup-bar">
                        <span class="hero__mockup-dots"><i></i><i></i><i></i></span>
                        <span class="hero__mockup-url"><i class="ri-lock-2-line"></i> panel.centsfy.com</span>
                        <span class="hero__mockup-live"><i class="ri-circle-fill"></i> LIVE</span>
                    </div>
                    <div class="hero__mockup-body">
                        <div class="hero__mockup-head">
                            <div>
                                <div class="hero__mockup-kicker">SYSTEM STATUS</div>
                                <div class="hero__mockup-title">node-eu-01 · NVMe</div>
                            </div>
                            <div class="hero__mockup-uptime">
                                <span class="hero__mockup-uptime-value">99.99%</span>
                                <span class="hero__mockup-uptime-label">UPTIME</span>
                            </div>
                        </div>
                        <div class="hero__mockup-chart">
                            <span style="--h:34%"></span><span style="--h:48%"></span><span style="--h:42%"></span><span style="--h:66%"></span><span style="--h:58%"></span><span style="--h:78%"></span><span style="--h:70%"></span><span style="--h:88%"></span><span style="--h:76%"></span><span style="--h:94%"></span><span style="--h:82%"></span><span style="--h:100%"></span>
                        </div>
                        <div class="hero__mockup-rows">
                            <div class="hero__mockup-row">
                                <span class="hero__mockup-ico"><i class="ri-hard-drive-2-line"></i></span>
                                <div class="hero__mockup-rowtext"><strong>NVMe Storage</strong><span>1.2 TB / 2 TB</span></div>
                                <em>62%</em>
                            </div>
                            <div class="hero__mockup-row">
                                <span class="hero__mockup-ico hero__mockup-ico--violet"><i class="ri-cpu-line"></i></span>
                                <div class="hero__mockup-rowtext"><strong>CPU Load</strong><span>8 vCPU · 16 GB RAM</span></div>
                                <em>18%</em>
                            </div>
                            <div class="hero__mockup-row">
                                <span class="hero__mockup-ico hero__mockup-ico--green"><i class="ri-shield-check-line"></i></span>
                                <div class="hero__mockup-rowtext"><strong>Free SSL</strong><span>Auto-renewed</span></div>
                                <em class="ok">Active</em>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hero__callout hero__callout--1">
                    <i class="{{ $callout1Icon }}"></i> {{ $callout1Text }}
                </div>
                <div class="hero__callout hero__callout--2">
                    <i class="{{ $callout2Icon }}"></i> {{ $callout2Text }}
                </div>
            </div>
        </div>
    </div>
</section>
