@extends('layouts.app')

@section('title', 'Jelajahi Project - IoT Project Hub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
    <link rel="stylesheet" href="{{ asset('css/projects.css') }}">
    <style>
        /* ================= ORGANIC & MODERN EXPLORE PROJECTS OVERRIDE ================= */
        .projects-page-wrapper {
            --pj-primary: #2563EB;
            --pj-primary-dark: #1D4ED8;
            --pj-accent: #0EA5E9;
            --pj-ink: #0F172A;
            --pj-muted: #64748B;
            --pj-border: #E2E8F0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #F8FAFC;
            color: var(--pj-ink);
        }

        .projects-page-wrapper .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* 1. HERO & FILTER SECTION */
        .projects-hero {
            position: relative;
            overflow: visible;
            padding: 36px 0 42px;
            background:
                radial-gradient(circle at 86% 12%, rgba(37, 99, 235, 0.13), transparent 44%),
                radial-gradient(circle at 10% 70%, rgba(14, 165, 233, 0.09), transparent 40%),
                linear-gradient(180deg, #F1F6FF 0%, #F8FAFC 100%);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            z-index: 15;
        }

        .projects-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(37, 99, 235, 0.1) 1.2px, transparent 1.2px);
            background-size: 22px 22px;
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, transparent 92%);
            -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, transparent 92%);
            pointer-events: none;
        }

        .projects-hero .container {
            position: relative;
            z-index: 2;
        }

        .projects-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--pj-muted);
            margin-bottom: 18px;
        }

        .projects-breadcrumb a:hover {
            color: var(--pj-primary);
        }

        .projects-breadcrumb .current {
            color: var(--pj-primary);
            font-weight: 700;
        }

        .projects-hero-header {
            max-width: 760px;
            margin-bottom: 28px;
        }

        .projects-badges-row {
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
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #DBEAFE;
            font-size: 11.5px;
            font-weight: 700;
            color: #1E293B;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        }

        .hero-pill-badge.blue {
            background: #EFF6FF;
            color: var(--pj-primary);
            border-color: #BFDBFE;
        }

        .dot-green {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10B981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
        }

        .projects-hero-title {
            font-size: clamp(2rem, 3.6vw, 2.75rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.025em;
            color: var(--pj-ink);
            margin: 0 0 12px;
        }

        .projects-hero-title .text-gradient {
            background: linear-gradient(115deg, #2563EB 0%, #0EA5E9 35%, #6366F1 70%, #10B981 100%);
            background-size: 260% 260%;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: pjGradientFlow 5.5s ease-in-out infinite;
        }

        @keyframes pjGradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .projects-hero-subtitle {
            font-size: 15px;
            line-height: 1.65;
            color: var(--pj-muted);
            margin: 0;
        }

        /* SEARCH BAR */
        .projects-search-box {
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

        .projects-search-box:focus-within {
            border-color: var(--pj-primary);
            box-shadow: 0 16px 36px -10px rgba(37, 99, 235, 0.2), 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .projects-search-box .search-icon {
            color: #94A3B8;
            flex-shrink: 0;
        }

        .projects-search-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 14px;
            color: var(--pj-ink);
            min-width: 0;
        }

        .projects-search-input::placeholder {
            color: #94A3B8;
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
            transition: 0.2s;
        }

        .search-clear-btn:hover {
            background: #E2E8F0;
            color: #0F172A;
        }

        .projects-search-submit {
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

        .projects-search-submit:hover {
            background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
            transform: translateY(-1px);
        }

        /* CATEGORY PILLS */
        .category-pills-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

        .cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            background: #FFFFFF;
            border: 1px solid var(--pj-border);
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            transition: all 0.22s ease;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
        }

        .cat-pill:hover {
            border-color: #93C5FD;
            color: var(--pj-primary);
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

        /* SORT & SUMMARY ROW */
        .sort-and-summary-row {
            position: relative;
            z-index: 30;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }

        .sort-control-inline {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--pj-muted);
        }

        .results-counter-text {
            font-size: 13px;
            color: var(--pj-muted);
        }

        .results-counter-text strong {
            color: var(--pj-ink);
            font-weight: 800;
        }

        /* HORIZONTAL FILTER CARD */
        .horizontal-filter-card {
            position: relative;
            z-index: 20;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border: 1px solid var(--pj-border);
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
            color: var(--pj-ink);
        }

        .reset-filter-link {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--pj-primary);
            margin-left: 6px;
            padding: 3px 9px;
            border-radius: 999px;
            background: #EFF6FF;
            transition: 0.2s;
        }

        .reset-filter-link:hover {
            background: #DBEAFE;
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
            box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.58);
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
            color: var(--pj-muted);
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

        /* 2. PROJECTS CARDS GRID (3x3 ORGANIC CARDS) */
        .projects-main-content {
            position: relative;
            z-index: 1;
            padding: 38px 0 84px;
        }

        .projects-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .project-item-card {
            background: #FFFFFF;
            border: 1px solid var(--pj-border);
            border-radius: 24px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 24px -10px rgba(15, 23, 42, 0.05);
            transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .project-item-card:hover {
            transform: translateY(-7px);
            border-color: #93C5FD;
            box-shadow: 0 24px 44px -14px rgba(37, 99, 235, 0.18);
        }

        .project-card-media {
            position: relative;
            display: block;
            height: 196px;
            background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 100%);
            overflow: hidden;
        }

        .project-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .project-item-card:hover .project-card-media img {
            transform: scale(1.07);
        }

        .project-placeholder-art {
            width: 100%;
            height: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #93C5FD;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.06em;
            background-image: radial-gradient(rgba(96, 165, 250, 0.2) 1px, transparent 1px);
            background-size: 14px 14px;
        }

        .project-card-badges {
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

        .badge-proj-cat {
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(6px);
            color: #FFFFFF;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.04em;
            padding: 5px 11px;
            border-radius: 999px;
        }

        .badge-proj-status {
            font-size: 10.5px;
            font-weight: 800;
            padding: 5px 11px;
            border-radius: 999px;
            backdrop-filter: blur(6px);
        }

        .badge-proj-status.ready {
            background: rgba(236, 253, 245, 0.94);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .badge-proj-status.busy {
            background: rgba(254, 242, 242, 0.94);
            color: #DC2626;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .project-card-body {
            padding: 20px 22px 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .project-author-line {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--pj-muted);
            margin-bottom: 6px;
        }

        .author-dot {
            color: var(--pj-primary);
            font-weight: 900;
        }

        .project-title {
            font-size: 17px;
            font-weight: 800;
            line-height: 1.35;
            margin: 0 0 8px;
            color: var(--pj-ink);
        }

        .project-title a:hover {
            color: var(--pj-primary);
        }

        .project-desc {
            font-size: 13px;
            line-height: 1.6;
            color: var(--pj-muted);
            margin: 0 0 14px;
        }

        /* Spec chips inside card */
        .project-specs-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: auto;
        }

        .spec-chip {
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            background: #F1F5F9;
            padding: 4px 10px;
            border-radius: 8px;
        }

        .spec-chip.mcu {
            background: #EFF6FF;
            color: #1D4ED8;
        }

        .project-card-footer {
            padding: 14px 22px 18px;
            border-top: 1px solid #F1F5F9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .project-rating-box {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
        }

        .project-rating-box .star-icon {
            color: #F59E0B;
            font-size: 15px;
        }

        .project-rating-box strong {
            font-weight: 800;
            color: var(--pj-ink);
        }

        .project-rating-box .rating-count {
            font-size: 12px;
            color: var(--pj-muted);
        }

        .project-actions-group {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .inline-save-form {
            margin: 0;
        }

        .btn-save-heart {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            border: 1px solid var(--pj-border);
            background: #F8FAFC;
            color: #64748B;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-save-heart:hover {
            border-color: #FDA4AF;
            background: #FFF1F2;
            color: #E11D48;
            transform: scale(1.06);
        }

        .btn-save-heart.saved {
            background: #FFF1F2;
            border-color: #FECDD3;
            color: #E11D48;
        }

        .btn-borrow-project {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 18px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
            transition: all 0.22s ease;
        }

        .btn-borrow-project:hover {
            background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
            transform: translateY(-2px);
        }

        /* 3. PAGINATION BAR */
        .projects-pagination-bar {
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
            border: 1px solid var(--pj-border);
            font-size: 13px;
            font-weight: 700;
            color: var(--pj-ink);
            transition: all 0.2s ease;
        }

        .page-num-pill {
            width: 40px;
            padding: 0;
        }

        .page-nav-btn:hover:not(.disabled),
        .page-num-pill:hover:not(.active) {
            border-color: #93C5FD;
            color: var(--pj-primary);
            background: #EFF6FF;
        }

        .page-num-pill.active {
            background: var(--pj-primary);
            border-color: var(--pj-primary);
            color: #FFFFFF;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.5);
        }

        .page-nav-btn.disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        /* EMPTY STATE */
        .empty-projects-state {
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

        .empty-projects-state h3 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .empty-projects-state p {
            font-size: 14px;
            color: var(--pj-muted);
            margin-bottom: 20px;
        }

        .btn-reset-empty {
            display: inline-flex;
            padding: 11px 22px;
            border-radius: 13px;
            background: var(--pj-primary);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .filter-dropdowns-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .projects-cards-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .projects-search-box {
                flex-wrap: wrap;
                padding: 12px;
            }

            .projects-search-submit {
                width: 100%;
            }

            .filter-dropdowns-grid,
            .projects-cards-grid {
                grid-template-columns: 1fr;
            }
        }
    
    /* Sawangun Responsive Polish */
    @media (max-width: 640px) {
        .pr-filter-bar, .pr-actions, .pr-hero-actions { flex-wrap: wrap !important; gap: 8px !important; }
        .pr-hero-actions > a, .pr-hero-actions > button { width: 100% !important; justify-content: center !important; }
    }

</style>
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\Route;

    $rawProjects = $allDbProjects ?? $projects ?? collect();
    if ($rawProjects instanceof \Illuminate\Pagination\AbstractPaginator) {
        $projectsCollection = collect($rawProjects->items());
    } else {
        $projectsCollection = collect($rawProjects);
    }

    $lockersCollection = collect($lockers ?? []);
    $savedIds = collect($savedIds ?? [])->map(function ($id) {
        return (string) $id;
    })->all();

    $activeCategory = request('category', '');
    $searchQuery = request('q', '');
    $activeLockerStatus = request('locker_status', '');
    $activeMcu = request('mcu', '');
    $activeProtocol = request('protocol', '');
    $activeDifficulty = request('difficulty', '');
    $activeLockerLocation = request('locker', '');
    $activeSort = request('sort', 'popular');

    $loginUrl = Route::has('login') ? route('login') : url('/login');
    $borrowBaseUrl = Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman');
    $aiBaseUrl = Route::has('ai.index') ? route('ai.index') : url('/asisten-ai');

    $categoriesFromDb = $projectsCollection->pluck('category')->filter()->unique()->values();
    $mcusFromDb = $projectsCollection->pluck('microcontroller')->filter()->unique()->values();
    $protocolsFromDb = $projectsCollection->pluck('protocol')->filter()->unique()->values();
    $difficultiesFromDb = $projectsCollection->pluck('difficulty')->filter()->unique()->values();

    $filteredProjects = $projectsCollection->filter(function ($project) use (
        $activeCategory,
        $searchQuery,
        $activeLockerStatus,
        $activeMcu,
        $activeProtocol,
        $activeDifficulty,
        $activeLockerLocation
    ) {
        $cat = (string) ($project->category ?? '');
        $title = (string) ($project->title ?? $project->name ?? '');
        $desc = (string) ($project->description ?? $project->summary ?? '');
        $mcu = (string) ($project->microcontroller ?? $project->board ?? '');
        $proto = (string) ($project->protocol ?? $project->network_protocol ?? '');
        $diff = (string) ($project->difficulty ?? $project->level ?? '');
        $lockerName = (string) ($project->locker_name ?? $project->location ?? 'Lab IoT Terpadu');
        $isReady = (bool) ($project->available_count > 0);

        if ($activeCategory !== '' && strtolower($cat) !== strtolower($activeCategory)) {
            return false;
        }

        if ($searchQuery !== '') {
            $q = strtolower($searchQuery);
            if (
                strpos(strtolower($title), $q) === false &&
                strpos(strtolower($desc), $q) === false &&
                strpos(strtolower($cat), $q) === false &&
                strpos(strtolower($mcu), $q) === false
            ) {
                return false;
            }
        }

        if ($activeLockerStatus === 'ready' && !$isReady) {
            return false;
        }
        if ($activeLockerStatus === 'borrowed' && $isReady) {
            return false;
        }

        if ($activeMcu !== '' && strpos(strtolower($mcu), strtolower($activeMcu)) === false) {
            return false;
        }

        if ($activeProtocol !== '' && strpos(strtolower($proto), strtolower($activeProtocol)) === false) {
            return false;
        }

        if ($activeDifficulty !== '' && strtolower($diff) !== strtolower($activeDifficulty)) {
            return false;
        }

        if ($activeLockerLocation !== '' && strpos(strtolower($lockerName), strtolower($activeLockerLocation)) === false) {
            return false;
        }

        return true;
    });

    switch ($activeSort) {
        case 'newest':
            $filteredProjects = $filteredProjects->sortByDesc('id')->values();
            break;
        case 'saved':
            $filteredProjects = $filteredProjects->sortByDesc(fn ($p) => (int) ($p->saves_count ?? 0))->values();
            break;
        case 'viewed':
            $filteredProjects = $filteredProjects->sortByDesc(fn ($p) => (int) ($p->views_count ?? 0))->values();
            break;
        case 'title_asc':
            $filteredProjects = $filteredProjects->sortBy(function ($p) {
                return strtolower((string) ($p->title ?? $p->name ?? ''));
            })->values();
            break;
        default:
            $filteredProjects = $filteredProjects->values();
            break;
    }

    $totalProjectsCount = $projectsCollection->count();
    $filteredCount = $filteredProjects->count();

    $perPage = 9;
    $currentPage = max(1, (int) request('page', 1));
    $paginatedProjects = new \Illuminate\Pagination\LengthAwarePaginator(
        $filteredProjects->forPage($currentPage, $perPage)->values(),
        $filteredCount,
        $perPage,
        $currentPage,
        ['path' => request()->url(), 'query' => request()->query()]
    );
@endphp

<div class="projects-page-wrapper">
    {{-- 1. HERO & FILTER HEADER --}}
    <section class="projects-hero">
        <div class="container">
            <nav class="projects-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Beranda</a>
                <span>/</span>
                <span class="current">Jelajahi Project</span>
            </nav>

            <div class="projects-hero-header">
                <div class="projects-badges-row">
                    <span class="hero-pill-badge">
                        <span class="dot-green"></span>
                        Repositori Riset &amp; Prototipe Mahasiswa
                    </span>
                    <span class="hero-pill-badge blue">
                        Hardware Siap Pinjam di Smart Locker
                    </span>
                </div>

                <h1 class="projects-hero-title">
                    Jelajahi <span class="text-gradient">Project IoT</span> Kampus
                </h1>
                <p class="projects-hero-subtitle">
                    Temukan referensi sistem Internet of Things lengkap dengan skema rangkaian, mikrokontroler,
                    protokol komunikasi, serta ketersediaan paket hardware yang bisa langsung kamu pinjam di loker lab.
                </p>
            </div>

            {{-- FORM PENCARIAN & FILTER --}}
            <form action="{{ url()->current() }}" method="GET" class="projects-filter-form" id="projectsFilterForm">
                <input type="hidden" name="category" value="{{ $activeCategory }}">

                {{-- SEARCH BAR --}}
                <div class="projects-search-box">
                    <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="text"
                        name="q"
                        value="{{ $searchQuery }}"
                        placeholder="Cari judul proyek, topik riset, mikrokontroler (misal: ESP32, Smart Farming, MQTT, Banjir)..."
                        class="projects-search-input"
                    >
                    @if($searchQuery !== '')
                        <a href="{{ url()->current() }}" class="search-clear-btn" title="Hapus pencarian">✕</a>
                    @endif
                    <button type="submit" class="projects-search-submit">Cari Project</button>
                </div>

                {{-- CATEGORY PILLS BAR --}}
                <div class="category-pills-wrapper">
                    <a href="{{ request()->fullUrlWithQuery(['category' => '', 'page' => 1]) }}"
                       class="cat-pill {{ $activeCategory === '' ? 'active' : '' }}">
                        Semua <span class="pill-count">{{ $totalProjectsCount }}</span>
                    </a>

                    @foreach($categoriesFromDb as $catName)
                        @php
                            $catCount = $projectsCollection->filter(function ($p) use ($catName) {
                                return strtolower((string) ($p->category ?? '')) === strtolower((string) $catName);
                            })->count();
                        @endphp
                        <a href="{{ request()->fullUrlWithQuery(['category' => $catName, 'page' => 1]) }}"
                           class="cat-pill {{ strtolower($activeCategory) === strtolower((string) $catName) ? 'active' : '' }}">
                            {{ $catName }} <span class="pill-count">{{ $catCount }}</span>
                        </a>
                    @endforeach
                </div>

                {{-- BARIS URUTKAN (KIRI) & MENAMPILKAN JUMLAH PROYEK (KANAN) --}}
                <div class="sort-and-summary-row">
                    <div class="sort-control-inline">
                        <label for="sortSelect">Urutkan:</label>
                        <select name="sort" id="sortSelect" class="sort-dropdown-inline" data-inline-select="true" onchange="document.getElementById('projectsFilterForm').submit()">
                            <option value="popular" {{ $activeSort === 'popular' ? 'selected' : '' }}>Terpopuler &amp; Sering Dipinjam</option>
                            <option value="newest" {{ $activeSort === 'newest' ? 'selected' : '' }}>Terbaru Ditambahkan</option>
                            <option value="saved" {{ $activeSort === 'saved' ? 'selected' : '' }}>Paling Banyak Disimpan</option>
                            <option value="viewed" {{ $activeSort === 'viewed' ? 'selected' : '' }}>Paling Banyak Dilihat</option>
                            <option value="title_asc" {{ $activeSort === 'title_asc' ? 'selected' : '' }}>Nama Proyek (A–Z)</option>
                        </select>
                    </div>

                    <div class="results-counter-text">
                        Menampilkan <strong>{{ $paginatedProjects->count() }}</strong> dari <strong>{{ $filteredCount }}</strong> proyek IoT kampus
                    </div>
                </div>

                {{-- HORIZONTAL FILTER CARD --}}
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
                            <span>Filter Proyek</span>
                            <a href="{{ url()->current() }}" class="reset-filter-link">Reset Semua</a>
                        </div>

                        <button type="submit" class="btn-apply-filter-pill">
                            Terapkan Filter ({{ $filteredCount }} Proyek)
                        </button>
                    </div>

                    <div class="filter-dropdowns-grid">
                        {{-- 1. Status Loker Hardware --}}
                        <div class="filter-field-group">
                            <label for="filterLockerStatus">STATUS LOKER HARDWARE</label>
                            <select name="locker_status" id="filterLockerStatus" class="filter-select-box">
                                <option value="" {{ $activeLockerStatus === '' ? 'selected' : '' }}>Semua Status</option>
                                <option value="ready" {{ $activeLockerStatus === 'ready' ? 'selected' : '' }}>Siap di Smart Locker</option>
                                <option value="borrowed" {{ $activeLockerStatus === 'borrowed' ? 'selected' : '' }}>Sedang Dipinjam</option>
                            </select>
                        </div>

                        {{-- 2. Mikrokontroler & SBC --}}
                        <div class="filter-field-group">
                            <label for="filterMcu">MIKROKONTROLER &amp; SBC</label>
                            <select name="mcu" id="filterMcu" class="filter-select-box">
                                <option value="">Semua Board</option>
                                @forelse($mcusFromDb as $mcuName)
                                    <option value="{{ $mcuName }}" {{ strtolower($activeMcu) === strtolower((string) $mcuName) ? 'selected' : '' }}>
                                        {{ $mcuName }}
                                    </option>
                                @empty
                                    <option value="ESP32" {{ $activeMcu === 'ESP32' ? 'selected' : '' }}>ESP32 DevKit / S3</option>
                                    <option value="Arduino" {{ $activeMcu === 'Arduino' ? 'selected' : '' }}>Arduino Uno / Nano</option>
                                    <option value="Wemos" {{ $activeMcu === 'Wemos' ? 'selected' : '' }}>Wemos D1 Mini</option>
                                @endforelse
                            </select>
                        </div>

                        {{-- 3. Protokol Jaringan --}}
                        <div class="filter-field-group">
                            <label for="filterProtocol">PROTOKOL JARINGAN</label>
                            <select name="protocol" id="filterProtocol" class="filter-select-box">
                                <option value="">Semua Protokol</option>
                                @forelse($protocolsFromDb as $protoName)
                                    <option value="{{ $protoName }}" {{ strtolower($activeProtocol) === strtolower((string) $protoName) ? 'selected' : '' }}>
                                        {{ $protoName }}
                                    </option>
                                @empty
                                    <option value="MQTT" {{ $activeProtocol === 'MQTT' ? 'selected' : '' }}>MQTT</option>
                                    <option value="HTTP" {{ $activeProtocol === 'HTTP' ? 'selected' : '' }}>HTTP / REST API</option>
                                    <option value="Blynk" {{ $activeProtocol === 'Blynk' ? 'selected' : '' }}>Blynk Cloud</option>
                                    <option value="LoRa" {{ $activeProtocol === 'LoRa' ? 'selected' : '' }}>LoRa</option>
                                @endforelse
                            </select>
                        </div>

                        {{-- 4. Tingkat Kerumitan --}}
                        <div class="filter-field-group">
                            <label for="filterDifficulty">TINGKAT KERUMITAN</label>
                            <select name="difficulty" id="filterDifficulty" class="filter-select-box">
                                <option value="">Semua Tingkat</option>
                                @forelse($difficultiesFromDb as $diffName)
                                    <option value="{{ $diffName }}" {{ strtolower($activeDifficulty) === strtolower((string) $diffName) ? 'selected' : '' }}>
                                        {{ $diffName }}
                                    </option>
                                @empty
                                    <option value="Pemula" {{ $activeDifficulty === 'Pemula' ? 'selected' : '' }}>Pemula</option>
                                    <option value="Menengah" {{ $activeDifficulty === 'Menengah' ? 'selected' : '' }}>Menengah</option>
                                    <option value="Lanjutan" {{ $activeDifficulty === 'Lanjutan' ? 'selected' : '' }}>Lanjutan</option>
                                @endforelse
                            </select>
                        </div>

                        {{-- 5. Lokasi Locker Lab --}}
                        <div class="filter-field-group">
                            <label for="filterLockerLocation">LOKASI LOCKER LAB</label>
                            <select name="locker" id="filterLockerLocation" class="filter-select-box">
                                <option value="">Semua Lokasi Loker</option>
                                @forelse($lockersCollection as $locker)
                                    @php $lName = $locker->name ?? $locker->location ?? 'Lab IoT Terpadu'; @endphp
                                    <option value="{{ $lName }}" {{ $activeLockerLocation === $lName ? 'selected' : '' }}>
                                        {{ $lName }}
                                    </option>
                                @empty
                                    <option value="Lab IoT Terpadu" {{ $activeLockerLocation === 'Lab IoT Terpadu' ? 'selected' : '' }}>
                                        Lab IoT Terpadu Lt. 2
                                    </option>
                                @endforelse
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- 2. GRID DAFTAR PROYEK --}}
    <section class="projects-main-content">
        <div class="container">
            @if($paginatedProjects->count() > 0)
                <div class="projects-cards-grid">
                    @foreach($paginatedProjects as $project)
                        @php
                            $projId = $project->id ?? null;
                            $projSlug = $project->slug ?? $projId;
                            $projTitle = $project->title ?? $project->name ?? 'Proyek IoT Kampus';
                            $projDesc = $project->description ?? $project->summary ?? 'Prototipe sistem Internet of Things terintegrasi sensor dan mikrokontroler.';
                            $projCategory = strtoupper((string) ($project->category ?? 'IOT SYSTEM'));
                            $projAuthor = $project->author_name ?? $project->creator ?? 'Mahasiswa Periset UNSAP';
                            $projSaves = (int) ($project->saves_count ?? 0);
                            $projViews = (int) ($project->views_count ?? 0);
                            $projMcu = $project->microcontroller ?? $project->board ?? 'ESP32';
                            $projProto = $project->protocol ?? $project->network_protocol ?? 'MQTT';
                            $rawImg = trim((string) ($project->thumbnail_url ?? $project->image_url ?? ''));
                            if ($rawImg !== '' && !preg_match('/^https?:\/\//i', $rawImg)) {
                                $projImage = asset(ltrim($rawImg, '/'));
                            } else {
                                $projImage = $rawImg;
                            }
                            $isReady = (bool) ($project->available_count > 0);
                            $isSaved = in_array((string) $projId, $savedIds, true);

                            $detailUrl = Route::has('projects.show')
                                ? route('projects.show', $projSlug)
                                : url('/projects/' . $projSlug);

                            $borrowProjectUrl = route('borrow.create', $projId);
                        @endphp

                        <article class="project-item-card">
                            <a href="{{ $detailUrl }}" class="project-card-media">
                                <div class="project-card-badges">
                                    <span class="badge-proj-cat">{{ \Illuminate\Support\Str::limit($projCategory, 18) }}</span>
                                    @if($isReady)
                                        <span class="badge-proj-status ready">● Siap di Loker</span>
                                    @else
                                        <span class="badge-proj-status busy">Unit tidak tersedia</span>
                                    @endif
                                </div>

                                @if($projImage !== '')
                                    <img src="{{ $projImage }}"
                                         alt="{{ $projTitle }}"
                                         loading="lazy"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                @endif
                                <div class="project-placeholder-art" style="{{ $projImage !== '' ? 'display: none;' : 'display: flex;' }}">
                                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#93c5fd" stroke-width="1.6">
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
                                    <span>{{ $projCategory }}</span>
                                </div>
                            </a>

                            <div class="project-card-body">
                                <div class="project-author-line">
                                    <span class="author-dot">●</span>
                                    <span>{{ $projAuthor }}</span>
                                </div>

                                <h3 class="project-title">
                                    <a href="{{ $detailUrl }}">{{ $projTitle }}</a>
                                </h3>

                                <p class="project-desc">{{ \Illuminate\Support\Str::limit($projDesc, 105) }}</p>

                                <div class="project-specs-chips">
                                    <span class="spec-chip mcu">{{ $projMcu }}</span>
                                    <span class="spec-chip">{{ $projProto }}</span>
                                </div>
                            </div>

                            <div class="project-card-footer">
                                <div class="hs-stat-row">
                                    @include('partials.stat-chip', ['type' => 'save', 'value' => $projSaves, 'id' => $projId])
                                    @include('partials.stat-chip', ['type' => 'view', 'value' => $projViews])
                                </div>

                                <div class="project-actions-group">
                                    @auth
                                        <form action="{{ route('projects.like', $projId) }}"
                                              method="POST"
                                              class="inline-save-form"
                                              data-save-form data-project-id="{{ $projId }}">
                                            @csrf
                                            <button type="submit"
                                                    data-save-btn aria-pressed="{{ $isSaved ? 'true' : 'false' }}"
                                                    class="btn-save-heart {{ $isSaved ? 'saved is-saved' : '' }}"
                                                    title="{{ $isSaved ? 'Hapus dari simpanan' : 'Simpan proyek' }}">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="{{ $isSaved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                                </svg>
                                            </button>
                                        </form>

                                        <a href="{{ $borrowProjectUrl }}" class="btn-borrow-project">
                                            Pinjam
                                        </a>
                                    @else
                                        <a href="{{ $loginUrl }}" class="btn-save-heart" title="Login untuk menyimpan">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                            </svg>
                                        </a>
                                        <a href="{{ $detailUrl }}" class="btn-borrow-project">
                                            Pinjam
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- 3. PAGINATION BAR --}}
                @if($paginatedProjects->hasPages())
                    <nav class="projects-pagination-bar" role="navigation" aria-label="Pagination Navigation">
                        @if($paginatedProjects->onFirstPage())
                            <span class="page-nav-btn disabled">Sebelumnya</span>
                        @else
                            <a href="{{ $paginatedProjects->previousPageUrl() }}" class="page-nav-btn">Sebelumnya</a>
                        @endif

                        <div class="page-numbers-list">
                            @for($page = 1; $page <= $paginatedProjects->lastPage(); $page++)
                                <a href="{{ $paginatedProjects->url($page) }}"
                                   class="page-num-pill {{ $page === $paginatedProjects->currentPage() ? 'active' : '' }}">
                                    {{ $page }}
                                </a>
                            @endfor
                        </div>

                        @if($paginatedProjects->hasMorePages())
                            <a href="{{ $paginatedProjects->nextPageUrl() }}" class="page-nav-btn">Selanjutnya</a>
                        @else
                            <span class="page-nav-btn disabled">Selanjutnya</span>
                        @endif
                    </nav>
                @endif
            @else
                <div class="empty-projects-state">
                    <div class="empty-icon">🔍</div>
                    <h3>Proyek IoT Tidak Ditemukan</h3>
                    <p>Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh proyek riset kampus.</p>
                    <a href="{{ url()->current() }}" class="btn-reset-empty">Tampilkan Semua Proyek</a>
                </div>
            @endif
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selects = document.querySelectorAll('.projects-page-wrapper select');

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