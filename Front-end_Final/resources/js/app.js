// resources/js/app.js
import './bootstrap';
import Alpine from 'alpinejs';

// Add these two lines
import ApexCharts from 'apexcharts';
window.ApexCharts = ApexCharts;

window.Alpine = Alpine;
Alpine.start();