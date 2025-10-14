<template>
  <div class="flex flex-col h-full">
    <!-- Chat History -->
    <div class="flex-1 overflow-y-auto p-4 space-y-4">
      <div v-for="(message, index) in messages" :key="index" :class="message.role === 'user' ? 'text-right' : 'text-left'">
        <div class="inline-block p-3 rounded-lg" :class="message.role === 'user' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800'">
          {{ message.content }}
        </div>
      </div>
      <div v-if="loading" class="text-left">
        <div class="inline-block p-3 rounded-lg bg-gray-200 text-gray-500">
          Drill AI is thinking...
        </div>
      </div>
    </div>

    <!-- Message Input -->
    <div class="p-4 border-t">
      <div class="flex">
        <input
          v-model="newMessage"
          @keyup.enter="sendMessage"
          type="text"
          placeholder="Type your message here..."
          class="flex-1 p-2 border rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          :disabled="loading"
        />
        <button @click="sendMessage" class="px-4 py-2 bg-blue-500 text-white rounded-r-lg hover:bg-blue-600 disabled:bg-blue-300" :disabled="loading || !newMessage.trim()">
          Send
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({
  selectedWellId: {
    type: Number,
    default: null,
  },
});

const messages = ref([
    { role: 'assistant', content: 'Hi, I\'m Drill AI. Ask me anything about the selected well!' }
]);
const newMessage = ref('');
const loading = ref(false);

const sendMessage = async () => {
  if (!newMessage.value.trim()) return;

  const userMessage = { role: 'user', content: newMessage.value };
  messages.value.push(userMessage);
  
  const messageToSend = newMessage.value;
  newMessage.value = '';
  loading.value = true;

  try {
    const response = await axios.post('/api/chat', {
      message: messageToSend,
      well_id: props.selectedWellId,
    });
    const assistantMessage = { role: 'assistant', content: response.data.reply };
    messages.value.push(assistantMessage);
  } catch (error) {
    console.error('Error sending message:', error);
    const errorMessage = { role: 'assistant', content: 'Sorry, I encountered an error. Please try again.' };
    messages.value.push(errorMessage);
  } finally {
    loading.value = false;
  }
};
</script>