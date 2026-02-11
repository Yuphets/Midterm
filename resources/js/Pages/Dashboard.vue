<template>
    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Add our component -->
                <WelcomeMessage 
                    title="Welcome to Your Dashboard"
                    initialMessage="This dashboard uses Laravel Breeze with Vue.js. Try clicking the button!"
                />
                
                <!-- Original content -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                    <div class="p-6 text-gray-900">
                        You're logged in!
                    </div>
                </div>
            </div>
        </div>
        <ApiTester />
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import WelcomeMessage from '@/Components/WelcomeMessage.vue';
import ApiTester from '@/Components/ApiTester.vue'; // Add this

</script>