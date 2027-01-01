<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ref,
    reactive,
    computed,
    onMounted,
    onBeforeUnmount,
} from 'vue';

const props = defineProps({
    combustiveis: {
        type: Array,
        default: () => [],
    },

    items: {
        type: Array,
        default: () => [],
    },

    success: {
        type: String,
        default: '',
    },
});

const tableRef = ref(null);
let dtInstance = null;
let toastTimer = null;

/*
|--------------------------------------------------------------------------
| Dados
|--------------------------------------------------------------------------
*/

const registros = computed(() => {
    return props.combustiveis.length
        ? props.combustiveis
        : props.items;
});

/*
|--------------------------------------------------------------------------
| Estado
|--------------------------------------------------------------------------
*/

const modal = reactive({
    show: false,
    idToDelete: null,
});

const toast = reactive({
    show: false,
    message: '',
    type: 'success',
});

/*
|--------------------------------------------------------------------------
| Indicadores
|--------------------------------------------------------------------------
*/

const totalCombustiveis = computed(() => {
    return registros.value.length;
});

const totalSetores = computed(() => {
    return new Set(
        registros.value
            .map(item => item.setor)
            .filter(Boolean)
    ).size;
});

const totalTipos = computed(() => {
    return new Set(
        registros.value
            .map(item => item.tipo_combustivel)
            .filter(Boolean)
    ).size;
});

const totalUnidades = computed(() => {
    return new Set(
        registros.value
            .map(item => item.unidade)
            .filter(Boolean)
    ).size;
});

/*
|--------------------------------------------------------------------------
| Formatação
|--------------------------------------------------------------------------
*/

function formatNumber(value, decimals = 2) {
    if (
        value === null ||
        value === undefined ||
        value === ''
    ) {
        return '-';
    }

    const number = Number(
        String(value).replace(',', '.')
    );

    if (Number.isNaN(number)) {
        return value;
    }

    return number.toLocaleString('pt-BR', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    });
}

/*
|--------------------------------------------------------------------------
| Toast
|--------------------------------------------------------------------------
*/

function showToast(message, type = 'success') {
    toast.message = message;
    toast.type = type;
    toast.show = true;

    clearTimeout(toastTimer);

    toastTimer = setTimeout(() => {
        toast.show = false;
    }, 3500);
}

/*
|--------------------------------------------------------------------------
| Modal
|--------------------------------------------------------------------------
*/

function confirmDelete(id) {
    modal.idToDelete = id;
    modal.show = true;
}

function closeModal() {
    modal.show = false;
    modal.idToDelete = null;
}

/*
|--------------------------------------------------------------------------
| Ações
|--------------------------------------------------------------------------
*/

function editItem(id) {
    router.get(
        route(
            'variaveis_combustao_estacionaria.edit',
            id
        )
    );
}

function deleteItem() {
    if (!modal.idToDelete) {
        return;
    }

    const id = modal.idToDelete;

    router.delete(
        route(
            'variaveis_combustao_estacionaria.destroy',
            id
        ),
        {
            preserveScroll: true,

            onSuccess: () => {
                closeModal();

                showToast(
                    'Combustível excluído com sucesso!',
                    'success'
                );

                router.visit(
                    route(
                        'variaveis_combustao_estacionaria'
                    ),
                    {
                        preserveState: false,
                        preserveScroll: true,
                    }
                );
            },

            onError: () => {
                closeModal();

                showToast(
                    'Não foi possível excluir o combustível.',
                    'error'
                );
            },
        }
    );
}

/*
|--------------------------------------------------------------------------
| DataTables
|--------------------------------------------------------------------------
*/

function loadCss(href) {
    if (
        document.querySelector(
            `link[href="${href}"]`
        )
    ) {
        return;
    }

    const link = document.createElement('link');

    link.rel = 'stylesheet';
    link.href = href;

    document.head.appendChild(link);
}

function loadScript(src) {
    return new Promise((resolve, reject) => {
        if (
            document.querySelector(
                `script[src="${src}"]`
            )
        ) {
            resolve();
            return;
        }

        const script = document.createElement('script');

        script.src = src;
        script.async = false;

        script.onload = resolve;
        script.onerror = reject;

        document.head.appendChild(script);
    });
}

