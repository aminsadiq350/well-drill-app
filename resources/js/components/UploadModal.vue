<template>
	<div v-if="show"
		class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50">
		<div class="relative mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
			<div class="text-center">
				<h3 class="text-lg leading-6 font-medium text-gray-900">Upload Well Data</h3>
				<div class="mt-2 px-7 py-3">
					<form @submit.prevent="submitFile">
						<div class="mb-4">
							<label for="well-name" class="block text-sm font-medium text-gray-700 text-left">Well
								Name</label>
							<input type="text" id="well-name" v-model="wellName"
								class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
								placeholder="Enter well name" required>
						</div>
						<div class="mb-4">
							<label for="file-upload"
								class="block text-sm font-medium text-gray-700 text-left">File</label>
							<input type="file" id="file-upload" @change="handleFileChange"
								class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
								required>
						</div>
						<div v-if="errorMessage" class="mb-4 text-red-500 text-sm">
							{{ errorMessage }}
						</div>
						<div class="items-center px-4 py-3">
							<button type="submit"
								class="px-4 py-2 bg-blue-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-300"
								:disabled="isUploading">
								{{ isUploading ? 'Uploading...' : 'Upload' }}
							</button>
						</div>
					</form>
				</div>
				<div class="items-center px-4 py-3">
					<button @click="close"
						class="px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300">
						Cancel
					</button>
				</div>
			</div>
		</div>
	</div>
</template>

<script setup>
import { ref, defineEmits, defineProps } from 'vue';
import axios from 'axios';

const props = defineProps({
	show: Boolean,
});

const emit = defineEmits(['close', 'file-uploaded']);

const wellName = ref('');
const file = ref(null);
const isUploading = ref(false);
const errorMessage = ref('');

const handleFileChange = (e) => {
	file.value = e.target.files[0];
};

const submitFile = async () => {
	if (!wellName.value || !file.value) {
		errorMessage.value = 'Please provide a well name and a file.';
		return;
	}

	isUploading.value = true;
	errorMessage.value = '';

	const formData = new FormData();
	formData.append('name', wellName.value);
	formData.append('file', file.value);

	try {
		await axios.post('/api/wells/upload', formData, {
			headers: {
				'Content-Type': 'multipart/form-data',
			},
		});
		emit('file-uploaded');
		close();
	} catch (error) {
		console.error('Error uploading file:', error);
		errorMessage.value = 'File upload failed. Please check the file format and try again.';
	} finally {
		isUploading.value = false;
	}
};

const close = () => {
	wellName.value = '';
	file.value = null;
	errorMessage.value = '';
	emit('close');
};
</script>