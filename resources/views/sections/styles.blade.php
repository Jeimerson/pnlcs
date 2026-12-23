    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--theme-text-color, #1e293b);
            background: var(--theme-body-bg, #f7f9fc);
            line-height: 1.6; font-size: 16px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        a { text-decoration: none; color: inherit; transition: color 0.2s; }
        ul { list-style: none; }
        img { max-width: 100%; }
        .container { max-width: 1240px; margin: 0 auto; padding: 0 24px; }
        .section-title { font-size: 36px; font-weight: 800; text-align: center; margin-bottom: 12px; letter-spacing: -0.5px; }
        .section-subtitle { text-align: center; color: var(--theme-muted-color, #64748b); font-size: 17px; margin-bottom: 48px; max-width: 600px; margin-left: auto; margin-right: auto; }
        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px; background: var(--theme-primary, #405189); color: #fff;
            border-radius: 10px; font-weight: 700; font-size: 15px; border: none; cursor: pointer;
            transition: all 0.25s; box-shadow: 0 4px 15px rgba(64,81,137,0.3);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(64,81,137,0.4); filter: brightness(1.1); }
        .btn-accent {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px; background: var(--theme-welcome-accent, #10b981); color: #fff;
            border-radius: 10px; font-weight: 700; font-size: 15px; border: none; cursor: pointer;
            transition: all 0.25s; box-shadow: 0 4px 15px rgba(16,185,129,0.3);
        }
        .btn-accent:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(16,185,129,0.4); filter: brightness(1.1); }
        .btn-outline {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 26px; background: transparent; color: var(--theme-primary, #405189);
            border: 2px solid var(--theme-primary, #405189); border-radius: 10px;
            font-weight: 700; font-size: 15px; cursor: pointer; transition: all 0.25s;
        }
        .btn-outline:hover { background: var(--theme-primary, #405189); color: #fff; }

        /* ===== 2. TOP BAR ===== */
        .top-bar {
            background: var(--theme-nav-bg, #0f1117); color: rgba(255,255,255,0.7);
            padding: 8px 0; font-size: 13px; border-bottom: 1px solid rgba(255,255,255,0.06);
            /* One layer above the sticky .main-nav (150): the language and
               currency menus open downwards over it, and without a layer of
               its own the top bar's menus were drawn behind the navigation. */
            position: relative; z-index: 151;
        }
        .top-bar__inner { display: flex; align-items: center; justify-content: space-between; }
        .top-bar__left, .top-bar__right { display: flex; align-items: center; gap: 20px; }
        .top-bar__item { display: flex; align-items: center; gap: 6px; transition: color 0.2s; cursor: pointer; }
        .top-bar__item:hover { color: #fff; }
        .top-bar__item i { font-size: 14px; }
        .top-bar__divider { width: 1px; height: 14px; background: rgba(255,255,255,0.15); }
        .top-bar__language { position: relative; }
        .top-bar__language-toggle { list-style: none; }
        .top-bar__language-toggle::-webkit-details-marker { display: none; }
        .top-bar__language-menu {
            position: absolute; right: 0; top: 100%; z-index: 50; min-width: 150px; padding: 6px;
            color: var(--theme-text-color, #1e293b); background: var(--theme-card-bg, #fff);
            border: 1px solid var(--theme-border-color, #e2e8f0); border-radius: 4px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        .top-bar__language-option { display: block; padding: 6px 9px; white-space: nowrap; }
        .top-bar__language-option:hover, .top-bar__language-option--active {
            color: var(--theme-primary, #405189); background: var(--theme-body-bg, #f7f9fc);
        }
        .top-bar__language-option--active { font-weight: 600; }

        /* ===== 3. MAIN NAVIGATION ===== */
        .main-nav {
            background: var(--theme-nav-bg, #0f1117); padding: 0;
            position: sticky; top: 0; z-index: 150;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            transition: box-shadow 0.3s;
        }
        .main-nav.scrolled { box-shadow: 0 4px 30px rgba(0,0,0,0.3); }
        .main-nav__inner { display: flex; align-items: center; justify-content: space-between; height: 64px; }
        .main-nav__brand { font-size: 24px; font-weight: 900; color: #fff; display: flex; align-items: center; gap: 4px; }
        .main-nav__brand img { height: 36px; }
        .main-nav__brand-dot { width: 8px; height: 8px; background: var(--theme-welcome-accent, #10b981); border-radius: 50%; display: inline-block; }
        .main-nav__menu { display: flex; align-items: center; gap: 4px; }
        .main-nav__item { position: relative; }
        .main-nav__link {
            display: flex; align-items: center; gap: 4px; padding: 20px 14px;
            color: rgba(255,255,255,0.7); font-size: 14px; font-weight: 600;
            transition: color 0.2s; cursor: pointer; white-space: nowrap;
        }
        .main-nav__link:hover, .main-nav__item:hover > .main-nav__link { color: #fff; }
        .main-nav__link i.ri-arrow-down-s-line { font-size: 12px; opacity: 0.6; }
        .main-nav__dropdown {
            position: absolute; top: 100%; left: 0; min-width: 220px;
            background: var(--theme-card-bg, #fff); border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15); padding: 8px;
            opacity: 0; visibility: hidden; transform: translateY(8px);
            transition: all 0.25s; z-index: 160;
        }
        .main-nav__item:hover > .main-nav__dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
        .main-nav__dropdown-link {
            display: flex; align-items: center; gap: 10px; padding: 10px 14px;
            border-radius: 8px; font-size: 14px; font-weight: 500;
            color: var(--theme-text-color, #1e293b); transition: all 0.15s;
        }
        .main-nav__dropdown-link:hover { background: var(--theme-body-bg, #f7f9fc); color: var(--theme-primary, #405189); }
        .main-nav__dropdown-link i { font-size: 18px; color: var(--theme-primary, #405189); width: 24px; text-align: center; }
        .main-nav__dropdown-badge {
            font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 4px;
            background: var(--theme-welcome-accent, #10b981); color: #fff; margin-left: auto;
        }
        .main-nav__dropdown-badge--soon { background: var(--theme-muted-color, #94a3b8); }
        /* Mega menu */
        .main-nav__mega {
            position: absolute; top: 100%; left: 50%; transform: translateX(-50%) translateY(8px);
            min-width: 680px; background: var(--theme-card-bg, #fff); border-radius: 16px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.18); padding: 24px;
            opacity: 0; visibility: hidden; transition: all 0.25s; z-index: 160;
        }
        .main-nav__item:hover > .main-nav__mega { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
        .main-nav__mega-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
        .main-nav__mega-col-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--theme-muted-color, #94a3b8); padding: 6px 10px; margin-bottom: 4px; }
        .main-nav__mega-promo {
            grid-column: 1 / -1; margin-top: 16px; padding: 16px 20px;
            background: linear-gradient(135deg, var(--theme-primary, #405189), var(--theme-accent, #6366f1));
            border-radius: 12px; color: #fff; display: flex; align-items: center; justify-content: space-between;
        }
        .main-nav__mega-promo-text { font-weight: 700; font-size: 14px; }
        .main-nav__mega-promo-btn { padding: 8px 16px; background: #fff; color: var(--theme-primary, #405189); border-radius: 8px; font-weight: 700; font-size: 13px; }
        .main-nav__right { display: flex; align-items: center; gap: 12px; }
        .main-nav__cart { position: relative; color: rgba(255,255,255,0.7); font-size: 20px; padding: 8px; transition: color 0.2s; }
        .main-nav__cart:hover { color: #fff; }
        .main-nav__login { padding: 8px 20px; border: 2px solid rgba(255,255,255,0.2); color: #fff; border-radius: 8px; font-weight: 600; font-size: 13px; transition: all 0.2s; }
        .main-nav__login:hover { border-color: var(--theme-welcome-accent, #10b981); background: var(--theme-welcome-accent, #10b981); }
        .main-nav__hamburger { display: none; background: none; border: none; color: #fff; font-size: 24px; cursor: pointer; padding: 8px; }
        .main-nav__mobile-menu { display: none; }

        /* ===== 4. HERO ===== */
        .hero {
            position: relative; overflow: hidden; padding: 100px 0 80px;
            background: linear-gradient(135deg, var(--theme-hero-bg-start, #0c1222) 0%, var(--theme-hero-bg-mid, #162447) 50%, var(--theme-hero-bg-end, #1a1a3e) 100%);
        }
        .hero::before {
            content: ''; position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px; pointer-events: none;
        }
        .hero__orb {
            position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.3; pointer-events: none;
        }
        .hero__orb--1 { width: 400px; height: 400px; background: var(--theme-primary, #405189); top: -100px; right: -100px; animation: orbFloat1 8s ease-in-out infinite; }
        .hero__orb--2 { width: 300px; height: 300px; background: var(--theme-accent, #6366f1); bottom: -50px; left: -50px; animation: orbFloat2 10s ease-in-out infinite; }
        .hero__orb--3 { width: 200px; height: 200px; background: var(--theme-welcome-accent, #10b981); top: 50%; left: 50%; animation: orbFloat3 12s ease-in-out infinite; }
        @keyframes orbFloat1 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-30px, 30px); } }
        @keyframes orbFloat2 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(20px, -40px); } }
        @keyframes orbFloat3 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-40px, 20px); } }
        .hero__inner { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; position: relative; z-index: 2; }
        .hero__badge {
            display: inline-flex; align-items: center; gap: 6px; padding: 6px 16px;
            background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.3);
            border-radius: 50px; color: var(--theme-welcome-accent, #10b981);
            font-size: 13px; font-weight: 600; margin-bottom: 20px;
        }
        .hero__badge i { font-size: 14px; }
        .hero__title { font-size: 52px; font-weight: 900; color: #fff; line-height: 1.1; margin-bottom: 8px; letter-spacing: -1px; }
        .hero__title span { color: var(--theme-welcome-accent, #10b981); }
        .hero__title-sub { font-size: 28px; font-weight: 700; color: rgba(255,255,255,0.7); margin-bottom: 20px; }
        .hero__desc { font-size: 17px; color: rgba(255,255,255,0.55); line-height: 1.7; margin-bottom: 28px; max-width: 480px; }
        .hero__stats { display: flex; gap: 16px; margin-bottom: 32px; }
        .hero__stat {
            display: flex; align-items: center; gap: 8px; padding: 10px 18px;
            background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px; color: #fff; font-size: 14px; font-weight: 600;
        }
        .hero__stat i { color: var(--theme-welcome-accent, #10b981); font-size: 18px; }
        .hero__visual {
            position: relative; display: flex; align-items: center; justify-content: center; min-height: 380px;
        }
        .hero__visual-box {
            width: 320px; height: 320px; border-radius: 24px; position: relative;
            background: linear-gradient(135deg, rgba(64,81,137,0.3), rgba(99,102,241,0.2));
            border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(20px);
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px;
        }
        .hero__visual-icon { font-size: 64px; color: var(--theme-welcome-accent, #10b981); }
        .hero__visual-label { color: rgba(255,255,255,0.6); font-size: 14px; font-weight: 600; }
        .hero__visual-bars { display: flex; gap: 6px; align-items: flex-end; height: 60px; }
        .hero__visual-bar { width: 16px; border-radius: 4px 4px 0 0; background: var(--theme-primary, #405189); animation: barGrow 2s ease-in-out infinite; }
        .hero__visual-bar:nth-child(1) { height: 30px; animation-delay: 0s; }
        .hero__visual-bar:nth-child(2) { height: 45px; animation-delay: 0.2s; background: var(--theme-accent, #6366f1); }
        .hero__visual-bar:nth-child(3) { height: 60px; animation-delay: 0.4s; background: var(--theme-welcome-accent, #10b981); }
        .hero__visual-bar:nth-child(4) { height: 38px; animation-delay: 0.6s; }
        .hero__visual-bar:nth-child(5) { height: 52px; animation-delay: 0.8s; background: var(--theme-accent, #6366f1); }
        @keyframes barGrow { 0%, 100% { opacity: 0.6; } 50% { opacity: 1; } }
        @keyframes float-hero { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-16px); } }
        .hero__callout {
            position: absolute; padding: 10px 18px; background: var(--theme-card-bg, #fff);
            border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            font-size: 13px; font-weight: 700; color: var(--theme-text-color, #1e293b);
            display: flex; align-items: center; gap: 8px; white-space: nowrap;
        }
        .hero__callout i { font-size: 18px; }
        .hero__callout--1 { top: 20px; right: -20px; }
        .hero__callout--1 i { color: var(--theme-welcome-accent, #10b981); }
        .hero__callout--2 { bottom: 30px; left: -30px; }
        .hero__callout--2 i { color: var(--theme-accent, #6366f1); }

        /* ===== 5. DOMAIN SEARCH ===== */
        .domain-search { padding: 60px 0 40px; background: var(--theme-body-bg, #f7f9fc); }
        .domain-search__bar {
            display: flex; max-width: 680px; margin: 0 auto 36px;
            background: var(--theme-card-bg, #fff); border-radius: 14px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.08); overflow: hidden;
            border: 2px solid var(--theme-border-color, #e2e8f0);
        }
        .domain-search__bar:focus-within { border-color: var(--theme-primary, #405189); box-shadow: 0 8px 40px rgba(64,81,137,0.15); }
        .domain-search__icon { display: flex; align-items: center; padding: 0 16px; color: var(--theme-muted-color, #94a3b8); font-size: 20px; }
        .domain-search__input {
            flex: 1; border: none; outline: none; padding: 16px 0; font-size: 16px;
            font-family: inherit; background: transparent; color: var(--theme-text-color, #1e293b);
        }
        .domain-search__input::placeholder { color: var(--theme-muted-color, #94a3b8); }
        .domain-search__btn {
            padding: 16px 32px; background: var(--theme-primary, #405189); color: #fff;
            border: none; font-size: 15px; font-weight: 700; cursor: pointer;
            transition: filter 0.2s; font-family: inherit;
        }
        .domain-search__btn:hover { filter: brightness(1.1); }
        .domain-search__extensions {
            display: flex; gap: 16px; overflow-x: auto; padding-bottom: 8px;
            scrollbar-width: thin; scrollbar-color: var(--theme-border-color, #e2e8f0) transparent;
        }
        .domain-search__ext {
            flex: 0 0 auto; padding: 16px 24px; background: var(--theme-card-bg, #fff);
            border-radius: 12px; border: 1px solid var(--theme-border-color, #e2e8f0);
            text-align: center; min-width: 120px; transition: all 0.25s; cursor: pointer;
        }
        .domain-search__ext:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,0.08); border-color: var(--theme-primary, #405189); }
        .domain-search__ext-name { font-size: 20px; font-weight: 800; color: var(--theme-text-color, #1e293b); margin-bottom: 4px; }
        .domain-search__ext-price { font-size: 14px; color: var(--theme-muted-color, #94a3b8); font-weight: 600; margin-bottom: 8px; }
        .domain-search__ext-link { font-size: 12px; font-weight: 700; color: var(--theme-primary, #405189); }

        /* ===== 6. PROMO CARDS ===== */
        .promo-cards { padding: 40px 0 60px; }
        .promo-cards__grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .promo-card {
            padding: 28px 24px; border-radius: 16px; color: #fff; position: relative; overflow: hidden;
            transition: transform 0.3s; cursor: pointer;
        }
        .promo-card:hover { transform: translateY(-6px); }
        .promo-card::after {
            content: ''; position: absolute; top: -30px; right: -30px;
            width: 100px; height: 100px; border-radius: 50%;
            background: rgba(255,255,255,0.1);
        }
        .promo-card--1 { background: linear-gradient(135deg, #f59e0b, #f97316); }
        .promo-card--2 { background: linear-gradient(135deg, var(--theme-primary, #405189), var(--theme-accent, #6366f1)); }
        .promo-card--3 { background: linear-gradient(135deg, #8b5cf6, #a855f7); }
        .promo-card--4 { background: linear-gradient(135deg, #1e293b, #334155); }
        .promo-card__title { font-size: 18px; font-weight: 800; margin-bottom: 4px; }
        .promo-card__subtitle { font-size: 13px; opacity: 0.8; margin-bottom: 16px; }
        .promo-card__prices { display: flex; align-items: baseline; gap: 8px; margin-bottom: 16px; }
        .promo-card__old { font-size: 14px; text-decoration: line-through; opacity: 0.6; }
        .promo-card__new { font-size: 28px; font-weight: 900; }
        .promo-card__new small { font-size: 14px; font-weight: 600; }
        .promo-card__cta { padding: 8px 20px; background: rgba(255,255,255,0.2); border-radius: 8px; font-size: 13px; font-weight: 700; display: inline-block; transition: background 0.2s; }
        .promo-card__cta:hover { background: rgba(255,255,255,0.35); }

        /* ===== 7. HOSTING PLANS ===== */
        .hosting-plans { padding: 80px 0; background: var(--theme-body-bg, #f7f9fc); }
        .hosting-plans__grid { display: grid; grid-template-columns: 280px 1fr 1fr 1fr; gap: 20px; align-items: stretch; }
        .hosting-plans__promo {
            background: linear-gradient(135deg, var(--theme-primary, #405189), var(--theme-accent, #6366f1));
            border-radius: 16px; padding: 32px 24px; color: #fff; display: flex; flex-direction: column; justify-content: center;
        }
        .hosting-plans__promo-icon { font-size: 48px; margin-bottom: 16px; opacity: 0.9; }
        .hosting-plans__promo h3 { font-size: 22px; font-weight: 800; margin-bottom: 12px; line-height: 1.3; }
        .hosting-plans__promo p { font-size: 14px; opacity: 0.8; margin-bottom: 24px; line-height: 1.6; }
        .hosting-plans__promo-btn {
            padding: 10px 22px; background: #fff; color: var(--theme-primary, #405189);
            border-radius: 10px; font-weight: 700; font-size: 14px; display: inline-block;
            transition: transform 0.2s; align-self: flex-start;
        }
        .hosting-plans__promo-btn:hover { transform: scale(1.05); }
        .plan-card {
            background: var(--theme-card-bg, #fff); border-radius: 16px;
            border: 1px solid var(--theme-border-color, #e2e8f0);
            padding: 32px 24px; position: relative; transition: all 0.3s; display: flex; flex-direction: column;
        }
        .plan-card:hover { transform: translateY(-6px); box-shadow: 0 20px 60px rgba(0,0,0,0.1); }
        .plan-card--popular { border-color: var(--theme-primary, #405189); box-shadow: 0 8px 40px rgba(64,81,137,0.15); }
        .plan-card__badge {
            position: absolute; top: -1px; right: 24px; padding: 4px 14px;
            background: var(--theme-primary, #405189); color: #fff; font-size: 11px; font-weight: 700;
            border-radius: 0 0 8px 8px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .plan-card__icon { font-size: 32px; color: var(--theme-primary, #405189); margin-bottom: 12px; }
        .plan-card__name { font-size: 20px; font-weight: 800; margin-bottom: 4px; color: var(--theme-text-color, #1e293b); }
        .plan-card__subtitle { font-size: 13px; color: var(--theme-muted-color, #94a3b8); margin-bottom: 20px; }
        .plan-card__pricing { margin-bottom: 20px; }
        .plan-card__old-price { font-size: 14px; color: var(--theme-muted-color, #94a3b8); text-decoration: line-through; }
        .plan-card__price { font-size: 40px; font-weight: 900; color: var(--theme-text-color, #1e293b); line-height: 1; }
        .plan-card__price small { font-size: 15px; font-weight: 600; color: var(--theme-muted-color, #94a3b8); }
        .plan-card__discount {
            display: inline-block; padding: 3px 10px; background: rgba(16,185,129,0.1);
            color: var(--theme-success, #10b981); border-radius: 6px; font-size: 12px; font-weight: 700; margin-top: 8px;
        }
        .plan-card__features { flex: 1; margin-bottom: 24px; }
        .plan-card__feature {
            display: flex; align-items: center; gap: 10px; padding: 10px 0;
            border-bottom: 1px solid var(--theme-border-color, #e2e8f0);
            font-size: 14px; color: var(--theme-text-color, #1e293b);
        }
        .plan-card__feature:last-child { border-bottom: none; }
        .plan-card__feature i { color: var(--theme-success, #10b981); font-size: 16px; width: 20px; text-align: center; }
        .plan-card__feature span { font-weight: 600; color: var(--theme-text-color, #1e293b); }
        .plan-card__cp { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; font-size: 13px; color: var(--theme-muted-color, #94a3b8); font-weight: 600; }
        .plan-card__cp i { font-size: 18px; color: var(--theme-primary, #405189); }
        .plan-card__btn {
            width: 100%; padding: 14px; text-align: center; border-radius: 10px;
            font-weight: 700; font-size: 15px; cursor: pointer; transition: all 0.25s; border: none; font-family: inherit;
        }
        .plan-card__btn--primary { background: var(--theme-primary, #405189); color: #fff; }
        .plan-card__btn--primary:hover { filter: brightness(1.1); transform: translateY(-2px); }
        .plan-card__btn--outline { background: transparent; color: var(--theme-primary, #405189); border: 2px solid var(--theme-border-color, #e2e8f0); }
        .plan-card__btn--outline:hover { border-color: var(--theme-primary, #405189); background: var(--theme-primary, #405189); color: #fff; }

        /* ===== 8. INFRASTRUCTURE ===== */
        .infra { padding: 80px 0; }
        .infra__grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .infra-card {
            background: var(--theme-card-bg, #fff); border-radius: 16px; padding: 32px;
            border: 1px solid var(--theme-border-color, #e2e8f0);
            transition: all 0.3s;
        }
        .infra-card:hover { transform: translateY(-6px); box-shadow: 0 20px 60px rgba(0,0,0,0.08); }
        .infra-card__icon {
            width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
            font-size: 24px; margin-bottom: 20px;
        }
        .infra-card__icon--1 { background: rgba(64,81,137,0.1); color: var(--theme-primary, #405189); }
        .infra-card__icon--2 { background: rgba(245,158,11,0.1); color: #f59e0b; }
        .infra-card__icon--3 { background: rgba(99,102,241,0.1); color: var(--theme-accent, #6366f1); }
        .infra-card__icon--4 { background: rgba(16,185,129,0.1); color: var(--theme-success, #10b981); }
        .infra-card__icon--5 { background: rgba(239,68,68,0.1); color: #ef4444; }
        .infra-card__icon--6 { background: rgba(139,92,246,0.1); color: #8b5cf6; }
        .infra-card__title { font-size: 18px; font-weight: 800; margin-bottom: 8px; color: var(--theme-text-color, #1e293b); }
        .infra-card__desc { font-size: 14px; color: var(--theme-muted-color, #64748b); line-height: 1.7; }

        /* ===== 9. STATS COUNTER ===== */
        .stats {
            padding: 60px 0;
            background: linear-gradient(135deg, var(--theme-hero-bg-start, #0c1222) 0%, var(--theme-hero-bg-mid, #162447) 50%, var(--theme-hero-bg-end, #1a1a3e) 100%);
            position: relative; overflow: hidden;
        }
        .stats::before {
            content: ''; position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .stats__grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; position: relative; z-index: 2; }
        .stats__item { text-align: center; }
        .stats__number { font-size: 48px; font-weight: 900; color: #fff; margin-bottom: 4px; }
        .stats__number span { color: var(--theme-welcome-accent, #10b981); }
        .stats__label { font-size: 15px; color: rgba(255,255,255,0.6); font-weight: 600; }

        /* ===== 10. VPS PLANS ===== */
        .vps { padding: 80px 0; background: var(--theme-body-bg, #f7f9fc); }
        .vps__layout { display: grid; grid-template-columns: 300px 1fr; gap: 40px; align-items: center; }
        .vps__visual {
            background: linear-gradient(135deg, var(--theme-primary, #405189), var(--theme-accent, #6366f1));
            border-radius: 20px; padding: 40px; display: flex; flex-direction: column; align-items: center;
            justify-content: center; min-height: 360px; color: #fff; text-align: center;
        }
        .vps__visual h3 { font-size: 22px; font-weight: 800; margin-bottom: 8px; }
        .vps__visual p { font-size: 14px; opacity: 0.75; }
        .vps__server-rack { display: flex; flex-direction: column; gap: 8px; width: 200px; margin: 0 auto 20px; }
        .vps__rack-unit { display: flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); border-radius: 6px; padding: 10px 12px; }
        .vps__rack-led { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
        .vps__rack-led--on { background: #22c55e; box-shadow: 0 0 6px #22c55e; }
        .vps__rack-led--blink { background: #f59e0b; box-shadow: 0 0 6px #f59e0b; animation: ledBlink 1.5s ease-in-out infinite; }
        .vps__rack-slots { flex: 1; height: 4px; background: repeating-linear-gradient(90deg, rgba(255,255,255,0.15) 0px, rgba(255,255,255,0.15) 8px, transparent 8px, transparent 12px); border-radius: 2px; }
        @keyframes ledBlink { 0%,100% { opacity: 1; } 50% { opacity: 0.2; } }
        .vps__grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .vps-card {
            background: var(--theme-card-bg, #fff); border-radius: 14px; padding: 24px;
            border: 1px solid var(--theme-border-color, #e2e8f0); transition: all 0.3s; position: relative;
        }
        .vps-card:hover { transform: translateY(-4px); box-shadow: 0 15px 50px rgba(0,0,0,0.08); }
        .vps-card__badge {
            position: absolute; top: 12px; right: 12px; padding: 3px 10px;
            border-radius: 6px; font-size: 10px; font-weight: 700; text-transform: uppercase;
        }
        .vps-card__badge--popular { background: var(--theme-primary, #405189); color: #fff; }
        .vps-card__badge--value { background: var(--theme-welcome-accent, #10b981); color: #fff; }
        .vps-card__name { font-size: 18px; font-weight: 800; color: var(--theme-text-color, #1e293b); margin-bottom: 12px; }
        .vps-card__specs { display: flex; flex-direction: column; gap: 8px; margin-bottom: 16px; }
        .vps-card__spec { display: flex; align-items: center; gap: 8px; font-size: 14px; color: var(--theme-muted-color, #64748b); }
        .vps-card__spec i { color: var(--theme-primary, #405189); font-size: 16px; width: 18px; text-align: center; }
        .vps-card__price { font-size: 28px; font-weight: 900; color: var(--theme-text-color, #1e293b); }
        .vps-card__price small { font-size: 14px; font-weight: 600; color: var(--theme-muted-color, #94a3b8); }
        .vps-card__btn {
            display: block; width: 100%; margin-top: 12px; padding: 10px; text-align: center;
            background: var(--theme-body-bg, #f7f9fc); color: var(--theme-primary, #405189);
            border-radius: 8px; font-weight: 700; font-size: 13px; transition: all 0.2s;
        }
        .vps-card__btn:hover { background: var(--theme-primary, #405189); color: #fff; }

        /* ===== 11. TESTIMONIALS ===== */
        .testimonials { padding: 80px 0; }
        .testimonials__grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .testimonial-card {
            background: var(--theme-card-bg, #fff); border-radius: 16px; padding: 32px;
            border: 1px solid var(--theme-border-color, #e2e8f0); transition: all 0.3s;
        }
        .testimonial-card:hover { transform: translateY(-4px); box-shadow: 0 15px 50px rgba(0,0,0,0.06); }
        .testimonial-card__stars { margin-bottom: 16px; color: #f59e0b; font-size: 16px; display: flex; gap: 2px; }
        .testimonial-card__text { font-size: 15px; color: var(--theme-text-color, #1e293b); line-height: 1.7; margin-bottom: 20px; font-style: italic; }
        .testimonial-card__author { display: flex; align-items: center; gap: 12px; }
        .testimonial-card__avatar {
            width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 18px; font-weight: 800; color: #fff;
        }
        .testimonial-card__avatar--1 { background: var(--theme-primary, #405189); }
        .testimonial-card__avatar--2 { background: var(--theme-accent, #6366f1); }
        .testimonial-card__avatar--3 { background: var(--theme-welcome-accent, #10b981); }
        .testimonial-card__name { font-size: 15px; font-weight: 700; color: var(--theme-text-color, #1e293b); }
        .testimonial-card__role { font-size: 13px; color: var(--theme-muted-color, #94a3b8); }

        /* ===== 12. FAQ ===== */
        .faq { padding: 80px 0; background: var(--theme-body-bg, #f7f9fc); }
        .faq__list { max-width: 760px; margin: 0 auto; }
        .faq__item {
            background: var(--theme-card-bg, #fff); border-radius: 12px;
            border: 1px solid var(--theme-border-color, #e2e8f0);
            margin-bottom: 12px; overflow: hidden; transition: box-shadow 0.3s;
        }
        .faq__item:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.04); }
        .faq__question {
            width: 100%; display: flex; align-items: center; justify-content: space-between;
            padding: 20px 24px; background: none; border: none; cursor: pointer;
            font-size: 16px; font-weight: 700; color: var(--theme-text-color, #1e293b);
            text-align: left; font-family: inherit;
        }
        .faq__question i { font-size: 18px; color: var(--theme-muted-color, #94a3b8); transition: transform 0.3s; }
        .faq__answer { padding: 0 24px 20px; font-size: 15px; color: var(--theme-muted-color, #64748b); line-height: 1.7; }

        /* ===== 13. CTA BANNER ===== */
        .cta-banner {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--theme-hero-bg-start, #0c1222), var(--theme-hero-bg-end, #1a1a3e));
            text-align: center; position: relative; overflow: hidden;
        }
        .cta-banner::before {
            content: ''; position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .cta-banner__inner { position: relative; z-index: 2; }
        .cta-banner__title { font-size: 40px; font-weight: 900; color: #fff; margin-bottom: 16px; }
        .cta-banner__desc { font-size: 18px; color: rgba(255,255,255,0.6); max-width: 520px; margin: 0 auto 32px; }
        .cta-banner__note { font-size: 14px; color: rgba(255,255,255,0.4); margin-top: 16px; }

        /* ===== 14. FOOTER ===== */
        .footer { background: var(--theme-footer-bg, #0f1117); color: rgba(255,255,255,0.6); padding: 60px 0 0; }
        .footer__grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 48px; }
        .footer__brand { font-size: 22px; font-weight: 900; color: #fff; margin-bottom: 16px; display: flex; align-items: center; gap: 4px; }
        .footer__brand-dot { width: 8px; height: 8px; background: var(--theme-welcome-accent, #10b981); border-radius: 50%; }
        .footer__desc { font-size: 14px; line-height: 1.7; margin-bottom: 20px; }
        .footer__contact-item { display: flex; align-items: center; gap: 8px; font-size: 14px; margin-bottom: 10px; }
        .footer__contact-item i { color: var(--theme-welcome-accent, #10b981); font-size: 16px; width: 20px; text-align: center; }
        .footer__social { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
        .footer__social a { width: 34px; height: 34px; border-radius: 8px; display: grid; place-items: center; background: rgba(255,255,255,.06); color: inherit; font-size: 17px; text-decoration: none; }
        .footer__social a:hover { color: var(--theme-welcome-accent, #10b981); background: rgba(255,255,255,.1); }
        .footer__col-title { font-size: 15px; font-weight: 700; color: #fff; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 0.5px; }
        .footer__link { display: block; font-size: 14px; margin-bottom: 10px; transition: color 0.2s; }
        .footer__link:hover { color: #fff; }
        .footer__bottom {
            border-top: 1px solid rgba(255,255,255,0.08); padding: 20px 0;
            display: flex; align-items: center; justify-content: space-between; font-size: 13px;
        }
        .footer__payments { display: flex; gap: 12px; align-items: center; }
        .footer__payment-icon {
            width: 42px; height: 28px; background: rgba(255,255,255,0.08); border-radius: 4px;
            display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.5);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .hero__inner { grid-template-columns: 1fr; text-align: center; }
            .hero__visual { display: none; }
            .hero__desc { margin-left: auto; margin-right: auto; }
            .hero__stats { justify-content: center; }
            .hosting-plans__grid { grid-template-columns: 1fr 1fr; }
            .hosting-plans__promo { grid-column: 1 / -1; }
            .vps__layout { grid-template-columns: 1fr; }
            .vps__visual { display: none; }
            .main-nav__mega { min-width: 480px; }
        }
        @media (max-width: 768px) {
            .section-title { font-size: 28px; }
            .top-bar__left { display: none; }
            .main-nav__menu { display: none; }
            .main-nav__hamburger { display: block; }
            .main-nav__mobile-menu {
                position: fixed; top: 64px; left: 0; right: 0; bottom: 0;
                background: var(--theme-nav-bg, #0f1117); padding: 24px; overflow-y: auto; z-index: 140;
            }
            .main-nav__mobile-menu a {
                display: block; padding: 14px 0; color: rgba(255,255,255,0.7);
                font-size: 16px; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.06);
            }
            .hero { padding: 60px 0; }
            .hero__title { font-size: 34px; }
            .hero__title-sub { font-size: 20px; }
            .hero__stats { flex-direction: column; align-items: center; }
            .promo-cards__grid { grid-template-columns: 1fr 1fr; }
            .hosting-plans__grid { grid-template-columns: 1fr; }
            .infra__grid { grid-template-columns: 1fr; }
            .stats__grid { grid-template-columns: repeat(2, 1fr); gap: 32px; }
            .stats__number { font-size: 36px; }
            .vps__grid { grid-template-columns: 1fr; }
            .testimonials__grid { grid-template-columns: 1fr; }
            .footer__grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) {
            .promo-cards__grid { grid-template-columns: 1fr; }
            .footer__grid { grid-template-columns: 1fr; }
            .footer__bottom { flex-direction: column; gap: 12px; text-align: center; }
            .hero__title { font-size: 28px; }
            .cta-banner__title { font-size: 28px; }
            /* Four links and three dividers, or a long brand name beside the
               cart, login and menu buttons, are wider than a phone. */
            .top-bar__right { gap: 10px; }
            .top-bar__right .top-bar__divider { display: none; }
            .main-nav__brand { font-size: 20px; min-width: 0; }
            .main-nav__right { gap: 6px; }
        }
        /* ===== DARK MODE ===== */
        :root[data-theme="dark"] {
            --theme-body-bg: #0f172a;
            --theme-card-bg: #1e293b;
            --theme-text-color: #e2e8f0;
            --theme-heading-color: #f1f5f9;
            --theme-muted-color: #94a3b8;
            --theme-border-color: #334155;
            --theme-input-bg: #1e293b;
            --theme-input-border: #475569;
            --theme-table-header-bg: #1e293b;
            --theme-card-shadow: rgba(0,0,0,0.3);
            --theme-overlay-bg: rgba(0,0,0,0.7);
        }
        :root[data-theme="dark"] body {
            background: var(--theme-body-bg) !important;
            color: var(--theme-text-color) !important;
        }
        :root[data-theme="dark"] .section-title,
        :root[data-theme="dark"] .section-subtitle { color: var(--theme-text-color); }
        :root[data-theme="dark"] .plan-card,
        :root[data-theme="dark"] .infra-card,
        :root[data-theme="dark"] .testimonial-card,
        :root[data-theme="dark"] .vps-card,
        :root[data-theme="dark"] .faq__item {
            background: var(--theme-card-bg) !important;
            border-color: var(--theme-border-color) !important;
        }
        :root[data-theme="dark"] .plan-card__name,
        :root[data-theme="dark"] .infra-card__title,
        :root[data-theme="dark"] .vps-card__name,
        :root[data-theme="dark"] .vps-card__price,
        :root[data-theme="dark"] .plan-card__price,
        :root[data-theme="dark"] .faq__question,
        :root[data-theme="dark"] .testimonial-card__name,
        :root[data-theme="dark"] .testimonial-card__text {
            color: var(--theme-text-color) !important;
        }
        :root[data-theme="dark"] .plan-card__subtitle,
        :root[data-theme="dark"] .plan-card__price small,
        :root[data-theme="dark"] .infra-card__desc,
        :root[data-theme="dark"] .vps-card__spec,
        :root[data-theme="dark"] .faq__answer,
        :root[data-theme="dark"] .testimonial-card__role {
            color: var(--theme-muted-color) !important;
        }
        :root[data-theme="dark"] .plan-card__feature {
            color: var(--theme-text-color) !important;
            border-color: var(--theme-border-color) !important;
        }
        :root[data-theme="dark"] .plan-card__feature span { color: var(--theme-text-color) !important; }
        :root[data-theme="dark"] .plan-card__btn--outline {
            border-color: var(--theme-border-color) !important;
            color: var(--theme-text-color) !important;
        }
        :root[data-theme="dark"] .domain-search {
            background: var(--theme-body-bg) !important;
        }
        :root[data-theme="dark"] .domain-search__bar {
            background: var(--theme-card-bg) !important;
            border-color: var(--theme-border-color) !important;
        }
        :root[data-theme="dark"] .domain-search__input {
            color: var(--theme-text-color) !important;
        }
        :root[data-theme="dark"] .domain-search__ext {
            background: var(--theme-card-bg) !important;
            border-color: var(--theme-border-color) !important;
        }
        :root[data-theme="dark"] .domain-search__ext-name { color: var(--theme-text-color) !important; }
        :root[data-theme="dark"] .hosting-plans,
        :root[data-theme="dark"] .faq,
        :root[data-theme="dark"] .vps {
            background: var(--theme-body-bg) !important;
        }
        :root[data-theme="dark"] .hero__callout {
            background: var(--theme-card-bg) !important;
            color: var(--theme-text-color) !important;
        }
        :root[data-theme="dark"] .vps-card__btn {
            background: var(--theme-card-bg) !important;
        }
        /* Dark mode toggle button */
        .dark-toggle { transition: color 0.2s; }
        .dark-toggle:hover { color: #fff !important; }

        /* =====================================================================
           MODERN LANDING OVERHAUL (scoped to body.landing)
           ===================================================================== */
        :root body.landing {
            --land-bg: #f5f7fc;
            --land-surface: #ffffff;
            --land-surface-2: #f8fafc;
            --land-ink: #0b1220;
            --land-muted: #5a6a82;
            --land-line: rgba(15, 23, 42, 0.08);
            --land-line-strong: rgba(15, 23, 42, 0.14);
            --land-blue: #2563eb;
            --land-indigo: #4f46e5;
            --land-teal: #10b981;
            --land-cyan: #06b6d4;
            --land-violet: #7c3aed;
            --land-radius: 20px;
            --land-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 14px 36px -16px rgba(15, 23, 42, 0.16);
            --land-shadow-hover: 0 2px 4px rgba(15, 23, 42, 0.05), 0 28px 60px -22px rgba(37, 99, 235, 0.28);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
            background: var(--land-bg) !important;
            color: var(--land-ink);
        }
        :root[data-theme="dark"] body.landing {
            --land-bg: #070b16;
            --land-surface: #0f172a;
            --land-surface-2: #131c33;
            --land-ink: #e8eefc;
            --land-muted: #93a4c0;
            --land-line: rgba(148, 163, 184, 0.14);
            --land-line-strong: rgba(148, 163, 184, 0.24);
            --land-shadow: 0 1px 2px rgba(0, 0, 0, 0.3), 0 14px 36px -16px rgba(0, 0, 0, 0.6);
            --land-shadow-hover: 0 2px 4px rgba(0, 0, 0, 0.35), 0 28px 60px -22px rgba(37, 99, 235, 0.35);
        }
        :root body.landing .section-title,
        :root body.landing .hero__title,
        :root body.landing .hero__title-sub,
        :root body.landing .hero__mockup-title,
        :root body.landing .plan-card__name,
        :root body.landing .infra-card__title,
        :root body.landing .vps-card__name,
        :root body.landing .vps__visual h3,
        :root body.landing .hosting-plans__promo h3,
        :root body.landing .cta-banner__title,
        :root body.landing .oca__title,
        :root body.landing .footer__brand,
        :root body.landing .main-nav__brand {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif !important;
        }

        /* ---- Section headings ---- */
        :root body.landing .section-title {
            color: var(--land-ink);
            font-size: clamp(28px, 3.6vw, 42px);
            font-weight: 800;
            letter-spacing: -1.2px;
            line-height: 1.15;
            margin-bottom: 14px;
            position: relative;
        }
        :root body.landing .section-title::before {
            content: '';
            display: block;
            width: 48px;
            height: 4px;
            border-radius: 999px;
            margin: 0 auto 18px;
            background: linear-gradient(90deg, var(--land-teal), var(--land-cyan) 50%, var(--land-blue));
        }
        :root body.landing .section-subtitle {
            color: var(--land-muted);
            font-size: 17px;
            line-height: 1.65;
            max-width: 620px;
            margin-bottom: 46px;
        }

        /* ---- Buttons ---- */
        :root body.landing .btn-accent {
            background: linear-gradient(135deg, #2563eb, #4f46e5) !important;
            border-radius: 999px !important;
            font-weight: 700;
            letter-spacing: 0.01em;
            box-shadow: 0 10px 28px -8px rgba(37, 99, 235, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.18) !important;
            transition: transform 0.22s cubic-bezier(0.2, 0.7, 0.2, 1), box-shadow 0.22s, filter 0.22s;
        }
        :root body.landing .btn-accent:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 16px 36px -8px rgba(37, 99, 235, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.22) !important;
            filter: brightness(1.06);
        }
        :root body.landing .btn-primary {
            background: linear-gradient(135deg, #2563eb, #4f46e5) !important;
            border-radius: 999px !important;
        }

        /* ---- Top bar ---- */
        :root body.landing .top-bar {
            background: rgba(5, 9, 20, 0.92) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06) !important;
            font-size: 12.5px;
            letter-spacing: 0.01em;
        }
        :root body.landing .top-bar__item {
            color: rgba(255, 255, 255, 0.62);
            transition: color 0.2s;
        }
        :root body.landing .top-bar__item:hover { color: #fff; }
        :root body.landing .top-bar__language-menu {
            border-radius: 14px;
            padding: 8px;
            border: 1px solid var(--land-line);
            box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.35);
            background: var(--land-surface);
            color: var(--land-ink);
        }
        :root body.landing .top-bar__language-option {
            border-radius: 8px;
            font-size: 13px;
            padding: 8px 12px;
        }
        :root body.landing .top-bar__language-option:hover,
        :root body.landing .top-bar__language-option--active {
            background: rgba(37, 99, 235, 0.08);
            color: var(--land-blue);
        }

        /* ---- Main navigation (glass) ---- */
        :root body.landing .main-nav {
            background: rgba(8, 13, 30, 0.78) !important;
            backdrop-filter: blur(20px) saturate(160%);
            -webkit-backdrop-filter: blur(20px) saturate(160%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        }
        :root body.landing .main-nav.scrolled {
            background: rgba(8, 13, 30, 0.94) !important;
            box-shadow: 0 12px 40px -12px rgba(0, 0, 0, 0.55) !important;
        }
        :root body.landing .main-nav__inner { height: 70px; }
        :root body.landing .main-nav__brand {
            font-size: 25px;
            letter-spacing: -0.6px;
            color: #fff;
        }
        :root body.landing .main-nav__brand-dot {
            background: linear-gradient(135deg, #5eead4, #34d399) !important;
            box-shadow: 0 0 12px rgba(52, 211, 153, 0.8);
            width: 9px;
            height: 9px;
        }
        :root body.landing .main-nav__menu { gap: 2px; }
        :root body.landing .main-nav__link {
            padding: 10px 14px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.72);
            transition: color 0.2s, background 0.2s;
        }
        :root body.landing .main-nav__link:hover,
        :root body.landing .main-nav__item:hover > .main-nav__link {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }
        :root body.landing .main-nav__dropdown,
        :root body.landing .main-nav__mega {
            background: var(--land-surface);
            border: 1px solid var(--land-line);
            box-shadow: 0 30px 70px -20px rgba(2, 6, 23, 0.45);
        }
        :root body.landing .main-nav__dropdown { border-radius: 16px; padding: 8px; min-width: 240px; }
        :root body.landing .main-nav__mega { border-radius: 20px; padding: 20px; }
        :root body.landing .main-nav__dropdown-link {
            color: var(--land-ink);
            border-radius: 10px;
            padding: 10px 12px;
            font-weight: 500;
        }
        :root body.landing .main-nav__dropdown-link:hover {
            background: rgba(37, 99, 235, 0.08);
            color: var(--land-blue) !important;
        }
        :root body.landing .main-nav__dropdown-link i { color: var(--land-blue) !important; }
        :root body.landing .main-nav__mega-promo {
            background: linear-gradient(120deg, #2563eb, #4f46e5 55%, #0ea5e9) !important;
            border-radius: 14px;
            padding: 16px 20px;
        }
        :root body.landing .main-nav__mega-promo-btn {
            border-radius: 999px;
            padding: 9px 18px;
            color: #1d4ed8;
        }
        :root body.landing .main-nav__cart {
            color: rgba(255, 255, 255, 0.75);
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            transition: background 0.2s, color 0.2s;
        }
        :root body.landing .main-nav__cart:hover { background: rgba(255, 255, 255, 0.1); color: #fff; }
        :root body.landing .main-nav__login {
            padding: 9px 20px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.06);
            font-weight: 600;
            transition: all 0.2s;
        }
        :root body.landing .main-nav__login:hover {
            border-color: transparent !important;
            background: linear-gradient(135deg, #10b981, #0ea5e9) !important;
            color: #fff !important;
            box-shadow: 0 8px 24px -8px rgba(16, 185, 129, 0.6);
        }

        /* ---- Hero ---- */
        :root body.landing .hero {
            padding: 104px 0 112px;
            background:
                radial-gradient(900px 480px at 78% 8%, rgba(37, 99, 235, 0.38), transparent 65%),
                radial-gradient(700px 420px at 12% 92%, rgba(16, 185, 129, 0.22), transparent 65%),
                radial-gradient(560px 360px at 48% 50%, rgba(124, 58, 237, 0.16), transparent 70%),
                linear-gradient(135deg, #060a18 0%, #0b1533 52%, #0e1236 100%);
        }
        :root body.landing .hero::before {
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: radial-gradient(ellipse 85% 75% at 50% 40%, #000 40%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 85% 75% at 50% 40%, #000 40%, transparent 100%);
        }
        :root body.landing .hero__orb { filter: blur(100px); opacity: 0.42; }
        :root body.landing .hero__orb--1 { background: #2563eb; width: 460px; height: 460px; }
        :root body.landing .hero__orb--2 { background: #10b981; width: 340px; height: 340px; }
        :root body.landing .hero__orb--3 { background: #7c3aed; width: 260px; height: 260px; }
        :root body.landing .hero__inner {
            grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
            gap: 56px;
        }
        :root body.landing .hero__badge {
            background: rgba(16, 185, 129, 0.12) !important;
            border: 1px solid rgba(94, 234, 212, 0.32) !important;
            color: #5eead4 !important;
            padding: 8px 16px;
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 0.02em;
            backdrop-filter: blur(8px);
            margin-bottom: 22px;
        }
        :root body.landing .hero__title {
            font-size: clamp(38px, 5vw, 62px);
            line-height: 1.04;
            letter-spacing: -2px;
            margin-bottom: 14px;
            color: #fff;
        }
        :root body.landing .hero__title span {
            background: linear-gradient(110deg, #5eead4 0%, #34d399 38%, #60a5fa 100%) !important;
            -webkit-background-clip: text !important;
            background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            color: transparent !important;
        }
        :root body.landing .hero__title-sub {
            font-size: clamp(20px, 2.2vw, 26px);
            color: rgba(255, 255, 255, 0.78);
            font-weight: 700;
            letter-spacing: -0.4px;
            margin-bottom: 16px;
        }
        :root body.landing .hero__desc {
            color: rgba(226, 232, 240, 0.68);
            font-size: 17px;
            line-height: 1.75;
            max-width: 520px;
            margin-bottom: 30px;
        }
        :root body.landing .hero__stats { gap: 12px; flex-wrap: wrap; margin-bottom: 34px; }
        :root body.landing .hero__stat {
            padding: 11px 18px;
            border-radius: 999px !important;
            background: rgba(255, 255, 255, 0.06) !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            backdrop-filter: blur(10px);
            font-size: 13.5px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }
        :root body.landing .hero__stat i { color: #5eead4 !important; }

        /* Hero visual: glass control-panel mockup */
        :root body.landing .hero__visual {
            position: relative;
            min-height: 440px;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1200px;
        }
        :root body.landing .hero__visual::before {
            content: '';
            position: absolute;
            width: 82%;
            aspect-ratio: 1;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.35), transparent 65%);
            filter: blur(30px);
            z-index: 0;
        }
        :root body.landing .hero__mockup {
            position: relative;
            z-index: 1;
            width: min(100%, 460px);
            border-radius: 22px;
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.11), rgba(255, 255, 255, 0.04));
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 40px 90px -30px rgba(0, 0, 0, 0.8), inset 0 1px 0 rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(24px) saturate(150%);
            -webkit-backdrop-filter: blur(24px) saturate(150%);
            overflow: hidden;
            transform: rotateY(-5deg) rotateX(3deg);
            animation: heroMockFloat 7s ease-in-out infinite;
        }
        @keyframes heroMockFloat {
            0%, 100% { transform: rotateY(-5deg) rotateX(3deg) translateY(0); }
            50% { transform: rotateY(-5deg) rotateX(3deg) translateY(-12px); }
        }
        :root body.landing .hero__mockup-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 16px;
            background: rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.09);
            font-size: 11.5px;
            color: rgba(255, 255, 255, 0.55);
        }
        :root body.landing .hero__mockup-dots { display: flex; gap: 5px; }
        :root body.landing .hero__mockup-dots i {
            width: 9px; height: 9px; border-radius: 50%; background: rgba(255, 255, 255, 0.22);
        }
        :root body.landing .hero__mockup-dots i:nth-child(1) { background: #fb7185; }
        :root body.landing .hero__mockup-dots i:nth-child(2) { background: #fbbf24; }
        :root body.landing .hero__mockup-dots i:nth-child(3) { background: #34d399; }
        :root body.landing .hero__mockup-url {
            display: inline-flex; align-items: center; gap: 5px;
            margin: 0 auto; padding: 4px 12px; border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            font-weight: 500; letter-spacing: 0.01em;
        }
        :root body.landing .hero__mockup-live {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 10px; font-weight: 700; letter-spacing: 0.08em;
            color: #6ee7b7;
        }
        :root body.landing .hero__mockup-live i { font-size: 7px; color: #34d399; }
        :root body.landing .hero__mockup-body { padding: 20px; }
        :root body.landing .hero__mockup-head {
            display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;
            margin-bottom: 18px;
        }
        :root body.landing .hero__mockup-kicker {
            font-size: 9.5px; font-weight: 800; letter-spacing: 0.14em;
            color: rgba(148, 197, 255, 0.85); margin-bottom: 4px;
        }
        :root body.landing .hero__mockup-title {
            font-size: 17px; font-weight: 700; color: #fff; letter-spacing: -0.3px;
        }
        :root body.landing .hero__mockup-uptime {
            text-align: right;
            padding: 8px 12px;
            border-radius: 12px;
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(94, 234, 212, 0.24);
        }
        :root body.landing .hero__mockup-uptime-value {
            display: block; font-size: 16px; font-weight: 800; color: #6ee7b7; line-height: 1.1;
        }
        :root body.landing .hero__mockup-uptime-label {
            font-size: 8.5px; font-weight: 700; letter-spacing: 0.1em; color: rgba(167, 243, 208, 0.7);
        }
        :root body.landing .hero__mockup-chart {
            display: flex; align-items: flex-end; gap: 6px;
            height: 84px; padding: 12px 14px;
            border-radius: 14px;
            background: rgba(2, 6, 23, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.07);
            margin-bottom: 18px;
        }
        :root body.landing .hero__mockup-chart span {
            flex: 1;
            height: var(--h, 50%);
            border-radius: 5px 5px 2px 2px;
            background: linear-gradient(180deg, #38bdf8, rgba(37, 99, 235, 0.35));
            opacity: 0.85;
            animation: heroBarPulse 3.2s ease-in-out infinite alternate;
            animation-delay: calc(var(--h, 50%) * -0.03s);
        }
        :root body.landing .hero__mockup-chart span:nth-child(3n) {
            background: linear-gradient(180deg, #34d399, rgba(16, 185, 129, 0.3));
        }
        @keyframes heroBarPulse {
            from { transform: scaleY(0.86); opacity: 0.55; }
            to { transform: scaleY(1); opacity: 1; }
        }
        :root body.landing .hero__mockup-rows { display: flex; flex-direction: column; gap: 9px; }
        :root body.landing .hero__mockup-row {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 12px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.07);
        }
        :root body.landing .hero__mockup-ico {
            width: 34px; height: 34px; flex: 0 0 auto;
            display: grid; place-items: center;
            border-radius: 10px;
            background: rgba(56, 189, 248, 0.16);
            color: #7dd3fc; font-size: 17px;
        }
        :root body.landing .hero__mockup-ico--violet { background: rgba(167, 139, 250, 0.16); color: #c4b5fd; }
        :root body.landing .hero__mockup-ico--green { background: rgba(52, 211, 153, 0.16); color: #6ee7b7; }
        :root body.landing .hero__mockup-rowtext { flex: 1; min-width: 0; }
        :root body.landing .hero__mockup-rowtext strong {
            display: block; font-size: 12.5px; font-weight: 700; color: #fff; line-height: 1.25;
        }
        :root body.landing .hero__mockup-rowtext span {
            display: block; font-size: 10.5px; color: rgba(226, 232, 240, 0.55); margin-top: 1px;
        }
        :root body.landing .hero__mockup-row em {
            font-style: normal; font-size: 12px; font-weight: 800; color: #93c5fd;
        }
        :root body.landing .hero__mockup-row em.ok { color: #6ee7b7; }
        :root body.landing .hero__callout {
            position: absolute;
            z-index: 3;
            padding: 12px 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.97) !important;
            color: #0b1220 !important;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 22px 50px -14px rgba(0, 0, 0, 0.55) !important;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: -0.1px;
            animation: heroCalloutFloat 5.5s ease-in-out infinite;
            backdrop-filter: blur(10px);
        }
        :root body.landing .hero__callout--1 { top: -34px; left: -8px; }
        :root body.landing .hero__callout--2 { bottom: -56px; right: -4px; animation-delay: 1.6s; }
        :root body.landing .hero__callout--1 i { color: #059669 !important; }
        :root body.landing .hero__callout--2 i { color: #4f46e5 !important; }
        :root body.landing .hero__callout i {
            font-size: 17px;
            width: 30px; height: 30px;
            display: inline-grid; place-items: center;
            border-radius: 9px;
            background: rgba(37, 99, 235, 0.08);
        }
        @keyframes heroCalloutFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* ---- Domain search ---- */
        :root body.landing .domain-search {
            padding: 72px 0 52px;
            background: var(--land-bg) !important;
        }
        :root body.landing .domain-search__bar {
            max-width: 720px;
            border-radius: 999px;
            border: 1px solid var(--land-line-strong);
            background: var(--land-surface);
            box-shadow: 0 18px 50px -22px rgba(15, 23, 42, 0.22);
            padding: 6px;
            margin-bottom: 34px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        :root body.landing .domain-search__bar:focus-within {
            border-color: rgba(37, 99, 235, 0.55) !important;
            box-shadow: 0 18px 50px -18px rgba(37, 99, 235, 0.35), 0 0 0 4px rgba(37, 99, 235, 0.1) !important;
        }
        :root body.landing .domain-search__icon { padding: 0 10px 0 18px; color: var(--land-muted); }
        :root body.landing .domain-search__input {
            padding: 14px 6px;
            color: var(--land-ink);
            font-size: 15.5px;
        }
        :root body.landing .domain-search__input::placeholder { color: var(--land-muted); opacity: 0.8; }
        :root body.landing .domain-search__btn {
            padding: 13px 28px;
            border-radius: 999px;
            background: linear-gradient(135deg, #2563eb, #4f46e5) !important;
            box-shadow: 0 8px 22px -8px rgba(37, 99, 235, 0.55);
            display: inline-flex; align-items: center; gap: 8px;
            transition: filter 0.2s, transform 0.2s;
        }
        :root body.landing .domain-search__btn:hover { filter: brightness(1.08); transform: translateY(-1px); }
        :root body.landing .domain-search__extensions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 14px;
            overflow: visible;
            padding-bottom: 0;
        }
        :root body.landing .domain-search__ext {
            flex: 0 1 132px;
            padding: 16px 18px;
            border-radius: 16px;
            background: var(--land-surface);
            border: 1px solid var(--land-line);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
            transition: transform 0.25s cubic-bezier(0.2, 0.7, 0.2, 1), box-shadow 0.25s, border-color 0.25s;
        }
        :root body.landing .domain-search__ext:hover {
            transform: translateY(-5px);
            border-color: rgba(37, 99, 235, 0.35) !important;
            box-shadow: 0 18px 38px -16px rgba(37, 99, 235, 0.35) !important;
        }
        :root body.landing .domain-search__ext-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 21px;
            font-weight: 800;
            color: var(--land-ink);
            letter-spacing: -0.5px;
        }
        :root body.landing .domain-search__ext-price { color: var(--land-muted); font-size: 13px; }
        :root body.landing .domain-search__ext-link { color: var(--land-blue); }

        /* ---- Promo cards ---- */
        :root body.landing .promo-cards { padding: 36px 0 72px; }
        :root body.landing .promo-cards__grid {
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }
        :root body.landing .promo-card {
            padding: 26px 24px;
            border-radius: var(--land-radius);
            box-shadow: 0 20px 50px -24px rgba(15, 23, 42, 0.45);
            transition: transform 0.3s cubic-bezier(0.2, 0.7, 0.2, 1), box-shadow 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.16);
            min-height: 196px;
            display: flex;
            flex-direction: column;
        }
        :root body.landing .promo-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 34px 70px -26px rgba(15, 23, 42, 0.6);
        }
        :root body.landing .promo-card::after {
            width: 170px; height: 170px; top: -70px; right: -60px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.22), transparent 70%);
        }
        :root body.landing .promo-card--1 { background: linear-gradient(135deg, #f59e0b, #ea580c 60%, #db2777) !important; }
        :root body.landing .promo-card--2 { background: linear-gradient(135deg, #059669, #0891b2) !important; }
        :root body.landing .promo-card--3 { background: linear-gradient(135deg, #2563eb, #6d28d9) !important; }
        :root body.landing .promo-card--4 { background: linear-gradient(135deg, #0f172a, #334155) !important; }
        :root body.landing .promo-card__title { font-size: 17px; letter-spacing: -0.2px; }
        :root body.landing .promo-card__subtitle { opacity: 0.86; font-size: 12.5px; }
        :root body.landing .promo-card__prices { margin-top: auto; }
        :root body.landing .promo-card__new { font-size: 30px; letter-spacing: -1px; }
        :root body.landing .promo-card__cta {
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            padding: 9px 18px;
            align-self: flex-start;
            transition: background 0.2s, transform 0.2s;
        }
        :root body.landing .promo-card:hover .promo-card__cta { background: rgba(255, 255, 255, 0.3); transform: translateX(3px); }

        /* ---- Hosting plans ---- */
        :root body.landing .hosting-plans {
            padding: 88px 0 96px;
            background:
                radial-gradient(600px 320px at 85% 0%, rgba(37, 99, 235, 0.06), transparent 70%),
                var(--land-bg) !important;
        }
        :root body.landing .hosting-plans__grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: stretch;
            gap: 24px;
        }
        :root body.landing .hosting-plans__promo {
            flex: 0 0 280px;
            border-radius: var(--land-radius);
            padding: 32px 26px;
            background: linear-gradient(150deg, #1d4ed8, #4f46e5 55%, #7c3aed) !important;
            box-shadow: 0 26px 60px -24px rgba(37, 99, 235, 0.6);
            position: relative;
            overflow: hidden;
        }
        :root body.landing .hosting-plans__promo::after {
            content: '';
            position: absolute; width: 220px; height: 220px; right: -90px; bottom: -90px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
        }
        :root body.landing .hosting-plans__promo-icon { font-size: 40px; margin-bottom: 14px; }
        :root body.landing .hosting-plans__promo h3 { font-size: 23px; letter-spacing: -0.5px; }
        :root body.landing .hosting-plans__promo p { opacity: 0.86; font-size: 13.5px; }
        :root body.landing .hosting-plans__promo-btn {
            border-radius: 999px;
            padding: 11px 22px;
            color: #1d4ed8;
            box-shadow: 0 10px 24px -10px rgba(0, 0, 0, 0.35);
        }
        :root body.landing .plan-card {
            flex: 1 1 260px;
            max-width: 360px;
            padding: 32px 26px;
            border-radius: var(--land-radius) !important;
            background: var(--land-surface) !important;
            border: 1px solid var(--land-line) !important;
            box-shadow: var(--land-shadow);
            transition: transform 0.3s cubic-bezier(0.2, 0.7, 0.2, 1), box-shadow 0.3s, border-color 0.3s !important;
        }
        :root body.landing .plan-card:hover {
            transform: translateY(-7px) !important;
            box-shadow: var(--land-shadow-hover) !important;
            border-color: rgba(37, 99, 235, 0.3) !important;
        }
        :root body.landing .plan-card--popular {
            border-color: rgba(37, 99, 235, 0.45) !important;
            background: linear-gradient(180deg, rgba(37, 99, 235, 0.05), transparent 42%), var(--land-surface) !important;
            box-shadow: 0 22px 60px -24px rgba(37, 99, 235, 0.45) !important;
        }
        :root body.landing .plan-card__badge {
            top: 18px;
            right: 22px;
            border-radius: 999px;
            padding: 5px 13px;
            background: linear-gradient(135deg, #2563eb, #4f46e5) !important;
            letter-spacing: 0.06em;
            box-shadow: 0 8px 18px -8px rgba(37, 99, 235, 0.7);
        }
        :root body.landing .plan-card__icon {
            width: 52px; height: 52px;
            display: grid; place-items: center;
            border-radius: 14px;
            font-size: 25px;
            margin-bottom: 16px;
            color: var(--land-blue);
            background: rgba(37, 99, 235, 0.09);
        }
        :root body.landing .plan-card__name { color: var(--land-ink); font-size: 21px; letter-spacing: -0.4px; }
        :root body.landing .plan-card__subtitle { color: var(--land-muted); min-height: 40px; }
        :root body.landing .plan-card__price {
            color: var(--land-ink);
            font-size: 42px;
            letter-spacing: -1.5px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        :root body.landing .plan-card__price small { color: var(--land-muted); }
        :root body.landing .plan-card__feature {
            border-bottom-color: var(--land-line);
            color: var(--land-ink);
            font-size: 13.5px;
            padding: 9px 0;
        }
        :root body.landing .plan-card__feature i { color: var(--land-teal); }
        :root body.landing .plan-card__feature span { color: var(--land-ink); }
        :root body.landing .plan-card__cp { color: var(--land-muted); margin-bottom: 18px; }
        :root body.landing .plan-card__cp i { color: var(--land-blue); }
        :root body.landing .plan-card__btn {
            border-radius: 999px;
            padding: 14px 20px;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            transition: transform 0.2s, box-shadow 0.2s, background 0.2s, color 0.2s;
        }
        :root body.landing .plan-card__btn--primary {
            background: linear-gradient(135deg, #2563eb, #4f46e5) !important;
            box-shadow: 0 12px 26px -10px rgba(37, 99, 235, 0.6);
        }
        :root body.landing .plan-card__btn--primary:hover {
            filter: brightness(1.07);
            box-shadow: 0 16px 32px -10px rgba(37, 99, 235, 0.7);
        }
        :root body.landing .plan-card__btn--outline {
            border: 1px solid var(--land-line-strong) !important;
            color: var(--land-blue) !important;
        }
        :root body.landing .plan-card__btn--outline:hover {
            border-color: transparent !important;
            background: linear-gradient(135deg, #2563eb, #4f46e5) !important;
            color: #fff !important;
        }

        /* ---- Infrastructure ---- */
        :root body.landing .infra { padding: 88px 0 96px; }
        :root body.landing .infra__grid { gap: 22px; }
        :root body.landing .infra-card {
            padding: 30px 28px;
            border-radius: var(--land-radius) !important;
            background: var(--land-surface) !important;
            border: 1px solid var(--land-line) !important;
            box-shadow: var(--land-shadow);
            transition: transform 0.3s cubic-bezier(0.2, 0.7, 0.2, 1), box-shadow 0.3s, border-color 0.3s !important;
        }
        :root body.landing .infra-card:hover {
            transform: translateY(-7px) !important;
            box-shadow: var(--land-shadow-hover) !important;
            border-color: rgba(37, 99, 235, 0.28) !important;
        }
        :root body.landing .infra-card__icon {
            width: 54px; height: 54px;
            border-radius: 15px;
            font-size: 24px;
            margin-bottom: 18px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.5);
        }
        :root body.landing .infra-card__icon--1 { background: rgba(37, 99, 235, 0.1) !important; color: #2563eb !important; }
        :root body.landing .infra-card__icon--2 { background: rgba(16, 185, 129, 0.1) !important; color: #059669 !important; }
        :root body.landing .infra-card__icon--3 { background: rgba(6, 182, 212, 0.1) !important; color: #0891b2 !important; }
        :root body.landing .infra-card__icon--4 { background: rgba(245, 158, 11, 0.12) !important; color: #d97706 !important; }
        :root body.landing .infra-card__icon--5 { background: rgba(239, 68, 68, 0.1) !important; color: #dc2626 !important; }
        :root body.landing .infra-card__icon--6 { background: rgba(124, 58, 237, 0.1) !important; color: #7c3aed !important; }
        :root body.landing .infra-card__title { color: var(--land-ink); font-size: 18px; letter-spacing: -0.3px; }
        :root body.landing .infra-card__desc { color: var(--land-muted); font-size: 14px; line-height: 1.7; }

        /* ---- Stats ---- */
        :root body.landing .stats {
            padding: 72px 0;
            background:
                radial-gradient(720px 320px at 20% 0%, rgba(37, 99, 235, 0.35), transparent 70%),
                radial-gradient(600px 300px at 85% 100%, rgba(16, 185, 129, 0.25), transparent 70%),
                linear-gradient(135deg, #060a18, #0d1b3e 60%, #10143a) !important;
        }
        :root body.landing .stats::before {
            mask-image: linear-gradient(to bottom, transparent, #000 30%, #000 70%, transparent);
            -webkit-mask-image: linear-gradient(to bottom, transparent, #000 30%, #000 70%, transparent);
        }
        :root body.landing .stats__grid { gap: 18px; }
        :root body.landing .stats__item {
            padding: 18px 12px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(8px);
        }
        :root body.landing .stats__number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(34px, 4vw, 50px);
            letter-spacing: -1.5px;
            line-height: 1.05;
            margin-bottom: 6px;
        }
        :root body.landing .stats__number span {
            background: linear-gradient(120deg, #5eead4, #34d399 45%, #60a5fa) !important;
            -webkit-background-clip: text !important;
            background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            color: transparent !important;
        }
        :root body.landing .stats__label { color: rgba(226, 232, 240, 0.62); font-size: 13.5px; font-weight: 600; }

        /* ---- VPS ---- */
        :root body.landing .vps {
            padding: 88px 0 96px;
            background: var(--land-bg) !important;
        }
        :root body.landing .vps__layout { gap: 36px; }
        :root body.landing .vps__layout:not(:has(.vps-card)) {
            grid-template-columns: minmax(0, 460px);
            justify-content: center;
        }
        :root body.landing .vps__visual {
            border-radius: 24px;
            padding: 36px 30px;
            min-height: 340px;
            background:
                radial-gradient(320px 200px at 80% 0%, rgba(255, 255, 255, 0.2), transparent 70%),
                linear-gradient(150deg, #1d4ed8, #4f46e5 55%, #0e7490) !important;
            box-shadow: 0 26px 60px -24px rgba(37, 99, 235, 0.55);
        }
        :root body.landing .vps__server-rack { gap: 10px; margin-bottom: 22px; }
        :root body.landing .vps__rack-unit {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 9px;
            padding: 12px 14px;
            backdrop-filter: blur(8px);
        }
        :root body.landing .vps__visual h3 { font-size: 23px; letter-spacing: -0.5px; }
        :root body.landing .vps__visual p { opacity: 0.84; line-height: 1.6; }
        :root body.landing .vps__grid { gap: 18px; }
        :root body.landing .vps-card {
            border-radius: var(--land-radius) !important;
            padding: 26px 24px;
            background: var(--land-surface) !important;
            border: 1px solid var(--land-line) !important;
            box-shadow: var(--land-shadow);
            transition: transform 0.3s cubic-bezier(0.2, 0.7, 0.2, 1), box-shadow 0.3s, border-color 0.3s !important;
        }
        :root body.landing .vps-card:hover {
            transform: translateY(-7px) !important;
            box-shadow: var(--land-shadow-hover) !important;
            border-color: rgba(37, 99, 235, 0.28) !important;
        }
        :root body.landing .vps-card__badge { border-radius: 999px; padding: 4px 11px; letter-spacing: 0.06em; }
        :root body.landing .vps-card__badge--popular { background: linear-gradient(135deg, #2563eb, #4f46e5) !important; }
        :root body.landing .vps-card__badge--value { background: linear-gradient(135deg, #059669, #0d9488) !important; }
        :root body.landing .vps-card__name { color: var(--land-ink); font-size: 19px; }
        :root body.landing .vps-card__spec { color: var(--land-muted); }
        :root body.landing .vps-card__spec i { color: var(--land-teal); }
        :root body.landing .vps-card__price { color: var(--land-ink); font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -1px; }
        :root body.landing .vps-card__price small { color: var(--land-muted); }
        :root body.landing .vps-card__btn {
            border-radius: 999px;
            padding: 12px;
            background: rgba(37, 99, 235, 0.08);
            color: var(--land-blue);
            transition: all 0.2s;
        }
        :root body.landing .vps-card__btn:hover {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: #fff;
            box-shadow: 0 12px 26px -10px rgba(37, 99, 235, 0.6);
        }

        /* ---- Testimonials ---- */
        :root body.landing .testimonials { padding: 88px 0 96px; }
        :root body.landing .testimonials__grid { gap: 22px; }
        :root body.landing .testimonial-card {
            border-radius: var(--land-radius) !important;
            padding: 30px 28px;
            background: var(--land-surface) !important;
            border: 1px solid var(--land-line) !important;
            box-shadow: var(--land-shadow);
            transition: transform 0.3s cubic-bezier(0.2, 0.7, 0.2, 1), box-shadow 0.3s, border-color 0.3s !important;
        }
        :root body.landing .testimonial-card:hover {
            transform: translateY(-6px) !important;
            box-shadow: var(--land-shadow-hover) !important;
            border-color: rgba(37, 99, 235, 0.28) !important;
        }
        :root body.landing .testimonial-card__text { color: var(--land-ink); font-size: 14.5px; font-style: normal; }
        :root body.landing .testimonial-card__name { color: var(--land-ink); }
        :root body.landing .testimonial-card__role { color: var(--land-muted); }
        :root body.landing .testimonial-card__avatar { box-shadow: 0 8px 20px -8px rgba(37, 99, 235, 0.55); }

        /* ---- FAQ ---- */
        :root body.landing .faq {
            padding: 88px 0 96px;
            background: var(--land-bg) !important;
        }
        :root body.landing .faq__list { max-width: 820px; }
        :root body.landing .faq__item {
            border-radius: 16px !important;
            background: var(--land-surface) !important;
            border: 1px solid var(--land-line) !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
            margin-bottom: 12px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        :root body.landing .faq__item:hover {
            border-color: rgba(37, 99, 235, 0.28);
            box-shadow: 0 14px 34px -18px rgba(37, 99, 235, 0.35);
        }
        :root body.landing .faq__question {
            padding: 20px 24px;
            color: var(--land-ink);
            font-size: 15.5px;
            font-weight: 700;
        }
        :root body.landing .faq__question i { color: var(--land-blue); }
        :root body.landing .faq__answer { color: var(--land-muted); padding: 0 24px 22px; }

        /* ---- CTA banner ---- */
        :root body.landing .cta-banner {
            padding: 96px 0;
            background:
                radial-gradient(700px 340px at 18% 10%, rgba(37, 99, 235, 0.4), transparent 70%),
                radial-gradient(560px 300px at 84% 90%, rgba(16, 185, 129, 0.28), transparent 70%),
                linear-gradient(135deg, #060a18, #10143a 60%, #0d1b3e) !important;
        }
        :root body.landing .cta-banner::before {
            mask-image: radial-gradient(ellipse 80% 70% at 50% 50%, #000 30%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 50%, #000 30%, transparent 100%);
        }
        :root body.landing .cta-banner__title {
            font-size: clamp(30px, 4vw, 46px);
            letter-spacing: -1.2px;
            line-height: 1.12;
            margin-bottom: 14px;
        }
        :root body.landing .cta-banner__desc { color: rgba(226, 232, 240, 0.68); }
        :root body.landing .cta-banner__inner .btn-accent {
            padding: 17px 38px !important;
            font-size: 16px !important;
            border-radius: 999px !important;
        }
        :root body.landing .cta-banner__note { color: rgba(226, 232, 240, 0.45); }

        /* ---- One-click apps ---- */
        :root body.landing .oca { padding: 88px 0; }
        :root body.landing .oca__eyebrow { color: var(--land-blue); opacity: 0.9; }
        :root body.landing .oca__title { color: var(--land-ink); font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -1px; }
        :root body.landing .oca__sub { color: var(--land-muted); }
        :root body.landing .oca__points span { color: var(--land-muted); }
        :root body.landing .oca__points strong { color: var(--land-ink); }
        :root body.landing .oca__points i { color: var(--land-teal); opacity: 1; }
        :root body.landing .oca__cta {
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: #fff;
            box-shadow: 0 10px 24px -10px rgba(37, 99, 235, 0.55);
        }
        :root body.landing .oca__cta--ghost {
            background: transparent;
            color: var(--land-ink);
            border: 1px solid var(--land-line-strong);
            box-shadow: none;
            opacity: 1;
        }
        :root body.landing .oca__app {
            border: 1px solid var(--land-line);
            border-radius: 16px;
            background: var(--land-surface);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
            transition: transform 0.22s cubic-bezier(0.2, 0.7, 0.2, 1), box-shadow 0.22s, border-color 0.22s;
        }
        :root body.landing .oca__app:hover {
            border-color: rgba(37, 99, 235, 0.35);
            box-shadow: 0 16px 34px -16px rgba(37, 99, 235, 0.35);
        }
        :root body.landing .oca__nm { color: var(--land-ink); }
        :root body.landing .oca__num { color: var(--land-blue); border-color: rgba(37, 99, 235, 0.35); opacity: 1; }
        :root body.landing .oca__step strong { color: var(--land-ink); }
        :root body.landing .oca__step p { color: var(--land-muted); opacity: 1; }
        :root body.landing .oca__how { border-top-color: var(--land-line); }

        /* ---- Footer ---- */
        :root body.landing .footer {
            background: linear-gradient(180deg, #070b18, #05080f) !important;
            color: rgba(226, 232, 240, 0.6);
            padding: 64px 0 0;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }
        :root body.landing .footer__grid { gap: 36px; margin-bottom: 44px; }
        :root body.landing .footer__brand { letter-spacing: -0.5px; }
        :root body.landing .footer__brand-dot {
            background: linear-gradient(135deg, #5eead4, #34d399) !important;
            box-shadow: 0 0 12px rgba(52, 211, 153, 0.7);
        }
        :root body.landing .footer__desc { line-height: 1.7; }
        :root body.landing .footer__contact-item i { color: #34d399 !important; }
        :root body.landing .footer__social a { border-radius: 10px; transition: background 0.2s, color 0.2s, transform 0.2s; }
        :root body.landing .footer__social a:hover { transform: translateY(-2px); }
        :root body.landing .footer__col-title {
            font-size: 12px;
            letter-spacing: 0.1em;
            color: rgba(255, 255, 255, 0.92);
            margin-bottom: 18px;
        }
        :root body.landing .footer__link {
            font-size: 14px;
            color: rgba(226, 232, 240, 0.6);
            transition: color 0.2s, transform 0.2s;
            width: fit-content;
        }
        :root body.landing .footer__link:hover { color: #fff; transform: translateX(3px); }
        :root body.landing .footer__bottom { border-top-color: rgba(255, 255, 255, 0.08); }
        :root body.landing .footer__payment-icon {
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* ---- Responsive ---- */
        @media (max-width: 1024px) {
            :root body.landing .hero__inner { grid-template-columns: 1fr; gap: 48px; }
            :root body.landing .hero__visual { display: flex; min-height: 400px; }
            :root body.landing .hero__callout--1 { left: 4px; top: -30px; }
            :root body.landing .hero__callout--2 { right: 4px; bottom: -30px; }
            :root body.landing .hosting-plans__promo { flex: 1 1 100%; max-width: none; }
            :root body.landing .plan-card { max-width: 380px; }
        }
        @media (max-width: 768px) {
            :root body.landing .main-nav__brand { font-size: 20px; min-width: 0; }
            :root body.landing .main-nav__login { padding: 8px 15px; font-size: 13px; }
            :root body.landing .hero { padding: 64px 0 72px; }
            :root body.landing .hero__visual { min-height: 360px; }
            :root body.landing .hero__mockup { transform: none; animation: none; }
            :root body.landing .hero__callout { font-size: 11.5px; padding: 9px 12px; }
            :root body.landing .hero__callout--1 { top: -26px; left: 4px; }
            :root body.landing .hero__callout--2 { bottom: -26px; right: 4px; }
            :root body.landing .hero__callout i { width: 24px; height: 24px; font-size: 14px; }
            :root body.landing .domain-search { padding: 56px 0 40px; }
            :root body.landing .domain-search__bar { border-radius: 18px; padding: 6px; }
            :root body.landing .domain-search__btn { padding: 12px 18px; }
            :root body.landing .promo-cards { padding: 28px 0 56px; }
            :root body.landing .hosting-plans,
            :root body.landing .infra,
            :root body.landing .vps,
            :root body.landing .testimonials,
            :root body.landing .faq,
            :root body.landing .oca { padding: 64px 0; }
            :root body.landing .stats { padding: 52px 0; }
            :root body.landing .cta-banner { padding: 68px 0; }
            :root body.landing .plan-card { max-width: none; flex: 1 1 100%; }
            :root body.landing .vps__layout:not(:has(.vps-card)) { grid-template-columns: 1fr; }
            :root body.landing .footer__grid { gap: 28px; }
        }
        @media (max-width: 480px) {
            :root body.landing .domain-search__bar { flex-wrap: wrap; border-radius: 20px; }
            :root body.landing .domain-search__input { min-width: 0; }
            :root body.landing .domain-search__btn { width: 100%; justify-content: center; border-radius: 14px; }
            :root body.landing .domain-search__extensions { gap: 10px; }
            :root body.landing .domain-search__ext { flex: 1 1 40%; }
            :root body.landing .hero__callout { display: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            :root body.landing .hero__mockup,
            :root body.landing .hero__callout,
            :root body.landing .hero__mockup-chart span { animation: none !important; }
        }
    </style>