/*
|--------------------------------------------------------------------------
| Inicialização
|--------------------------------------------------------------------------
*/

onMounted(async () => {
    if (props.success) {
        showToast(props.success);
    }

    loadCss(
        'https://cdn.jsdelivr.net/npm/datatables.net-dt@1.13.6/css/jquery.dataTables.min.css'
    );

    loadCss(
        'https://cdn.jsdelivr.net/npm/datatables.net-buttons-dt@2.4.1/css/buttons.dataTables.min.css'
    );

    try {
        if (!window.jQuery) {
            await loadScript(
                'https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js'
            );
        }

        await loadScript(
            'https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js'
        );

        await loadScript(
            'https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/dataTables.buttons.min.js'
        );

        await loadScript(
            'https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js'
        );

        await loadScript(
            'https://cdn.jsdelivr.net/npm/pdfmake@0.2.7/build/pdfmake.min.js'
        );

        await loadScript(
            'https://cdn.jsdelivr.net/npm/pdfmake@0.2.7/build/vfs_fonts.js'
        );

        await loadScript(
            'https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/buttons.html5.min.js'
        );

        await loadScript(
            'https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/buttons.print.min.js'
        );

        window.confirmDelete = confirmDelete;
        window.editItem = editItem;

        /*
        |--------------------------------------------------------------------------
        | Linhas
        |--------------------------------------------------------------------------
        */

        const dataRows = registros.value.map(item => [
            `
                <div class="fuel-name">
                    <div class="fuel-icon">
                        🔥
                    </div>

                    <div>
                        <div class="fuel-title">
                            ${item.nome_combustivel ?? '-'}
                        </div>

                        ${
                            item.combustivel
                                ? `
                                    <div class="fuel-code">
                                        ${item.combustivel}
                                    </div>
                                  `
                                : ''
                        }
                    </div>
                </div>
            `,

            item.unidade ?? '-',

            item.tipo_combustivel ?? '-',

            formatNumber(
                item.poder_calorifico_Inferior_GJ_t
            ),

            formatNumber(
                item.densidade_kg_unidade
            ),

            formatNumber(
                item.aCO2_kg_TJbr
            ),

            formatNumber(
                item.CH4_kg_TJ
            ),

            formatNumber(
                item.N2O_kg_TJ
            ),

            item.setor ?? '-',

            `
                <div class="dt-actions">

                    <button
                        onclick="window.editItem(${item.id_variaveis_combustao})"
                        class="dt-action dt-edit"
                        title="Editar combustível"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke="currentColor"
                            class="h-4 w-4"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"
                            />
                        </svg>

                        Editar
                    </button>

                    <button
                        onclick="window.confirmDelete(${item.id_variaveis_combustao})"
                        class="dt-action dt-delete"
                        title="Excluir combustível"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke="currentColor"
                            class="h-4 w-4"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 7h12"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 7V4h6v3"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M8 10v7m4-7v7m4-7v7"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 7h14l-1 13H6L5 7Z"
                            />
                        </svg>

                        Excluir
                    </button>

                </div>
            `,
        ]);

        /*
        |--------------------------------------------------------------------------
        | DataTable
        |--------------------------------------------------------------------------
        */

        dtInstance = window
            .jQuery(tableRef.value)
            .DataTable({

                data: dataRows,

                columns: [
                    {
                        title: 'Combustível',
                        width: '230px',
                    },

                    {
                        title: 'Unidade',
                        width: '90px',
                    },

                    {
                        title: 'Tipo de combustível',
                    },

                    {
                        title: 'PCI (GJ/t)',
                        className: 'text-right',
                    },

                    {
                        title: 'Densidade (kg/un)',
                        className: 'text-right',
                    },

                    {
                        title: 'CO₂ (kg/TJ)',
                        className: 'text-right',
                    },

                    {
                        title: 'CH₄ (kg/TJ)',
                        className: 'text-right',
                    },

                    {
                        title: 'N₂O (kg/TJ)',
                        className: 'text-right',
                    },

                    {
                        title: 'Setor',
                    },

                    {
                        title: 'Ações',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        width: '165px',
                    },
                ],

                dom:
                    '<"dt-toolbar"<"dt-left"B><"dt-right"f>>' +
                    '<"overflow-x-auto"t>' +
                    '<"dt-footer"<"dt-info"i><"dt-pagination"p>>',

                buttons: [
                    {
                        extend: 'copy',
                        text: 'Copiar',
                        className: 'dt-export-btn',
                    },

                    {
                        extend: 'csv',
                        text: 'CSV',
                        className: 'dt-export-btn',
                    },

                    {
                        extend: 'excel',
                        text: 'Excel',
                        className: 'dt-export-btn',
                    },

                    {
                        extend: 'pdf',
                        text: 'PDF',
                        className: 'dt-export-btn',
                    },

                    {
                        extend: 'print',
                        text: 'Imprimir',
                        className: 'dt-export-btn',
                    },
                ],

                responsive: true,

                pageLength: 10,

                order: [
                    [0, 'asc'],
                ],

                language: {
                    url:
                        'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json',
                },

                drawCallback() {
                    const wrapper =
                        tableRef.value?.closest(
                            '.dataTables_wrapper'
                        );

                    if (wrapper) {
                        wrapper.classList.add(
                            'custom-datatable'
                        );
                    }
                },
            });

    } catch (error) {
        console.error(
            'Erro carregando DataTables:',
            error
        );

        showToast(
            'Erro ao carregar os recursos da tabela.',
            'error'
        );
    }
});

