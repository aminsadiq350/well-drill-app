<template>
  <div class="grid grid-cols-3 gap-4">
    <!-- Rock Composition Chart -->
    <div class="col-span-1 bg-gray-50 p-4 rounded-lg">
      <h3 class="text-lg font-semibold mb-2 text-center">Rock Composition</h3>
      <div class="h-[600px]">
        <Bar :data="rockCompositionData" :options="rockChartOptions" />
      </div>
    </div>

    <!-- DT Chart -->
    <div class="col-span-1 bg-gray-50 p-4 rounded-lg">
      <h3 class="text-lg font-semibold mb-2 text-center">DT</h3>
      <div class="h-[600px]">
        <Line :data="dtChartData" :options="lineChartOptions('DT')" />
      </div>
    </div>

    <!-- GR Chart -->
    <div class="col-span-1 bg-gray-50 p-4 rounded-lg">
      <h3 class="text-lg font-semibold mb-2 text-center">GR</h3>
      <div class="h-[600px]">
        <Line :data="grChartData" :options="lineChartOptions('GR')" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Bar, Line } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale, PointElement, LineElement } from 'chart.js';

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale, PointElement, LineElement);

const props = defineProps({
  wellDataPoints: {
    type: Array,
    required: true,
  },
});

const rockChartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  indexAxis: 'y',
  scales: {
    x: { stacked: true, suggestedMax: 1 },
    y: { 
        stacked: true, 
        reverse: true, 
        title: { display: true, text: 'Depth (m)' } 
    },
  },
  plugins: { legend: { display: true, position: 'top' } }
};

const lineChartOptions = (label) => ({
  responsive: true,
  maintainAspectRatio: false,
  indexAxis: 'y',
  scales: { y: { reverse: true, title: { display: true, text: 'Depth (m)' } } },
  plugins: { legend: { display: false } }
});

const rockCompositionData = computed(() => {
  const labels = props.wellDataPoints.map(p => p.depth);
  return {
    labels,
    datasets: [
      { label: 'SH', backgroundColor: '#FF6384', data: props.wellDataPoints.map(p => p.percent_sh) },
      { label: 'SS', backgroundColor: '#36A2EB', data: props.wellDataPoints.map(p => p.percent_ss) },
      { label: 'LS', backgroundColor: '#FFCE56', data: props.wellDataPoints.map(p => p.percent_ls) },
      { label: 'DOL', backgroundColor: '#4BC0C0', data: props.wellDataPoints.map(p => p.percent_dol) },
      { label: 'ANH', backgroundColor: '#9966FF', data: props.wellDataPoints.map(p => p.percent_anh) },
      { label: 'Coal', backgroundColor: '#000000', data: props.wellDataPoints.map(p => p.percent_coal) },
      { label: 'Salt', backgroundColor: '#C9CBCF', data: props.wellDataPoints.map(p => p.percent_salt) },
    ],
  };
});

const dtChartData = computed(() => ({
  labels: props.wellDataPoints.map(p => p.depth),
  datasets: [{
    label: 'DT',
    borderColor: '#FF6384',
    data: props.wellDataPoints.map(p => p.dt),
    fill: false,
    tension: 0.1,
    pointRadius: 0
  }]
}));

const grChartData = computed(() => ({
  labels: props.wellDataPoints.map(p => p.depth),
  datasets: [{
    label: 'GR',
    borderColor: '#36A2EB',
    data: props.wellDataPoints.map(p => p.gr),
    fill: false,
    tension: 0.1,
    pointRadius: 0
  }]
}));
</script>