<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Catalog" />

    <AuthenticatedLayout>
        <section class="mx-auto max-w-7xl space-y-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Catalog</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Browse the items available in the catalog.
                </p>
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <div class="py-10 text-left">
                    <h2 class="text-lg font-medium text-gray-900">
                       Catalog bay
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        User: {{ $page.props.auth.user.name }}
                    </p>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
