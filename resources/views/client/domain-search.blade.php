@extends("client.layouts.app")
@section("title", __("client.domain_search.title"))

@section("styles")
<style>
.ds-page{--ds-navy:#0b1533;--ds-blue:#2563eb;--ds-ink:var(--text);--ds-muted:var(--muted);--ds-line:var(--border);--ds-surface:var(--card);--ds-soft:var(--bg);--ds-link:var(--primary);--ds-soft-blue:#eff6ff;--ds-ok:#059669;--ds-ok-bg:#ecfdf5;--ds-ok-line:#a7f3d0;--ds-bad:#dc2626;--ds-bad-bg:#fef2f2;--ds-bad-line:#fecaca;--ds-warn:#d97706;--ds-warn-bg:#fffbeb;--ds-warn-line:#fde68a;--ds-shadow:0 1px 2px rgba(15,23,42,.05),0 14px 34px -18px rgba(15,23,42,.22);max-width:1180px;margin:0 auto}
:root[data-theme="dark"] .ds-page{--ds-soft:#0f172a;--ds-soft-blue:rgba(59,130,246,.14);--ds-link:#93c5fd;--ds-ok:#34d399;--ds-ok-bg:rgba(16,185,129,.12);--ds-ok-line:rgba(52,211,153,.28);--ds-bad:#f87171;--ds-bad-bg:rgba(239,68,68,.12);--ds-bad-line:rgba(248,113,113,.3);--ds-warn:#fbbf24;--ds-warn-bg:rgba(245,158,11,.12);--ds-warn-line:rgba(251,191,36,.28);--ds-shadow:0 1px 2px rgba(0,0,0,.3),0 18px 40px -20px rgba(0,0,0,.7)}
.ds-page *{box-sizing:border-box}

.ds-hero{position:relative;overflow:hidden;border-radius:26px;padding:48px 44px 42px;margin-bottom:28px;color:#fff;background:radial-gradient(760px 360px at 90% -12%,rgba(45,212,191,.34),transparent 62%),radial-gradient(700px 360px at 2% 112%,rgba(59,130,246,.4),transparent 66%),linear-gradient(135deg,#071021 0%,#0d1f45 55%,#102a56 100%)}
.ds-hero::before{content:"";position:absolute;inset:0;pointer-events:none;background-image:linear-gradient(rgba(255,255,255,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.045) 1px,transparent 1px);background-size:48px 48px;mask-image:radial-gradient(ellipse 85% 85% at 50% 40%,#000 25%,transparent 100%);-webkit-mask-image:radial-gradient(ellipse 85% 85% at 50% 40%,#000 25%,transparent 100%)}
.ds-hero__inner{position:relative;z-index:1;max-width:900px;margin:0 auto;text-align:center}
.ds-eyebrow{display:inline-flex;align-items:center;gap:8px;padding:7px 14px;margin-bottom:18px;border:1px solid rgba(94,234,212,.3);border-radius:999px;background:rgba(16,185,129,.13);color:#99f6e4;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
.ds-eyebrow::before{content:"";width:6px;height:6px;border-radius:50%;background:#5eead4;box-shadow:0 0 10px rgba(94,234,212,.9)}
.ds-hero h1{margin:0 0 12px;font-size:clamp(34px,4.4vw,50px);font-weight:800;line-height:1.06;letter-spacing:-1.5px;color:#fff}
.ds-hero p{max-width:620px;margin:0 auto 30px;font-size:clamp(14px,1.5vw,17px);line-height:1.6;color:rgba(226,232,240,.76)}

.ds-search{display:grid;grid-template-columns:minmax(0,1fr) 116px 142px;gap:7px;padding:7px;margin:0;border-radius:18px;background:rgba(255,255,255,.98);box-shadow:0 24px 60px -22px rgba(2,6,23,.75),0 0 0 1px rgba(255,255,255,.35)}
.ds-search__main{display:flex;align-items:center;gap:10px;min-width:0;padding:0 14px;border-radius:12px;background:#f8fafc}
.ds-search__main svg{flex-shrink:0;color:#64748b}
.ds-search__main input{flex:1;min-width:0;height:52px;border:0;outline:0;background:transparent;color:#0f172a;font-family:inherit;font-size:16px;font-weight:500}
.ds-search__main input::placeholder{color:#94a3b8;font-weight:400}
.ds-search__main:focus-within{box-shadow:0 0 0 2px rgba(37,99,235,.35)}
.ds-search__tld{position:relative;display:flex;align-items:center}
.ds-search__tld select{width:100%;height:52px;padding:0 30px 0 14px;border:0;border-radius:12px;outline:0;background:#eef2f7;color:#0f172a;font-family:inherit;font-size:15px;font-weight:700;cursor:pointer;appearance:none;-webkit-appearance:none}
.ds-search__tld svg{position:absolute;right:11px;pointer-events:none;color:#475569}
.ds-search__btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;height:52px;padding:0 18px;border:0;border-radius:12px;background:linear-gradient(135deg,#5eead4,#2dd4bf);color:#052e2b;font-family:inherit;font-size:14px;font-weight:800;cursor:pointer;transition:transform .15s,filter .15s}
.ds-search__btn:hover{transform:translateY(-1px);filter:brightness(1.05)}
.ds-search__btn:active{transform:translateY(0)}
.ds-search__btn svg{flex-shrink:0}

.ds-result{display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap;padding:22px 24px;margin-bottom:26px;border:1px solid var(--ds-line);border-left:4px solid var(--ds-ok);border-radius:18px;background:var(--ds-surface);box-shadow:var(--ds-shadow)}
.ds-result--bad{border-left-color:var(--ds-bad)}
.ds-result--warn{border-left-color:var(--ds-warn)}
.ds-result__main{display:flex;align-items:center;gap:14px;min-width:0}
.ds-result__icon{display:grid;place-items:center;width:46px;height:46px;flex-shrink:0;border-radius:14px;background:var(--ds-ok-bg);color:var(--ds-ok)}
.ds-result--bad .ds-result__icon{background:var(--ds-bad-bg);color:var(--ds-bad)}
.ds-result--warn .ds-result__icon{background:var(--ds-warn-bg);color:var(--ds-warn)}
.ds-result__label{margin-bottom:2px;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--ds-muted)}
.ds-result__domain{font-size:clamp(22px,3vw,30px);font-weight:800;line-height:1.15;letter-spacing:-.7px;color:var(--ds-ink);overflow-wrap:anywhere}
.ds-result__state{display:inline-flex;align-items:center;gap:6px;margin-top:6px;font-size:13px;font-weight:700;color:var(--ds-ok)}
.ds-result--bad .ds-result__state{color:var(--ds-bad)}
.ds-result--warn .ds-result__state{color:var(--ds-warn)}
.ds-result__side{display:flex;align-items:center;gap:20px;flex-wrap:wrap}
.ds-result__price{text-align:right}
.ds-result__amount{font-size:30px;font-weight:800;line-height:1.1;letter-spacing:-1px;color:var(--ds-ink)}
.ds-result__amount small{margin-left:2px;font-size:13px;font-weight:500;letter-spacing:0;color:var(--ds-muted)}
.ds-result__meta{margin-top:5px;font-size:12px;line-height:1.55;color:var(--ds-muted)}
.ds-result__meta span{display:inline-block;margin-left:8px}
.ds-result__meta span:first-child{margin-left:0}
.ds-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:44px;padding:11px 20px;border:0;border-radius:12px;background:var(--ds-blue);color:#fff;font-family:inherit;font-size:14px;font-weight:700;text-decoration:none;cursor:pointer;box-shadow:0 10px 24px -12px rgba(37,99,235,.7);transition:transform .15s,filter .15s}
.ds-btn:hover{transform:translateY(-1px);filter:brightness(1.08);color:#fff}
.ds-btn--soft{background:var(--ds-soft-blue);color:var(--ds-link);box-shadow:none}
.ds-btn--soft:hover{color:var(--ds-link);filter:none;background:var(--ds-soft-blue)}

.ds-section-head{display:flex;align-items:end;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.ds-section-head h2{margin:0;font-size:20px;font-weight:800;letter-spacing:-.4px;color:var(--ds-ink)}
.ds-alt-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:12px;margin-bottom:30px}
.ds-alt{display:flex;flex-direction:column;gap:14px;padding:16px;border:1px solid var(--ds-line);border-radius:16px;background:var(--ds-surface);box-shadow:var(--ds-shadow);transition:transform .15s,border-color .15s}
.ds-alt:hover{transform:translateY(-2px);border-color:var(--ds-ok-line)}
.ds-alt--bad:hover{border-color:var(--ds-bad-line)}
.ds-alt__top{display:flex;align-items:center;gap:11px;min-width:0}
.ds-alt__icon{display:grid;place-items:center;width:34px;height:34px;flex-shrink:0;border-radius:11px;background:var(--ds-ok-bg);color:var(--ds-ok)}
.ds-alt--bad .ds-alt__icon{background:var(--ds-bad-bg);color:var(--ds-bad)}
.ds-alt--warn .ds-alt__icon{background:var(--ds-warn-bg);color:var(--ds-warn)}
.ds-alt__domain{font-size:15px;font-weight:700;color:var(--ds-ink);overflow-wrap:anywhere}
.ds-alt__state{font-size:12px;font-weight:700;color:var(--ds-ok)}
.ds-alt--bad .ds-alt__state{color:var(--ds-bad)}
.ds-alt--warn .ds-alt__state{color:var(--ds-warn)}
.ds-alt__bottom{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:auto;padding-top:12px;border-top:1px solid var(--ds-line)}
.ds-alt__price{font-size:19px;font-weight:800;letter-spacing:-.4px;color:var(--ds-ink)}
.ds-alt__price small{margin-left:1px;font-size:11px;font-weight:500;letter-spacing:0;color:var(--ds-muted)}
.ds-alt__btn{padding:7px 14px;border:0;border-radius:9px;background:var(--ds-blue);color:#fff;font-family:inherit;font-size:12px;font-weight:700;cursor:pointer;transition:filter .15s}
.ds-alt__btn:hover{filter:brightness(1.08)}
.ds-alt__na{font-size:12px;font-weight:600;color:var(--ds-muted)}

.ds-panel{margin-bottom:24px;border:1px solid var(--ds-line);border-radius:20px;background:var(--ds-surface);box-shadow:var(--ds-shadow);overflow:hidden}
.ds-panel__head{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;padding:22px 24px;border-bottom:1px solid var(--ds-line)}
.ds-panel__head h2{margin:0 0 3px;font-size:21px;font-weight:800;letter-spacing:-.5px;color:var(--ds-ink)}
.ds-panel__head p{margin:0;font-size:13px;color:var(--ds-muted)}
.ds-filter{position:relative;display:flex;align-items:center;min-width:220px}
.ds-filter svg{position:absolute;left:12px;color:var(--ds-muted);pointer-events:none}
.ds-filter input{width:100%;height:38px;padding:0 12px 0 35px;border:1px solid var(--ds-line);border-radius:10px;outline:0;background:var(--ds-soft);color:var(--ds-ink);font-family:inherit;font-size:13px}
.ds-filter input:focus{border-color:var(--ds-blue);box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.ds-tabs{display:flex;flex-wrap:wrap;gap:8px;padding:14px 24px;border-bottom:1px solid var(--ds-line)}
.ds-tab{display:inline-flex;align-items:center;gap:7px;padding:7px 13px;border:1px solid var(--ds-line);border-radius:999px;background:transparent;color:var(--ds-muted);font-family:inherit;font-size:12.5px;font-weight:700;cursor:pointer;transition:all .15s}
.ds-tab:hover{border-color:var(--ds-blue);color:var(--ds-link)}
.ds-tab.is-active{border-color:var(--ds-blue);background:var(--ds-blue);color:#fff;box-shadow:0 8px 18px -10px rgba(37,99,235,.8)}
.ds-tab__count{display:inline-grid;place-items:center;min-width:19px;height:19px;padding:0 5px;border-radius:999px;background:rgba(100,116,139,.12);font-size:10.5px;font-weight:800;line-height:1}
.ds-tab.is-active .ds-tab__count{background:rgba(255,255,255,.2)}

.ds-table-wrap{width:100%;overflow-x:auto}
.ds-table{width:100%;min-width:840px;border-collapse:collapse;text-align:left}
.ds-table th{padding:12px 18px;border-bottom:1px solid var(--ds-line);background:var(--ds-soft);color:var(--ds-muted);font-size:10.5px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap}
.ds-table th:not(:first-child){text-align:center}
.ds-table th:last-child{text-align:right}
.ds-table td{padding:14px 18px;border-bottom:1px solid var(--ds-line);color:var(--ds-ink);font-size:13.5px;vertical-align:middle}
.ds-table tbody tr:last-child td{border-bottom:0}
.ds-row{transition:background .12s}
.ds-row:hover{background:var(--ds-soft-blue)}
.ds-ext__badge{display:inline-flex;align-items:center;padding:5px 10px;border-radius:8px;background:var(--ds-soft-blue);color:var(--ds-link);font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:14px;font-weight:800}
.ds-mini{display:inline-flex;margin-left:6px;padding:2px 7px;border-radius:999px;background:var(--ds-ok-bg);color:var(--ds-ok);font-size:10px;font-weight:800;letter-spacing:.04em;text-transform:uppercase}
.ds-num{text-align:center;font-variant-numeric:tabular-nums;white-space:nowrap}
.ds-num--strong{font-size:14.5px;font-weight:800}
.ds-num small{margin-left:1px;font-size:11px;font-weight:500;color:var(--ds-muted)}
.ds-dim{color:var(--ds-muted)}
.ds-badge-bad{display:inline-flex;align-items:center;padding:3px 8px;border:1px solid var(--ds-line);border-radius:999px;background:var(--ds-soft);color:var(--ds-muted);font-size:10.5px;font-weight:600;white-space:nowrap}
.ds-row[hidden]{display:none!important}
.ds-action{text-align:right}
.ds-row-btn{display:inline-flex;align-items:center;gap:5px;padding:6px 11px;border:1px solid transparent;border-radius:9px;background:var(--ds-soft-blue);color:var(--ds-link);font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;transition:all .15s}
.ds-row-btn:hover{border-color:var(--ds-link);color:var(--ds-link);text-decoration:none}
.ds-empty{padding:46px 20px;text-align:center;color:var(--ds-muted);font-size:13.5px}

.ds-info-grid{display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.4fr);gap:16px}
.ds-card{padding:20px 22px;border:1px solid var(--ds-line);border-radius:16px;background:var(--ds-surface);box-shadow:var(--ds-shadow)}
.ds-card p{margin:0;font-size:13px;line-height:1.75;color:var(--ds-muted)}
.ds-card p strong{color:var(--ds-ink)}
.ds-card a{color:var(--ds-link);font-weight:600;text-decoration:none}
.ds-card a:hover{text-decoration:underline}
.ds-card h3{margin:0 0 10px;font-size:14px;font-weight:800;color:var(--ds-ink)}
.ds-card ul{margin:0;padding:0;list-style:none;display:grid;gap:8px}
.ds-card li{position:relative;padding-left:16px;font-size:12.5px;line-height:1.65;color:var(--ds-muted)}
.ds-card li::before{content:"";position:absolute;left:0;top:7px;width:6px;height:6px;border-radius:50%;background:var(--ds-blue);opacity:.65}
.ds-card li strong{color:var(--ds-ink)}

@media(max-width:900px){
.ds-info-grid{grid-template-columns:minmax(0,1fr)}
}
@media(max-width:720px){
.ds-hero{padding:32px 18px 26px;border-radius:20px;margin-bottom:22px}
.ds-search{grid-template-columns:minmax(0,1fr) 122px;border-radius:16px}
.ds-search__main{grid-column:1/-1}
.ds-search__tld,.ds-search__btn{height:48px}
.ds-search__tld select,.ds-search__btn{height:48px}
.ds-result{align-items:flex-start;padding:18px;border-radius:16px}
.ds-result__side{width:100%;justify-content:space-between;padding-top:16px;border-top:1px solid var(--ds-line)}
.ds-result__price{text-align:left}
.ds-panel{border-radius:16px}
.ds-panel__head{padding:18px;align-items:flex-start}
.ds-filter{width:100%}
.ds-tabs{padding:12px 18px}
.ds-card{padding:17px}
}
@media(max-width:480px){
.ds-result__side{align-items:flex-start;flex-direction:column}
.ds-result__side .ds-btn{width:100%}
.ds-search{grid-template-columns:minmax(0,1fr)}
.ds-search__btn{width:100%}
}
</style>
@endsection

@section("content")
@php
    $categoryLabels = [
        "popular" => __("client.domain_pricing.popular"),
        "generic" => __("client.domain_pricing.generic"),
        "local" => __("client.domain_pricing.local_tlds"),
        "country" => __("client.domain_pricing.country_tab"),
        "new" => __("client.domain_pricing.new_tlds"),
    ];
    $categoryCounts = ["all" => $tlds->count()];
    foreach ($categoryLabels as $categoryKey => $categoryLabel) {
        $categoryCounts[$categoryKey] = $categoryKey === "popular"
            ? $tlds->where("is_popular", true)->count()
            : $tlds->where("category", $categoryKey)->count();
    }
    $visibleCategories = ["all" => __("client.domain_pricing.all")];
    foreach ($categoryLabels as $categoryKey => $categoryLabel) {
        if (($categoryCounts[$categoryKey] ?? 0) > 0) {
            $visibleCategories[$categoryKey] = $categoryLabel;
        }
    }
    $meaningfulCategories = array_filter($visibleCategories, fn ($label, $key) => $key !== "all" && ($categoryCounts[$key] ?? 0) < ($categoryCounts["all"] ?? 0), ARRAY_FILTER_USE_BOTH);
    $showTabs = count($meaningfulCategories) > 0;
    $defaultCategory = (($categoryCounts["popular"] ?? 0) > 0 && ($categoryCounts["popular"] ?? 0) < ($categoryCounts["all"] ?? 0)) ? "popular" : "all";

    $commonExtensions = [".com", ".net", ".org", ".io", ".dev", ".app", ".co", ".ai", ".me", ".xyz"];
    $primaryTlds = $tlds->filter(fn ($t) => in_array($t->extension, $commonExtensions, true));
    $moreTlds = $tlds->reject(fn ($t) => in_array($t->extension, $commonExtensions, true));

    $requestedTld = request("tld", ".com");
    if ($requestedTld && ! str_starts_with($requestedTld, ".")) {
        $requestedTld = "." . $requestedTld;
    }
    $selectedTld = old("tld", $results["tld"] ?? $requestedTld);
    $inputValue = $searchDomain ? explode(".", $searchDomain)[0] : old("domain");
@endphp

<div class="ds-page">
    <section class="ds-hero">
        <div class="ds-hero__inner">
            <span class="ds-eyebrow">{{ __("client.nav.domain_search") }}</span>
            <h1>{{ __("client.domain_search.find_perfect") }}</h1>
            <p>{{ __("client.domain_search.search_desc") }}</p>

            <form method="GET" action="{{ route('client.domain.search') }}" class="ds-search" id="domain-search-form">
                <label class="ds-search__main" for="domain-input">
                    <svg width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M3.6 9h16.8M3.6 15h16.8M12 3c2.5 2.6 3.8 5.7 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.7-3.8-9S9.5 5.6 12 3z"/></svg>
                    <input type="text" name="domain" id="domain-input" value="{{ $inputValue }}"
                        placeholder="{{ __('client.domain_search.placeholder') }}" required
                        autocomplete="off" autocapitalize="none" spellcheck="false">
                </label>
                <div class="ds-search__tld">
                    <select name="tld" id="tld-select" aria-label="{{ __('client.domain_search.extension') }}">
                        @foreach($primaryTlds as $t)
                        <option value="{{ $t->extension }}" {{ $selectedTld === $t->extension ? 'selected' : '' }}>{{ $t->extension }}</option>
                        @endforeach
                        @if($moreTlds->isNotEmpty())
                        <optgroup label="{{ __('client.domain_search.more_tlds') }}">
                            @foreach($moreTlds as $t)
                            <option value="{{ $t->extension }}" {{ $selectedTld === $t->extension ? 'selected' : '' }}>{{ $t->extension }}</option>
                            @endforeach
                        </optgroup>
                        @endif
                    </select>
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                </div>
                <button type="submit" class="ds-search__btn">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                    {{ __('common.actions.search') }}
                </button>
            </form>
        </div>
    </section>

    @if($results && !empty($results['primary']))
    @php
        $primary = $results['primary'];
        $primaryChecked = $primary['checked'] ?? true;
        $primaryState = ! $primaryChecked ? 'warn' : ($primary['available'] ? 'ok' : 'bad');
    @endphp
    <section class="ds-result ds-result--{{ $primaryState }}">
        <div class="ds-result__main">
            <div class="ds-result__icon">
                @if($primaryState === 'ok')
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                @elseif($primaryState === 'warn')
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
                @else
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
                @endif
            </div>
            <div>
                <div class="ds-result__label">{{ __("client.domain_search.heading") }}</div>
                <h2 class="ds-result__domain">{{ $primary["domain"] }}</h2>
                <div class="ds-result__state">
                    @if(! $primaryChecked)
                        {{ __("client.domain_search.could_not_check") }}
                    @else
                        {{ $primary["available"] ? __("client.domain_search.available") : __("client.domain_search.already_registered") }}
                    @endif
                </div>
            </div>
        </div>

        <div class="ds-result__side">
            @if($primary["available"] && $primaryChecked)
            <div class="ds-result__price">
                <div class="ds-result__amount">{{ domain_money_fmt($primary["price"]) }}<small>/{{ __("client.domain_search.per_year") }}</small></div>
                <div class="ds-result__meta">
                    <span>{{ __("client.domain_search.renews_at") }} {{ domain_money_fmt($primary["renew_price"]) }}/{{ __("client.domain_search.per_year") }}</span>
                    @if(($primary["grace_period"] ?? 0) > 0)
                    <span title="{{ __("client.domain_search.grace_note") }}">{{ __("client.domain_search.grace") }}: {{ $primary["grace_period"] }} {{ __("client.domain_search.days") }}</span>
                    @endif
                    @if(($primary["restore_price"] ?? 0) > 0)
                    <span title="{{ __("client.domain_search.restore_note") }}">{{ __("client.domain_search.restore") }}: {{ domain_money_fmt($primary["restore_price"]) }}</span>
                    @endif
                </div>
            </div>
            <form method="POST" action="{{ route('client.cart.add-domain') }}">
                @csrf
                <input type="hidden" name="domain" value="{{ $primary['domain'] }}">
                <input type="hidden" name="type" value="register">
                <input type="hidden" name="years" value="1">
                <button type="submit" class="ds-btn">
                    {{ __("common.actions.add_to_cart") }}
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                </button>
            </form>
            @else
            <a href="{{ route('client.domains.transfer', ['domain' => $primary['domain']]) }}" class="ds-btn ds-btn--soft">{{ __("client.domains.transfer_domain") }}</a>
            @endif
        </div>
    </section>
    @endif

    @if($results && !empty($results["alternatives"]))
    <div class="ds-section-head">
        <h2>{{ __("client.domain_search.other_options") }}</h2>
    </div>
    <div class="ds-alt-grid">
        @foreach($results["alternatives"] as $alt)
        @if($alt)
        @php
            $altChecked = $alt["checked"] ?? true;
            $altState = ! $altChecked ? "warn" : ($alt["available"] ? "ok" : "bad");
        @endphp
        <article class="ds-alt ds-alt--{{ $altState }}">
            <div class="ds-alt__top">
                <div class="ds-alt__icon">
                    @if($altState === "ok")
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    @elseif($altState === "warn")
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3h.01"/></svg>
                    @else
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    @endif
                </div>
                <div>
                    <div class="ds-alt__domain">{{ $alt["domain"] }}</div>
                    <div class="ds-alt__state">
                        @if(! $altChecked)
                            {{ __("client.domain_search.could_not_check_short") }}
                        @else
                            {{ $alt["available"] ? __("client.domain_search.available_short") : __("client.domain_search.taken") }}
                        @endif
                    </div>
                </div>
            </div>
            @if($alt["available"] && $altChecked)
            <div class="ds-alt__bottom">
                <div class="ds-alt__price">{{ domain_money_fmt($alt["price"]) }}<small>/{{ __("client.domain_search.per_year") }}</small></div>
                <form method="POST" action="{{ route('client.cart.add-domain') }}">
                    @csrf
                    <input type="hidden" name="domain" value="{{ $alt['domain'] }}">
                    <input type="hidden" name="type" value="register">
                    <input type="hidden" name="years" value="1">
                    <button type="submit" class="ds-alt__btn">{{ __("common.actions.add") }}</button>
                </form>
            </div>
            @endif
        </article>
        @endif
        @endforeach
    </div>
    @endif

    <section class="ds-panel" id="domain-pricing">
        <div class="ds-panel__head">
            <div>
                <h2>{{ __("client.nav.domain_pricing") }}</h2>
                <p>{{ __("client.domain_pricing.subtitle") }}</p>
            </div>
            <label class="ds-filter" for="ds-filter">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                <input type="text" id="ds-filter" placeholder="{{ __('client.domain_pricing.filter') }}" autocomplete="off">
            </label>
        </div>

        @if($showTabs)
        <div class="ds-tabs" id="ds-tabs" role="tablist" aria-label="{{ __('client.nav.domain_pricing') }}">
            @foreach($visibleCategories as $categoryKey => $categoryLabel)
            <button type="button" class="ds-tab {{ $categoryKey === $defaultCategory ? 'is-active' : '' }}" data-ds-cat="{{ $categoryKey }}" role="tab" aria-selected="{{ $categoryKey === $defaultCategory ? 'true' : 'false' }}">
                {{ $categoryLabel }}
                <span class="ds-tab__count">{{ $categoryCounts[$categoryKey] ?? 0 }}</span>
            </button>
            @endforeach
        </div>
        @endif

        <div class="ds-table-wrap">
            <table class="ds-table">
                <thead>
                    <tr>
                        <th>{{ __("client.domain_search.extension") }}</th>
                        <th>{{ __("common.actions.register") }}</th>
                        <th>{{ __("client.domain_search.transfer") }}</th>
                        <th>{{ __("client.domain_search.renew") }}</th>
                        <th>{{ __("client.domain_search.grace") }}</th>
                        <th>{{ __("client.domain_search.restore") }}</th>
                        <th>{{ __("client.security.action") }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tlds as $tld)
                    <tr class="ds-row" data-cats="{{ $tld->category }}{{ $tld->is_popular ? ',popular' : '' }}" data-ext="{{ strtolower($tld->extension) }}">
                        <td>
                            <span class="ds-ext__badge">{{ $tld->extension }}</span>
                            @if($tld->is_popular)
                            <span class="ds-mini">{{ __("client.domain_pricing.popular") }}</span>
                            @endif
                        </td>
                        <td class="ds-num ds-num--strong">{{ domain_money_fmt($tld->register_price) }}<small>/{{ __("client.domain_search.per_year") }}</small></td>
                        <td class="ds-num ds-dim">{{ domain_money_fmt($tld->transfer_price) }}</td>
                        <td class="ds-num ds-dim">{{ domain_money_fmt($tld->renew_price) }}</td>
                        <td class="ds-num ds-dim">{{ $tld->grace_period > 0 ? $tld->grace_period . " " . __("client.domain_search.days") : "-" }}</td>
                        <td class="ds-num">
                            @if($tld->restore_price > 0)
                            <span class="ds-dim">{{ domain_money_fmt($tld->restore_price) }}</span>
                            @else
                            <span class="ds-badge-bad" title="{{ __("client.domain_search.no_restore_title") }}">{{ __("client.domain_search.no_restore") }}</span>
                            @endif
                        </td>
                        <td class="ds-action">
                            <a href="{{ route('client.domain.search', ['tld' => $tld->extension]) }}" class="ds-row-btn">
                                {{ __("common.actions.search") }}
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    <tr id="ds-empty-row" style="display:none">
                        <td colspan="7"><div class="ds-empty">{{ __("client.domain_pricing.no_results") }}</div></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <div class="ds-info-grid">
        <div class="ds-card">
            <p><strong>{{ __("client.domain_pricing.note") }}:</strong> {{ __("client.domain_pricing.note_text") }} <a href="{{ route('client.domain.search') }}">{{ __("client.domain_pricing.search_link") }}</a> {{ __("client.domain_pricing.note_text_2") }}</p>
        </div>
        <div class="ds-card">
            <h3>{{ __("client.domain_search.legend_title") }}</h3>
            <ul>
                <li>{{ __("client.domain_search.legend_grace") }}</li>
                <li>{{ __("client.domain_search.legend_restore") }}</li>
                <li><strong>{{ __("client.domain_search.legend_local") }}</strong></li>
                <li><strong>{{ __("client.domain_search.legend_data") }}</strong></li>
                <li>{{ __("client.domain_search.legend_notice") }}</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@section("scripts")
<script>
(function () {
    var current = @json($defaultCategory);
    var tabs = Array.prototype.slice.call(document.querySelectorAll('.ds-tab'));
    var rows = Array.prototype.slice.call(document.querySelectorAll('.ds-row'));
    var filter = document.getElementById('ds-filter');
    var empty = document.getElementById('ds-empty-row');

    function applyFilters() {
        var q = (filter && filter.value ? filter.value : '').trim().toLowerCase().replace(/^\./, '');
        var visible = 0;
        rows.forEach(function (row) {
            var cats = (row.dataset.cats || '').split(',');
            var ext = (row.dataset.ext || '').toLowerCase();
            var matchCategory = current === 'all' || cats.indexOf(current) !== -1;
            var matchText = !q || ext.indexOf(q) !== -1;
            row.hidden = !(matchCategory && matchText);
            if (matchCategory && matchText) visible++;
        });
        if (empty) empty.style.display = visible ? 'none' : '';
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            current = tab.dataset.dsCat;
            tabs.forEach(function (t) {
                var on = t === tab;
                t.classList.toggle('is-active', on);
                t.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            applyFilters();
        });
    });

    if (filter) filter.addEventListener('input', applyFilters);
    applyFilters();
})();
</script>
@endsection
