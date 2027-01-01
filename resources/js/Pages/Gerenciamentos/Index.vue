```vue
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const fatoresEmissao = [
    {
        titulo: 'Aviões — voo de passageiros',
        descricao: 'Fatores de emissão relacionados a viagens aéreas de passageiros.',
        rota: 'variaveis_avioes',
        parametros: { tipo: 'civil' },
        icone: '✈️',
    },
    {
        titulo: 'Aviões — voo de carga',
        descricao: 'Fatores de emissão relacionados ao transporte aéreo de cargas.',
        rota: 'variaveis_avioes',
        parametros: { tipo: 'carga' },
        icone: '📦',
    },
    {
        titulo: 'Combustão estacionária',
        descricao: 'Fatores utilizados para calcular as emissões provenientes de combusão estacionária.',
        rota: 'variaveis_combustao_estacionaria',
        icone: '⛽',
    },
    {
        titulo: 'Emissões de veículos',
        descricao: 'Fatores utilizados para calcular as emissões provenientes de veículos.',
        rota: 'tipos_caminhoes_analises',
        icone: '🚛',
    },
    {
        titulo: 'Potencial GEE',
        descricao:
            'Potencial de Aquecimento Global dos gases de efeito estufa controlados pelo Protocolo de Quioto.',
        rota: 'potencial_gases',
        icone: '🌎',
    },
    {
        titulo: 'Tabela de combustíveis',
        descricao:
            'Cadastro e consulta dos combustíveis utilizados nos cálculos de emissões.',
        rota: 'tipos_caminhoes',
        icone: '🚚',
    },
    {
        titulo: 'Tabela de veículos',
        descricao:
            'Cadastro e consulta dos veículos utilizados nos cálculos de emissões.',
        rota: 'tipos_caminhoes',
        icone: '🚚',
    },
];

const fatoresVariaveis = [
    {
        titulo: 'Combustíveis e energia',
        descricao:
            'Gerencie os fatores relacionados ao consumo de combustíveis e energia.',
        rota: 'combustiveis.index',
        icone: '⚡',
    },
];
</script>

<template>
    <Head title="Gerenciamento" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-1">
                <h2 class="text-2xl font-bold text-gray-900">
                    Gerenciamento
                </h2>

                <p class="text-sm text-gray-500">
                    Configure os fatores, parâmetros e dados utilizados nos cálculos do inventário.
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
                            Configurações do sistema
                        </span>

                        <h1 class="text-2xl font-bold text-white sm:text-3xl">
                            Gerenciamento
                        </h1>

                        <p class="mt-2 max-w-2xl text-sm leading-6 text-green-50 sm:text-base">
                            Gerencie os fatores de emissão e os parâmetros utilizados
                            para calcular as emissões do inventário de GEE.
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

                <!-- Indicadores -->
                <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <!-- Fatores de emissão -->
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Fatores de emissão
                                </p>

                                <p class="mt-1 text-2xl font-bold text-gray-900">
                                    {{ fatoresEmissao.length }}
                                </p>
                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-xl"
                            >
                                🧮
                            </div>
                        </div>
                    </div>

                    <!-- Fatores variáveis -->
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Fatores variáveis
                                </p>

                                <p class="mt-1 text-2xl font-bold text-gray-900">
                                    {{ fatoresVariaveis.length }}
                                </p>
                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl"
                            >
                                ⚙️
                            </div>
                        </div>
                    </div>

                    <!-- Total -->
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Total de módulos
                                </p>

                                <p class="mt-1 text-2xl font-bold text-gray-900">
                                    {{ fatoresEmissao.length + fatoresVariaveis.length }}
                                </p>
                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-xl"
                            >
                                🗂️
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fatores de emissão -->
                <section
                    class="mb-8 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
                >
                    <!-- Cabeçalho -->
                    <div class="border-b border-gray-100 px-5 py-5 sm:px-6">
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold text-gray-900">
                                    Fatores de emissão
                                </h3>

                                <span
                                    class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700"
                                >
                                    {{ fatoresEmissao.length }} módulos
                                </span>
                            </div>

                            <p class="text-sm text-gray-500">
                                Gerencie os fatores utilizados nos cálculos das emissões.
                            </p>
                        </div>
                    </div>

                    <!-- Cards -->
                    <div class="p-5 sm:p-6">
                        <div
                            class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3"
                        >
                            <div
                                v-for="fator in fatoresEmissao"
                                :key="fator.titulo"
                                class="group flex flex-col rounded-xl border border-gray-200 bg-white p-5 transition-all duration-200 hover:-translate-y-1 hover:border-gray-300 hover:shadow-lg"
                            >
                                <!-- Ícone -->
                                <div
                                    class="flex h-14 w-14 items-center justify-center rounded-xl bg-gray-100 text-2xl transition-colors duration-200 group-hover:bg-green-100"
                                >
                                    {{ fator.icone }}
                                </div>

                                <!-- Conteúdo -->
                                <div class="mt-4 flex-1">
                                    <h4
                                        class="text-base font-bold text-gray-900 transition-colors group-hover:text-green-700"
                                    >
                                        {{ fator.titulo }}
                                    </h4>

                                    <p
                                        class="mt-2 text-sm leading-6 text-gray-500"
                                    >
                                        {{ fator.descricao }}
                                    </p>
                                </div>

                                <!-- Botão -->
                                <Link
                                    :href="
                                        fator.parametros
                                            ? route(fator.rota, fator.parametros)
                                            : route(fator.rota)
                                    "
                                    class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                                >
                                    Gerenciar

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

                <!-- Fatores variáveis -->
                <section
                    class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
                >
                    <!-- Cabeçalho -->
                    <div class="border-b border-gray-100 px-5 py-5 sm:px-6">
                        <div class="flex items-center gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-lg font-bold text-gray-900">
                                        Fatores variáveis
                                    </h3>

                                    <span
                                        class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700"
                                    >
                                        {{ fatoresVariaveis.length }} módulo
                                    </span>
                                </div>

                                <p class="mt-1 text-sm text-gray-500">
                                    Configure informações que podem variar de acordo com
                                    o combustível ou fonte de energia.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Cards -->
                    <div class="p-5 sm:p-6">
                        <div
                            class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3"
                        >
                            <div
                                v-for="fator in fatoresVariaveis"
                                :key="fator.titulo"
                                class="group flex flex-col rounded-xl border border-gray-200 bg-white p-5 transition-all duration-200 hover:-translate-y-1 hover:border-gray-300 hover:shadow-lg"
                            >
                                <!-- Ícone -->
                                <div
                                    class="flex h-14 w-14 items-center justify-center rounded-xl bg-gray-100 text-2xl transition-colors duration-200 group-hover:bg-blue-100"
                                >
                                    {{ fator.icone }}
                                </div>

                                <!-- Conteúdo -->
                                <div class="mt-4 flex-1">
                                    <h4
                                        class="text-base font-bold text-gray-900 transition-colors group-hover:text-blue-700"
                                    >
                                        {{ fator.titulo }}
                                    </h4>

                                    <p
                                        class="mt-2 text-sm leading-6 text-gray-500"
                                    >
                                        {{ fator.descricao }}
                                    </p>
                                </div>

                                <!-- Botão -->
                                <Link
                                    :href="route(fator.rota)"
                                    class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                >
                                    Gerenciar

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

                <!-- Informação -->
                <div
                    class="mt-6 flex items-start gap-3 rounded-xl border border-amber-100 bg-amber-50 p-4"
                >
                    <div class="text-lg">
                        ⚠️
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-amber-900">
                            Atenção ao alterar os fatores
                        </p>

                        <p class="mt-1 text-xs leading-5 text-amber-700 sm:text-sm">
                            Os fatores de emissão e demais parâmetros configurados aqui
                            podem influenciar diretamente os resultados dos cálculos do
                            inventário. Verifique os valores antes de realizar alterações.
                        </p>
                    </div>
                </div>

                <!-- Rodapé -->
                <div class="mt-8 text-center text-xs text-gray-400">
                    Sistema de gerenciamento do Inventário de Gases de Efeito Estufa
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
```
