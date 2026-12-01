import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;

const THEME_KEY = 'helpdesk-theme';

function currentTheme() {
    return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
}

function applyTheme(theme, persist = true) {
    const next = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.classList.toggle('dark', next === 'dark');

    if (persist) {
        localStorage.setItem(THEME_KEY, next);
    }

    syncChartTheme();
    initCharts();
    window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: next } }));
}

window.applyTheme = applyTheme;
window.currentTheme = currentTheme;

window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (event) => {
    if (!localStorage.getItem(THEME_KEY) && !window.themeHasServerPreference) {
        applyTheme(event.matches ? 'dark' : 'light', false);
    }
});

// ---------- Chart.js theme-aware colors for the admin dashboard ----------
const BAR_START = '#6366f1';
const BAR_END = '#a855f7';

function isDarkTheme() {
    return currentTheme() === 'dark';
}

function gridColor() {
    return isDarkTheme() ? 'rgba(148, 163, 184, 0.07)' : 'rgba(15, 23, 42, 0.08)';
}

function tickColor() {
    return isDarkTheme() ? 'rgba(203, 213, 225, 0.72)' : 'rgba(71, 85, 105, 0.85)';
}

function yTickColor() {
    return isDarkTheme() ? '#e2e8f0' : '#334155';
}

function syncChartTheme() {
    Chart.defaults.color = tickColor();
}

syncChartTheme();
Chart.defaults.font.family = "'Figtree', ui-sans-serif, system-ui, sans-serif";
Chart.defaults.animation.duration = 900;

function barGradient(context) {
    const { ctx, chartArea } = context.chart;
    if (!chartArea) return BAR_START;
    const gradient = ctx.createLinearGradient(chartArea.left, 0, chartArea.right, 0);
    gradient.addColorStop(0, BAR_START);
    gradient.addColorStop(1, BAR_END);
    return gradient;
}

function darkTooltip() {
    return {
        backgroundColor: isDarkTheme() ? 'rgba(15, 23, 42, 0.96)' : 'rgba(255, 255, 255, 0.98)',
        titleColor: isDarkTheme() ? '#e2e8f0' : '#0f172a',
        bodyColor: isDarkTheme() ? '#cbd5e1' : '#334155',
        borderColor: isDarkTheme() ? 'rgba(129, 140, 248, 0.4)' : 'rgba(15, 23, 42, 0.12)',
        borderWidth: 1,
        padding: 12,
        cornerRadius: 12,
        boxPadding: 4,
        titleFont: { weight: '700' },
    };
}

// Blade renders `data-*` attributes via Laravel Js::from(), which produces an
// expression such as JSON.parse('[5,1]'). Evaluating it as JS accepts plain
// JSON literals too, so both serialized forms decode the same way.
function decodeAttr(raw) {
    if (!raw) return [];
    try {
        return window.Function('"use strict"; return (' + raw + ')')();
    } catch {
        return [];
    }
}

function readChartData(canvas) {
    return {
        labels: decodeAttr(canvas.dataset.labels),
        values: decodeAttr(canvas.dataset.values),
        colors: decodeAttr(canvas.dataset.colors),
    };
}

function renderChart(canvas) {
    const { labels, values, colors } = readChartData(canvas);

    if (!Array.isArray(values) || values.length === 0) {
        return;
    }

    if (canvas._chart) {
        canvas._chart.destroy();
    }

    canvas._chart = new Chart(canvas, {
        type: canvas.dataset.chart === 'donut' ? 'doughnut' : 'bar',
        data: {
            labels,
            datasets: [{
                data: values,
                backgroundColor: canvas.dataset.chart === 'donut' ? colors : barGradient,
                borderColor: isDarkTheme() ? '#0f172a' : '#ffffff',
                borderWidth: canvas.dataset.chart === 'donut' ? 3 : 0,
                hoverOffset: canvas.dataset.chart === 'donut' ? 8 : 0,
                maxBarThickness: 16,
                borderRadius: 8,
                borderSkipped: false,
                hoverBackgroundColor: 'rgba(167, 139, 250, 0.95)',
            }],
        },
        options: {
            indexAxis: canvas.dataset.chart === 'donut' ? undefined : 'y',
            responsive: true,
            maintainAspectRatio: false,
            cutout: canvas.dataset.chart === 'donut' ? '72%' : undefined,
            plugins: {
                legend: { display: false },
                tooltip: darkTooltip(),
            },
            scales: canvas.dataset.chart === 'donut'
                ? {}
                : {
                          x: {
                              grid: { color: gridColor(), drawTicks: false },
                              border: { display: false },
                              ticks: { color: tickColor(), font: { size: 11 }, precision: 0 },
                          },
                          y: {
                              grid: { display: false },
                              border: { display: false },
                              ticks: { color: yTickColor(), font: { size: 12, weight: '600' } },
                          },
                  },
        },
    });
}

function initCharts() {
    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        if (canvas.dataset.chart !== 'hbar' && canvas.dataset.chart !== 'donut') {
            return;
        }
        renderChart(canvas);
    });
}

// Render once the container is actually measurable, and re-space when the
// admin sidebar collapses/expands (main content width changes) so responsive
// charts stay in sync without needing a full window resize.
function bindChartResize() {
    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        if (canvas._resizeObserver) {
            return;
        }
        const box = canvas.closest('.glass-card') || canvas.parentElement;
        if (!box) {
            return;
        }
        const observer = new ResizeObserver(() => {
            if (canvas._chart) {
                canvas._chart.resize();
            } else if (box.clientWidth > 0 && box.clientHeight > 0) {
                renderChart(canvas);
            }
        });
        observer.observe(box);
        canvas._resizeObserver = observer;
    });
}

// AOS animates cards in after parse; Chart.js needs the final card size, so
// (re)initialize once the layout has settled and fonts are ready.
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        initCharts();
        bindChartResize();
    });
} else {
    initCharts();
    bindChartResize();
}

window.addEventListener('load', () => {
    requestAnimationFrame(() => {
        initCharts();
        bindChartResize();
    });
});

Alpine.data('ticketCountdown', (deadline) => ({
    deadline: deadline ? new Date(deadline).getTime() : null,
    label: '-',
    danger: false,
    timer: null,
    init() {
        if (!this.deadline) {
            return;
        }
        this.tick();
        this.timer = setInterval(() => this.tick(), 1000);
    },
    destroy() {
        if (this.timer) {
            clearInterval(this.timer);
        }
    },
    tick() {
        const remaining = this.deadline - Date.now();
        if (remaining <= 0) {
            this.label = 'Timeout';
            this.danger = true;
            return;
        }
        const hours = Math.floor(remaining / 3600000);
        const minutes = Math.floor((remaining % 3600000) / 60000);
        const seconds = Math.floor((remaining % 60000) / 1000);
        this.label = hours > 0
            ? `${hours}j ${minutes}m`
            : `${minutes}m ${String(seconds).padStart(2, '0')}d`;
        this.danger = remaining <= 600000;
    },
}));

Alpine.start();