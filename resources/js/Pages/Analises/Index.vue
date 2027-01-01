<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const escopos = [
    {
        numero: 'Escopo 1',
        titulo: 'Emissões diretas',
        descricao:
            'Emissões de fontes que pertencem ou são controladas pela organização.',
        cor: 'green',
        icone: '🏭',
        analises: [
            {
                titulo: 'Combustão estacionária',
                descricao:
                    'Analise as emissões provenientes da queima de combustíveis em equipamentos e fontes estacionárias.',
                rota: 'combustao_estacionaria.grafico',
                icone: '🔥',
            },
            // {
            //     titulo: 'Combustão móvel',
            //     descricao:
            //         'Visualize as emissões geradas pelo consumo de combustíveis em veículos e equipamentos móveis.',
            //     rota: 'combustao_movel.grafico',
            //     icone: '🚛',
            // },
            // {
            //     titulo: 'Emissões fugitivas',
            //     descricao:
            //         'Analise as emissões fugitivas provenientes de equipamentos, sistemas e processos da organização.',
            //     rota: 'emissoes_fugitivas.grafico',
            //     icone: '💨',
            // },
        ],
    },

    // {
    //     numero: 'Escopo 2',
    //     titulo: 'Emissões indiretas de energia',
    //     descricao:
    //         'Emissões indiretas associadas à geração da energia adquirida e consumida pela organização.',
    //     cor: 'blue',
    //     icone: '⚡',
    //     analises: [
    //         {
    //             titulo: 'Energia elétrica',
    //             descricao:
    //                 'Visualize e analise as emissões associadas ao consumo de energia elétrica adquirida.',
    //             rota: 'energia_eletrica.grafico',
    //             icone: '⚡',
    //         },
    //     ],
    // },

    {
        numero: 'Escopo 3',
        titulo: 'Outras emissões indiretas',
        descricao:
            'Emissões indiretas provenientes de fontes que não pertencem ou não são controladas pela organização.',
        cor: 'violet',
        icone: '🌎',
        analises: [
            {
                titulo: 'Transporte Upstream',
                descricao:
                    'Visualize e analise as emissões relacionadas ao transporte de matérias-primas e insumos até a organização.',
                rota: 'upstream.grafico',
                icone: '🚛',
            },
            {
                titulo: 'Transporte Downstream',
                descricao:
                    'Analise as emissões provenientes da distribuição e transporte dos produtos até seus consumidores.',
                rota: 'downstream.grafico',
                icone: '📦',
            },
            {
                titulo: 'Viagens de negócios',
                descricao:
                    'Acompanhe as emissões geradas por viagens aéreas realizadas em atividades relacionadas à organização.',
                rota: 'avioes.grafico',
                icone: '✈️',
            },
        ],
    },
];

const totalAnalises = escopos.reduce(
    (total, escopo) => total + escopo.analises.length,
    0
);
</script>
<template>
    <Head title="Análises" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-1">
                <h2 class="text-2xl font-bold text-gray-900">
                    Análises
                </h2>

                <p class="text-sm text-gray-500">
                    Consulte gráficos e indicadores das emissões de gases de efeito estufa.
                </p>
            </div>
        </template>

        <div class="min-h-screen bg-gray-50">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

                <!-- Banner -->
                <div
                    class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-green-700 via-green-600 to-emerald-500 p-6 shadow-lg sm:p-8"
                >
                    <div class="relative z-10 max-w-3xl">
                        <span
                            class="mb-3 inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white backdrop-blur-sm"
                        >
                            Análise de dados
                        </span>

                        <h1 class="text-2xl font-bold text-white sm:text-3xl">
                            Análises de emissões
                        </h1>

                        <p class="mt-2 max-w-2xl text-sm leading-6 text-green-50 sm:text-base">
                            Explore os dados do inventário por meio de gráficos e indicadores
                            organizados por Escopo 1, Escopo 2 e Escopo 3.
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

                <!-- Indicadores rápidos -->
                <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <!-- Total de análises -->
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Análises disponíveis
                                </p>

                                <p class="mt-1 text-2xl font-bold text-gray-900">
                                    {{ totalAnalises }}
                                </p>
                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-xl"
                            >
                                📊
                            </div>
                        </div>
                    </div>

                    <!-- Escopos -->
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Escopos analisados
                                </p>

                                <p class="mt-1 text-2xl font-bold text-gray-900">
                                    {{ escopos.length }}
                                </p>
                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-xl"
                            >
                                🌎
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Status
                                </p>

                                <p class="mt-1 text-2xl font-bold text-green-600">
                                    Disponível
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
                <div class="space-y-6">

                    <section
                        v-for="escopo in escopos"
                        :key="escopo.numero"
                        class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
                    >
                        <!-- Cabeçalho do escopo -->
                        <div class="border-b border-gray-100 px-5 py-5 sm:px-6">
                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-2xl"
                                >
                                    {{ escopo.icone }}
                                </div>

                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-lg font-bold text-gray-900">
                                            {{ escopo.numero }}
                                        </h3>

                                        <span
                                            class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700"
                                        >
                                            {{ escopo.analises.length }}
                                            {{ escopo.analises.length === 1 ? 'análise' : 'análises' }}
                                        </span>
                                    </div>

                                    <p class="text-sm font-medium text-gray-700">
                                        {{ escopo.titulo }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ escopo.descricao }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Cards -->
                        <div class="p-5 sm:p-6">
                            <div
                                class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3"
                            >
                                <div
                                    v-for="analise in escopo.analises"
                                    :key="analise.titulo"
                                    class="group flex flex-col rounded-xl border border-gray-200 bg-white p-5 transition-all duration-200 hover:-translate-y-1 hover:border-gray-300 hover:shadow-lg"
                                >
                                    <!-- Ícone -->
                                    <div
                                        class="flex h-14 w-14 items-center justify-center rounded-xl bg-gray-100 text-2xl transition-colors duration-200 group-hover:bg-green-100"
                                    >
                                        {{ analise.icone }}
                                    </div>

                                    <!-- Conteúdo -->
                                    <div class="mt-4 flex-1">
                                        <h4
                                            class="text-base font-bold text-gray-900 transition-colors group-hover:text-green-700"
                                        >
                                            {{ analise.titulo }}
                                        </h4>

                                        <p
                                            class="mt-2 text-sm leading-6 text-gray-500"
                                        >
                                            {{ analise.descricao }}
                                        </p>
                                    </div>

                                    <!-- Botão -->
                                    <Link
                                        :href="route(analise.rota)"
                                        class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                                    >
                                        Ver análise

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="2"
                                            stroke="currentColor"
                                            class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1"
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

                <!-- Informação -->
                <div
                    class="mt-6 flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4"
                >
                    <div class="text-lg">
                        💡
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-blue-900">
                            Sobre as análises
                        </p>

                        <p class="mt-1 text-xs leading-5 text-blue-700 sm:text-sm">
                            Utilize os gráficos para identificar padrões, comparar períodos
                            e acompanhar a evolução das emissões registradas no inventário.
                        </p>
                    </div>
                </div>

                <!-- Rodapé -->
                <div class="mt-8 text-center text-xs text-gray-400">
                    Sistema de análise do Inventário de Gases de Efeito Estufa
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>