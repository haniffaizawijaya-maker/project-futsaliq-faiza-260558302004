if (window.livewireScriptConfig && !window.__livewireStarted) {
    window.__livewireStarted = true;
    import('../../vendor/livewire/livewire/dist/livewire.esm').then(({ Livewire, Alpine }) => {
        window.Alpine = Alpine;
        Livewire.start();
    });
}

window.ensureChart = async () => {
    if (window.Chart) {
        return window.Chart;
    }
    const mod = await import('chart.js/auto');
    window.Chart = mod.default;
    return window.Chart;
};

const loadChartAndNotify = () => {
    window.ensureChart().then(() => {
        window.dispatchEvent(new CustomEvent('futsaliq-chart-ready'));
    });
};

const maybeLoadChart = () => {
    const canvases = document.querySelectorAll('canvas');
    if (!canvases.length) {
        return;
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                if (entries.some((entry) => entry.isIntersecting)) {
                    observer.disconnect();
                    loadChartAndNotify();
                }
            },
            { rootMargin: '120px' }
        );
        canvases.forEach((canvas) => observer.observe(canvas));
        return;
    }

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(loadChartAndNotify, { timeout: 1500 });
    } else {
        setTimeout(loadChartAndNotify, 200);
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', maybeLoadChart, { once: true });
} else {
    maybeLoadChart();
}
document.addEventListener('livewire:navigated', maybeLoadChart);

window.futsaliqTheme = {
    init() {
        const stored = localStorage.getItem('futsaliq_theme');
        const prefersDark = stored ? stored === 'dark' : true;
        document.documentElement.classList.toggle('dark', prefersDark);
    },
    toggle() {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('futsaliq_theme', isDark ? 'dark' : 'light');
        window.dispatchEvent(new CustomEvent('futsaliq-theme-changed', { detail: { dark: isDark } }));
    },
};

window.futsaliqTheme.init();
