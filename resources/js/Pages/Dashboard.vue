<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const escopos = [
    {
        numero: 1,
        titulo: 'Escopo 1',
        descricao: 'Emissões diretas provenientes das atividades da organização.',
        cor: 'emerald',
        modulos: [
            {
                titulo: 'Combustão estacionária',
                descricao: 'Emissões provenientes da queima de combustíveis em equipamentos e instalações.',
                rota: 'combustao_estacionaria',
                icone: '🔥',
            },
            {
                titulo: 'Emissões fugitivas',
                descricao: 'Emissões resultantes de vazamentos e perdas de gases e fluidos.',
                rota: 'fugitivas',
                icone: '💨',
            },
            {
                titulo: 'Fugitivas não Kyoto',
                descricao: 'Emissões fugitivas de gases não abrangidos pelo Protocolo de Quioto.',
                rota: 'fugitivas_nao_kyoto',
                icone: '🌫️',
            },
        ],
    },
    {
        numero: 2,
        titulo: 'Escopo 2',
        descricao: 'Emissões indiretas associadas ao consumo de energia adquirida.',
        cor: 'blue',
        modulos: [],
    },
    {
        numero: 3,
        titulo: 'Escopo 3',
        descricao: 'Outras emissões indiretas relacionadas à cadeia de valor.',
        cor: 'violet',
        modulos: [
            {
                titulo: 'Resíduos sólidos',
                descricao: 'Emissões associadas ao tratamento e disposição de resíduos gerados.',
                rota: 'upstream',
                icone: '♻️',
            },
            {
                titulo: 'Transporte Upstream',
                descricao: 'Movimentação de matérias-primas e insumos até a organização.',
                rota: 'upstream',
                icone: '🚛',
            },
            {
                titulo: 'Transporte Downstream',
                descricao: 'Distribuição de produtos da organização até os consumidores.',
                rota: 'downstream',
                icone: '📦',
            },
            {
                titulo: 'Viagens de avião',
                descricao: 'Emissões provenientes de viagens aéreas realizadas pela organização.',
                rota: 'avioes',
                icone: '✈️',
            },
        ],
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-1">
                <h2 class="text-2xl font-bold text-gray-900">
                    Dashboard
                </h2>
                <p class="text-sm text-gray-500">
                    Gerencie e acompanhe as categorias do inventário de emissões de GEE.
                </p>
            </div>
        </template>

        <div class="min-h-screen bg-gray-50">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

                <!-- Cabeçalho -->
                <div class="mb-8">
                    <div
                        class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-green-700 via-green-600 to-emerald-500 p-6 shadow-lg sm:p-8"
                    >
                        <div class="relative z-10 max-w-3xl">
                            <span
                                class="mb-3 inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white backdrop-blur-sm"
                            >
                                Inventário de GEE
                            </span>

                            <h1 class="text-2xl font-bold text-white sm:text-3xl">
                                Controle de emissões
                            </h1>

                            <p class="mt-2 max-w-2xl text-sm leading-6 text-green-50 sm:text-base">
                                Selecione um módulo abaixo para registrar, consultar e acompanhar
                                os dados das emissões de gases de efeito estufa.
                            </p>
                        </div>

                        <!-- Decoração -->
                        <div
                            class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"
                        ></div>

                        <div
                            class="absolute -bottom-16 right-20 h-48 w-48 rounded-full bg-white/5"
                        ></div>
                    </div>
                </div>

                <!-- Indicadores -->
                <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Escopos
                                </p>

                                <p class="mt-1 text-2xl font-bold text-gray-900">
                                    {{ escopos.length }}
                                </p>
                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-xl"
                            >
                                📊
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Módulos disponíveis
                                </p>

                                <p class="mt-1 text-2xl font-bold text-gray-900">
                                    {{ escopos.reduce((total, escopo) => total + escopo.modulos.length, 0) }}
                                </p>
                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl"
                            >
                                🗂️
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Status
                                </p>

                                <p class="mt-1 text-2xl font-bold text-green-600">
                                    Ativo
                                </p>
                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-xl"
                            >
                                ✓
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Escopos -->
                <div class="space-y-8">
                    <section
                        v-for="escopo in escopos"
                        :key="escopo.numero"
                        class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
                    >
                        <!-- Título do escopo -->
                        <div class="border-b border-gray-100 px-5 py-5 sm:px-6">
                            <div
                                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
                            >
                                <div class="flex items-start gap-4">
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-lg font-bold"
                                        :class="{
                                            'bg-emerald-100 text-emerald-700': escopo.cor === 'emerald',
                                            'bg-blue-100 text-blue-700': escopo.cor === 'blue',
                                            'bg-violet-100 text-violet-700': escopo.cor === 'violet',
                                        }"
                                    >
                                        {{ escopo.numero }}
                                    </div>

                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-lg font-bold text-gray-900">
                                                {{ escopo.titulo }}
                                            </h3>

                                            <span
                                                class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600"
                                            >
                                                {{ escopo.modulos.length }}
                                                {{ escopo.modulos.length === 1 ? 'módulo' : 'módulos' }}
                                            </span>
                                        </div>

                                        <p class="mt-1 text-sm text-gray-500">
                                            {{ escopo.descricao }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Módulos -->
                        <div class="p-5 sm:p-6">
                            <!-- Estado vazio -->
                            <div
                                v-if="escopo.modulos.length === 0"
                                class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50 px-6 py-10 text-center"
                            >
                                <div
                                    class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-100 text-2xl"
                                >
                                    ⚡
                                </div>

                                <h4 class="mt-4 text-base font-semibold text-gray-900">
                                    Nenhum módulo cadastrado
                                </h4>

                                <p class="mt-1 max-w-md text-sm text-gray-500">
                                    Os módulos relacionados a este escopo ainda não estão
                                    disponíveis no sistema.
                                </p>
                            </div>

                            <!-- Cards -->
                            <div
                                v-else
                                class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3"
                            >
                                <div
                                    v-for="modulo in escopo.modulos"
                                    :key="modulo.titulo"
                                    class="group flex flex-col rounded-xl border border-gray-200 bg-white p-5 transition-all duration-200 hover:-translate-y-1 hover:border-gray-300 hover:shadow-lg"
                                >
                                    <!-- Ícone -->
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-2xl transition-colors duration-200 group-hover:bg-green-100"
                                    >
                                        {{ modulo.icone }}
                                    </div>

                                    <!-- Conteúdo -->
                                    <div class="mt-4 flex-1">
                                        <h4
                                            class="text-base font-bold text-gray-900 group-hover:text-green-700"
                                        >
                                            {{ modulo.titulo }}
                                        </h4>

                                        <p class="mt-2 text-sm leading-6 text-gray-500">
                                            {{ modulo.descricao }}
                                        </p>
                                    </div>

                                    <!-- Botão -->
                                    <Link
                                        :href="route(modulo.rota)"
                                        class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                                    >
                                        Acessar módulo

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="2"
                                            stroke="currentColor"
                                            class="h-4 w-4 transition-transform group-hover:translate-x-1"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"
                                            />
                                        </svg>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Rodapé -->
                <div class="mt-8 text-center text-xs text-gray-400">
                    Sistema de gerenciamento do Inventário de Gases de Efeito Estufa
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>