onBeforeUnmount(() => {
    clearTimeout(toastTimer);

    if (dtInstance) {
        dtInstance.destroy(true);
        dtInstance = null;
    }

    delete window.confirmDelete;
    delete window.editItem;
});
</script>

<template>

    <Head title="Variáveis - Combustão Estacionária" />

    <AuthenticatedLayout>

        <!-- ================================================= -->
        <!-- HEADER -->
        <!-- ================================================= -->

        <template #header>

            <div class="flex items-center gap-3">

                <div
                    class="hidden h-10 w-10 items-center justify-center rounded-xl bg-orange-100 text-xl sm:flex"
                >
                    🔥
                </div>

                <div>

                    <h2 class="text-2xl font-bold text-gray-900">
                        Variáveis de Combustão Estacionária
                    </h2>

                    <p class="text-sm text-gray-500">
                        Gerenciamento dos fatores de emissão dos combustíveis.
                    </p>

                </div>

            </div>

        </template>

        <div class="min-h-screen bg-gray-50">

            <div
                class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8"
            >

                <!-- ================================================= -->
                <!-- BANNER -->
                <!-- ================================================= -->

                <div
                    class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-orange-500 via-red-500 to-rose-600 p-6 shadow-lg sm:p-8"
                >

                    <div class="relative z-10 max-w-4xl">

                        <span
                            class="mb-3 inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white backdrop-blur-sm"
                        >
                            Fatores de emissão
                        </span>

                        <h1
                            class="text-2xl font-bold text-white sm:text-3xl"
                        >
                            Combustíveis e fatores de emissão
                        </h1>

                        <p
                            class="mt-2 max-w-3xl text-sm leading-6 text-orange-50 sm:text-base"
                        >
                            Cadastre e mantenha atualizados os combustíveis,
                            características físico-energéticas e fatores de
                            emissão utilizados nos cálculos da combustão estacionária.
                        </p>

                    </div>

                    <div
                        class="absolute -right-12 -top-12 h-48 w-48 rounded-full bg-white/10"
                    ></div>

                    <div
                        class="absolute -bottom-24 right-32 h-64 w-64 rounded-full bg-white/5"
                    ></div>

                    <div
                        class="absolute right-10 top-5 hidden text-8xl opacity-10 lg:block"
                    >
                        🔥
                    </div>

                </div>

                <!-- ================================================= -->
                <!-- INDICADORES -->
                <!-- ================================================= -->

                <div
                    class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4"
                >

                    <div class="stat-card">

                        <div>

                            <p class="stat-label">
                                Combustíveis
                            </p>

                            <p class="stat-value">
                                {{ totalCombustiveis }}
                            </p>

                            <p class="stat-description">
                                cadastrados
                            </p>

                        </div>

                        <div class="stat-icon bg-orange-50">
                            🔥
                        </div>

                    </div>

                    <div class="stat-card">

                        <div>

                            <p class="stat-label">
                                Setores
                            </p>

                            <p class="stat-value">
                                {{ totalSetores }}
                            </p>

                            <p class="stat-description">
                                setores distintos
                            </p>

                        </div>

                        <div class="stat-icon bg-blue-50">
                            🏭
                        </div>

                    </div>

                    <div class="stat-card">

                        <div>

                            <p class="stat-label">
                                Tipos
                            </p>

                            <p class="stat-value">
                                {{ totalTipos }}
                            </p>

                            <p class="stat-description">
                                tipos de combustível
                            </p>

                        </div>

                        <div class="stat-icon bg-purple-50">
                            🧪
                        </div>

                    </div>

                    <div class="stat-card">

                        <div>

                            <p class="stat-label">
                                Unidades
                            </p>

                            <p class="stat-value">
                                {{ totalUnidades }}
                            </p>

                            <p class="stat-description">
                                unidades cadastradas
                            </p>

                        </div>

                        <div class="stat-icon bg-emerald-50">
                            📐
                        </div>

                    </div>

                </div>

                <!-- ================================================= -->
                <!-- TABELA -->
                <!-- ================================================= -->

                <section
                    class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
                >

                    <div
                        class="flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:px-6 lg:flex-row lg:items-center lg:justify-between"
                    >

                        <div>

                            <div class="flex flex-wrap items-center gap-2">

                                <h3 class="text-lg font-bold text-gray-900">
                                    Combustíveis cadastrados
                                </h3>

                                <span
                                    class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold text-orange-700"
                                >
                                    {{ totalCombustiveis }}

                                    {{
                                        totalCombustiveis === 1
                                            ? 'combustível'
                                            : 'combustíveis'
                                    }}
                                </span>

                            </div>

                            <p class="mt-1 text-sm text-gray-500">
                                Consulte os parâmetros e fatores utilizados nos cálculos de emissões.
                            </p>

                        </div>

                        <Link
                            :href="
                                route(
                                    'variaveis_combustao_estacionaria.create'
                                )
                            "
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2"
                        >

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="2"
                                stroke="currentColor"
                                class="h-5 w-5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 4.5v15m7.5-7.5h-15"
                                />
                            </svg>

                            Novo combustível

                        </Link>

                    </div>

                    <div class="p-4 sm:p-6">

                        <div class="overflow-x-auto">

                            <table
                                ref="tableRef"
                                class="min-w-full"
                                style="width: 100%"
                            ></table>

                        </div>

                    </div>

                </section>

                <!-- ================================================= -->
                <!-- INFORMAÇÕES -->
                <!-- ================================================= -->

                <div
                    class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3"
                >

                    <div class="info-card">

                        <div class="info-icon bg-orange-100">
                            🔥
                        </div>

                        <div>

                            <p class="info-title">
                                Poder Calorífico Inferior
                            </p>

                            <p class="info-text">
                                PCI utilizado para representar o conteúdo energético do combustível.
                            </p>

                        </div>

                    </div>

                    <div class="info-card">

                        <div class="info-icon bg-blue-100">
                            💨
                        </div>

                        <div>

                            <p class="info-title">
                                Fatores de emissão
                            </p>

                            <p class="info-text">
                                Valores de CO₂, CH₄ e N₂O utilizados na estimativa das emissões.
                            </p>

                        </div>

                    </div>

                    <div class="info-card">

                        <div class="info-icon bg-emerald-100">
                            📚
                        </div>

                        <div>

                            <p class="info-title">
                                Rastreabilidade
                            </p>

                            <p class="info-text">
                                Utilize os campos de referência e fonte para manter a origem dos fatores documentada.
                            </p>

                        </div>

                    </div>

                </div>

                <div class="mt-8 text-center text-xs text-gray-400">
                    Sistema de gerenciamento do Inventário de Gases de Efeito Estufa
                </div>

            </div>

        </div>

        <!-- ================================================= -->
        <!-- MODAL -->
        <!-- ================================================= -->

        <Transition name="fade">

            <div
                v-if="modal.show"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 backdrop-blur-sm"
                @click.self="closeModal"
            >

                <div
                    class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl"
                >

                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-xl"
                    >
                        ⚠️
                    </div>

                    <h3 class="mt-4 text-lg font-bold text-gray-900">
                        Excluir combustível?
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        Essa ação removerá o combustível e seus respectivos
                        fatores de emissão cadastrados.

                        <strong class="text-gray-700">
                            Essa operação não poderá ser desfeita.
                        </strong>
                    </p>

                    <div
                        class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"
                    >

                        <button
                            type="button"
                            @click="closeModal"
                            class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                        >
                            Cancelar
                        </button>

                        <button
                            type="button"
                            @click="deleteItem"
                            class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700"
                        >
                            Excluir combustível
                        </button>

                    </div>

                </div>

            </div>

        </Transition>

        <!-- ================================================= -->
        <!-- TOAST -->
        <!-- ================================================= -->

        <Transition name="toast">

            <div
                v-if="toast.show"
                class="fixed bottom-5 right-5 z-[60] w-[calc(100%-2rem)] max-w-sm"
            >

                <div
                    class="flex items-start gap-3 rounded-xl border bg-white p-4 shadow-xl"
                    :class="
                        toast.type === 'success'
                            ? 'border-green-200'
                            : 'border-red-200'
                    "
                >

                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full"
                        :class="
                            toast.type === 'success'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-red-100 text-red-700'
                        "
                    >
                        {{
                            toast.type === 'success'
                                ? '✓'
                                : '!'
                        }}
                    </div>

                    <div class="min-w-0 flex-1">

                        <p
                            class="text-sm font-semibold"
                            :class="
                                toast.type === 'success'
                                    ? 'text-green-800'
                                    : 'text-red-800'
                            "
                        >
                            {{
                                toast.type === 'success'
                                    ? 'Sucesso'
                                    : 'Erro'
                            }}
                        </p>

                        <p class="mt-0.5 text-sm text-gray-600">
                            {{ toast.message }}
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="toast.show = false"
                        class="text-gray-400 transition hover:text-gray-600"
                    >
                        ✕
                    </button>

                </div>

            </div>

        </Transition>

    </AuthenticatedLayout>
