<script setup>
import {Link} from '@inertiajs/vue3'
import Sidebar from '@/Components/Sidebar.vue';
</script>


<template>
    <div class="flex min-h-screen">
        <Sidebar />
        <main class="flex-1 p-6">
            <slot />
        </main>
    </div>
</template>