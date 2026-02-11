<template>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mt-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">API Test Component</h2>
        
        <PrimaryButton @click="fetchData" :disabled="loading" class="mb-4">
            {{ loading ? 'Loading...' : 'Fetch API Data' }}
        </PrimaryButton>
        
        <div v-if="error" class="p-4 bg-red-50 text-red-700 rounded-md mb-4">
            Error: {{ error }}
        </div>
        
        <div v-if="data" class="p-4 bg-green-50 rounded-md">
            <h3 class="font-semibold text-green-800 mb-2">API Response:</h3>
            <pre class="text-green-700 text-sm overflow-auto">{{ JSON.stringify(data, null, 2) }}</pre>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import PrimaryButton from './PrimaryButton.vue';
import axios from 'axios';

const loading = ref(false);
const data = ref(null);
const error = ref(null);

const fetchData = async () => {
    loading.value = true;
    error.value = null;
    data.value = null;
    
    try {
        const response = await axios.get('/api/test-data');
        data.value = response.data;
    } catch (err) {
        error.value = err.message;
    } finally {
        loading.value = false;
    }
};
</script>