</template>

<style scoped>
.stat-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    background: white;
    padding: 1.25rem;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    transition: 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
}

.stat-label {
    color: #6b7280;
    font-size: 0.875rem;
    font-weight: 500;
}

.stat-value {
    margin-top: 0.25rem;
    color: #111827;
    font-size: 1.75rem;
    font-weight: 800;
}

.stat-description {
    color: #9ca3af;
    font-size: 0.75rem;
}

.stat-icon {
    display: flex;
    height: 3rem;
    width: 3rem;
    align-items: center;
    justify-content: center;
    border-radius: 0.75rem;
    font-size: 1.3rem;
}

.info-card {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    background: white;
    padding: 1rem;
}

.info-icon {
    display: flex;
    height: 2.5rem;
    width: 2.5rem;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    border-radius: 0.625rem;
}

.info-title {
    color: #374151;
    font-size: 0.875rem;
    font-weight: 700;
}

.info-text {
    margin-top: 0.2rem;
    color: #6b7280;
    font-size: 0.75rem;
    line-height: 1.25rem;
}

:deep(.fuel-name) {
    display: flex;
    align-items: center;
    gap: 0.65rem;
}

:deep(.fuel-icon) {
    display: flex;
    height: 2.2rem;
    width: 2.2rem;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    border-radius: 0.6rem;
    background: #fff7ed;
    font-size: 1rem;
}

