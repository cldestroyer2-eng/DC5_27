<script setup>
import { Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
</script>

<template>
    <aside class="w-64 min-h-screen bg-gray-800 text-white p-4">
        <h2 class="block text-lg font-semibold px-4 py-2">My Application</h2>
        <ApplicationLogo class="w-16 h-16" />
        <div class="space-y-2">
            
            <Link 
            href="/dashboard"
            class="block px-4 py-2 text-gray-700 hover:bg-gray-100" >
                Dashboard
            </Link>

            <Link href="/catalog"
            class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                Catalog
            </Link>
            
            <Link href="/students"
            class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
            Students
            </Link>
        
            <Link href="/enrollment"
            class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                Enrollment
            </Link>
            
            <Link href="/profile"
            class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                Profile
            </Link>

            <Link
                href="/logout"
                method="post"
                as="button"
                class="mt-auto block w-full rounded px-4 py-2 text-left text-white hover:bg-gray-700"
            >
                Log out
            </Link>
        </div>
    </aside>
</template>