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
            grid-template-columns: 1.35fr 0.75fr;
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

        /* LOCKER STATUS CARD */
        .locker-status-card {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            border: 1px solid #DBEAFE;
            border-radius: 24px;
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 16px 34px -14px rgba(37, 99, 235, 0.16);
            transition: transform 0.25s ease;
        }

        .locker-status-card:hover {
            transform: translateY(-3px);
        }

        .locker-status-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            background: #EFF6FF;
            color: var(--ct-primary);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .locker-status-info {
            flex: 1;
            min-width: 0;
        }

        .locker-status-info .status-label {
            display: block;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--ct-muted);
            margin-bottom: 2px;
        }

        .locker-status-info strong {
            display: block;
            font-size: 14.5px;
            font-weight: 800;
            color: var(--ct-ink);
        }

        .btn-status-action {
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            color: #FFFFFF;
            padding: 10px 16px;
            border-radius: 13px;
            font-size: 12.5px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
            transition: all 0.2s ease;
        }

        .btn-status-action:hover {
            background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
            transform: translateY(-1px);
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

        /* 2. FEATURED BUNDLE KIT BANNER */
        .catalog-main-content {
            position: relative;
            z-index: 1;
            padding: 36px 0 64px;
        }

        .featured-kit-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 60%, #1D4ED8 100%);
            border-radius: 28px;
            padding: 34px 38px;
            margin-bottom: 32px;
            color: #FFFFFF;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 28px;
            box-shadow: 0 24px 48px -16px rgba(15, 23, 42, 0.34);
        }

        .featured-kit-banner::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(96, 165, 250, 0.2) 1.2px, transparent 1.2px);
            background-size: 18px 18px;
            pointer-events: none;
        }

        .featured-kit-left {
            position: relative;
            z-index: 2;
            max-width: 640px;
        }

        .featured-kit-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }

        .tag-highlight {
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.45);
            color: #6EE7B7;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.06em;
            padding: 4px 12px;
            border-radius: 999px;
        }

        .tag-code {
            background: rgba(255, 255, 255, 0.12);
            color: #93C5FD;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
        }

        .featured-kit-left h2 {
            font-size: clamp(1.4rem, 2.3vw, 1.85rem);
            font-weight: 800;
            margin: 0 0 8px;
            color: #FFFFFF;
        }

        .featured-kit-left p {
            font-size: 13.8px;
            line-height: 1.6;
            color: #CBD5E1;
            margin: 0 0 14px;
        }

        .featured-kit-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 12.5px;
            color: #E2E8F0;
        }

        .featured-kit-right {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 22px;
            padding: 22px 24px;
            min-width: 260px;
        }

        .featured-price-box {
            margin-bottom: 14px;
        }

        .featured-price-box .price-caption {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #93C5FD;
        }

        .featured-price-box .price-value {
            font-size: 1.65rem;
            font-weight: 800;
            color: #FFFFFF;
        }

        .featured-kit-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn-banner-primary {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: #FFFFFF;
            color: var(--ct-ink);
            font-size: 13px;
            font-weight: 800;
            padding: 11px 18px;
            border-radius: 13px;
            transition: all 0.2s ease;
        }

        .btn-banner-primary:hover {
            background: #F1F5F9;
            transform: translateY(-2px);
        }

        .btn-banner-secondary {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            padding: 9px 16px;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .btn-banner-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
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

        /* 4. LOCKER STEPS & BOTTOM CTA */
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

        /* ================= HIGH-CONTRAST BOTTOM REQUEST BANNER ================= */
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

        .catalog-page-wrapper .req-banner-text h3 {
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
            .featured-kit-banner,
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
            .locker-status-card { width: 100%; display: grid; grid-template-columns: auto minmax(0,1fr); gap: 10px; padding: 14px; border-radius: 16px; }
            .locker-status-info { min-width: 0; }
            .locker-status-info strong { overflow-wrap: anywhere; }
            .btn-status-action { grid-column: 1/-1; width: 100%; min-height: 43px; display: flex; align-items: center; justify-content: center; }
            .catalog-search-box { display: grid; grid-template-columns: auto minmax(0,1fr); gap: 8px; padding: 11px; border-radius: 16px; }
            .catalog-search-input { width: 100%; min-width: 0; min-height: 42px; font-size: 13px; }
            .catalog-search-submit { grid-column: 1/-1; width: 100%; min-height: 46px; border-radius: 12px; }
            .category-pills-wrapper { display: flex; flex-wrap: nowrap; overflow-x: auto; gap: 8px; padding: 2px 1px 9px; scrollbar-width: thin; }
            .category-pills-wrapper .cat-pill { flex: 0 0 auto; white-space: nowrap; }
            .catalog-features-grid, .catalog-cards-grid, .steps-three-grid { grid-template-columns: minmax(0,1fr); gap: 13px; }
            .catalog-cards-grid > *, .catalog-features-grid > * { min-width: 0; }
            .catalog-page-wrapper button, .catalog-page-wrapper a { -webkit-tap-highlight-color: transparent; }
        }
    </style>
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\Route;

    $kitsCollection = collect($kits ?? []);
    $componentsCollection = collect($components ?? []);
    $lockersCollection = collect($lockers ?? []);

    $activeTab = request('type', 'all');
    $activeCategory = request('category', '');
    $searchQuery = request('q', '');
    $activeLocker = request('locker', '');
    $activeStock = request('stock', '');
    $activePriceRange = request('price_range', '');
    $activeSort = request('sort', 'popular');

    $lockersUrl = Route::has('lockers.index') ? route('lockers.index') : url('/lockers');
    $checkoutBaseUrl = Route::has('user.checkout') ? route('user.checkout') : url('/checkout');
    $aiBaseUrl = Route::has('ai.index') ? route('ai.index') : url('/asisten-ai');
    $borrowUrl = Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman');
    $loginUrl = Route::has('login') ? route('login') : url('/login');

    $categoriesFromDb = $componentsCollection
        ->pluck('category')
        ->merge($kitsCollection->pluck('category'))
        ->filter()
        ->unique()
        ->values();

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
            'description' => $k->description ?? 'Paket komponen IoT siap rakit lengkap untuk prototipe dan tugas akhir mahasiswa.',
            'price' => (float) ($k->price ?? $k->price_daily ?? 0),
            'stock' => (int) ($k->stock ?? $k->available_stock ?? 0),
            'purchases' => (int) ($k->purchase_count ?? 0),
            'image_url' => $resolvedKImg,
            'locker_name' => $k->locker_name ?? ($lockersCollection->first()->name ?? 'Smart Locker Lab IoT'),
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
            'description' => $c->description ?? 'Modul komponen elektronik teruji untuk integrasi mikrokontroler IoT.',
            'price' => (float) ($c->price ?? 0),
            'stock' => (int) ($c->stock ?? 0),
            'purchases' => (int) ($c->purchase_count ?? 0),
            'image_url' => $resolvedCImg,
            'locker_name' => $c->locker_name ?? ($lockersCollection->first()->name ?? 'Smart Locker Lab IoT'),
        ]);
    }

    $featuredKit = $allItems->firstWhere('item_type', 'kit');

    $filteredItems = $allItems->filter(function ($item) use ($activeTab, $activeCategory, $searchQuery, $activeLocker, $activeStock, $activePriceRange) {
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

        if ($activeLocker !== '' && strpos(strtolower($item->locker_name), strtolower($activeLocker)) === false) {
            return false;
        }

        if ($activeStock === 'ready' && $item->stock <= 0) return false;
        if ($activeStock === 'low' && ($item->stock <= 0 || $item->stock > 5)) return false;

        if ($activePriceRange === 'under_50k' && $item->price >= 50000) return false;
        if ($activePriceRange === '50k_150k' && ($item->price < 50000 || $item->price > 150000)) return false;
        if ($activePriceRange === 'above_150k' && $item->price <= 150000) return false;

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
            $filteredItems = $filteredItems->sortByDesc('id')->values();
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

<div class="catalog-page-wrapper">
    {{-- 1. HERO HEADER SECTION --}}
    <section class="catalog-hero">
        <div class="container">
            <nav class="catalog-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Beranda</a>
                <span>/</span>
                <span class="current">Kit &amp; Komponen</span>
            </nav>

            <div class="catalog-hero-grid">
                <div class="catalog-hero-left">
                    <div class="catalog-badges-row">
                        <span class="hero-pill-badge">
                            <span class="dot-green"></span>
                            Tersedia di Smart Locker Lab
                        </span>
                        <span class="hero-pill-badge blue">
                            Ambil Langsung di Kampus (QR Code)
                        </span>
                    </div>

                    <h1 class="catalog-hero-title">
                        Katalog Kit &amp; Komponen <span class="text-gradient">IoT</span> Mahasiswa
                    </h1>
                    <p class="catalog-hero-subtitle">
                        Dapatkan modul mikrokontroler, sensor presisi, aktuator, hingga paket kit proyek siap rakit.
                        Semua komponen teruji lab dan dapat langsung diambil di loker pintar kampus atau dipesan untuk risetmu.
                    </p>
                </div>

                <div class="catalog-hero-right">
                    <div class="locker-status-card">
                        <div class="locker-status-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="3"></rect>
                                <path d="M9 3v18M15 9h.01M15 15h.01"></path>
                            </svg>
                        </div>
                        <div class="locker-status-info">
                            <span class="status-label">Status Loker Kampus</span>
                            <strong>{{ $lockersCollection->count() > 0 ? $lockersCollection->count() . ' Unit Smart Locker Aktif' : 'Lab IoT Terpadu Aktif' }}</strong>
                        </div>
                        <a href="{{ $lockersUrl }}" class="btn-status-action">
                            Cek Loker
                        </a>
                    </div>
                </div>
            </div>

            {{-- FORM PENCARIAN & FILTER --}}
            <form action="{{ url()->current() }}" method="GET" class="catalog-search-form" id="catalogFilterForm">
                <input type="hidden" name="type" value="{{ $activeTab }}">
                <input type="hidden" name="category" value="{{ $activeCategory }}">

                {{-- SEARCH BAR BESAR --}}
                <div class="catalog-search-box">
                    <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="text"
                        name="q"
                        value="{{ $searchQuery }}"
                        placeholder="Cari nama komponen, SKU, atau modul (misal: ESP32-S3, DHT22, Relay, Kit Smart Home)..."
                        class="catalog-search-input"
                    >
                    @if($searchQuery !== '')
                        <a href="{{ url()->current() }}" class="search-clear-btn" title="Hapus pencarian">✕</a>
                    @endif
                    <button type="submit" class="catalog-search-submit">Cari Katalog</button>
                </div>

                {{-- CATEGORY PILLS TEPAT DI BAWAH SEARCH BAR --}}
                <div class="category-pills-wrapper">
                    <a href="{{ request()->fullUrlWithQuery(['category' => '', 'type' => 'all', 'page' => 1]) }}"
                       class="cat-pill {{ ($activeCategory === '' && $activeTab === 'all') ? 'active' : '' }}">
                        Semua <span class="pill-count">{{ $totalCatalogCount }}</span>
                    </a>

                    <a href="{{ request()->fullUrlWithQuery(['type' => 'kit', 'category' => '', 'page' => 1]) }}"
                       class="cat-pill {{ ($activeTab === 'kit' && $activeCategory === '') ? 'active' : '' }}">
                        Bundle Kit Proyek <span class="pill-count">{{ $kitsCollection->count() }}</span>
                    </a>

                    <a href="{{ request()->fullUrlWithQuery(['type' => 'component', 'category' => '', 'page' => 1]) }}"
                       class="cat-pill {{ ($activeTab === 'component' && $activeCategory === '') ? 'active' : '' }}">
                        Komponen Satuan <span class="pill-count">{{ $componentsCollection->count() }}</span>
                    </a>

                    @foreach($categoriesFromDb as $catName)
                        @php
                            $catCount = $allItems->filter(function ($i) use ($catName) {
                                return strtolower($i->category) === strtolower($catName);
                            })->count();
                        @endphp
                        <a href="{{ request()->fullUrlWithQuery(['category' => $catName, 'type' => 'all', 'page' => 1]) }}"
                           class="cat-pill {{ strtolower($activeCategory) === strtolower($catName) ? 'active' : '' }}">
                            {{ $catName }} <span class="pill-count">{{ $catCount }}</span>
                        </a>
                    @endforeach
                </div>

                {{-- 4 KARTU KEUNGGULAN (TRUST BADGES) --}}
                <div class="catalog-features-grid">
                    <div class="feature-mini-card">
                        <div class="feature-mini-icon blue">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h4>Kompatibilitas Teruji</h4>
                            <p>Semua sensor &amp; board telah diuji pada proyek IoT mahasiswa.</p>
                        </div>
                    </div>

                    <div class="feature-mini-card">
                        <div class="feature-mini-icon indigo">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                        </div>
                        <div>
                            <h4>Ambil Kilat Smart Locker</h4>
                            <p>Scan tiket QR di loker lab dan ambil komponen tanpa antre.</p>
                        </div>
                    </div>

                    <div class="feature-mini-card">
                        <div class="feature-mini-icon emerald">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <div>
                            <h4>Harga Spesial Mahasiswa</h4>
                            <p>Tarif terjangkau untuk praktikum, PKM, dan tugas akhir.</p>
                        </div>
                    </div>

                    <div class="feature-mini-card">
                        <div class="feature-mini-icon amber">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                        </div>
                        <div>
                            <h4>Datasheet &amp; Pinout Jelas</h4>
                            <p>Dilengkapi spesifikasi pin dan panduan koneksi tiap modul.</p>
                        </div>
                    </div>
                </div>

                {{-- 2. HORIZONTAL FILTER SECTION --}}
                <div class="explore-style-filter-section">
                    <div class="sort-and-summary-row">
                        <div class="sort-control-inline">
                            <label for="sortSelect">Urutkan:</label>
                            <select name="sort" id="sortSelect" class="sort-dropdown-inline" data-inline-select="true" onchange="document.getElementById('catalogFilterForm').submit()">
                                <option value="popular" {{ $activeSort === 'popular' ? 'selected' : '' }}>Paling Sering Dibeli</option>
                                <option value="newest" {{ $activeSort === 'newest' ? 'selected' : '' }}>Terbaru Ditambahkan</option>
                                <option value="price_asc" {{ $activeSort === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="price_desc" {{ $activeSort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                                <option value="stock_desc" {{ $activeSort === 'stock_desc' ? 'selected' : '' }}>Stok Terbanyak</option>
                            </select>
                        </div>

                        <div class="results-counter-text">
                            Menampilkan <strong>{{ $paginatedItems->count() }}</strong> dari <strong>{{ $filteredCount }}</strong> kit &amp; komponen IoT
                        </div>
                    </div>

                    <div class="horizontal-filter-card">
                        <div class="filter-card-header">
                            <div class="filter-card-title">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1d4ed8" stroke-width="2.2">
                                    <line x1="4" y1="21" x2="4" y2="14"></line>
                                    <line x1="4" y1="10" x2="4" y2="3"></line>
                                    <line x1="12" y1="21" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12" y2="3"></line>
                                    <line x1="20" y1="21" x2="20" y2="16"></line>
                                    <line x1="20" y1="12" x2="20" y2="3"></line>
                                    <line x1="1" y1="14" x2="7" y2="14"></line>
                                    <line x1="9" y1="8" x2="15" y2="8"></line>
                                    <line x1="17" y1="16" x2="23" y2="16"></line>
                                </svg>
                                <span>Filter Kit &amp; Komponen</span>
                                <a href="{{ url()->current() }}" class="reset-filter-link">Reset Semua</a>
                            </div>

                            <button type="submit" class="btn-apply-filter-pill">
                                Terapkan Filter ({{ $filteredCount }} Item)
                            </button>
                        </div>

                        <div class="filter-dropdowns-grid">
                            <div class="filter-field-group">
                                <label for="filterType">JENIS KATALOG</label>
                                <select name="type" id="filterType" class="filter-select-box">
                                    <option value="all" {{ $activeTab === 'all' ? 'selected' : '' }}>Semua Kit &amp; Komponen</option>
                                    <option value="kit" {{ $activeTab === 'kit' ? 'selected' : '' }}>Bundle Kit Proyek</option>
                                    <option value="component" {{ $activeTab === 'component' ? 'selected' : '' }}>Komponen Elektronik Satuan</option>
                                </select>
                            </div>

                            <div class="filter-field-group">
                                <label for="filterCategory">KATEGORI HARDWARE</label>
                                <select name="category" id="filterCategory" class="filter-select-box">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categoriesFromDb as $catName)
                                        <option value="{{ $catName }}" {{ strtolower($activeCategory) === strtolower($catName) ? 'selected' : '' }}>
                                            {{ $catName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="filter-field-group">
                                <label for="filterStock">STATUS KETERSEDIAAN</label>
                                <select name="stock" id="filterStock" class="filter-select-box">
                                    <option value="" {{ $activeStock === '' ? 'selected' : '' }}>Semua Status Stok</option>
                                    <option value="ready" {{ $activeStock === 'ready' ? 'selected' : '' }}>Tersedia di Loker (Ready)</option>
                                    <option value="low" {{ $activeStock === 'low' ? 'selected' : '' }}>Stok Terbatas (≤ 5 Unit)</option>
                                </select>
                            </div>

                            <div class="filter-field-group">
                                <label for="filterPrice">RENTANG HARGA (RP)</label>
                                <select name="price_range" id="filterPrice" class="filter-select-box">
                                    <option value="" {{ $activePriceRange === '' ? 'selected' : '' }}>Semua Rentang Harga</option>
                                    <option value="under_50k" {{ $activePriceRange === 'under_50k' ? 'selected' : '' }}>Di bawah Rp 50.000</option>
                                    <option value="50k_150k" {{ $activePriceRange === '50k_150k' ? 'selected' : '' }}>Rp 50.000 – Rp 150.000</option>
                                    <option value="above_150k" {{ $activePriceRange === 'above_150k' ? 'selected' : '' }}>Di atas Rp 150.000</option>
                                </select>
                            </div>

                            <div class="filter-field-group">
                                <label for="filterLocker">LOKASI LOCKER LAB</label>
                                <select name="locker" id="filterLocker" class="filter-select-box">
                                    <option value="">Semua Lokasi Loker</option>
                                    @forelse($lockersCollection as $locker)
                                        @php $lName = $locker->name ?? $locker->location ?? 'Smart Locker Lab'; @endphp
                                        <option value="{{ $lName }}" {{ $activeLocker === $lName ? 'selected' : '' }}>
                                            {{ $lName }}
                                        </option>
                                    @empty
                                        <option value="Lab IoT Terpadu" {{ $activeLocker === 'Lab IoT Terpadu' ? 'selected' : '' }}>
                                            Lab IoT Terpadu (Loker Utama)
                                        </option>
                                    @endforelse
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- 3. FEATURED BUNDLE KIT BANNER + GRID KATALOG --}}
    <section class="catalog-main-content">
        <div class="container">
            @if($featuredKit && $activeTab !== 'component' && $searchQuery === '' && $activeCategory === '' && $currentPage === 1)
                <div class="featured-kit-banner">
                    <div class="featured-kit-left">
                        <div class="featured-kit-tags">
                            <span class="tag-highlight">PAKET HEMAT MAHASISWA</span>
                            <span class="tag-code">{{ $featuredKit->sku }}</span>
                        </div>
                        <h2>{{ $featuredKit->name }}</h2>
                        <p>{{ \Illuminate\Support\Str::limit($featuredKit->description, 165) }}</p>
                        <div class="featured-kit-meta">
                            <span>📦 Stok tersedia: <strong>{{ $featuredKit->stock }} paket</strong></span>
                            <span>•</span>
                            <span>📍 {{ $featuredKit->locker_name }}</span>
                        </div>
                    </div>

                    <div class="featured-kit-right">
                        <div class="featured-price-box">
                            <span class="price-caption">Harga Paket</span>
                            <div class="price-value">Rp {{ number_format($featuredKit->price, 0, ',', '.') }}</div>
                        </div>
                        <div class="featured-kit-actions">
                            @auth
                                <a href="{{ $checkoutBaseUrl . '?kit_id=' . $featuredKit->id }}" class="btn-banner-primary">
                                    Beli Paket Lengkap
                                </a>
                            @else
                                <a href="{{ $loginUrl }}" class="btn-banner-primary">
                                    Beli Paket Lengkap
                                </a>
                            @endauth
                            <a href="{{ url('/projects') }}" class="btn-banner-secondary">
                                Lihat Proyek Terkait
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- GRID KARTU KIT & KOMPONEN --}}
            @if($paginatedItems->count() > 0)
                <div class="catalog-cards-grid">
                    @foreach($paginatedItems as $item)
                        @php
                            $itemQueryParam = ($item->item_type === 'kit' ? 'kit_id=' : 'component_id=') . $item->id;
                            $itemCheckoutUrl = $checkoutBaseUrl . '?' . $itemQueryParam;
                            $itemAiUrl = $aiBaseUrl . '?prompt=' . urlencode('Jelaskan cara pakai dan pinout untuk ' . $item->name);
                        @endphp
                        <article class="catalog-item-card">
                            <div class="item-card-media">
                                <div class="item-card-badges">
                                    @if($item->stock > 0)
                                        <span class="badge-stock ready">● Tersedia</span>
                                    @else
                                        <span class="badge-stock empty">Habis</span>
                                    @endif

                                    <span class="badge-category-pill">
                                        {{ \Illuminate\Support\Str::limit($item->category, 18) }}
                                    </span>
                                </div>

                                @if($item->image_url !== '')
                                    <img src="{{ $item->image_url }}"
                                         alt="{{ $item->name }}"
                                         loading="lazy"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                @endif
                                <div class="item-placeholder-art" style="{{ $item->image_url !== '' ? 'display: none;' : 'display: flex;' }}">
                                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5">
                                        <rect x="4" y="4" width="16" height="16" rx="2"></rect>
                                        <rect x="9" y="9" width="6" height="6"></rect>
                                        <line x1="9" y1="1" x2="9" y2="4"></line>
                                        <line x1="15" y1="1" x2="15" y2="4"></line>
                                        <line x1="9" y1="20" x2="9" y2="23"></line>
                                        <line x1="15" y1="20" x2="15" y2="23"></line>
                                        <line x1="20" y1="9" x2="23" y2="9"></line>
                                        <line x1="20" y1="14" x2="23" y2="14"></line>
                                        <line x1="1" y1="9" x2="4" y2="9"></line>
                                        <line x1="1" y1="14" x2="4" y2="14"></line>
                                    </svg>
                                    <span>{{ $item->sku }}</span>
                                </div>
                            </div>

                            <div class="item-card-body">
                                <div class="item-meta-top">
                                    <span class="item-sku">{{ $item->sku }}</span>
                                    <span class="item-locker-tag">{{ \Illuminate\Support\Str::limit($item->locker_name, 22) }}</span>
                                </div>

                                <h3 class="item-title" title="{{ $item->name }}">{{ $item->name }}</h3>
                                <p class="item-desc">{{ \Illuminate\Support\Str::limit($item->description, 90) }}</p>

                                {{-- Baris jumlah pembelian & stok --}}
                                <div class="item-rating-stock-row">
                                    @if($item->purchases > 0)
                                        <span class="hs-stat hs-stat--buy" title="{{ number_format($item->purchases, 0, ',', '.') }} kali dibeli">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                            <b>{{ number_format($item->purchases, 0, ',', '.') }}</b><span>kali dibeli</span>
                                        </span>
                                    @else
                                        <span class="hs-stat hs-stat--buy hs-stat--new">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                            <span>Belum pernah dibeli</span>
                                        </span>
                                    @endif
                                    <span class="item-stock-dot">
                                        • Stok: <strong>{{ $item->stock }} {{ $item->item_type === 'kit' ? 'paket' : 'unit' }}</strong>
                                    </span>
                                </div>
                            </div>

                            <div class="item-card-footer">
                                {{-- Kotak Harga Abu-abu Muda di dalam Kartu --}}
                                <div class="item-price-box-grey">
                                    <span class="price-lbl">Harga Mahasiswa</span>
                                    <span class="price-amt">
                                        @if($item->price > 0)
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        @else
                                            Pinjam Lab
                                        @endif
                                    </span>
                                </div>

                                {{-- Tombol Utama + Ikon Keranjang --}}
                                <div class="item-action-row">
                                    @auth
                                        @if($item->stock > 0)
                                            <a href="{{ $itemCheckoutUrl }}" class="btn-item-buy">
                                                + Beli / Ambil Sekarang
                                            </a>
                                            <a href="{{ $itemAiUrl }}"
                                               class="btn-item-cart-icon"
                                               title="Tanya Asisten AI tentang komponen ini">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="9" cy="21" r="1"></circle>
                                                    <circle cx="20" cy="21" r="1"></circle>
                                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                                </svg>
                                            </a>
                                        @else
                                            <button type="button" class="btn-item-disabled" disabled>Stok Habis</button>
                                        @endif
                                    @else
                                        <a href="{{ $loginUrl }}" class="btn-item-buy">
                                            + Beli / Ambil Sekarang
                                        </a>
                                        <a href="{{ $loginUrl }}" class="btn-item-cart-icon" title="Masuk untuk checkout">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="9" cy="21" r="1"></circle>
                                                <circle cx="20" cy="21" r="1"></circle>
                                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                            </svg>
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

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
    </section>

    {{-- 4. CARA AMBIL KOMPONEN DI SMART LOCKER LAB --}}
    <section class="locker-steps-section">
        <div class="container">
            <div class="section-center-header">
                <span class="section-eyebrow">ALUR PENGAMBILAN MANDIRI</span>
                <h2>Cara Ambil Komponen di Smart Locker Lab</h2>
                <p>Tidak perlu menunggu jam operasional lab selesai. Ambil komponen kapan saja dalam hitungan menit.</p>
            </div>

            <div class="steps-three-grid">
                <div class="step-guide-card">
                    <div class="step-num">01</div>
                    <h3>1. Pilih &amp; Bayar via QRIS Kampus</h3>
                    <p>Pilih komponen atau bundle kit yang dibutuhkan dari katalog, lalu selesaikan pengajuan pinjam atau pembayaran QRIS.</p>
                    <span class="step-foot-note">✓ Terintegrasi akun mahasiswa</span>
                </div>

                <div class="step-guide-card">
                    <div class="step-num">02</div>
                    <h3>2. Terima Token Kode &amp; Nomor Loker</h3>
                    <p>Sistem otomatis menghasilkan Tiket QR dan nomor kompartemen Smart Locker tempat komponenmu tersimpan.</p>
                    <span class="step-foot-note">✓ Tiket tersimpan di Riwayat User</span>
                </div>

                <div class="step-guide-card">
                    <div class="step-num">03</div>
                    <h3>3. Scan di Scanner Smart Locker Lab</h3>
                    <p>Kunjungi lemari Smart Locker Lab IoT, arahkan tiket QR ke pemindai atau masukkan PIN untuk membuka pintu loker.</p>
                    <span class="step-foot-note">✓ Pintu loker terbuka otomatis</span>
                </div>
            </div>

            {{-- CTA BANNER BAWAH --}}
            <div class="request-component-banner">
                <div class="req-banner-text">
                    <span class="req-eyebrow">LAYANAN PENGADAAN LAB IOT</span>
                    <h3>Butuh Komponen Spesifik yang Belum Ada di Katalog?</h3>
                    <p>Konsultasikan kebutuhan sensor atau modul proyek tugas akhirmu dengan Asisten AI atau ajukan pengadaan ke admin lab.</p>
                </div>
                <div class="req-banner-actions">
                    @auth
                        <a href="{{ $aiBaseUrl . '?prompt=' . urlencode('Rekomendasikan komponen IoT untuk proyek saya') }}" class="btn-req-primary">
                            + Ajukan Request Komponen
                        </a>
                        <a href="{{ $borrowUrl }}" class="btn-req-secondary">
                            Tanya Asisten Lab
                        </a>
                    @else
                        <a href="{{ $loginUrl }}" class="btn-req-primary">
                            + Ajukan Request Komponen
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selects = document.querySelectorAll('.catalog-page-wrapper select');

    selects.forEach((select) => {
        if (select.dataset.enhanced === 'true') return;
        select.dataset.enhanced = 'true';
        select.style.display = 'none';

        const wrapper = document.createElement('div');
        wrapper.className = 'iot-select-wrapper' + (select.dataset.inlineSelect === 'true' ? ' is-inline' : '');

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'iot-select-trigger';

        const labelSpan = document.createElement('span');
        labelSpan.className = 'iot-select-label';
        labelSpan.textContent = select.options[select.selectedIndex]?.text || '';

        const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        chevron.setAttribute('viewBox', '0 0 24 24');
        chevron.setAttribute('fill', 'none');
        chevron.setAttribute('stroke', 'currentColor');
        chevron.setAttribute('stroke-width', '2.2');
        chevron.classList.add('iot-select-chevron');
        chevron.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />';

        trigger.appendChild(labelSpan);
        trigger.appendChild(chevron);

        const menu = document.createElement('div');
        menu.className = 'iot-select-menu';

        const buildOptions = () => {
            menu.innerHTML = '';
            Array.from(select.options).forEach((opt, idx) => {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'iot-select-option' + (idx === select.selectedIndex ? ' selected' : '');

                const text = document.createElement('span');
                text.textContent = opt.text;
                item.appendChild(text);

                if (idx === select.selectedIndex) {
                    const check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    check.setAttribute('viewBox', '0 0 24 24');
                    check.setAttribute('fill', 'none');
                    check.setAttribute('stroke', 'currentColor');
                    check.setAttribute('stroke-width', '2.5');
                    check.classList.add('iot-select-check');
                    check.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />';
                    item.appendChild(check);
                }

                item.addEventListener('click', (e) => {
                    e.stopPropagation();
                    select.selectedIndex = idx;
                    labelSpan.textContent = opt.text;
                    wrapper.classList.remove('open');
                    buildOptions();
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                });

                menu.appendChild(item);
            });
        };

        buildOptions();

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            document.querySelectorAll('.iot-select-wrapper.open').forEach((other) => {
                if (other !== wrapper) other.classList.remove('open');
            });
            wrapper.classList.toggle('open');
        });

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);
        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('.iot-select-wrapper.open').forEach((openWrapper) => {
            openWrapper.classList.remove('open');
        });
    });
});
</script>
@endsection