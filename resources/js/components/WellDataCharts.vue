<template>
  <div class="relative overflow-hidden" ref="chartContainer">
    <!-- Custom Tooltip -->
    <div ref="tooltipRef" v-if="tooltip.visible" :style="{ top: tooltip.top, left: tooltip.left }"
      class="absolute bg-white border p-2 rounded shadow-lg z-20 pointer-events-none">
      <div v-for="line in tooltip.lines" :key="line">{{ line }}</div>
    </div>

    <!-- Sticky Header -->
    <div class="grid grid-cols-3 gap-4 bg-gray-50 p-4 rounded-t-lg sticky top-0 z-10">
      <div class="col-span-1 text-center">
        <h3 class="text-lg font-semibold">Rock Composition</h3>
        <div class="flex justify-center flex-wrap">
          <div v-for="item in rockCompositionData.datasets" :key="item.label" class="flex items-center mr-4">
            <div :style="{ backgroundColor: item.backgroundColor }" class="w-12 h-4 mr-2"></div>
            <span>{{ item.label }}</span>
          </div>
        </div>
      </div>
      <div class="col-span-1 text-center">
        <h3 class="text-lg font-semibold">DT</h3>
        <div class="flex justify-center flex-wrap">
          <div class="flex items-center">
            <div :style="{ backgroundColor: dtChartData.datasets[0].borderColor }" class="w-12 h-4 mr-2"></div>
            <span>{{ dtChartData.datasets[0].label }}</span>
          </div>
        </div>
      </div>
      <div class="col-span-1 text-center">
        <h3 class="text-lg font-semibold">GR</h3>
        <div class="flex justify-center flex-wrap">
          <div class="flex items-center">
            <div :style="{ backgroundColor: grChartData.datasets[0].borderColor }" class="w-12 h-4 mr-2"></div>
            <span>{{ grChartData.datasets[0].label }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Scrollable Chart Area -->
    <div class="h-[600px] overflow-y-auto" ref="scrollContainer">
      <div class="grid grid-cols-3 gap-4">
        <!-- Rock Composition Chart -->
        <div class="col-span-1">
          <Bar :data="rockCompositionData" :options="rockChartOptions" :style="{ height: chartHeight }" />
        </div>

        <!-- DT Chart -->
        <div class="col-span-1">
          <Line :data="dtChartData" :options="lineChartOptions('DT')" :style="{ height: chartHeight }" />
        </div>

        <!-- GR Chart -->
        <div class="col-span-1">
          <Line :data="grChartData" :options="lineChartOptions('GR')" :style="{ height: chartHeight }" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, reactive, nextTick } from 'vue';
import { Bar, Line } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale, PointElement, LineElement } from 'chart.js';

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale, PointElement, LineElement);

const props = defineProps({
  wellDataPoints: {
    type: Array,
    required: true,
  },
});

const tooltip = reactive({
  visible: false,
  top: '0px',
  left: '0px',
  lines: [],
});

const chartHeight = computed(() => {
  const calculatedHeight = props.wellDataPoints.length * 2;
  return `${Math.max(calculatedHeight, 600)}px`;
});

const scrollContainer = ref(null);
const tooltipRef = ref(null);
const chartContainer = ref(null);

const onHover = (event, chartElements, chart) => {
  if (chartElements.length === 0) {
    tooltip.visible = false;
    return;
  }

  const index = chartElements[0].index;
  const dataPoint = props.wellDataPoints[index];
  if (!dataPoint) {
    tooltip.visible = false;
    return;
  }

  tooltip.lines = [
    `Depth: ${dataPoint.depth} m`,
    `DT: ${(dataPoint.dt / 10).toFixed(2)}`,
    `GR: ${(dataPoint.gr / 10).toFixed(2)}`,
    ...rockCompositionData.value.datasets.map(dataset => {
      const value = dataset.data[index];
      return `${dataset.label}: ${value.toFixed(2)}%`;
    })
  ];
  tooltip.visible = true;

  nextTick(() => {
    if (!chartContainer.value || !tooltipRef.value) return;

    const chartRect = chartContainer.value.getBoundingClientRect();
    const tooltipRect = tooltipRef.value.getBoundingClientRect();
    const nativeEvent = event.native;

    let top = nativeEvent.clientY - chartRect.top + 10;
    let left = nativeEvent.clientX - chartRect.left + 10;

    if (nativeEvent.clientX + tooltipRect.width > chartRect.right) {
      left = nativeEvent.clientX - chartRect.left - tooltipRect.width - 10;
    }

    if (nativeEvent.clientY + tooltipRect.height > chartRect.bottom) {
      top = nativeEvent.clientY - chartRect.top - tooltipRect.height - 10;
    }

    tooltip.left = `${left}px`;
    tooltip.top = `${top}px`;
  });
};

