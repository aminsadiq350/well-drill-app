<template>
  <div class="flex h-screen bg-gray-100 font-sans">
    <!-- Left Sidebar: Well List -->
    <div
      :class="['bg-white border-r p-4 overflow-y-auto transition-all duration-300', isLeftSidebarCollapsed ? 'w-16' : 'w-64']">
      <div class="flex items-center justify-between mb-4">
        <h2 v-if="!isLeftSidebarCollapsed" class="text-xl font-bold">Well List</h2>
        <button @click="toggleLeftSidebar" class="p-2 rounded-md hover:bg-gray-200">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
      <div v-if="!isLeftSidebarCollapsed">
        <div v-if="wells.length > 0">
          <ul>
            <li v-for="well in wells" :key="well.id" @click="selectWell(well)"
              class="p-2 rounded-lg cursor-pointer hover:bg-gray-200"
              :class="{ 'bg-blue-500 text-white': selectedWell && selectedWell.id === well.id }">
              <p class="font-semibold">{{ well.name }}</p>
            </li>
          </ul>
        </div>
        <div v-else>
          <p class="text-gray-500">No wells found. Upload a file to get started.</p>
        </div>
      </div>
    </div>

    <!-- Main Content: Dashboard -->
    <div class="flex-1 p-6 overflow-y-auto">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h1 class="text-2xl font-semibold text-gray-800">Drill AI Intelligence Platform</h1>
        </div>
        <div class="flex items-center space-x-2">
          <button class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Filter</button>
          <button @click="openUploadModal"
            class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Upload</button>
        </div>
      </div>
      <div class="bg-white p-4 rounded-lg shadow min-h-[600px]">
        <div v-if="loadingData">
          <p class="text-gray-600">Loading well data...</p>
        </div>
        <div v-else-if="selectedWell && wellData.length > 0">
          <WellDataCharts :well-data-points="wellData" />
        </div>
        <div v-else>
          <p class="text-gray-600">Select a well to view its data.</p>
        </div>
      </div>
    </div>

    <!-- Right Sidebar: Chatbot -->
    <div class="w-96 bg-white border-l flex flex-col">
      <div class="p-4 border-b">
        <h2 class="text-xl font-bold">Drill AI</h2>
      </div>
      <Chatbot :selected-well-id="selectedWell ? selectedWell.id : null" />
    </div>

    <!-- Upload Modal -->
    <UploadModal :show="showUploadModal" @close="closeUploadModal" @file-uploaded="handleFileUploaded" />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import WellDataCharts from './WellDataCharts.vue';
import Chatbot from './Chatbot.vue';
import UploadModal from './UploadModal.vue';

const wells = ref([]);
const selectedWell = ref(null);
const wellData = ref([]);
const loadingData = ref(false);
const showUploadModal = ref(false);
const isLeftSidebarCollapsed = ref(false);

const toggleLeftSidebar = () => {
  isLeftSidebarCollapsed.value = !isLeftSidebarCollapsed.value;
};

const fetchWells = async () => {
  try {
    const response = await axios.get('/api/wells');
    wells.value = response.data;
  } catch (error) {
    console.error('Error fetching wells:', error);
  }
};

const selectWell = async (well) => {
  selectedWell.value = well;
  wellData.value = []; // Clear previous data
  loadingData.value = true;
  try {
    const response = await axios.get(`/api/wells/${well.id}`);
    wellData.value = response.data.well_data_points;
  } catch (error) {
    console.error(`Error fetching data for well ${well.id}:`, error);
  } finally {
    loadingData.value = false;
  }
};

const openUploadModal = () => {
  showUploadModal.value = true;
};

const closeUploadModal = () => {
  showUploadModal.value = false;
};

const handleFileUploaded = () => {
  fetchWells();
};

onMounted(() => {
  fetchWells();
});
</script>