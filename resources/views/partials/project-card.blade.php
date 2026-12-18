@once
<style>
    .iot-pcard {
        --pc-primary: #2563EB;
        --pc-primary-dark: #1D4ED8;
        --pc-accent: #0EA5E9;
        --pc-ink: #0F172A;
        --pc-muted: #64748B;
        --pc-border: #E2E8F0;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background: #FFFFFF;
        border: 1px solid var(--pc-border);
        border-radius: 22px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 8px 24px -14px rgba(15, 23, 42, 0.08);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .iot-pcard:hover {
        transform: translateY(-5px);
        border-color: #93C5FD;
        box-shadow: 0 22px 44px -16px rgba(37, 99, 235, 0.16);
    }

    /* Thumbnail */
    .iot-pcard-thumb {
        position: relative;
        height: 196px;
        background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 100%);
        overflow: hidden;
    }

    .iot-pcard-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.45s ease;
    }

    .iot-pcard:hover .iot-pcard-thumb img {
        transform: scale(1.06);
    }

    .iot-pcard-thumb::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(9, 17, 38, 0.08) 40%, rgba(9, 17, 38, 0.65) 100%);
        pointer-events: none;
    }

    .iot-pcard-locker {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(226, 232, 240, 0.9);
        color: #065F46;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1);
    }

    .iot-pcard-locker-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
    }

    .iot-pcard-lab {
        position: absolute;
        bottom: 12px;
        left: 12px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #F8FAFC;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.03em;
    }

    /* Card Body */
    .iot-pcard-body {
        padding: 20px 22px 22px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .iot-pcard-meta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        color: var(--pc-muted);
        margin-bottom: 8px;
    }

    .iot-pcard-star {
        color: #F59E0B;
        font-size: 13px;
    }

    .iot-pcard-meta b {
        color: var(--pc-ink);
        font-weight: 800;
    }

    .iot-pcard-title {
        font-size: 1.08rem;
        font-weight: 800;
        line-height: 1.35;
        letter-spacing: -0.01em;
        margin: 0 0 8px;
    }

    .iot-pcard-title a {
        color: var(--pc-ink);
        text-decoration: none;
        transition: color 0.18s ease;
    }

    .iot-pcard-title a:hover {
        color: var(--pc-primary);
    }

    .iot-pcard-desc {
        font-size: 13.5px;
        line-height: 1.6;
        color: var(--pc-muted);
        margin: 0 0 14px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Hardware Tags */
    .iot-pcard-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 18px;
    }

    .iot-pcard-tag {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 600;
        color: #334155;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        padding: 4px 9px;
        border-radius: 7px;
    }

    /* Action Form */
    .iot-pcard-form {
        margin-top: auto;
        padding-top: 14px;
        border-top: 1px solid #F1F5F9;
    }

    .iot-pcard-btn {
        width: 100%;
        height: 42px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        cursor: pointer;
        box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.2s ease;
    }

    .iot-pcard-btn:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-1px);
        box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.55);
    }
</style>
@endonce

<article class="iot-pcard">
    <div class="iot-pcard-thumb">
        <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" loading="lazy">
        <span class="iot-pcard-locker">
            <span class="iot-pcard-locker-dot"></span>
            <span>{{ $project['locker'] }}</span>
        </span>
        <span class="iot-pcard-lab">{{ $project['lab'] }}</span>
    </div>

    <div class="iot-pcard-body">
        <div class="iot-pcard-meta">
            @include('partials.stat-chip', ['type' => 'view', 'value' => $project['views'] ?? 0])
            @include('partials.stat-chip', ['type' => 'save', 'value' => $project['saves'] ?? 0])
        </div>

        <h3 class="iot-pcard-title">
            <a href="{{ route('projects.show', $project['slug']) }}">{{ $project['title'] }}</a>
        </h3>

        <p class="iot-pcard-desc">{{ $project['desc'] }}</p>

        @if(!empty($project['tags']))
            <div class="iot-pcard-tags">
                @foreach ($project['tags'] as $t)
                    <span class="iot-pcard-tag">{{ $t }}</span>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('borrow.store') }}" class="iot-pcard-form">
            @csrf
            <input type="hidden" name="project_slug" value="{{ $project['slug'] }}">
            <button type="submit" class="iot-pcard-btn">
                <span>{{ auth()->check() ? 'Pinjam Kit Proyek' : 'Masuk Untuk Pinjam' }}</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </button>
        </form>
    </div>
</article>