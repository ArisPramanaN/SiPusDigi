<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPusDiGi — Perpustakaan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --brand:     #D94F2B;
            --brand-dark:#B83D1F;
            --navy:      #0B1C30;
            --navy-mid:  #132540;
            --cream:     #F5F0E8;
            --cream-dark:#EDE7D9;
            --text:      #1A1A1A;
            --text-mid:  #4A4A4A;
            --text-muted:#8A8A8A;
            --white:     #FFFFFF;
            --border:    #E2DDD4;
            --star:      #F5A623;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            overflow-x: hidden;
        }

        /* NAVBAR */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--cream);
            border-bottom: 1px solid var(--border);
            padding: 0 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }

        .nav-logo {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.3px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 36px;
            list-style: none;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-mid);
            text-decoration: none;
            transition: color .2s;
        }

        .nav-links a:hover, .nav-links a.active { color: var(--brand); }
        .nav-links a.active { font-weight: 600; border-bottom: 2px solid var(--brand); padding-bottom: 2px; }

        .btn-login {
            background: var(--brand);
            color: #fff;
            border: none;
            padding: 9px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background .2s, transform .15s;
        }

        .btn-login:hover { background: var(--brand-dark); transform: translateY(-1px); }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-mid);
            text-decoration: none;
            transition: all .2s;
        }

        .nav-icon-btn:hover { border-color: var(--brand); color: var(--brand); }

        .nav-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--brand);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            border: 2px solid #fff;
            box-shadow: 0 0 0 1px var(--border);
        }

        .user-card {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 22px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }

        .user-card-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brand), #E8876A);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .user-card-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
            line-height: 1.2;
        }

        .user-card-id {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .member-badge {
            display: inline-block;
            background: var(--brand);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            margin-top: 4px;
            letter-spacing: 0.3px;
        }

        .hero-welcome {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 42px;
            font-weight: 800;
            line-height: 1.15;
            color: var(--text);
            margin-bottom: 16px;
        }

        .hero-welcome span { color: var(--brand); }

        .btn-pinjam-link {
            display: block;
            width: 100%;
            background: var(--navy);
            color: #fff;
            border: none;
            padding: 8px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
            font-family: 'Plus Jakarta Sans', sans-serif;
            text-align: center;
            text-decoration: none;
        }

        .btn-pinjam-link:hover { background: var(--navy-mid); color: #fff; }

        /* HERO */
        .hero {
            padding: 80px 60px 70px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            max-width: 1280px;
            margin: 0 auto;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 12px;
            font-weight: 600;
            color: var(--brand);
            margin-bottom: 20px;
        }

        .hero h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 54px;
            font-weight: 800;
            line-height: 1.12;
            color: var(--text);
            margin-bottom: 18px;
        }

        .hero h1 em {
            color: var(--brand);
            font-style: normal;
        }

        .hero p {
            font-size: 16px;
            color: var(--text-mid);
            line-height: 1.7;
            max-width: 440px;
            margin-bottom: 32px;
        }

        .hero-btns {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: var(--brand);
            color: #fff;
            padding: 13px 28px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background .2s, transform .15s;
            border: none;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .btn-primary:hover { background: var(--brand-dark); transform: translateY(-2px); }

        .btn-outline {
            background: transparent;
            color: var(--text);
            padding: 13px 28px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 2px solid var(--text);
            transition: all .2s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .btn-outline:hover { background: var(--text); color: #fff; }

        .hero-stats {
            display: flex;
            gap: 20px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .stat-chip {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 7px 16px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-mid);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .stat-chip i { color: var(--brand); font-size: 14px; }

        .hero-image {
            border-radius: 24px;
            aspect-ratio: 4/3;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 24px;
        }

        .hero-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #E8B89A 0%, #D4956E 100%);
            border-radius: 24px;
        }

        .hero-img-icon { font-size: 80px; color: rgba(255,255,255,0.6); }

        /* POPULAR BOOKS */
        .section {
            max-width: 1280px;
            margin: 0 auto;
            padding: 60px;
        }

        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 32px;
        }

        .section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: var(--text);
        }

        .section-sub {
            font-size: 14px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .link-all {
            font-size: 14px;
            font-weight: 600;
            color: var(--brand);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .link-all:hover { text-decoration: underline; }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
        }

        .book-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--border);
            transition: transform .2s, box-shadow .2s;
            cursor: pointer;
        }

        .book-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,.1); }

        .book-cover {
            aspect-ratio: 3/4;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .book-cover img { width: 100%; height: 100%; object-fit: cover; }

        .book-cover-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: rgba(255,255,255,0.3);
        }

        .badge-hot {
            position: absolute;
            top: 10px; left: 10px;
            background: var(--brand);
            color: #fff;
            font-size: 9px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 4px;
            letter-spacing: 0.5px;
        }

        .book-info { padding: 14px; }

        .book-title {
            font-weight: 600;
            font-size: 13px;
            color: var(--text);
            margin-bottom: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .book-author { font-size: 11px; color: var(--text-muted); margin-bottom: 10px; }

        .book-rating {
            font-size: 12px;
            color: var(--star);
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .btn-pinjam {
            width: 100%;
            background: var(--brand);
            color: #fff;
            border: none;
            padding: 8px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .btn-pinjam:hover { background: var(--brand-dark); }

        .cover-1 { background: linear-gradient(145deg,#1a1a2e,#16213e); }
        .cover-2 { background: linear-gradient(145deg,#f5f5dc,#d4c5a9); }
        .cover-3 { background: linear-gradient(145deg,#0a0a1a,#1a0a2e); }
        .cover-4 { background: linear-gradient(145deg,#0d1b2a,#1b2a4a); }
        .cover-5 { background: linear-gradient(145deg,#2a1a0d,#4a3520); }

        /* GUIDE */
        .guide-section { background: var(--cream-dark); padding: 80px 60px; }

        .guide-inner { max-width: 1280px; margin: 0 auto; }

        .guide-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 32px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 48px;
        }

        .guide-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }

        .guide-card {
            background: #fff;
            border-radius: 16px;
            padding: 32px;
            border: 1px solid var(--border);
        }

        .guide-card-title {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .guide-card-title i { color: var(--brand); font-size: 20px; }

        .guide-steps { display: flex; flex-direction: column; gap: 16px; }

        .guide-step { display: flex; gap: 14px; align-items: flex-start; }

        .step-num {
            width: 28px; height: 28px;
            background: var(--brand);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .step-content .step-title { font-weight: 600; font-size: 14px; margin-bottom: 3px; }
        .step-content .step-desc  { font-size: 13px; color: var(--text-muted); line-height: 1.5; }

        .guide-btn {
            margin-top: 24px;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            border: none;
            transition: all .2s;
            display: block;
            text-align: center;
            text-decoration: none;
            box-sizing: border-box;
        }

        .guide-btn-primary { background: var(--brand); color: #fff; }
        .guide-btn-primary:hover { background: var(--brand-dark); }
        .guide-btn-outline { background: transparent; border: 2px solid var(--text); color: var(--text); }
        .guide-btn-outline:hover { background: var(--text); color: #fff; }

        /* JOIN */
        .join-section {
            max-width: 1280px;
            margin: 0 auto;
            padding: 80px 60px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .join-image {
            border-radius: 20px;
            overflow: hidden;
            aspect-ratio: 4/3.2;
            background: #c8b8a0;
        }

        .join-image img { width: 100%; height: 100%; object-fit: cover; }

        .join-image-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #c8b8a0, #a89278);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .join-image-placeholder i { font-size: 80px; color: rgba(255,255,255,0.5); }

        .join-content h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 14px;
        }

        .join-content p { font-size: 15px; color: var(--text-mid); line-height: 1.7; margin-bottom: 24px; }

        .join-checklist { list-style: none; margin-bottom: 28px; display: flex; flex-direction: column; gap: 10px; }

        .join-checklist li { display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 500; }

        .join-checklist li i { color: var(--brand); font-size: 18px; }

        .join-steps { display: flex; gap: 10px; }

        .join-step-chip {
            background: var(--cream-dark);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-mid);
        }

        /* STATS BANNER */
        .stats-banner { background: var(--navy); padding: 56px 60px; }

        .stats-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            text-align: center;
        }

        .stat-item .stat-num {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 40px;
            font-weight: 800;
            color: #fff;
            line-height: 1;
            margin-bottom: 6px;
        }

        .stat-item .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stats-quote {
            text-align: center;
            max-width: 600px;
            margin: 40px auto 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 20px;
            font-weight: 500;
            font-style: italic;
            color: rgba(255,255,255,0.7);
            line-height: 1.6;
        }

        .stats-quote span {
            display: block;
            font-size: 13px;
            font-style: normal;
            font-weight: 400;
            color: rgba(255,255,255,0.4);
            margin-top: 10px;
        }

        /* TESTIMONIALS */
        .testimonials { max-width: 1280px; margin: 0 auto; padding: 80px 60px; }

        .section-center { text-align: center; margin-bottom: 48px; }

        .testi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }

        .testi-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
        }

        .testi-stars { color: var(--star); font-size: 16px; margin-bottom: 12px; }

        .testi-text { font-size: 13px; color: var(--text-mid); line-height: 1.7; margin-bottom: 16px; font-style: italic; }

        .testi-author { display: flex; align-items: center; gap: 10px; }

        .testi-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--brand);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .testi-name { font-size: 13px; font-weight: 600; }
        .testi-book { font-size: 11px; color: var(--text-muted); }
        .testi-cta { text-align: center; margin-top: 32px; }

        /* RATING FORM */
        .rating-section { background: var(--cream-dark); padding: 80px 60px; }

        .rating-inner { max-width: 600px; margin: 0 auto; text-align: center; }

        .rating-inner h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .rating-inner p { font-size: 14px; color: var(--text-muted); margin-bottom: 28px; }

        .stars-input { display: flex; justify-content: center; gap: 8px; margin-bottom: 20px; }

        .star-btn {
            font-size: 28px;
            cursor: pointer;
            color: var(--border);
            transition: color .15s, transform .15s;
            background: none;
            border: none;
        }

        .star-btn:hover, .star-btn.active { color: var(--star); transform: scale(1.15); }

        .rating-textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            resize: none;
            background: #fff;
            color: var(--text);
            outline: none;
            margin-bottom: 16px;
            transition: border .2s;
        }

        .rating-textarea:focus { border-color: var(--brand); }

        label.rating-label {
            display: block;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--text-muted);
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        /* FAQ */
        .faq-section { max-width: 1280px; margin: 0 auto; padding: 80px 60px; }

        .faq-list { display: flex; flex-direction: column; gap: 12px; max-width: 800px; margin: 40px auto 0; }

        .faq-item { background: #fff; border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }

        .faq-q {
            padding: 18px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            user-select: none;
        }

        .faq-q i { transition: transform .25s; font-size: 16px; color: var(--text-muted); }
        .faq-item.open .faq-q i { transform: rotate(180deg); }

        .faq-a {
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: max-height .3s ease, padding .3s;
            font-size: 13px;
            color: var(--text-mid);
            line-height: 1.7;
        }

        .faq-item.open .faq-a { max-height: 200px; padding: 0 20px 18px; }

        /* FOOTER */
        footer { background: var(--navy); color: rgba(255,255,255,0.7); padding: 60px 60px 32px; }

        .footer-inner { max-width: 1280px; margin: 0 auto; }

        .footer-top {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
            gap: 60px;
            margin-bottom: 48px;
        }

        .footer-brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-desc { font-size: 13px; line-height: 1.7; color: rgba(255,255,255,0.5); margin-bottom: 20px; }

        .footer-socials { display: flex; gap: 10px; }

        .social-btn {
            width: 36px; height: 36px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.5);
            font-size: 16px;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
        }

        .social-btn:hover { background: rgba(255,255,255,0.1); color: #fff; }

        .footer-col h4 {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #fff;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-left: 3px solid var(--brand);
            padding-left: 10px;
        }

        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .footer-col ul li a { font-size: 13px; color: rgba(255,255,255,0.5); text-decoration: none; transition: color .2s; }
        .footer-col ul li a:hover { color: #fff; }

        .newsletter-input-wrap { display: flex; gap: 8px; margin-top: 12px; }

        .newsletter-input {
            flex: 1;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #fff;
            outline: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .newsletter-input::placeholder { color: rgba(255,255,255,0.3); }

        .btn-newsletter {
            background: var(--brand);
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background .2s;
        }

        .btn-newsletter:hover { background: var(--brand-dark); }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: rgba(255,255,255,0.3);
        }

        /* ANIMATIONS */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .animate { opacity: 0; }
        .animate.visible { animation: fadeUp .6s ease forwards; }
        .animate.delay-1 { animation-delay: .1s; }
        .animate.delay-2 { animation-delay: .2s; }
        .animate.delay-3 { animation-delay: .3s; }
        .animate.delay-4 { animation-delay: .4s; }

        @media (max-width: 1024px) {
            nav { padding: 0 24px; }
            .hero { grid-template-columns: 1fr; padding: 40px 24px; }
            .hero h1 { font-size: 36px; }
            .section, .faq-section, .testimonials, .join-section { padding: 48px 24px; }
            .books-grid { grid-template-columns: repeat(3, 1fr); }
            .guide-section, .rating-section { padding: 60px 24px; }
            .guide-grid { grid-template-columns: 1fr; }
            .join-section { grid-template-columns: 1fr; }
            .stats-banner { padding: 48px 24px; }
            .stats-inner { grid-template-columns: repeat(2, 1fr); }
            .footer-top { grid-template-columns: 1fr 1fr; gap: 32px; }
            footer { padding: 48px 24px 24px; }
            .testi-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <a href="{{ route('home') }}" class="nav-logo">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height:36px; width:auto;">
        SIPusDiGi
    </a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="active">Beranda</a></li>
        <li><a href="{{ route('books.index') }}">Koleksi Buku</a></li>
        <li><a href="{{ auth()->check() ? route('reviews.index') : route('login') }}">Rating</a></li>
        <li><a href="#about">About</a></li>
    </ul>
    @auth
    <div class="nav-actions">
        <a href="{{ route('books.index') }}" class="nav-icon-btn" title="Cari buku">
            <i class="ti ti-search"></i>
        </a>
        <a href="{{ route('dashboard') }}" class="nav-icon-btn" title="Notifikasi">
            <i class="ti ti-bell"></i>
        </a>
        <a href="{{ route('profile.edit') }}" class="nav-avatar" title="{{ auth()->user()->name }}">
            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </a>
    </div>
    @else
    <a href="{{ route('login') }}" class="btn-login">Login</a>
    @endauth
</nav>

<!-- HERO -->
<section style="background: var(--cream);">
    <div class="hero">
        <div class="animate">
            @auth
            <div class="user-card">
                <div class="user-card-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div>
                    <div class="user-card-name">{{ auth()->user()->name }}</div>
                    <div class="user-card-id">{{ auth()->user()->member_id ?? 'Anggota SIPusDiGi' }}</div>
                    <span class="member-badge">{{ auth()->user()->membership_type ?? 'Member' }}</span>
                </div>
            </div>
            <h1 class="hero-welcome">Selamat datang kembali, <span>{{ explode(' ', auth()->user()->name)[0] }}</span>!</h1>
            <p>Mari temukan buku favoritmu hari ini dan mulailah petualangan barumu.</p>
            <div class="hero-btns">
                <a href="{{ route('books.index') }}" class="btn-primary">
                    Jelajahi Koleksi Buku <i class="ti ti-arrow-right"></i>
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat-chip"><i class="ti ti-book"></i> {{ number_format($stats['books'] ?: 15000, 0, ',', '.') }}+ Koleksi Buku</div>
                <div class="stat-chip"><i class="ti ti-users"></i> {{ number_format($stats['members'] ?: 1500, 0, ',', '.') }}+ Pengguna Aktif</div>
                <div class="stat-chip"><i class="ti ti-shield-check"></i> 100% Pelayanan Terjamin</div>
            </div>
            @else
            <div class="hero-badge">
                <i class="ti ti-books"></i>
                Perpustakaan Digital Terpercaya
            </div>
            <h1>Perpustakaan Digital yang <em>Menyenangkan</em> & Mudah Diakses</h1>
            <p>Temukan, pinjam, dan nikmati ribuan buku favoritmu kapan saja dan di mana saja dalam satu genggaman.</p>
            <div class="hero-btns">
                <a href="{{ route('books.index') }}" class="btn-primary">
                    Jelajahi Koleksi Buku <i class="ti ti-arrow-right"></i>
                </a>
                <a href="{{ route('register') }}" class="btn-outline">
                    Daftar Sekarang
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat-chip"><i class="ti ti-book"></i> {{ number_format($stats['books'] ?: 12000, 0, ',', '.') }}+ Koleksi Buku</div>
                <div class="stat-chip"><i class="ti ti-users"></i> {{ number_format($stats['members'] ?: 5800, 0, ',', '.') }}+ Anggota Aktif</div>
                <div class="stat-chip"><i class="ti ti-star"></i> 98% Kepuasan Pengguna</div>
            </div>
            @endauth
        </div>
        <div class="hero-image animate delay-2">
            <div class="hero-image-placeholder" style="background: linear-gradient(135deg, #E8876A 0%, var(--brand) 100%);">
                <i class="ti ti-books hero-img-icon"></i>
            </div>
        </div>
    </div>
</section>

<!-- POPULAR BOOKS -->
<section id="books">
    <div class="section">
        <div class="section-header animate">
            <div>
                <div class="section-title">Buku Terpopuler Minggu Ini 🔥</div>
                <div class="section-sub">Pilihan pembaca yang paling banyak dicari saat ini.</div>
            </div>
            <a href="{{ route('books.index') }}" class="link-all">Lihat Semua <i class="ti ti-chevron-right"></i></a>
        </div>
        <div class="books-grid">
            @forelse($popularBooks as $book)
            <div class="book-card animate delay-{{ ($loop->index % 4) + 1 }}">
                <div class="book-cover cover-{{ ($loop->index % 5) + 1 }}">
                    @if($book->cover)
                        <img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->judul }}">
                    @else
                        <div class="book-cover-placeholder"><i class="ti ti-book"></i></div>
                    @endif
                    @if($loop->first)<span class="badge-hot">HOT</span>@endif
                </div>
                <div class="book-info">
                    <div class="book-title" title="{{ $book->judul }}">{{ $book->judul }}</div>
                    <div class="book-author">{{ $book->pengarang }}</div>
                    <div class="book-rating">
                        <i class="ti ti-star-filled"></i>
                        {{ $book->reviews_avg_rating ? number_format($book->reviews_avg_rating, 1) : 'Baru' }}
                    </div>
                    @auth
                        @if($book->isAvailable())
                            <a href="{{ route('peminjaman.confirm', $book) }}" class="btn-pinjam-link">Pinjam Sekarang</a>
                        @else
                            <span class="btn-pinjam-link" style="background:#9CA3AF; cursor:not-allowed;">Stok Habis</span>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-pinjam-link">Pinjam Sekarang</a>
                    @endauth
                </div>
            </div>
            @empty
            @php
            $dummyBooks = [
                ['title'=>'Rahasia Malam','author'=>'Andini Putri','rating'=>'4.8','hot'=>true,'cover'=>'cover-1'],
                ['title'=>'Seni Berpikir','author'=>'Budi Santoso','rating'=>'4.9','hot'=>false,'cover'=>'cover-2'],
                ['title'=>'Gerbang Dunia','author'=>'Mira Lesmana','rating'=>'4.8','hot'=>false,'cover'=>'cover-3'],
                ['title'=>'Kota Masa Depan','author'=>'Gian Sastro','rating'=>'4.7','hot'=>false,'cover'=>'cover-4'],
                ['title'=>'Jejak Langkah','author'=>'Prabowo S.','rating'=>'4.9','hot'=>false,'cover'=>'cover-5'],
            ];
            @endphp
            @foreach($dummyBooks as $book)
            <div class="book-card animate delay-{{ $loop->index % 4 + 1 }}">
                <div class="book-cover {{ $book['cover'] }}">
                    <div class="book-cover-placeholder"><i class="ti ti-book"></i></div>
                    @if($book['hot'])<span class="badge-hot">HOT</span>@endif
                </div>
                <div class="book-info">
                    <div class="book-title">{{ $book['title'] }}</div>
                    <div class="book-author">{{ $book['author'] }}</div>
                    <div class="book-rating"><i class="ti ti-star-filled"></i> {{ $book['rating'] }}</div>
                    <a href="{{ auth()->check() ? route('books.index') : route('login') }}" class="btn-pinjam-link">Pinjam Sekarang</a>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

<!-- GUIDE -->
<section id="guide" class="guide-section">
    <div class="guide-inner">
        <div class="guide-title animate">Panduan Penggunaan Layanan</div>
        <div class="guide-grid">
            <div class="guide-card animate delay-1">
                <div class="guide-card-title"><i class="ti ti-login"></i> Cara Peminjaman</div>
                <div class="guide-steps">
                    <div class="guide-step">
                        <div class="step-num">1</div>
                        <div class="step-content">
                            <div class="step-title">Pilih Koleksi</div>
                            <div class="step-desc">Cari buku favoritmu melalui menu Daftar Buku dan tekan tombol "Pinjam".</div>
                        </div>
                    </div>
                    <div class="guide-step">
                        <div class="step-num">2</div>
                        <div class="step-content">
                            <div class="step-title">Konfirmasi Peminjaman</div>
                            <div class="step-desc">Periksa detail buku dan jangka waktu peminjaman di keranjang kamu.</div>
                        </div>
                    </div>
                    <div class="guide-step">
                        <div class="step-num">3</div>
                        <div class="step-content">
                            <div class="step-title">Baca Seketika</div>
                            <div class="step-desc">Setelah disetujui, akses e-book langsung dari rak buku digitalmu.</div>
                        </div>
                    </div>
                </div>
                <a href="{{ auth()->check() ? route('books.index') : route('login') }}" class="guide-btn guide-btn-primary">Mulai Pinjam Sekarang</a>
            </div>
            <div class="guide-card animate delay-2">
                <div class="guide-card-title"><i class="ti ti-logout"></i> Cara Pengembalian</div>
                <div class="guide-steps">
                    <div class="guide-step">
                        <div class="step-num">1</div>
                        <div class="step-content">
                            <div class="step-title">Buka Rak Buku</div>
                            <div class="step-desc">Akses menu "Rak Buku Saya" untuk melihat daftar buku yang sedang dipinjam.</div>
                        </div>
                    </div>
                    <div class="guide-step">
                        <div class="step-num">2</div>
                        <div class="step-content">
                            <div class="step-title">Klik Kembalikan</div>
                            <div class="step-desc">Pilih buku yang ingin dikembalikan dan tekan tombol pengembalian.</div>
                        </div>
                    </div>
                    <div class="guide-step">
                        <div class="step-num">3</div>
                        <div class="step-content">
                            <div class="step-title">Selesai</div>
                            <div class="step-desc">Status pinjaman akan otomatis diperbarui dan buku dihapus dari perangkatmu.</div>
                        </div>
                    </div>
                </div>
                <a href="{{ auth()->check() ? route('rak-buku.index') : route('login') }}" class="guide-btn guide-btn-outline">Lihat Rak Buku Saya</a>
            </div>
        </div>
    </div>
</section>

<!-- JOIN -->
@guest
<section id="join">
    <div class="join-section">
        <div class="join-image animate">
            {{-- Ganti dengan: <img src="{{ asset('images/join.jpg') }}" alt="Anggota"> --}}
            <div class="join-image-placeholder">
                <i class="ti ti-user-circle"></i>
            </div>
        </div>
        <div class="join-content animate delay-2">
            <h2>Menjadi Anggota SIPusDiGi Sangat Mudah!</h2>
            <p>Dapatkan akses tak terbatas ke koleksi buku kami dengan 3 langkah sederhana.</p>
            <ul class="join-checklist">
                <li><i class="ti ti-circle-check-filled"></i> Akses 24/7 di mana saja</li>
                <li><i class="ti ti-circle-check-filled"></i> Rekomendasi buku berbasis minat</li>
                <li><i class="ti ti-circle-check-filled"></i> Tanpa denda keterlambatan fisik</li>
                <li><i class="ti ti-circle-check-filled"></i> Gratis untuk seluruh warga kota</li>
            </ul>
            <div class="join-steps">
                <div class="join-step-chip">01 Isi Formulir</div>
                <div class="join-step-chip">02 Verifikasi</div>
                <div class="join-step-chip">03 Kartu Aktif</div>
            </div>
        </div>
    </div>
</section>
@endguest

<!-- STATS BANNER -->
<div class="stats-banner">
    <div class="stats-inner animate">
        <div class="stat-item">
            <div class="stat-num">{{ number_format($stats['books'] ?: 12547, 0, ',', '.') }}</div>
            <div class="stat-label">Total Buku</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">{{ number_format($stats['members'] ?: 5832, 0, ',', '.') }}</div>
            <div class="stat-label">Pengguna Aktif</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">{{ number_format($stats['loans'] ?: 1240, 0, ',', '.') }}</div>
            <div class="stat-label">Buku Dipinjam</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">{{ $stats['rating'] > 0 ? number_format($stats['rating'], 1).'/5.0' : '4.8/5.0' }}</div>
            <div class="stat-label">Rating Layanan</div>
        </div>
    </div>
    <div class="stats-quote animate delay-2">
        "Membaca bukan sekadar hobi — ini adalah investasi terbaikmu untuk masa depan yang lebih cerah."
        <span>— Tim Literasi SIPusDiGi</span>
    </div>
</div>

<!-- TESTIMONIALS -->
<section id="about">
    <div class="testimonials">
        <div class="section-center animate">
            <div class="section-title">Apa Kata Pembaca Kami</div>
            <div class="section-sub" style="margin-top:6px;">Pengalaman nyata dari ribuan pembaca setia di seluruh pelosok negeri.</div>
        </div>
        <div class="testi-grid">
            <div class="testi-card animate delay-1">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"Aplikasinya sangat user-friendly. Saya suka fitur peminjaman digitalnya, sangat praktis!"</p>
                <div class="testi-author">
                    <div class="testi-avatar">SA</div>
                    <div>
                        <div class="testi-name">Siska Amalia</div>
                        <div class="testi-book">Membaca: Rahasia Malam</div>
                    </div>
                </div>
            </div>
            <div class="testi-card animate delay-2">
                <div class="testi-stars">★★★★½</div>
                <p class="testi-text">"Koleksi bukunya sangat lengkap. Mulai dari novel fiksi sampai buku teknis pemrograman semua ada."</p>
                <div class="testi-author">
                    <div class="testi-avatar" style="background:#185FA5;">RK</div>
                    <div>
                        <div class="testi-name">Rendy Kuncoro</div>
                        <div class="testi-book">Membaca: Seni Berpikir</div>
                    </div>
                </div>
            </div>
            <div class="testi-card animate delay-3">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"Layanan yang revolusioner. Sebagai mahasiswa, ini sangat membantu saya mencari referensi tugas."</p>
                <div class="testi-author">
                    <div class="testi-avatar" style="background:#3B6D11;">ME</div>
                    <div>
                        <div class="testi-name">Maia Estianty</div>
                        <div class="testi-book">Membaca: Jejak Langkah</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="testi-cta">
            <a href="{{ route('reviews.index') }}" class="link-all" style="font-size:15px;">Tulis Ulasan Kamu <i class="ti ti-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- RATING FORM -->
<section id="rating" class="rating-section">
    <div class="rating-inner animate">
        <h2>Bantu Kami Berkembang</h2>
        <p>Kesan dan saran Anda sangat berharga bagi peningkatan layanan kami.</p>
        <div class="stars-input" id="star-input">
            <button class="star-btn" onclick="setRating(1)">☆</button>
            <button class="star-btn" onclick="setRating(2)">☆</button>
            <button class="star-btn" onclick="setRating(3)">☆</button>
            <button class="star-btn" onclick="setRating(4)">☆</button>
            <button class="star-btn" onclick="setRating(5)">☆</button>
        </div>
        <form method="POST" action="#">
            @csrf
            <label class="rating-label">Ulasan Anda</label>
            <textarea class="rating-textarea" rows="4" name="ulasan"
                placeholder="Tuliskan pengalaman Anda menggunakan SIPusDiGi..."></textarea>
            <button type="submit" class="btn-primary" style="width:100%; justify-content:center;">
                Kirim Ulasan <i class="ti ti-send"></i>
            </button>
        </form>
    </div>
</section>

<!-- FAQ -->
<section class="faq-section">
    <div class="section-center animate">
        <div class="section-title">Pertanyaan Populer (FAQ)</div>
    </div>
    <div class="faq-list animate delay-1">
        <div class="faq-item open">
            <div class="faq-q" onclick="toggleFaq(this)">
                Apakah layanan SIPusDiGi berbayar?
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-a">
                Layanan dasar SIPusDiGi sepenuhnya gratis untuk seluruh masyarakat yang telah melakukan registrasi keanggotaan. Beberapa fitur premium atau koleksi eksklusif mungkin memerlukan akses khusus.
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
                Berapa lama durasi peminjaman buku digital?
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-a">
                Durasi peminjaman standar adalah 14 hari. Anda dapat memperpanjang peminjaman selama buku tidak sedang dipesan oleh anggota lain.
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
                Dapatkah saya membaca buku tanpa koneksi internet?
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-a">
                Ya, beberapa buku mendukung mode offline. Anda perlu mengunduh buku terlebih dahulu saat terhubung ke internet, kemudian dapat membacanya tanpa koneksi.
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
                Bagaimana cara mendaftarkan anggota keluarga lain?
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-a">
                Setiap anggota keluarga perlu mendaftar dengan akun terpisah menggunakan email yang berbeda. Proses pendaftaran cepat dan sepenuhnya online.
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-inner">
        <div class="footer-top">
            <div>
                <div class="footer-brand-name">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height:28px; width:auto; filter:brightness(0) invert(1);">
                    SIPusDiGi
                </div>
                <p class="footer-desc">Menghubungkan masyarakat dengan pengetahuan melalui teknologi digital yang inklusif dan mudah diakses.</p>
                <div class="footer-socials">
                    <a href="#" class="social-btn"><i class="ti ti-world"></i></a>
                    <a href="#" class="social-btn"><i class="ti ti-brand-instagram"></i></a>
                    <a href="#" class="social-btn"><i class="ti ti-brand-twitter"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Menu Utama</h4>
                <ul>
                    <li><a href="#books">Daftar Buku</a></li>
                    <li><a href="#guide">Peminjaman &amp; Pengembalian</a></li>
                    <li><a href="#join">Registrasi Anggota</a></li>
                    <li><a href="{{ route('reviews.index') }}">Rating</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Dukungan</h4>
                <ul>
                    <li><a href="#about">About</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Newsletter</h4>
                <p style="font-size:13px; color:rgba(255,255,255,0.5); line-height:1.6;">Dapatkan info buku terbaru setiap bulannya.</p>
                <div class="newsletter-input-wrap">
                    <input type="email" class="newsletter-input" placeholder="Email kamu...">
                    <button class="btn-newsletter">Daftar</button>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 SIPusDiGi — Kelompok 7 Digital Library Project.</span>
            <span>Dibuat dengan ❤️ untuk Literasi Indonesia</span>
        </div>
    </div>
</footer>

<script>
function toggleFaq(el) {
    const item = el.closest('.faq-item');
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
}

let currentRating = 0;
function setRating(n) {
    currentRating = n;
    document.querySelectorAll('#star-input .star-btn').forEach((s, i) => {
        s.textContent = i < n ? '★' : '☆';
        s.classList.toggle('active', i < n);
    });
}

const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.animate').forEach(el => observer.observe(el));
</script>

</body>
</html>