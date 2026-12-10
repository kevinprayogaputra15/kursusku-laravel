{{-- UAS 16 - Advanced Analytics: 4 KPI + 2 grafik (data dari query database) --}}
<section class="mt-4" id="analytics">
    <div class="mb-3">
        <span class="text-secondary small text-uppercase">Advanced Analytics</span>
        <h2 class="h4 mb-1">Analitik Pendaftaran</h2>
        <p class="text-secondary mb-0">Dihitung langsung dari tabel courses dan enrollments.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-secondary small">Total Enrollment</div>
                <div class="display-6 fw-bold" id="kpi-total">{{ $kpis['total_enrollments'] }}</div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-secondary small">Course Paling Diminati</div>
                <div class="h5 fw-bold mb-0 mt-1" id="kpi-top">{{ $kpis['top_course'] }}</div>
                <div class="small text-secondary">{{ $kpis['top_course_total'] }} enrollment</div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-secondary small">Rata-rata Enrollment / Course</div>
                <div class="display-6 fw-bold" id="kpi-avg">{{ number_format($kpis['avg_per_course'], 1, ',', '.') }}</div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-secondary small">Pemakaian Total Kuota</div>
                <div class="display-6 fw-bold" id="kpi-quota">{{ number_format($kpis['quota_usage'], 1, ',', '.') }}%</div>
            </div></div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100"><div class="card-body">
                <h3 class="h5 mb-1">Enrollment per Course</h3>
                <p class="text-secondary small">Jumlah pendaftaran pada maksimal delapan course teratas.</p>
                <div style="position: relative; height: 320px"><canvas id="chartPerCourse" aria-label="Grafik enrollment per course" role="img"></canvas></div>
            </div></div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100"><div class="card-body">
                <h3 class="h5 mb-1">Trend Enrollment 6 Bulan</h3>
                <p class="text-secondary small">Perkembangan jumlah pendaftaran berdasarkan waktu.</p>
                <div style="position: relative; height: 320px"><canvas id="chartTrend" aria-label="Grafik trend enrollment 6 bulan" role="img"></canvas></div>
            </div></div>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Chart) {
        document.querySelectorAll('#chartPerCourse, #chartTrend').forEach(function (c) {
            c.insertAdjacentHTML('afterend', '<p class="text-secondary small mb-0">Grafik gagal dimuat (library Chart.js memerlukan koneksi internet).</p>');
        });
        return;
    }

    const perCourse = @json($chartPerCourse);
    const trend = @json($chartTrend);

    Chart.defaults.color = '#9a9a9a';
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.borderColor = 'rgba(255,255,255,0.08)';

    // Plugin kecil: tampilkan nilai di ujung bar / titik data.
    const valueLabels = {
        id: 'valueLabels',
        afterDatasetsDraw(chart) {
            const ctx = chart.ctx;
            const horizontal = chart.options.indexAxis === 'y';
            ctx.save();
            ctx.fillStyle = '#fff';
            ctx.font = '600 12px Inter, sans-serif';
            chart.getDatasetMeta(0).data.forEach(function (el, i) {
                const v = chart.data.datasets[0].data[i];
                if (horizontal) {
                    ctx.textAlign = 'left'; ctx.textBaseline = 'middle';
                    ctx.fillText(v, el.x + 6, el.y);
                } else {
                    ctx.textAlign = 'center'; ctx.textBaseline = 'bottom';
                    ctx.fillText(v, el.x, el.y - 8);
                }
            });
            ctx.restore();
        }
    };

    new Chart(document.getElementById('chartPerCourse'), {
        type: 'bar',
        data: {
            labels: perCourse.labels,
            datasets: [{
                label: 'Jumlah Enrollment',
                data: perCourse.values,
                backgroundColor: 'rgba(96,165,250,0.85)',
                borderRadius: 8,
            }]
        },
        options: {
            indexAxis: 'y',
            maintainAspectRatio: false,
            layout: { padding: { right: 24 } },
            plugins: { legend: { display: true, labels: { color: '#cfcfcf' } } },
            scales: {
                x: { beginAtZero: true, ticks: { precision: 0 }, title: { display: true, text: 'Jumlah enrollment' } },
                y: { grid: { display: false } }
            }
        },
        plugins: [valueLabels]
    });

    new Chart(document.getElementById('chartTrend'), {
        type: 'line',
        data: {
            labels: trend.labels,
            datasets: [{
                label: 'Enrollment per bulan',
                data: trend.values,
                borderColor: '#a78bfa',
                backgroundColor: 'rgba(167,139,250,0.15)',
                pointBackgroundColor: '#22d3ee',
                pointRadius: 5,
                tension: 0.3,
                fill: true,
            }]
        },
        options: {
            maintainAspectRatio: false,
            layout: { padding: { top: 22 } },
            plugins: { legend: { display: true, labels: { color: '#cfcfcf' } } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 }, title: { display: true, text: 'Jumlah enrollment' } },
                x: { grid: { display: false }, title: { display: true, text: 'Bulan' } }
            }
        },
        plugins: [valueLabels]
    });
});
</script>
@endpush
