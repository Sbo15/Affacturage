<div x-data="dashboardCharts()" x-init="init()" class="space-y-6">
    <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-slate-900">Activité de la plateforme</h3>
                <p class="text-xs text-slate-500 mt-0.5">Volume et montant des factures</p>
            </div>
            <div class="flex items-center bg-slate-100 rounded-lg p-1">
                <button @click="changePeriod('week')" :class="period === 'week' ? 'bg-white shadow-card text-brand-700' : 'text-slate-600'" class="px-3 py-1.5 rounded-md text-xs font-medium">Semaine</button>
                <button @click="changePeriod('month')" :class="period === 'month' ? 'bg-white shadow-card text-brand-700' : 'text-slate-600'" class="px-3 py-1.5 rounded-md text-xs font-medium">Mois</button>
                <button @click="changePeriod('year')" :class="period === 'year' ? 'bg-white shadow-card text-brand-700' : 'text-slate-600'" class="px-3 py-1.5 rounded-md text-xs font-medium">Année</button>
            </div>
        </div>
        <div class="p-6">
            <canvas id="volumeChart" height="80"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-900">Répartition par statut</h3>
                <p class="text-xs text-slate-500 mt-0.5">Sur la période sélectionnée</p>
            </div>
            <div class="p-6"><canvas id="statusChart" height="120"></canvas></div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-900">Répartition des commissions</h3>
                <p class="text-xs text-slate-500 mt-0.5">Banque · Assurance · Admin · Taxes</p>
            </div>
            <div class="p-6"><canvas id="commissionsChart" height="120"></canvas></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function dashboardCharts() {
    return {
        period: 'month',
        charts: {},
        async init() {
            await this.refreshAll();
        },
        async changePeriod(p) {
            this.period = p;
            await this.refreshAll();
        },
        async refreshAll() {
            await Promise.all([this.loadVolume(), this.loadStatus(), this.loadCommissions()]);
        },
        async loadVolume() {
            const r = await fetch('{{ route("charts.volume") }}?period=' + this.period);
            const d = await r.json();
            const ctx = document.getElementById('volumeChart');
            if (!ctx) return;
            if (this.charts.volume) this.charts.volume.destroy();
            this.charts.volume = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: d.labels,
                    datasets: [{
                        label: 'Nombre de factures',
                        data: d.counts,
                        borderColor: '#1c40f5',
                        backgroundColor: 'rgba(28,64,245,0.08)',
                        borderWidth: 2,
                        tension: 0.35,
                        fill: true,
                        yAxisID: 'y',
                        pointBackgroundColor: '#1c40f5',
                        pointRadius: 3,
                    }, {
                        label: 'Volume (XOF)',
                        data: d.amounts,
                        borderColor: '#10b981',
                        borderDash: [4,4],
                        borderWidth: 2,
                        tension: 0.35,
                        fill: false,
                        yAxisID: 'y1',
                        pointBackgroundColor: '#10b981',
                        pointRadius: 3,
                    }]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'top', labels: { font: { size: 11 }, usePointStyle: true, padding: 12 } },
                        tooltip: { backgroundColor: '#0f172a', padding: 10, callbacks: {
                            label: c => c.dataset.label + ': ' + Math.round(c.raw).toLocaleString('fr')
                        }}
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                        y: { type: 'linear', position: 'left', ticks: { font: { size: 10 } }, grid: { color: '#f1f5f9' } },
                        y1: { type: 'linear', position: 'right', grid: { display: false }, ticks: { font: { size: 10 }, callback: v => (v/1000000).toFixed(1)+'M' } }
                    }
                }
            });
        },
        async loadStatus() {
            const r = await fetch('{{ route("charts.status") }}?period=' + this.period);
            const d = await r.json();
            const ctx = document.getElementById('statusChart');
            if (!ctx) return;
            if (this.charts.status) this.charts.status.destroy();
            this.charts.status = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: d.labels,
                    datasets: [{
                        label: 'Nombre',
                        data: d.counts,
                        backgroundColor: ['#94a3b8','#3b82f6','#6366f1','#a855f7','#10b981','#22c55e','#ef4444','#f97316'],
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#0f172a' } },
                    scales: {
                        x: { grid: { display: false }, ticks: { font: { size: 9 }, maxRotation: 45, minRotation: 45 } },
                        y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } }, beginAtZero: true }
                    }
                }
            });
        },
        async loadCommissions() {
            const r = await fetch('{{ route("charts.commissions") }}?period=' + this.period);
            const d = await r.json();
            const ctx = document.getElementById('commissionsChart');
            if (!ctx) return;
            if (this.charts.commissions) this.charts.commissions.destroy();
            this.charts.commissions = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: d.labels,
                    datasets: [
                        { label: 'Banque', data: d.bank, backgroundColor: '#1c40f5', stack: 's', borderRadius: 4 },
                        { label: 'Assurance', data: d.insurance, backgroundColor: '#10b981', stack: 's', borderRadius: 4 },
                        { label: 'Admin', data: d.admin, backgroundColor: '#a855f7', stack: 's', borderRadius: 4 },
                        { label: 'Taxes', data: d.tax, backgroundColor: '#f59e0b', stack: 's', borderRadius: 4 },
                    ]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, usePointStyle: true, padding: 10 } }, tooltip: { backgroundColor: '#0f172a' } },
                    scales: {
                        x: { stacked: true, grid: { display: false }, ticks: { font: { size: 9 } } },
                        y: { stacked: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 }, callback: v => (v/1000).toFixed(0)+'K' }, beginAtZero: true }
                    }
                }
            });
        }
    }
}
</script>
@endpush
