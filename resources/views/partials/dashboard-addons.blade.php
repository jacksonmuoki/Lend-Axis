{{-- resources/views/partials/dashboard-addons.blade.php
     In the dashboard view, add this line just above @endsection:
     @include('partials.dashboard-addons') --}}
@php
    // Thresholds and colours: change them here
    $green = '#1f8a5b'; $yellow = '#d19a1c'; $red = '#c2414b';
    $crColor = fn($v) => $v > 80 ? $green : ($v >= 50 ? $yellow : $red);
    $parColor = fn($v) => $v < 30 ? $green : ($v <= 60 ? $yellow : $red);

    $ui = [
        'today' => ['color' => $crColor($crToday)],
        'mtd'   => ['color' => $crColor($crMtd)],
        'par'   => ['color' => $parColor($totalParPercent), 'width' => $collectionProgress($totalParPercent)],
    ];
@endphp

<div id="dash-tools" class="no-print space-y-3">
    @isset($filters)
        @include('partials.dashboard-filters')
    @endisset
    @isset($filters['notice'])
        <p class="app-card p-4 text-xs app-text">{{ $filters['notice'] }}</p>
    @endisset
</div>

<style>
    /* Hides the original "Refresh dashboard" button */
    section:has(> button[onclick*="reload"]) { display: none !important; }
    .dash { container-type: inline-size; width: 100%; max-width: none; }
    .dash-grid { display: grid !important; gap: .75rem; grid-template-columns: minmax(0, 1fr) !important; }
    .dash-grid > * { min-width: 0; margin: 0 !important; }
    .dash-card { container-type: inline-size; }
    .dash-card h3 { font-size: clamp(1.15rem, 8.5cqi, 2.25rem) !important; line-height: 1.2; overflow-wrap: anywhere; }
    @container (min-width: 36rem) { .dash-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; } }
    @container (min-width: 48rem) { .dash-risk { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; } }
    @container (min-width: 62rem) { .dash-kpis { grid-template-columns: repeat(4, minmax(0, 1fr)) !important; } }
    @container (min-width: 80rem) {
        .dash-pair { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        .dash-pair .md\:grid-cols-2 { grid-template-columns: minmax(0, 1fr); }
    }
    @media print { .no-print { display: none !important; } .dash * { print-color-adjust: exact; -webkit-print-color-adjust: exact; } }
</style>

<script>
(() => {
    const ui = @json($ui);
    const tools = document.getElementById('dash-tools');
    const root = tools.parentElement;
    root.classList.add('dash');
    root.prepend(tools);

    const grid = (el, name) => {
        el.classList.add('dash-grid', name);
        [...el.children].forEach(c => c.classList.add('dash-card'));
    };
    const kpis = root.querySelector('section.xl\\:grid-cols-4');
    const risk = root.querySelector('section.md\\:grid-cols-3');
    if (kpis) grid(kpis, 'dash-kpis');
    if (risk) grid(risk, 'dash-risk');

    const par = root.querySelector('.app-table-compact')?.closest('section');
    if (par) {
        const pair = document.createElement('div');
        const trend = par.nextElementSibling;
        par.before(pair);
        pair.append(par, trend);
        pair.className = 'dash-grid dash-pair';
    }

    // Colour the existing PAR ring by total PAR
    const ring = par?.querySelector('[style*="conic-gradient"]');
    if (ring) {
        ring.style.background = `conic-gradient(${ui.par.color} 0% ${ui.par.width}%, var(--track) ${ui.par.width}% 100%)`;
        ring.querySelector('span').style.color = ui.par.color;
        par.querySelectorAll('tbody .rounded-sm').forEach(e => e.remove());
    }

    // Collection bars appear in the order: today, prepayment, month to date
    const bars = root.querySelectorAll('[style*="var(--track)"] > div.h-full');
    [[bars[0], ui.today], [bars[2], ui.mtd]].forEach(([el, d]) => {
        if (!el) return;
        el.style.background = d.color;
    });

    const units = root.querySelector('.app-table-striped');
    if (units) {
        const q = Object.assign(document.createElement('input'), { type: 'search', placeholder: 'Search units' });
        q.className = 'no-print app-surface app-text app-border rounded-md border px-3 py-2 text-sm';
        q.setAttribute('aria-label', 'Search units');
        units.parentElement.before(q);
        q.oninput = () => units.querySelectorAll('tbody tr').forEach(r => r.hidden = !r.textContent.toLowerCase().includes(q.value.toLowerCase()));
    }
})();
</script>