const rockChartOptions = {
  onHover,
  responsive: true,
  maintainAspectRatio: false,
  indexAxis: 'y',
  scales: {
    x: {
      stacked: true,
      title: { display: false },
      max: 100,
      position: 'top'
    },
    y: {
      stacked: true,
      reverse: false,
      title: { display: true, text: 'Depth (m)' },
      ticks: {
        callback: function (value, index, values) {
          // Display a label only for every 10th tick
          return index % 10 === 0 ? this.getLabelForValue(value) : '';
        }
      }
    },
  },
  plugins: {
    legend: { display: false },
    tooltip: { enabled: false }
  }
};

const lineChartOptions = (label) => {
  const range = label === 'DT' ? dtAxisRange.value : grAxisRange.value;
  const stepSize = label === 'DT' ? 10 : 20;

  return {
    onHover,
    responsive: true,
    maintainAspectRatio: false,
    indexAxis: 'y',
    scales: {
      x: {
        position: 'top',
        min: range.min,
        max: range.max,
        ticks: { stepSize }
      },
      y: { display: false, reverse: false }
    },
    plugins: {
      legend: { display: false },
      tooltip: { enabled: false }
    }
  };
};

const rockCompositionData = computed(() => {
  const labels = props.wellDataPoints.map(p => p.depth);
  const toPercentage = (value) => value * 100;

  return {
    labels,
    datasets: [
      { label: 'SH', backgroundColor: '#FF6384', data: props.wellDataPoints.map(p => toPercentage(p.percent_sh)) },
      { label: 'SS', backgroundColor: '#36A2EB', data: props.wellDataPoints.map(p => toPercentage(p.percent_ss)) },
      { label: 'LS', backgroundColor: '#FFCE56', data: props.wellDataPoints.map(p => toPercentage(p.percent_ls)) },
      { label: 'DOL', backgroundColor: '#4BC0C0', data: props.wellDataPoints.map(p => toPercentage(p.percent_dol)) },
      { label: 'ANH', backgroundColor: '#9966FF', data: props.wellDataPoints.map(p => toPercentage(p.percent_anh)) },
      { label: 'Coal', backgroundColor: '#FFA500', data: props.wellDataPoints.map(p => toPercentage(p.percent_coal)) },
      { label: 'Salt', backgroundColor: '#C9CBCF', data: props.wellDataPoints.map(p => toPercentage(p.percent_salt)) },
    ],
  };
});

const dtValues = computed(() => props.wellDataPoints.map(p => p.dt / 10));
const grValues = computed(() => props.wellDataPoints.map(p => p.gr / 10));

const getAxisRange = (values, interval) => {
  if (values.length === 0) return { min: 0, max: interval };
  const minVal = Math.min(...values);
  const maxVal = Math.max(...values);
  const min = Math.floor(minVal / interval) * interval;
  const max = Math.ceil(maxVal / interval) * interval;
  return { min, max };
};

const dtAxisRange = computed(() => getAxisRange(dtValues.value, 10));
const grAxisRange = computed(() => getAxisRange(grValues.value, 20));

const dtChartData = computed(() => ({
  labels: props.wellDataPoints.map(p => p.depth),
  datasets: [{
    label: 'DT',
    borderColor: '#FF6384',
    data: dtValues.value,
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
    data: grValues.value,
    fill: false,
    tension: 0.1,
    pointRadius: 0
  }]
}));
</script>