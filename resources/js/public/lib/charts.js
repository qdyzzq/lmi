// Chart.js and the datalabels plugin, served from this site (no CDN).
// Exposed on window the same way the old CDN scripts were.
import Chart from 'chart.js/auto';
import ChartDataLabels from 'chartjs-plugin-datalabels';

window.Chart = Chart;
window.ChartDataLabels = ChartDataLabels;

export { Chart, ChartDataLabels };