:deep(.fuel-title) {
    color: #111827;
    font-weight: 700;
}

:deep(.fuel-code) {
    margin-top: 0.15rem;
    color: #9ca3af;
    font-size: 0.7rem;
}

:deep(.custom-datatable) {
    color: #374151;
    font-size: 0.875rem;
}

:deep(.custom-datatable .dt-toolbar) {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-bottom: 1rem;
}

@media (min-width: 768px) {
    :deep(.custom-datatable .dt-toolbar) {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
    }
}

:deep(.custom-datatable .dt-left) {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

:deep(.custom-datatable .dt-right) {
    width: 100%;
}

@media (min-width: 768px) {
    :deep(.custom-datatable .dt-right) {
        width: auto;
    }
}

:deep(.custom-datatable .dataTables_filter) {
    margin: 0;
}

:deep(.custom-datatable .dataTables_filter label) {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #6b7280;
    font-size: 0.875rem;
    font-weight: 500;
}

:deep(.custom-datatable .dataTables_filter input) {
    width: 100%;
    min-width: 220px;
    margin-left: 0;
    border: 1px solid #d1d5db;
    border-radius: 0.625rem;
    padding: 0.625rem 0.75rem;
    color: #111827;
    outline: none;
    transition: 0.2s;
}

@media (max-width: 767px) {
    :deep(.custom-datatable .dataTables_filter input) {
        min-width: 0;
    }
}

:deep(.custom-datatable .dataTables_filter input:focus) {
    border-color: #f97316;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.12);
}

:deep(.custom-datatable .dt-export-btn) {
    border: 1px solid #e5e7eb !important;
    border-radius: 0.5rem !important;
    background: #fff !important;
    padding: 0.55rem 0.8rem !important;
    color: #374151 !important;
    font-size: 0.75rem !important;
    font-weight: 600 !important;
    transition: 0.2s !important;
}

:deep(.custom-datatable .dt-export-btn:hover) {
    border-color: #fed7aa !important;
    background: #fff7ed !important;
}

:deep(.custom-datatable table.dataTable) {
    border-collapse: separate !important;
    border-spacing: 0;
    width: 100% !important;
}

:deep(.custom-datatable table.dataTable thead th) {
    border-bottom: 1px solid #e5e7eb !important;
    background: #f8fafc;
    padding: 0.9rem 0.85rem !important;
    color: #64748b;
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.035em;
    white-space: nowrap;
}

:deep(.custom-datatable table.dataTable tbody td) {
    border-bottom: 1px solid #f1f5f9;
    padding: 0.9rem 0.85rem !important;
    vertical-align: middle;
}

:deep(.custom-datatable table.dataTable tbody tr) {
    background: #fff !important;
    transition: background-color 0.2s;
}

:deep(.custom-datatable table.dataTable tbody tr:hover) {
    background: #fff7ed !important;
}

:deep(.dt-actions) {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    white-space: nowrap;
}

:deep(.dt-action) {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.3rem;
    border-radius: 0.5rem;
    padding: 0.45rem 0.65rem;
    font-size: 0.72rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

:deep(.dt-edit) {
    border: 1px solid #fed7aa;
    background: #fff7ed;
    color: #c2410c;
}

:deep(.dt-edit:hover) {
    border-color: #fdba74;
    background: #ffedd5;
}

:deep(.dt-delete) {
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #dc2626;
}

:deep(.dt-delete:hover) {
    border-color: #fca5a5;
    background: #fee2e2;
}

:deep(.custom-datatable .dt-footer) {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    padding-top: 1rem;
}

@media (min-width: 768px) {
    :deep(.custom-datatable .dt-footer) {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
    }
}

:deep(.custom-datatable .dataTables_info) {
    padding-top: 0 !important;
    color: #9ca3af;
    font-size: 0.75rem;
}

:deep(.custom-datatable .dataTables_paginate) {
    padding-top: 0 !important;
}

:deep(.custom-datatable .dataTables_paginate .paginate_button) {
    margin-left: 0.25rem !important;
    border: 0 !important;
    border-radius: 0.5rem !important;
    padding: 0.45rem 0.7rem !important;
    color: #4b5563 !important;
}

:deep(.custom-datatable .dataTables_paginate .paginate_button:hover) {
    border: 0 !important;
    background: #f3f4f6 !important;
    color: #111827 !important;
}

:deep(.custom-datatable .dataTables_paginate .paginate_button.current) {
    border: 0 !important;
    background: #ea580c !important;
    color: #fff !important;
}

:deep(.custom-datatable .dataTables_paginate .paginate_button.disabled) {
    opacity: 0.4;
    cursor: default;
}

.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.toast-enter-active,
.toast-leave-active {
    transition: all 0.25s ease;
}

.toast-enter-from,
.toast-leave-to {
    opacity: 0;
    transform: translateY(10px);
}
</style>