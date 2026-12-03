function initializeProductionSearch() {
    const input = document.querySelector('[data-production-search]');
    const table = document.querySelector('[data-production-table]');

    if (!input || !table) {
        return;
    }

    const rows = Array.from(table.querySelectorAll('[data-production-row]'));
    const emptyRow = table.querySelector('[data-production-empty]');

    if (!emptyRow) {
        console.error('Baris status pencarian produksi tidak ditemukan.');

        return;
    }

    input.addEventListener('input', () => {
        const query = (input.value || '').trim().toLocaleLowerCase('id-ID');
        let visibleRows = 0;

        rows.forEach((row) => {
            const content = (row.textContent || '').toLocaleLowerCase('id-ID');
            const matches = content.includes(query);
            row.hidden = !matches;

            if (matches) {
                visibleRows += 1;
            }
        });

        emptyRow.hidden = visibleRows > 0;
    });
}

function initializeProductionCharts() {
    const donutCanvas = document.querySelector('[data-production-doughnut]');
    const barCanvas = document.querySelector('[data-production-bar]');

    if (!donutCanvas || !barCanvas) {
        return;
    }

    const setChartState = (name, type, title, message) => {
        const status = document.querySelector(`[data-chart-status="${name}"]`);

        if (!status) {
            console.error(`State grafik [${name}] tidak ditemukan.`);
            return;
        }

        status.dataset.state = type;
        status.setAttribute('role', type === 'error' ? 'alert' : 'status');
        status.setAttribute('aria-live', type === 'error' ? 'assertive' : 'polite');
        status.setAttribute('aria-busy', type === 'loading' ? 'true' : 'false');
        status.hidden = type === 'ready';

        const titleElement = status.querySelector('[data-state-title]');
        const messageElement = status.querySelector('[data-state-message]');

        if (titleElement) {
            titleElement.textContent = title;
        }

        if (messageElement) {
            messageElement.textContent = message;
        }
    };

    const showChartError = (message) => {
        setChartState('district', 'error', 'Grafik tidak dapat dimuat', message);
        setChartState('commodity', 'error', 'Grafik tidak dapat dimuat', message);
    };

    if (typeof window.Chart === 'undefined') {
        console.error('Chart.js belum tersedia; grafik produksi tidak dapat diinisialisasi.');
        showChartError('Grafik tidak dapat dimuat saat ini.');

        return;
    }

    const dataElement = document.getElementById('dkpp-production-data');

    if (!dataElement) {
        console.error('Elemen data produksi tidak ditemukan.');
        showChartError('Data grafik tidak dapat dimuat.');

        return;
    }

    let rows;

    try {
        rows = JSON.parse(dataElement.textContent || '[]');
    } catch (error) {
        console.error('Data produksi tidak dapat dibaca sebagai JSON.', error);
        showChartError('Data grafik tidak dapat dimuat.');

        return;
    }

    if (!Array.isArray(rows)) {
        console.error('Data produksi harus berupa daftar baris.');
        showChartError('Data grafik tidak dapat dimuat.');

        return;
    }

    const featuredDataElement = document.getElementById('dkpp-featured-commodities');

    if (!featuredDataElement) {
        console.error('Elemen data komoditas unggulan tidak ditemukan.');
        showChartError('Data grafik tidak dapat dimuat.');

        return;
    }

    let featuredCommodities;

    try {
        featuredCommodities = JSON.parse(featuredDataElement.textContent || '[]');
    } catch (error) {
        console.error('Data komoditas unggulan tidak dapat dibaca sebagai JSON.', error);
        showChartError('Data grafik tidak dapat dimuat.');

        return;
    }

    if (!Array.isArray(featuredCommodities)) {
        console.error('Data komoditas unggulan harus berupa daftar baris.');
        showChartError('Data grafik tidak dapat dimuat.');

        return;
    }

    featuredCommodities = featuredCommodities.filter((row) => (
        row
        && typeof row === 'object'
        && typeof row.name === 'string'
        && row.name.trim() !== ''
        && row.quantity !== null
        && row.quantity !== undefined
        && row.quantity !== ''
        && Number.isFinite(Number(row.quantity))
        && Number(row.quantity) >= 0
    ));

    const districts = ['Abepura', 'Heram', 'Muara Tami', 'Jayapura Selatan', 'Jayapura Utara'];
    const colors = ['#0F3D2E', '#C86D2D', '#758C50', '#D6B66A', '#60736B'];
    const totals = new Map();
    const commodities = new Map();

    rows.forEach((row) => {
        if (!row || typeof row !== 'object') {
            return;
        }

        const district = typeof row.distrik === 'string' ? row.distrik.trim() : '';
        const commodity = typeof row.komoditas === 'string' ? row.komoditas.trim() : '';
        const rawAmount = row.jumlah;
        const amount = rawAmount === null || rawAmount === undefined || rawAmount === ''
            ? Number.NaN
            : Number(rawAmount);

        if (!districts.includes(district) || !commodity || !Number.isFinite(amount) || amount < 0) {
            return;
        }

        totals.set(district, (totals.get(district) || 0) + amount);

        if (!commodities.has(commodity)) {
            commodities.set(commodity, new Map());
        }

        const districtTotals = commodities.get(commodity);
        districtTotals.set(district, (districtTotals.get(district) || 0) + amount);
    });

    const hasDistrictValues = districts.some((district) => totals.has(district));

    setChartState(
        'district',
        hasDistrictValues ? 'ready' : 'empty',
        hasDistrictValues ? '' : 'Data distrik belum tersedia',
        hasDistrictValues ? '' : 'LPPD 2025 memuat angka agregat kota; rincian produksi terverifikasi per distrik belum tersedia.',
    );
    setChartState(
        'commodity',
        commodities.size > 0 || featuredCommodities.length > 0 ? 'ready' : 'empty',
        commodities.size > 0 || featuredCommodities.length > 0 ? '' : 'Data komoditas belum tersedia',
        commodities.size > 0 || featuredCommodities.length > 0 ? '' : 'Data produksi terverifikasi belum tersedia untuk ditampilkan.',
    );

    const chartDefaults = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: '#1E2421',
                    usePointStyle: true,
                    padding: 18,
                },
            },
            tooltip: {
                callbacks: {
                    label(context) {
                        const value = typeof context.parsed === 'number'
                            ? context.parsed
                            : context.parsed?.y;

                        return Number.isFinite(value)
                            ? `${context.label}: ${new Intl.NumberFormat('id-ID').format(value)}`
                            : `${context.label}: —`;
                    },
                },
            },
        },
    };

    if (hasDistrictValues) {
        new window.Chart(donutCanvas, {
            type: 'doughnut',
            data: {
                labels: districts,
                datasets: [{
                    data: districts.map((district) => totals.get(district) ?? null),
                    backgroundColor: colors,
                    borderColor: '#FFFFFF',
                    borderWidth: 3,
                }],
            },
            options: {
                ...chartDefaults,
                cutout: '62%',
            },
        });
    }

    if (commodities.size > 0) {
        const labels = Array.from(commodities.keys());

        new window.Chart(barCanvas, {
            type: 'bar',
            data: {
                labels,
                datasets: districts.map((district, index) => ({
                    label: district,
                    data: labels.map((commodity) => commodities.get(commodity).get(district) ?? null),
                    backgroundColor: colors[index],
                    borderRadius: 2,
                })),
            },
            options: {
                ...chartDefaults,
                scales: {
                    x: {
                        ticks: { color: '#1E2421' },
                        grid: { display: false },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#1E2421',
                            callback(value) {
                                return new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value);
                            },
                        },
                        grid: { color: 'rgb(15 61 46 / 8%)' },
                    },
                },
            },
        });
    } else if (featuredCommodities.length > 0) {
        new window.Chart(barCanvas, {
            type: 'bar',
            data: {
                labels: featuredCommodities.map((row) => row.name.trim()),
                datasets: [{
                    label: 'Produksi 2025 (kuintal)',
                    data: featuredCommodities.map((row) => Number(row.quantity)),
                    backgroundColor: '#0F3D2E',
                    borderRadius: 2,
                }],
            },
            options: {
                ...chartDefaults,
                indexAxis: 'y',
                plugins: {
                    ...chartDefaults.plugins,
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                const value = context.parsed?.x;

                                return Number.isFinite(value)
                                    ? `${new Intl.NumberFormat('id-ID').format(value)} kuintal`
                                    : `${context.label}: —`;
                            },
                        },
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            color: '#1E2421',
                            callback(value) {
                                return new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value);
                            },
                        },
                        grid: { color: 'rgb(15 61 46 / 8%)' },
                    },
                    y: {
                        ticks: { color: '#1E2421' },
                        grid: { display: false },
                    },
                },
            },
        });
    }
}

export function initializeDataPage() {
    initializeProductionSearch();
    initializeProductionCharts();
}
