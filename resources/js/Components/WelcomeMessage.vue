<template>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">{{ title }}</h2>
        <p class="text-gray-600 mb-4">{{ message }}</p>
        
        <div class="mt-4 space-x-4">
            <PrimaryButton @click="increment">
                Click me: {{ count }}
            </PrimaryButton>
            
            <button 
                @click="reset"
                class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300"
            >
                Reset
            </button>
        </div>
        
        <div v-if="showExtra" class="mt-4 p-4 bg-blue-50 rounded-md">
            <h3 class="font-semibold text-blue-800">Extra Content</h3>
            <p class="text-blue-600">This appears after 3 clicks!</p>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import PrimaryButton from './PrimaryButton.vue';

const props = defineProps({
    title: {
        type: String,
        default: 'Welcome to Breeze + Vue!'
    },
    initialMessage: {
        type: String,
        default: 'This is a sample Vue component integrated with Laravel Breeze.'
    }
});

const count = ref(0);
const message = ref(props.initialMessage);

const showExtra = computed(() => count.value >= 3);

const increment = () => {
    count.value++;
    if (count.value === 1) {
        message.value = 'First click! Keep going!';
    } else if (count.value === 5) {
        message.value = 'Amazing! You clicked 5 times!';
    }
};

const reset = () => {
    count.value = 0;
    message.value = props.initialMessage;
};
</script>