@extends("client.layouts.app")
@section("title", __("client.order_a_new_product"))

@section("styles")
<style>
.st-page{--st-blue:#2563eb;--st-blue-dark:#1d4ed8;--st-ink:var(--text);--st-muted:var(--muted);--st-line:var(--border);--st-surface:var(--card);--st-soft:var(--bg);--st-link:var(--primary);--st-soft-blue:#eff6ff;--st-ok:#059669;--st-ok-bg:#ecfdf5;--st-toolbar:rgba(255,255,255,.92);--st-shadow:0 1px 2px rgba(15,23,42,.05),0 14px 34px -20px rgba(15,23,42,.24);max-width:1320px;margin:0 auto}
:root[data-theme="dark"] .st-page{--st-blue:#3b82f6;--st-blue-dark:#60a5fa;--st-soft-blue:rgba(59,130,246,.14);--st-ok:#34d399;--st-ok-bg:rgba(16,185,129,.12);--st-toolbar:rgba(30,41,59,.93);--st-shadow:0 1px 2px rgba(0,0,0,.3),0 18px 40px -22px rgba(0,0,0,.7)}
.st-page *{box-sizing:border-box}

.st-hero{position:relative;overflow:hidden;display:flex;align-items:flex-end;justify-content:space-between;gap:28px;flex-wrap:wrap;padding:40px 42px;margin-bottom:22px;border-radius:26px;color:#fff;background:radial-gradient(720px 340px at 92% -18%,rgba(45,212,191,.34),transparent 62%),radial-gradient(680px 360px at 4% 114%,rgba(59,130,246,.42),transparent 66%),linear-gradient(135deg,#071021 0%,#0d1f45 55%,#102a56 100%)}
.st-hero::before{content:"";position:absolute;inset:0;pointer-events:none;background-image:linear-gradient(rgba(255,255,255,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.045) 1px,transparent 1px);background-size:48px 48px;mask-image:radial-gradient(ellipse 85% 90% at 50% 40%,#000 20%,transparent 100%);-webkit-mask-image:radial-gradient(ellipse 85% 90% at 50% 40%,#000 20%,transparent 100%)}
.st-hero__content,.st-hero__side{position:relative;z-index:1}
.st-hero__content{max-width:670px}
.st-eyebrow{display:inline-flex;align-items:center;gap:8px;padding:7px 14px;margin-bottom:18px;border:1px solid rgba(94,234,212,.3);border-radius:999px;background:rgba(16,185,129,.13);color:#99f6e4;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
.st-eyebrow::before{content:"";width:6px;height:6px;border-radius:50%;background:#5eead4;box-shadow:0 0 10px rgba(94,234,212,.9)}
.st-hero h1{margin:0 0 10px;font-size:clamp(34px,4.4vw,50px);font-weight:800;line-height:1.05;letter-spacing:-1.5px;color:#fff}
.st-hero p{max-width:560px;margin:0 0 22px;font-size:clamp(14px,1.5vw,16px);line-height:1.6;color:rgba(226,232,240,.76)}
.st-hero__actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.st-hero__cart{display:inline-flex;align-items:center;gap:8px;padding:10px 17px;border:1px solid rgba(255,255,255,.18);border-radius:12px;background:rgba(255,255,255,.08);color:#fff;font-size:13.5px;font-weight:700;text-decoration:none;transition:background .15s,transform .15s}
.st-hero__cart:hover{background:rgba(255,255,255,.15);color:#fff;transform:translateY(-1px)}
.st-hero__side{display:flex;gap:10px;flex-wrap:wrap}
.st-stat{min-width:112px;padding:14px 17px;border:1px solid rgba(255,255,255,.12);border-radius:15px;background:rgba(255,255,255,.075);backdrop-filter:blur(8px)}
.st-stat strong{display:block;font-size:25px;font-weight:800;line-height:1.1;letter-spacing:-.6px;color:#fff}
.st-stat span{display:block;margin-top:3px;font-size:10.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(226,232,240,.62)}

.st-toolbar{position:sticky;top:70px;z-index:900;display:flex;align-items:center;gap:12px;flex-wrap:wrap;padding:11px 13px;margin-bottom:26px;border:1px solid var(--st-line);border-radius:18px;background:var(--st-toolbar);backdrop-filter:blur(18px) saturate(160%);-webkit-backdrop-filter:blur(18px) saturate(160%);box-shadow:var(--st-shadow)}
.st-tabs{display:flex;align-items:center;gap:7px;flex:1;min-width:220px;overflow-x:auto;padding:2px;scrollbar-width:none}
.st-tabs::-webkit-scrollbar{display:none}
.st-tab{display:inline-flex;align-items:center;gap:7px;flex-shrink:0;padding:8px 13px;border:1px solid var(--st-line);border-radius:999px;background:transparent;color:var(--st-muted);font-family:inherit;font-size:12.5px;font-weight:700;white-space:nowrap;cursor:pointer;transition:all .15s}
.st-tab:hover{border-color:var(--st-blue);color:var(--st-link)}
.st-tab.is-active{border-color:var(--st-blue);background:var(--st-blue);color:#fff;box-shadow:0 8px 18px -10px rgba(37,99,235,.7)}
.st-tab__count{display:inline-grid;place-items:center;min-width:19px;height:19px;padding:0 5px;border-radius:999px;background:rgba(100,116,139,.13);font-size:10.5px;font-weight:800;line-height:1}
.st-tab.is-active .st-tab__count{background:rgba(255,255,255,.2)}
.st-search{position:relative;display:flex;align-items:center;flex:0 0 245px}
.st-search svg{position:absolute;left:12px;color:var(--st-muted);pointer-events:none}
.st-search input{width:100%;height:40px;padding:0 34px 0 35px;border:1px solid var(--st-line);border-radius:11px;outline:0;background:var(--st-soft);color:var(--st-ink);font-family:inherit;font-size:13px}
.st-search input:focus{border-color:var(--st-blue);box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.st-search__clear{position:absolute;right:6px;display:none;place-items:center;width:27px;height:27px;border:0;border-radius:8px;background:transparent;color:var(--st-muted);font-size:17px;line-height:1;cursor:pointer}
.st-search__clear:hover{background:var(--st-line);color:var(--st-ink)}
.st-search.has-value .st-search__clear{display:grid}

.st-group{margin-bottom:36px;scroll-margin-top:140px}
.st-group[hidden]{display:none}
.st-group__head{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--st-line)}
.st-group__title{display:flex;align-items:center;gap:10px;margin:0;font-size:21px;font-weight:800;letter-spacing:-.5px;color:var(--st-ink)}
.st-group__icon{display:grid;place-items:center;width:34px;height:34px;border-radius:10px;background:var(--st-soft-blue);color:var(--st-link)}
.st-group__count{display:inline-flex;align-items:center;padding:4px 10px;border:1px solid var(--st-line);border-radius:999px;background:var(--st-soft);color:var(--st-muted);font-size:12px;font-weight:600}
.st-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;align-items:stretch}
.st-card{position:relative;display:flex;flex-direction:column;min-width:0;padding:22px;border:1px solid var(--st-line);border-radius:18px;background:var(--st-surface);box-shadow:var(--st-shadow);transition:transform .16s,box-shadow .16s,border-color .16s}
.st-card:hover{transform:translateY(-3px);border-color:rgba(37,99,235,.38);box-shadow:0 2px 4px rgba(15,23,42,.05),0 20px 38px -22px rgba(37,99,235,.35)}
.st-card.is-featured{border-color:var(--st-blue);box-shadow:0 0 0 1px var(--st-blue),0 20px 38px -24px rgba(37,99,235,.4)}
.st-card[hidden]{display:none}
.st-card__top{display:flex;align-items:center;gap:7px;flex-wrap:wrap;min-height:24px;margin-bottom:9px}
.st-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 9px;border-radius:999px;font-size:10px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;line-height:1}
.st-badge--popular{background:#fef3c7;color:#b45309}
.st-badge--out{background:var(--st-soft);color:var(--st-muted);border:1px solid var(--st-line)}
:root[data-theme="dark"] .st-badge--popular{background:rgba(245,158,11,.16);color:#fbbf24}
.st-card__name{margin:0 0 10px;font-size:16.5px;font-weight:800;line-height:1.35;letter-spacing:-.3px;color:var(--st-ink)}
.st-card__price{display:flex;align-items:baseline;gap:5px;flex-wrap:wrap;margin-bottom:12px}
.st-card__price strong{font-size:clamp(24px,2.2vw,29px);font-weight:800;line-height:1.05;letter-spacing:-.9px;color:var(--st-ink)}
.st-card__price span{font-size:12.5px;font-weight:500;color:var(--st-muted)}
.st-card__desc{display:-webkit-box;margin:0 0 15px;overflow:hidden;color:var(--st-muted);font-size:13px;line-height:1.65;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.st-card__features{display:flex;flex:1;flex-direction:column;margin-bottom:18px;padding-top:14px;border-top:1px solid var(--st-line)}
.st-card__features-label{margin-bottom:9px;color:var(--st-muted);font-size:10px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.st-features{display:grid;gap:7px;margin:0;padding:0;list-style:none}
.st-features li{display:flex;align-items:flex-start;gap:8px;color:var(--st-ink);font-size:12.5px;line-height:1.45}
.st-features i{flex-shrink:0;margin-top:1px;color:var(--st-ok);font-size:14px;line-height:1.25}
.st-card__btn{display:flex;align-items:center;justify-content:center;gap:7px;width:100%;min-height:42px;padding:10px 16px;border-radius:11px;background:var(--st-blue);color:#fff;font-size:13.5px;font-weight:700;text-decoration:none;transition:background .15s,transform .15s,box-shadow .15s}
.st-card__btn:hover{background:var(--st-blue-dark);color:#fff;transform:translateY(-1px);box-shadow:0 10px 22px -12px rgba(37,99,235,.75)}
.st-card.is-featured .st-card__btn{background:linear-gradient(135deg,#059669,#10b981)}
.st-card__btn--disabled{background:var(--st-soft);border:1px solid var(--st-line);color:var(--st-muted);cursor:not-allowed}
.st-card__btn--disabled:hover{background:var(--st-soft);color:var(--st-muted);transform:none;box-shadow:none}
.st-empty{display:none;flex-direction:column;align-items:center;justify-content:center;padding:56px 24px;border:1px solid var(--st-line);border-radius:18px;background:var(--st-surface);text-align:center}
.st-empty__icon{display:grid;place-items:center;width:52px;height:52px;margin-bottom:14px;border-radius:16px;background:var(--st-soft-blue);color:var(--st-link)}
.st-empty h3{margin:0 0 16px;font-size:17px;font-weight:800;color:var(--st-ink)}
.st-empty__btn{padding:9px 16px;border:1px solid var(--st-line);border-radius:10px;background:var(--st-soft);color:var(--st-ink);font-family:inherit;font-size:13px;font-weight:700;cursor:pointer}
.st-empty__btn:hover{border-color:var(--st-blue);color:var(--st-link)}

@media(max-width:1080px){
.st-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:760px){
.st-hero{padding:30px 20px;border-radius:20px;margin-bottom:18px}
.st-hero__side{width:100%}
.st-stat{flex:1;min-width:0}
.st-toolbar{top:66px;padding:9px;border-radius:15px;margin-bottom:20px}
.st-tabs{flex-basis:100%;min-width:0}
.st-search{flex:1 1 100%}
.st-grid{grid-template-columns:minmax(0,1fr);gap:14px}
.st-card{padding:19px}
.st-group{margin-bottom:28px}
}
@media(max-width:420px){
.st-hero h1{font-size:34px}
}
</style>
@endsection

@section("content")
@php
    $groupsWithProducts = $groups->filter(fn ($g) => $g->products->isNotEmpty());
    $totalProducts = $groupsWithProducts->sum(fn ($g) => $g->products->count());
    $totalGroups = $groupsWithProducts->count();
@endphp

<div class="st-page">
    @if($totalProducts === 0)
    <div class="st-empty" style="display:flex">
        <div class="st-empty__icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </div>
        <h3>{{ __('client.store.no_products_at_all') }}</h3>
    </div>
    @else
    <section class="st-hero">
        <div class="st-hero__content">
            <span class="st-eyebrow">{{ __('client.store.choose_product') }}</span>
            <h1>{{ __('client.store.title') }}</h1>
            <p>{{ __('client.store.subtitle') }}</p>
            <div class="st-hero__actions">
                <a href="{{ route('client.cart.index') }}" class="st-hero__cart">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('client.cart.view_cart') }}
                </a>
            </div>
        </div>
        <div class="st-hero__side">
            <div class="st-stat">
                <strong>{{ $totalProducts }}</strong>
                <span>{{ __('client.store.plans') }}</span>
            </div>
            <div class="st-stat">
                <strong>{{ $totalGroups }}</strong>
                <span>{{ __('client.store.categories') }}</span>
            </div>
        </div>
    </section>

    @if(session("error"))
    <div class="pn-alert pn-alert-error">{{ session("error") }}</div>
    @endif

    <div class="st-toolbar">
        <div class="st-tabs" role="tablist" aria-label="{{ __('client.store.title') }}">
            <button type="button" class="st-tab is-active" data-st-group="all" role="tab" aria-selected="true">
                {{ __('client.domain_pricing.all') }}
                <span class="st-tab__count">{{ $totalProducts }}</span>
            </button>
            @foreach($groupsWithProducts as $group)
            <button type="button" class="st-tab" data-st-group="{{ $group->id }}" role="tab" aria-selected="false">
                {{ $group->name }}
                <span class="st-tab__count">{{ $group->products->count() }}</span>
            </button>
            @endforeach
        </div>
        <label class="st-search" for="st-search">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
            <input type="text" id="st-search" placeholder="{{ __('client.store.search_placeholder') }}" autocomplete="off">
            <button type="button" class="st-search__clear" id="st-search-clear" aria-label="{{ __('common.actions.clear') }}">&times;</button>
        </label>
    </div>

    <div id="st-empty" class="st-empty">
        <div class="st-empty__icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.35-4.35M8.5 11h5"/></svg>
        </div>
        <h3>{{ __('client.store.no_matches') }}</h3>
        <button type="button" class="st-empty__btn" id="st-reset">{{ __('common.actions.clear') }}</button>
    </div>

    @foreach($groups as $group)
    <section class="st-group" data-st-group="{{ $group->id }}" id="group-{{ $group->id }}">
        <div class="st-group__head">
            <h2 class="st-group__title">
                <span class="st-group__icon">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7a2 2 0 012-2h12a2 2 0 012 2v3H4V7zM4 10h16v7a2 2 0 01-2 2H6a2 2 0 01-2-2v-7zM8 14h3"/></svg>
                </span>
                {{ $group->name }}
            </h2>
            <span class="st-group__count">{{ $group->products->count() }}</span>
        </div>

        @if($group->products->isEmpty())
            <p class="text-muted text-sm">{{ __('client.store.no_products') }}</p>
        @else
        <div class="st-grid">
            @foreach($group->products as $product)
            @php
                $pricedCycles = $product->pricedCycles($currency?->id);
                $startingCycle = (string) array_key_first($pricedCycles);
                $startingPrice = $pricedCycles[$startingCycle] ?? null;
                $billingKey = 'common.billing.' . $startingCycle;
                $cycleLabel = \Illuminate\Support\Facades\Lang::has($billingKey) ? __($billingKey) : $startingCycle;
                $res = $product->featureSummary();
                $searchText = $product->name . ' ' . $product->descriptionText() . ' ' . implode(' ', array_column($res, 'text'));
            @endphp
            <article class="st-card {{ $product->is_featured ? 'is-featured' : '' }}" data-search="{{ Str::lower($searchText) }}">
                <div class="st-card__top">
                    @if($product->is_featured)
                    <span class="st-badge st-badge--popular">{{ __('client.store.most_popular') }}</span>
                    @endif
                    @if($product->outOfStock())
                    <span class="st-badge st-badge--out">{{ __('client.cart.out_of_stock') }}</span>
                    @endif
                </div>

                <h3 class="st-card__name">{{ $product->name }}</h3>

                <div class="st-card__price">
                    @if($startingPrice !== null && $product->pay_type === 'free')
                        <strong>{{ __('common.billing.free') }}</strong>
                    @elseif($startingPrice !== null)
                        <strong>{{ display_money_fmt($startingPrice) }}</strong>
                        <span>/{{ Str::lower($cycleLabel) }}</span>
                    @else
                        <strong>{{ __('client.store.contact_us') }}</strong>
                    @endif
                </div>

                @if($product->hasDescription())
                <p class="st-card__desc">{{ Str::limit($product->descriptionText(), 150) }}</p>
                @endif

                @if($res)
                <div class="st-card__features">
                    <div class="st-card__features-label">{{ __('client.store.included_resources') }}</div>
                    <ul class="st-features">
                        @foreach($res as $r)
                        <li><i class="{{ $r['icon'] }}"></i><span>{{ $r['text'] }}</span></li>
                        @endforeach
                    </ul>
                </div>
                @else
                <div class="st-card__features"></div>
                @endif

                @if($product->outOfStock())
                    <span class="st-card__btn st-card__btn--disabled">{{ __('client.cart.out_of_stock') }}</span>
                @else
                    <a href="{{ route('client.store.configure', $product) }}" class="st-card__btn">
                        {{ __('client.store.order_now') }}
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                    </a>
                @endif
            </article>
            @endforeach
        </div>
        @endif
    </section>
    @endforeach
    @endif
</div>
@endsection

@section("scripts")
<script>
(function () {
    var page = document.querySelector('.st-page');
    if (!page) return;

    var tabs = Array.prototype.slice.call(page.querySelectorAll('.st-tab'));
    var groups = Array.prototype.slice.call(page.querySelectorAll('.st-group'));
    var search = document.getElementById('st-search');
    var searchWrap = search ? search.closest('.st-search') : null;
    var clearBtn = document.getElementById('st-search-clear');
    var resetBtn = document.getElementById('st-reset');
    var empty = document.getElementById('st-empty');
    var activeGroup = 'all';

    function setActiveGroup(group) {
        activeGroup = group;
        tabs.forEach(function (tab) {
            var on = tab.dataset.stGroup === group;
            tab.classList.toggle('is-active', on);
            tab.setAttribute('aria-selected', on ? 'true' : 'false');
        });
    }

    function applyFilters() {
        var q = search && search.value ? search.value.trim().toLowerCase() : '';
        var tokens = q.split(/\s+/).filter(Boolean);
        var visibleCards = 0;
        var searching = tokens.length > 0;

        if (searchWrap) searchWrap.classList.toggle('has-value', q !== '');

        groups.forEach(function (group) {
            var groupMatch = activeGroup === 'all' || activeGroup === group.dataset.stGroup;
            var cards = Array.prototype.slice.call(group.querySelectorAll('.st-card'));
            var groupVisible = 0;

            cards.forEach(function (card) {
                var text = card.dataset.search || '';
                var textMatch = !searching || tokens.every(function (token) { return text.indexOf(token) !== -1; });
                var show = groupMatch && textMatch;
                card.hidden = !show;
                if (show) {
                    groupVisible++;
                    visibleCards++;
                }
            });

            group.hidden = !groupMatch || (searching && groupVisible === 0);
        });

        if (empty) empty.style.display = visibleCards === 0 ? 'flex' : 'none';
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            setActiveGroup(tab.dataset.stGroup);
            applyFilters();
        });
    });

    if (search) {
        search.addEventListener('input', function () {
            if (search.value.trim() !== '' && activeGroup !== 'all') {
                setActiveGroup('all');
            }
            applyFilters();
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            if (search) search.value = '';
            setActiveGroup('all');
            applyFilters();
            if (search) search.focus();
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (search) search.value = '';
            setActiveGroup('all');
            applyFilters();
            if (search) search.focus();
        });
    }

    applyFilters();
})();
</script>
@endsection
