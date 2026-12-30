@extends('layouts.app')

@section('title', 'Kit & Komponen - IoT Project Hub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
    <style>
        /* ================= ORGANIC & MODERN CATALOG OVERRIDE ================= */
        .catalog-page-wrapper {
            --ct-primary: #2563EB;
            --ct-primary-dark: #1D4ED8;
            --ct-accent: #0EA5E9;
            --ct-ink: #0F172A;
            --ct-muted: #64748B;
            --ct-border: #E2E8F0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #F8FAFC;
            color: var(--ct-ink);
        }

        .catalog-page-wrapper .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* 1. HERO HEADER SECTION */
        .catalog-hero {
            position: relative;
            overflow: visible;
            padding: 36px 0 44px;
            background:
                radial-gradient(circle at 86% 12%, rgba(37, 99, 235, 0.13), transparent 44%),
                radial-gradient(circle at 10% 70%, rgba(14, 165, 233, 0.09), transparent 40%),
                linear-gradient(180deg, #F1F6FF 0%, #F8FAFC 100%);
            border-bottom: 1px solid rgba(226, 232, 240, 0.85);
            z-index: 15;
        }

        .catalog-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(37, 99, 235, 0.1) 1.2px, transparent 1.2px);
            background-size: 22px 22px;
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, transparent 92%);
            -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, transparent 92%);
            pointer-events: none;
        }

        .catalog-hero .container {
            position: relative;
            z-index: 2;
        }

        .catalog-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ct-muted);
            margin-bottom: 18px;
        }

        .catalog-breadcrumb a:hover {
            color: var(--ct-primary);
        }

        .catalog-breadcrumb .current {
            color: var(--ct-primary);
            font-weight: 700;
        }

        .catalog-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 28px;
            align-items: center;
            margin-bottom: 28px;
        }

        .catalog-badges-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }

        .hero-pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #DBEAFE;
            font-size: 11.5px;
            font-weight: 700;
            color: #1E293B;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        }

        .hero-pill-badge.blue {
            background: #EFF6FF;
            color: var(--ct-primary);
            border-color: #BFDBFE;
        }

        .dot-green {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10B981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
        }

        .catalog-hero-title {
            font-size: clamp(2rem, 3.6vw, 2.75rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.025em;
            color: var(--ct-ink);
            margin: 0 0 12px;
        }

        .catalog-hero-title .text-gradient {
            background: linear-gradient(115deg, #2563EB 0%, #0EA5E9 35%, #6366F1 70%, #10B981 100%);
            background-size: 260% 260%;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: ctGradientFlow 5.5s ease-in-out infinite;
        }

        @keyframes ctGradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .catalog-hero-subtitle {
            font-size: 14.8px;
            line-height: 1.65;
            color: var(--ct-muted);
            margin: 0;
        }

        /* SEARCH BAR */
        .catalog-search-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 20px;
            padding: 8px 10px 8px 18px;
            box-shadow: 0 14px 32px -12px rgba(15, 23, 42, 0.08);
            transition: all 0.25s ease;
            margin-bottom: 20px;
        }

        .catalog-search-box:focus-within {
            border-color: var(--ct-primary);
            box-shadow: 0 16px 36px -10px rgba(37, 99, 235, 0.2), 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .catalog-search-box .search-icon {
            color: #94A3B8;
            flex-shrink: 0;
        }

        .catalog-search-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 14px;
            color: var(--ct-ink);
            min-width: 0;
        }

        .search-clear-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #F1F5F9;
            color: #64748B;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }

        .catalog-search-submit {
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 14px;
            padding: 12px 24px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 8px 20px -6px rgba(37, 99, 235, 0.5);
            transition: all 0.22s ease;
        }

        .catalog-search-submit:hover {
            background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
            transform: translateY(-1px);
        }

        /* CATEGORY PILLS */
        .category-pills-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 24px;
        }

        .cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            background: #FFFFFF;
            border: 1px solid var(--ct-border);
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            transition: all 0.22s ease;
        }

        .cat-pill:hover {
            border-color: #93C5FD;
            color: var(--ct-primary);
            transform: translateY(-2px);
        }

        .cat-pill.active {
            background: #0F172A;
            border-color: #0F172A;
            color: #FFFFFF;
            box-shadow: 0 10px 20px -8px rgba(15, 23, 42, 0.45);
        }

        .pill-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            background: #F1F5F9;
            color: #475569;
            font-size: 11px;
            font-weight: 800;
        }

        .cat-pill.active .pill-count {
            background: rgba(255, 255, 255, 0.18);
            color: #FFFFFF;
        }

        /* 4 TRUST FEATURE MINI CARDS */
        .catalog-features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .feature-mini-card {
            background: #FFFFFF;
            border: 1px solid var(--ct-border);
            border-radius: 22px;
            padding: 18px 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.05);
            transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .feature-mini-card:hover {
            transform: translateY(-4px);
            border-color: #93C5FD;
            box-shadow: 0 18px 34px -14px rgba(37, 99, 235, 0.16);
        }

        .feature-mini-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px 14px 14px 6px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .feature-mini-icon.blue { background: #EFF6FF; color: #2563EB; }
        .feature-mini-icon.indigo { background: #EEF2FF; color: #4F46E5; }
        .feature-mini-icon.emerald { background: #ECFDF5; color: #059669; }
        .feature-mini-icon.amber { background: #FFFBEB; color: #D97706; }

        .feature-mini-card h4 {
            font-size: 14px;
            font-weight: 800;
            color: var(--ct-ink);
            margin: 0 0 4px;
        }

        .feature-mini-card p {
            font-size: 12px;
            line-height: 1.5;
            color: var(--ct-muted);
            margin: 0;
        }

        /* SORT & HORIZONTAL FILTER CARD */
        .sort-and-summary-row {
            position: relative;
            z-index: 30;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .sort-control-inline {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--ct-muted);
        }

        .results-counter-text {
            font-size: 13px;
            color: var(--ct-muted);
        }

        .results-counter-text strong {
            color: var(--ct-ink);
            font-weight: 800;
        }

        .horizontal-filter-card {
            position: relative;
            z-index: 20;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border: 1px solid var(--ct-border);
            border-radius: 24px;
            padding: 22px 26px;
            box-shadow: 0 12px 30px -12px rgba(15, 23, 42, 0.06);
        }

        .filter-card-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px dashed #E2E8F0;
        }

        .filter-card-title {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 15px;
            font-weight: 800;
            color: var(--ct-ink);
        }

        .reset-filter-link {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--ct-primary);
            margin-left: 6px;
            padding: 3px 10px;
            border-radius: 999px;
            background: #EFF6FF;
        }

        .btn-apply-filter-pill {
            background: linear-gradient(135deg, #2563EB 0%, #0EA5E9 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 999px;
            padding: 9px 20px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.48);
            transition: all 0.22s ease;
        }

        .btn-apply-filter-pill:hover {
            transform: translateY(-2px);
        }

        .filter-dropdowns-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
        }

        .filter-field-group label {
            display: block;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.05em;
            color: var(--ct-muted);
            margin-bottom: 6px;
        }

        /* ================= MODERN CUSTOM DROPDOWN STYLING ================= */
        .iot-select-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .iot-select-wrapper.is-inline {
            width: auto;
            min-width: 245px;
        }

        .iot-select-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 15px;
            background: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 14px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            cursor: pointer;
            text-align: left;
            transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .iot-select-wrapper.is-inline .iot-select-trigger {
            background: #FFFFFF;
            border-radius: 999px;
            padding: 8px 16px;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .iot-select-trigger:hover {
            background: #FFFFFF;
            border-color: #93C5FD;
            box-shadow: 0 6px 16px -6px rgba(37, 99, 235, 0.16);
        }

        .iot-select-wrapper.open .iot-select-trigger {
            background: #FFFFFF;
            border-color: #2563EB;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .iot-select-label {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .iot-select-chevron {
            width: 15px;
            height: 15px;
            color: #64748B;
            flex-shrink: 0;
            transition: transform 0.22s ease, color 0.22s ease;
        }

        .iot-select-wrapper.open .iot-select-chevron {
            transform: rotate(180deg);
            color: #2563EB;
        }

        .iot-select-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            min-width: 100%;
            width: max-content;
            max-width: 280px;
            max-height: 260px;
            overflow-y: auto;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 18px;
            padding: 6px;
            box-shadow: 0 20px 38px -10px rgba(15, 23, 42, 0.16), 0 4px 12px -4px rgba(37, 99, 235, 0.08);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px) scale(0.98);
            transform-origin: top left;
            transition: all 0.18s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .iot-select-wrapper.open .iot-select-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        .iot-select-option {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 12px;
            border: none;
            background: transparent;
            border-radius: 12px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            text-align: left;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .iot-select-option:hover {
            background: #F1F5F9;
            color: #2563EB;
        }

        .iot-select-option.selected {
            background: #EFF6FF;
            color: #1D4ED8;
            font-weight: 700;
        }

        .iot-select-check {
            width: 15px;
            height: 15px;
            color: #2563EB;
            flex-shrink: 0;
        }

        /* 2. Katalog */
        .catalog-main-content {
            position: relative;
            z-index: 1;
            padding: 36px 0 64px;
        }

        /* 3. CATALOG CARDS GRID (3x3 ORGANIC) */
        .catalog-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .catalog-item-card {
            background: #FFFFFF;
            border: 1px solid var(--ct-border);
            border-radius: 24px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 24px -10px rgba(15, 23, 42, 0.05);
            transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .catalog-item-card:hover {
            transform: translateY(-7px);
            border-color: #93C5FD;
            box-shadow: 0 24px 44px -14px rgba(37, 99, 235, 0.18);
        }

        .item-card-media {
            position: relative;
            height: 192px;
            background: linear-gradient(135deg, #F1F5F9 0%, #E2E8F0 100%);
            overflow: hidden;
        }

        .item-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .catalog-item-card:hover .item-card-media img {
            transform: scale(1.07);
        }

        .item-placeholder-art {
            width: 100%;
            height: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #64748B;
            font-size: 11.5px;
            font-weight: 800;
            background-image: radial-gradient(rgba(148, 163, 184, 0.25) 1px, transparent 1px);
            background-size: 14px 14px;
        }

        .item-card-badges {
            position: absolute;
            top: 12px;
            left: 12px;
            right: 12px;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .badge-stock {
            font-size: 10.5px;
            font-weight: 800;
            padding: 5px 11px;
            border-radius: 999px;
            backdrop-filter: blur(6px);
        }

        .badge-stock.ready {
            background: rgba(236, 253, 245, 0.95);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .badge-stock.empty {
            background: rgba(254, 242, 242, 0.95);
            color: #DC2626;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .badge-category-pill {
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(6px);
            color: #FFFFFF;
            font-size: 10.5px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 999px;
        }

        .item-card-body {
            padding: 18px 22px 12px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .item-meta-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .item-sku {
            font-size: 11px;
            font-weight: 800;
            color: var(--ct-primary);
            background: #EFF6FF;
            padding: 3px 9px;
            border-radius: 7px;
        }

        .item-locker-tag {
            font-size: 11px;
            font-weight: 600;
            color: var(--ct-muted);
        }

        .item-title {
            font-size: 16.5px;
            font-weight: 800;
            line-height: 1.35;
            color: var(--ct-ink);
            margin: 0 0 8px;
        }

        .item-desc {
            font-size: 12.8px;
            line-height: 1.6;
            color: var(--ct-muted);
            margin: 0 0 14px;
        }

        .item-rating-stock-row {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            padding-top: 10px;
            border-top: 1px dashed #F1F5F9;
        }

        .item-rating {
            font-weight: 700;
            color: var(--ct-ink);
        }

        .item-rating .star-icon {
            color: #F59E0B;
        }

        .item-rating .review-count {
            color: var(--ct-muted);
            font-weight: 500;
        }

        .item-stock-dot {
            color: #059669;
            font-weight: 600;
        }

        .item-card-footer {
            padding: 12px 22px 20px;
        }

        .item-price-box-grey {
            background: #F8FAFC;
            border: 1px solid #F1F5F9;
            border-radius: 14px;
            padding: 10px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .item-price-box-grey .price-lbl {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--ct-muted);
        }

        .item-price-box-grey .price-amt {
            font-size: 15px;
            font-weight: 800;
            color: var(--ct-ink);
        }

        .item-action-row {
            display: flex;
            gap: 8px;
        }

        .btn-item-buy {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 14px;
            border-radius: 13px;
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
            transition: all 0.22s ease;
        }

        .btn-item-buy:hover {
            background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
            transform: translateY(-2px);
        }

        .btn-item-cart-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: #EFF6FF;
            border: 1px solid #DBEAFE;
            color: var(--ct-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.2s ease;
            cursor: pointer;
            padding: 0;
        }

        .btn-item-cart-icon:hover {
            background: var(--ct-primary);
            color: #FFFFFF;
        }

        .btn-item-disabled {
            width: 100%;
            padding: 11px;
            border-radius: 13px;
            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            color: #94A3B8;
            font-size: 13px;
            font-weight: 700;
            cursor: not-allowed;
        }

        /* PAGINATION */
        .catalog-pagination-bar {
            margin-top: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .page-numbers-list {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-nav-btn,
        .page-num-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 16px;
            border-radius: 12px;
            background: #FFFFFF;
            border: 1px solid var(--ct-border);
            font-size: 13px;
            font-weight: 700;
            color: var(--ct-ink);
            transition: all 0.2s ease;
        }

        .page-num-pill {
            width: 40px;
            padding: 0;
        }

        .page-nav-btn:hover:not(.disabled),
        .page-num-pill:hover:not(.active) {
            border-color: #93C5FD;
            color: var(--ct-primary);
            background: #EFF6FF;
        }

        .page-num-pill.active {
            background: var(--ct-primary);
            border-color: var(--ct-primary);
            color: #FFFFFF;
        }

        .page-nav-btn.disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        /* Panduan pemesanan */
        .locker-steps-section {
            padding: 56px 0 84px;
            background: #FFFFFF;
            border-top: 1px solid var(--ct-border);
        }

        .section-center-header {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 34px;
        }

        .section-eyebrow {
            display: inline-block;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: var(--ct-primary);
            margin-bottom: 8px;
        }

        .section-center-header h2 {
            font-size: clamp(1.55rem, 2.5vw, 2rem);
            font-weight: 800;
            margin: 0 0 10px;
            color: var(--ct-ink);
        }

        .section-center-header p {
            font-size: 14.5px;
            color: var(--ct-muted);
            margin: 0;
        }

        .steps-three-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-bottom: 42px;
        }

        .step-guide-card {
            background: #F8FAFC;
            border: 1px solid var(--ct-border);
            border-radius: 24px;
            padding: 28px 26px;
            display: flex;
            flex-direction: column;
            transition: all 0.25s ease;
        }

        .step-guide-card:hover {
            background: #FFFFFF;
            border-color: #93C5FD;
            transform: translateY(-5px);
            box-shadow: 0 20px 36px -14px rgba(37, 99, 235, 0.16);
        }

        .step-num {
            width: 42px;
            height: 42px;
            border-radius: 14px 14px 14px 6px;
            background: #EFF6FF;
            color: var(--ct-primary);
            font-size: 15px;
            font-weight: 800;
            display: grid;
            place-items: center;
            margin-bottom: 16px;
        }

        .step-guide-card h3 {
            font-size: 16.5px;
            font-weight: 800;
            margin: 0 0 8px;
            color: var(--ct-ink);
        }

        .step-guide-card p {
            font-size: 13.5px;
            line-height: 1.6;
            color: var(--ct-muted);
            margin: 0 0 18px;
        }

        .step-foot-note {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px dashed var(--ct-border);
            font-size: 12px;
            font-weight: 700;
            color: #059669;
        }

        /* Pengajuan komponen */
        .catalog-page-wrapper .request-component-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 55%, #0284C7 100%) !important;
            border: 1px solid rgba(147, 197, 253, 0.25);
            border-radius: 28px;
            padding: 40px 44px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 28px;
            color: #FFFFFF !important;
            box-shadow: 0 24px 48px -16px rgba(15, 23, 42, 0.35);
        }

        .catalog-page-wrapper .request-component-banner::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(147, 197, 253, 0.18) 1.2px, transparent 1.2px);
            background-size: 18px 18px;
            pointer-events: none;
        }

        .catalog-page-wrapper .req-banner-text,
        .catalog-page-wrapper .req-banner-actions {
            position: relative;
            z-index: 2;
        }

        .catalog-page-wrapper .req-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(56, 189, 248, 0.18) !important;
            border: 1px solid rgba(125, 211, 252, 0.4) !important;
            color: #7DD3FC !important;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            padding: 5px 13px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .catalog-page-wrapper .req-banner-text h1 {
            color: #FFFFFF !important;
            font-size: clamp(1.4rem, 2.3vw, 1.8rem);
            font-weight: 800;
            line-height: 1.28;
            margin: 0 0 10px;
        }

        .catalog-page-wrapper .req-banner-text p {
            color: #CBD5E1 !important;
            font-size: 14.5px;
            line-height: 1.65;
            max-width: 580px;
            margin: 0;
        }

        .catalog-page-wrapper .req-banner-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            flex-shrink: 0;
        }

        .catalog-page-wrapper .btn-req-primary {
            background: #FFFFFF !important;
            color: #0F172A !important;
            font-size: 13.5px;
            font-weight: 800;
            padding: 13px 22px;
            border-radius: 14px;
            box-shadow: 0 10px 24px -6px rgba(0, 0, 0, 0.25);
            transition: all 0.22s ease;
        }

        .catalog-page-wrapper .btn-req-primary:hover {
            background: #F1F5F9 !important;
            transform: translateY(-2px);
        }

        .catalog-page-wrapper .btn-req-secondary {
            background: rgba(255, 255, 255, 0.12) !important;
            border: 1px solid rgba(255, 255, 255, 0.28) !important;
            color: #FFFFFF !important;
            font-size: 13.5px;
            font-weight: 700;
            padding: 13px 20px;
            border-radius: 14px;
            transition: all 0.22s ease;
        }

        .catalog-page-wrapper .btn-req-secondary:hover {
            background: rgba(255, 255, 255, 0.22) !important;
            transform: translateY(-2px);
        }

        /* EMPTY STATE */
        .empty-catalog-state {
            background: #FFFFFF;
            border: 1px dashed #CBD5E1;
            border-radius: 26px;
            padding: 56px 24px;
            text-align: center;
        }

        .empty-icon {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .btn-reset-empty {
            display: inline-flex;
            margin-top: 16px;
            padding: 11px 22px;
            border-radius: 13px;
            background: var(--ct-primary);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .catalog-hero-grid,
            .catalog-page-wrapper .request-component-banner {
                grid-template-columns: 1fr;
                flex-direction: column;
                align-items: flex-start;
            }

            .catalog-features-grid,
            .catalog-cards-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-dropdowns-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .catalog-search-box {
                flex-wrap: wrap;
                padding: 12px;
            }

            .catalog-search-submit {
                width: 100%;
            }

            .catalog-features-grid,
            .filter-dropdowns-grid,
            .catalog-cards-grid,
            .steps-three-grid {
                grid-template-columns: 1fr;
            }
        }

        /* RESPONSIVE POLISH: Katalog Kit & Komponen */
        @media (min-width: 641px) and (max-width: 1024px) {
            .catalog-page-wrapper .container { padding-inline: 22px; }
            .catalog-hero-grid { gap: 20px; }
            .catalog-features-grid, .catalog-cards-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
        }
        @media (max-width: 640px) {
            .catalog-page-wrapper .container { width: 100%; padding-inline: 14px; }
            .catalog-hero { padding: 24px 0 26px; }
            .catalog-hero-title { font-size: clamp(1.65rem,7vw,2.15rem); line-height: 1.13; }
            .catalog-hero-subtitle { font-size: 13px; line-height: 1.65; }
            .catalog-search-box { display: flex; flex-wrap: nowrap; align-items: center; gap: 6px; padding: 6px 6px 6px 12px; border-radius: 14px; }
            .catalog-search-input { width: 100%; min-width: 0; min-height: 42px; font-size: 13px; }
            .catalog-search-submit { grid-column: 1/-1; width: 100%; min-height: 46px; border-radius: 12px; }
            .category-pills-wrapper { display: flex; flex-wrap: nowrap; overflow-x: auto; gap: 8px; padding: 2px 1px 9px; scrollbar-width: thin; }
            .category-pills-wrapper .cat-pill { flex: 0 0 auto; white-space: nowrap; }
            .catalog-features-grid, .catalog-cards-grid, .steps-three-grid { grid-template-columns: minmax(0,1fr); gap: 13px; }
            .catalog-cards-grid > *, .catalog-features-grid > * { min-width: 0; }
            .catalog-page-wrapper button, .catalog-page-wrapper a { -webkit-tap-highlight-color: transparent; }
        }
    
    /* Sawangun Responsive Polish */
    @media (max-width: 640px) {
        .cat-card-actions, .cat-actions, .cat-toolbar { flex-wrap: wrap !important; gap: 8px !important; }
        .cat-card-actions > a, .cat-card-actions > button { width: 100% !important; justify-content: center !important; }
    }

</style>
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\Route;

    $catalogSections = ['katalog' => 'Katalog', 'cara-pesan' => 'Cara Pesan', 'pengajuan' => 'Pengajuan'];
    $sectionKey = request('bagian');
    $catalogSection = in_array($sectionKey, array_keys($catalogSections), true) ? $sectionKey : 'katalog';

    $kitsCollection = collect($kits ?? []);
    $componentsCollection = collect($components ?? []);

    $activeTab = request('type') ?? 'all';
    $activeCategory = request('category') ?? '';
    $searchQuery = request('q') ?? '';
    $activeStock = request('stock') ?? '';
    $activePriceRange = request('price_range') ?? '';
    $activeSort = request('sort') ?? 'popular';

    $lockersUrl = Route::has('lockers.index') ? route('lockers.index') : url('/lockers');
    $checkoutBaseUrl = Route::has('user.checkout') ? route('user.checkout') : url('/checkout');
    $aiBaseUrl = Route::has('ai.index') ? route('ai.index') : url('/asisten-ai');
    $borrowUrl = Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman');
    $loginUrl = Route::has('login') ? route('login') : url('/login');

    $allItems = collect();
    foreach ($kitsCollection as $k) {
        $rawKImg = trim((string) ($k->image_url ?? $k->thumbnail_url ?? ''));
        $resolvedKImg = ($rawKImg !== '' && !preg_match('/^https?:\/\//i', $rawKImg))
            ? asset(ltrim($rawKImg, '/'))
            : $rawKImg;

        $allItems->push((object)[
            'id' => $k->id ?? null,
            'item_type' => 'kit',
            'name' => $k->name ?? 'Bundle Kit IoT',
            'sku' => $k->code ?? ('KIT-' . str_pad($k->id ?? 1, 3, '0', STR_PAD_LEFT)),
            'category' => $k->category ?? 'Bundle Kit Project',
            'description' => $k->description ?? $k->project_description ?? 'Paket komponen IoT siap rakit lengkap untuk prototipe dan tugas akhir mahasiswa.',
            'price' => (float) ($k->price ?? $k->price_daily ?? 0),
            'stock' => (int) ($k->stock ?? $k->available_stock ?? 0),
            'rating' => $k->catalog_rating ?? null,
            'purchases' => (int) ($k->purchase_count ?? 0),
            'image_url' => $resolvedKImg,
            'created_at' => (string) ($k->created_at ?? ''),
        ]);
    }

    foreach ($componentsCollection as $c) {
        $rawCImg = trim((string) ($c->image_url ?? $c->thumbnail_url ?? ''));
        $resolvedCImg = ($rawCImg !== '' && !preg_match('/^https?:\/\//i', $rawCImg))
            ? asset(ltrim($rawCImg, '/'))
            : $rawCImg;

        $allItems->push((object)[
            'id' => $c->id ?? null,
            'item_type' => 'component',
            'name' => $c->name ?? 'Komponen IoT',
            'sku' => $c->sku ?? ('CMP-' . str_pad($c->id ?? 1, 3, '0', STR_PAD_LEFT)),
            'category' => $c->category ?? 'Sensor & Modul',
            'spec' => $c->spec ?? null,
            'description' => $c->description ?? $c->spec ?? 'Modul komponen elektronik teruji untuk integrasi mikrokontroler IoT.',
            'price' => (float) ($c->price ?? 0),
            'stock' => (int) ($c->stock ?? 0),
            'rating' => $c->catalog_rating ?? null,
            'purchases' => (int) ($c->purchase_count ?? 0),
            'image_url' => $resolvedCImg,
            'created_at' => (string) ($c->created_at ?? ''),
        ]);
    }

    // Diambil dari item yang sudah punya kategori bawaan, supaya daftar kategori tidak kosong.
    $categoriesFromDb = $allItems->pluck('category')->filter()->unique()->sort()->values();

    [$defaultMin, $defaultMax] = match ($activePriceRange) {
        'under_50k' => [null, 49999], '50k_150k' => [50000, 150000],
        'above_150k' => [150001, null], default => [null, null],
    };
    $minPrice = is_numeric(request('min_price')) ? max(0, (int) request('min_price')) : $defaultMin;
    $maxPrice = is_numeric(request('max_price')) ? max(0, (int) request('max_price')) : $defaultMax;
    if ($maxPrice !== null && $minPrice > $maxPrice) [$minPrice, $maxPrice] = [$maxPrice, $minPrice];
    $filteredItems = $allItems->filter(function ($item) use ($activeTab, $activeCategory, $searchQuery, $activeStock, $minPrice, $maxPrice) {
        if ($activeTab === 'kit' && $item->item_type !== 'kit') return false;
        if ($activeTab === 'component' && $item->item_type !== 'component') return false;
        if ($activeCategory !== '' && strtolower($item->category) !== strtolower($activeCategory)) return false;

        if ($searchQuery !== '') {
            $q = strtolower($searchQuery);
            if (
                strpos(strtolower($item->name), $q) === false &&
                strpos(strtolower($item->sku), $q) === false &&
                strpos(strtolower($item->description), $q) === false &&
                strpos(strtolower($item->category), $q) === false
            ) {
                return false;
            }
        }


        if ($activeStock === 'ready' && $item->stock <= 0) return false;
        if ($activeStock === 'low' && ($item->stock <= 0 || $item->stock > 5)) return false;

        if ($activeStock === 'empty' && $item->stock > 0) return false;
        if ($minPrice !== null && $item->price < $minPrice) return false;
        if ($maxPrice !== null && $item->price > $maxPrice) return false;
        return true;
    });

    switch ($activeSort) {
        case 'popular':
            // Paling sering dibeli lebih dulu; yang seri diurutkan per nama.
            $filteredItems = $filteredItems->sortBy([['purchases', 'desc'], ['name', 'asc']])->values();
            break;
        case 'price_asc':
            $filteredItems = $filteredItems->sortBy('price')->values();
            break;
        case 'price_desc':
            $filteredItems = $filteredItems->sortByDesc('price')->values();
            break;
        case 'stock_desc':
            $filteredItems = $filteredItems->sortByDesc('stock')->values();
            break;
        case 'newest':
            $filteredItems = $filteredItems->sortByDesc('created_at')->values();
            break;
        default:
            $filteredItems = $filteredItems->values();
            break;
    }

    $totalCatalogCount = $allItems->count();
    $filteredCount = $filteredItems->count();

    $perPage = 9;
    $currentPage = max(1, (int) request('page', 1));
    $paginatedItems = new \Illuminate\Pagination\LengthAwarePaginator(
        $filteredItems->forPage($currentPage, $perPage)->values(),
        $filteredCount,
        $perPage,
        $currentPage,
        ['path' => request()->url(), 'query' => request()->query()]
    );
@endphp

@php
    $activeCatalogFilters = 0;
    if ($activeTab !== 'all') $activeCatalogFilters++;
    if ($activeCategory !== '') $activeCatalogFilters++;
    if ($activeStock !== '') $activeCatalogFilters++;
    if ($minPrice !== null || $maxPrice !== null) $activeCatalogFilters++;
    if ($activeSort !== 'popular') $activeCatalogFilters++;
@endphp

<div class="catalog-page-wrapper" id="shop">
    <nav class="hub-tabs" aria-label="Kit dan komponen">
        @foreach($catalogSections as $key => $label)
            <a href="{{ $key === 'katalog' ? request()->fullUrlWithoutQuery(['bagian']) : request()->fullUrlWithQuery(['bagian' => $key]) }}"
               @if($catalogSection === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>

    @if($catalogSection === 'katalog')
    @php
        $shopFilters = [
            'type' => ['Jenis produk', $activeTab, [
                'all' => "Semua ($totalCatalogCount)",
                'kit' => 'Bundle Kit ('.$kitsCollection->count().')',
                'component' => 'Komponen ('.$componentsCollection->count().')',
            ]],
            'category' => ['Kategori', $activeCategory, ['' => 'Semua kategori'] + $categoriesFromDb->mapWithKeys(fn($v) => [$v => $v])->all()],
            'stock' => ['Stok', $activeStock, ['' => 'Semua stok', 'ready' => 'Tersedia', 'low' => 'Sisa 1–5', 'empty' => 'Habis']],
            'sort' => ['Urutkan', $activeSort, ['popular' => 'Terpopuler', 'newest' => 'Terbaru', 'price_asc' => 'Harga terendah', 'price_desc' => 'Harga tertinggi', 'stock_desc' => 'Stok terbanyak']],
        ];
    @endphp
    <div class="gh-container hub-browse" id="browse">
        @include('partials.browse', ['shop' => true, 'filters' => $shopFilters, 'countActive' => $activeCatalogFilters])
        <div class="hub-results">
            @if($paginatedItems->count() > 0)
                <div class="hub-products">
                    @foreach($paginatedItems as $item)
                        @php
                            $itemQueryParam = ($item->item_type === 'kit' ? 'kit_id=' : 'component_id=') . $item->id;
                            $itemCheckoutUrl = $checkoutBaseUrl . '?' . $itemQueryParam;
                            $detailId = 'product-'.$item->item_type.'-'.$item->id;
                            $canBuy = $item->stock > 0 && $item->price > 0;
                            $amount = $item->price > 0 ? 'Rp '.number_format($item->price, 0, ',', '.') : 'Harga belum tersedia';
                            $score = number_format((float) ($item->rating ?? 5), 1, ',', '.');
                        @endphp
                        <article class="hub-product">
                            <div class="product-photo">
                                @if($item->image_url !== '')
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy" onerror="this.hidden=true">
                                @endif
                                <span>{{ $item->category }}</span>
                            </div>
                            <h3>{{ $item->name }}</h3>
                            <div class="product-summary">
                                <span class="product-score" title="{{ $item->rating === null ? 'Nilai bawaan, belum ada penilaian' : 'Rating produk' }}">
                                    <span aria-hidden="true">★</span> {{ $score }}{{ $item->rating === null ? '*' : '' }}
                                </span>
                                <strong>{{ $amount }}</strong>
                            </div>
                            <div class="hub-buy">
                                @if($canBuy)
                                    @auth
                                        <form method="POST" action="{{ route('cart.store') }}" data-cart-add data-no-loading>
                                            @csrf
                                            <input type="hidden" name="type" value="{{ $item->item_type }}">
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <button type="submit" class="hub-cart" title="Tambah ke keranjang" aria-label="Tambah {{ $item->name }} ke keranjang">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <circle cx="9" cy="20" r="1.5"></circle>
                                                    <circle cx="18" cy="20" r="1.5"></circle>
                                                    <path d="M2 3h3l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.5L22 8h-3"></path>
                                                    <path d="M14 4v6"></path>
                                                    <path d="M11 7h6"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <a class="hub-cart" href="{{ $loginUrl }}" aria-label="Masuk untuk menambah ke keranjang">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h3l3 12h11l3-7H7M9 20h1m7 0h1"/></svg>
                                        </a>
                                    @endauth
                                @endif
                                <button type="button" class="open-product" aria-haspopup="dialog" aria-controls="{{ $detailId }}">
                                    {{ $canBuy ? 'Beli Sekarang' : 'Lihat Detail' }}
                                </button>
                            </div>
                            <dialog class="product-info" id="{{ $detailId }}" aria-labelledby="{{ $detailId }}-title">
                                <div class="info-layout">
                                    <div class="info-top">
                                        <strong>Detail produk</strong>
                                        <button type="button" data-dismiss aria-label="Tutup detail produk" autofocus>×</button>
                                    </div>
                                    <div class="info-scroll">
                                        @if($item->image_url !== '')
                                            <img loading="lazy" src="{{ $item->image_url }}" alt="{{ $item->name }}" onerror="this.hidden=true">
                                        @endif
                                        <div class="info-copy">
                                            <small>{{ $item->category }}</small>
                                            <h2 id="{{ $detailId }}-title">{{ $item->name }}</h2>
                                            <strong>{{ $amount }}</strong>
                                            <dl>
                                                <dt>Kode produk</dt><dd>{{ $item->sku }}</dd>
                                                <dt>Stok</dt><dd>{{ $item->stock > 0 ? $item->stock.' unit' : 'Habis' }}</dd>
                                                <dt>Terjual dalam</dt><dd>{{ number_format($item->purchases, 0, ',', '.') }} pesanan</dd>
                                                <dt>Rating</dt><dd>★ {{ $score }} / 5 @if($item->rating === null) · Nilai bawaan @endif</dd>
                                            </dl>
                                            <h3>Deskripsi produk</h3>
                                            <p>{{ $item->description }}</p>
                                            @if(!empty($item->spec) && $item->spec !== $item->description)
                                                <h3>Spesifikasi</h3>
                                                <p>{{ $item->spec }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="info-end">
                                        @if($canBuy)
                                            <a href="{{ auth()->check() ? $itemCheckoutUrl : $loginUrl }}">Lanjutkan Pembelian →</a>
                                        @else
                                            <strong>{{ $item->stock <= 0 ? 'Stok habis' : 'Harga belum tersedia' }}</strong>
                                        @endif
                                    </div>
                                </div>
                            </dialog>
                        </article>
                    @endforeach
                </div>

                @if($paginatedItems->getCollection()->contains(fn ($item) => $item->rating === null))
                    <p class="rating-note">* Nilai awal 5,0 untuk produk yang belum dinilai.</p>
                @endif
                <script src="{{ asset('js/product-info.js') }}?v=1" defer></script>

                {{-- PAGINASI DI BAWAH GRID --}}
                @if($paginatedItems->hasPages())
                    <div class="catalog-pagination-bar">
                        @if($paginatedItems->onFirstPage())
                            <span class="page-nav-btn disabled">Sebelumnya</span>
                        @else
                            <a href="{{ $paginatedItems->previousPageUrl() }}" class="page-nav-btn">Sebelumnya</a>
                        @endif

                        <div class="page-numbers-list">
                            @for($page = 1; $page <= $paginatedItems->lastPage(); $page++)
                                <a href="{{ $paginatedItems->url($page) }}"
                                   class="page-num-pill {{ $page === $paginatedItems->currentPage() ? 'active' : '' }}">
                                    {{ $page }}
                                </a>
                            @endfor
                        </div>

                        @if($paginatedItems->hasMorePages())
                            <a href="{{ $paginatedItems->nextPageUrl() }}" class="page-nav-btn">Selanjutnya</a>
                        @else
                            <span class="page-nav-btn disabled">Selanjutnya</span>
                        @endif
                    </div>
                @endif
            @else
                <div class="empty-catalog-state">
                    <div class="empty-icon">🔍</div>
                    <h3>Kit atau Komponen Tidak Ditemukan</h3>
                    <p>Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh katalog di database.</p>
                    <a href="{{ url()->current() }}" class="btn-reset-empty">Tampilkan Semua Katalog</a>
                </div>
            @endif
        </div>
    </div>

    @elseif($catalogSection === 'cara-pesan')
    <section class="locker-steps-section catalog-guide">
        <div class="container">
            <div class="section-center-header">
                <h1>Cara memesan kit dan komponen</h1>
                <p>Gunakan akun terverifikasi dan nomor penerima yang aktif.</p>
            </div>

            <div class="steps-three-grid">
                <div class="step-guide-card">
                    <div class="step-num">01</div>
                    <h3>Pilih barang</h3>
                    <p>Periksa jumlah barang, isi data pemesan, lalu pilih alamat penerima.</p>

                </div>

                <div class="step-guide-card">
                    <div class="step-num">02</div>
                    <h3>Bayar dengan QRIS</h3>
                    <p>Cek nominal pada tagihan dan bayar sebelum batas waktu.</p>

                </div>

                <div class="step-guide-card">
                    <div class="step-num">03</div>
                    <h3>Terima paket</h3>
                    <p>Admin meneruskan pesanan lunas ke CNC. Pantau status melalui Riwayat transaksi.</p>

                </div>
            </div>

            <a class="catalog-return" href="{{ request()->fullUrlWithoutQuery(['bagian']) }}">Pilih barang di katalog</a>
        </div>
    </section>
    @else
    <section class="catalog-request">
        <div class="container">
            <div class="request-component-banner">
                <div class="req-banner-text">
                    <span class="req-eyebrow">LAYANAN PENGADAAN LAB IOT</span>
                    <h1>Komponen yang kamu cari belum tersedia?</h1>
                    <p>Lengkapi nama komponen, spesifikasi, jumlah, dan tujuan penggunaan di pesan WhatsApp untuk admin lab.</p>
                </div>
                @php
                    $phone = preg_replace('/[\s()+-]/', '', (string) config('services.admin_whatsapp'));
                    $phone = preg_replace('/^0(?=8)/', '62', $phone);
                    $template = implode("\n", [
                        'Halo Admin IoT Hub UNSAP, saya ingin mengajukan pengadaan komponen.',
                        'Nama: '.(auth()->user()?->name ?? ''), 'Nama komponen: ', 'Spesifikasi: ',
                        'Jumlah: ', 'Tujuan penggunaan: ', 'Mohon info ketersediaan dan estimasi biaya. Terima kasih.',
                    ]);
                @endphp
                <div class="req-banner-actions">
                    @if(preg_match('/^[1-9][0-9]{7,14}$/D', $phone))
                        <a href="https://wa.me/{{ $phone }}?text={{ rawurlencode($template) }}" target="_blank" rel="noopener noreferrer" class="btn-req-primary">Ajukan via WhatsApp</a>
                    @else
                        <label style="color:white">Nomor admin belum tersedia. Salin format pengajuan
                            <textarea readonly rows="6" style="width:100%;color:#17243a;background:white" onclick="this.select()">{{ $template }}</textarea>
                        </label>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif
</div>

{{-- Custom dropdown ditangani tunggal oleh partials/ui-dialog.blade.php agar tidak double --}}
<script src="{{ asset('js/cart.js') }}?v=1" defer></script>
@endsection
