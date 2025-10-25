<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>

    <Head title="Análises" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Análises
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900" hidden>
                        ESCOPO 1
                    </div>
                    <div class="p-6 text-gray-900" hidden>
                        ESCOPO 2
                    </div>
                    <div class="p-6 text-gray-900">
                        ESCOPO 3
                        <div class="grid gap-6 md:grid-cols-4 justify-items-center">
                            <div class="p-6 bg-white rounded shadow text-center">
                                <h3 class="text-lg font-bold">Transporte Upstream</h3>
                                <Link :href="route('upstream.grafico')"
                                    class="mt-4 inline-block px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
                                Acessar
                                </Link>
                            </div>

                            <div class="p-6 bg-white rounded shadow text-center">
                                <h3 class="text-lg font-bold">Transporte Downstream</h3>
                                <Link :href="route('downstream.grafico')"
                                    class="mt-4 inline-block px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
                                Acessar
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
