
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

/*
|--------------------------------------------------------------------------
| PROPS
|--------------------------------------------------------------------------
*/

const props = defineProps({
    combustoes: {
        type: Array,
        default: () => [],
    },

    success: {
        type: String,
        default: '',
    },
});

/*
|--------------------------------------------------------------------------
| REFERÊNCIAS
|--------------------------------------------------------------------------
*/

const tableRef = ref(null);

let dtInstance = null;
let toastTimer = null;

/*
|--------------------------------------------------------------------------
| DADOS
|--------------------------------------------------------------------------
*/

const registros = computed(() => props.combustoes);

/*
|--------------------------------------------------------------------------
| ESTADO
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
| INDICADORES
|--------------------------------------------------------------------------
*/

const totalRegistros = computed(() => {
    return registros.value.length;
});

const totalConsumo = computed(() => {
    return registros.value.reduce((total, item) => {
        const quantidade =
            item.quantidade ??
            item.consumo ??
            item.quantidade_consumida ??
            0;

        return total + (Number(quantidade) || 0);
    }, 0);
});

const totalFontes = computed(() => {
    return new Set(
        registros.value
            .map((item) =>
                item.equipamento ??
                item.registro_fonte ??
                item.tipo_equipamento ??
                item.nome_equipamento ??
                ''
            )
            .filter(Boolean)
    ).size;
});

const totalCombustiveis = computed(() => {
    return new Set(
        registros.value
            .map((item) =>
                item.combustivel ??
                item.nome_combustivel ??
                item.tipo_combustivel ??
                ''
            )
            .filter(Boolean)
    ).size;
});

/*
|--------------------------------------------------------------------------
| FUNÇÕES AUXILIARES
|--------------------------------------------------------------------------
*/

function getId(item) {
    return (
        item.id_combustao_estacionaria ??
        item.id ??
        null
    );
}

function getData(item) {
    if (!item.data) {
        return '';
    }

    const data = String(item.data);

    // Caso venha YYYY-MM-DD
    if (/^\d{4}-\d{2}-\d{2}$/.test(data)) {
        const [ano, mes, dia] = data.split('-');

        return `${dia}/${mes}/${ano}`;
    }

    // Caso venha YYYY-MM-DD HH:mm:ss
    if (/^\d{4}-\d{2}-\d{2}/.test(data)) {
        const [dataParte] = data.split(' ');

        const [ano, mes, dia] = dataParte.split('-');

        return `${dia}/${mes}/${ano}`;
    }

    return data;
}

function formatNumber(value, decimals = 2) {
    return Number(value || 0).toLocaleString('pt-BR', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    });
}

/*
|--------------------------------------------------------------------------
| TOAST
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
| MODAL
|--------------------------------------------------------------------------
*/

function confirmDelete(id) {
    if (!id) {
        showToast(
            'Não foi possível identificar o registro.',
            'error'
        );

        return;
    }

    modal.idToDelete = id;
    modal.show = true;
}

function closeModal() {
    modal.show = false;
    modal.idToDelete = null;
}

/*
|--------------------------------------------------------------------------
| AÇÕES
|--------------------------------------------------------------------------
*/

function editItem(id) {
    if (!id) {
        showToast(
            'Não foi possível identificar o registro.',
            'error'
        );

        return;
    }

    router.get(
        route('combustao_estacionaria.edit', id)
    );
}

function deleteItem() {
    if (!modal.idToDelete) {
        return;
    }

    const id = modal.idToDelete;

    router.delete(
        route(
            'combustao_estacionaria.destroy',
            id
        ),
        {
            preserveScroll: true,

            onSuccess: () => {
                closeModal();

                showToast(
                    'Registro de combustão excluído com sucesso!',
                    'success'
                );
            },

            onError: () => {
                closeModal();

                showToast(
                    'Não foi possível excluir o registro.',
                    'error'
                );
            },
        }
    );
}

/*
|--------------------------------------------------------------------------
| DATATABLES - CARREGAMENTO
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

        const script =
            document.createElement('script');

        script.src = src;
        script.async = false;

        script.onload = resolve;
        script.onerror = reject;

        document.head.appendChild(script);
    });
}

/*
|--------------------------------------------------------------------------
| DATATABLES
|--------------------------------------------------------------------------
*/

async function initializeDataTable() {
    loadCss(
        'https://cdn.jsdelivr.net/npm/datatables.net-dt@1.13.6/css/jquery.dataTables.min.css'
    );

    loadCss(
        'https://cdn.jsdelivr.net/npm/datatables.net-buttons-dt@2.4.1/css/buttons.dataTables.min.css'
    );

    try {
        /*
        |--------------------------------------------------------------------------
        | jQuery
        |--------------------------------------------------------------------------
        */

        if (!window.jQuery) {
            await loadScript(
                'https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DataTables
        |--------------------------------------------------------------------------
        */

        await loadScript(
            'https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js'
        );

        /*
        |--------------------------------------------------------------------------
        | Buttons
        |--------------------------------------------------------------------------
        */

        await loadScript(
            'https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/dataTables.buttons.min.js'
        );

        /*
        |--------------------------------------------------------------------------
        | JSZip
        |--------------------------------------------------------------------------
        */

        await loadScript(
            'https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js'
        );

        /*
        |--------------------------------------------------------------------------
        | PDFMake
        |--------------------------------------------------------------------------
        */

        await loadScript(
            'https://cdn.jsdelivr.net/npm/pdfmake@0.2.7/build/pdfmake.min.js'
        );

        await loadScript(
            'https://cdn.jsdelivr.net/npm/pdfmake@0.2.7/build/vfs_fonts.js'
        );

        /*
        |--------------------------------------------------------------------------
        | Botões HTML5
        |--------------------------------------------------------------------------
        */

        await loadScript(
            'https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/buttons.html5.min.js'
        );

        /*
        |--------------------------------------------------------------------------
        | Botão imprimir
        |--------------------------------------------------------------------------
        */

        await loadScript(
            'https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/buttons.print.min.js'
        );

        /*
        |--------------------------------------------------------------------------
        | Funções globais para os botões HTML
        |--------------------------------------------------------------------------
        */

        window.confirmDelete = confirmDelete;
        window.editItem = editItem;

        /*
        |--------------------------------------------------------------------------
        | Linhas
        |--------------------------------------------------------------------------
        */

        const dataRows = registros.value.map(
            (item) => {
                const id = getId(item);

                const fonte =
                    item.equipamento ??
                    item.registro_fonte ??
                    item.tipo_equipamento ??
                    item.nome_equipamento ??
                    '';

                const combustivel =
                    item.combustivel ??
                    item.nome_combustivel ??
                    item.tipo_combustivel ??
                    '';

                const quantidade =
                    item.quantidade ??
                    item.consumo ??
                    item.quantidade_consumida ??
                    0;

                const unidade =
                    item.unidade ??
                    item.unidade_medida ??
                    '';

                const descricao =
                    item.descricao ??
                    item.observacao ??
                    '';

                return [
                    getData(item),

                    fonte,

                    combustivel,

                    descricao,

                    formatNumber(quantidade),

                    unidade,

                    `
                    <div class="dt-actions">

                        <button
                            type="button"
                            onclick="window.editItem(${id})"
                            class="dt-action dt-edit"
                            title="Editar registro"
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

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M19.5 7.125 16.875 4.5"
                                />
                            </svg>

                            Editar

                        </button>

                        <button
                            type="button"
                            onclick="window.confirmDelete(${id})"
                            class="dt-action dt-delete"
                            title="Excluir registro"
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
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.165m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12-.562c.34-.059.682-.114 1.022-.165m0 0a48.108 48.108 0 0 1-3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"
                                />
                            </svg>

                            Excluir

                        </button>

                    </div>
                    `,
                ];
            }
        );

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
                        title: 'Data',
                        width: '100px',
                    },

                    {
                        title: 'Fonte / Equipamento',
                    },

                    {
                        title: 'Combustível',
                    },

                    {
                        title: 'Descrição',
                    },

                    {
                        title: 'Quantidade',
                        className: 'text-right',
                    },

                    {
                        title: 'Unidade',
                        width: '90px',
                    },

                    {
                        title: 'Ações',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        width: '175px',
                    },
                ],

                /*
                |--------------------------------------------------------------------------
                | Layout
                |--------------------------------------------------------------------------
                */

                dom:
                    '<"dt-toolbar"<"dt-left"B><"dt-right"f>>' +
                    '<"overflow-x-auto"t>' +
                    '<"dt-footer"<"dt-info"i><"dt-pagination"p>>',

                /*
                |--------------------------------------------------------------------------
                | Exportação
                |--------------------------------------------------------------------------
                */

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

                /*
                |--------------------------------------------------------------------------
                | Configurações
                |--------------------------------------------------------------------------
                */

                responsive: true,

                pageLength: 10,

                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, 'Todos'],
                ],

                order: [
                    [0, 'desc'],
                ],

                language: {
                    url:
                        'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json',
                },

                /*
                |--------------------------------------------------------------------------
                | Callback
                |--------------------------------------------------------------------------
                */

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
}

/*
|--------------------------------------------------------------------------
| MOUNT
|--------------------------------------------------------------------------
*/

onMounted(async () => {
    if (props.success) {
        showToast(props.success);
    }

    await initializeDataTable();
});

/*
|--------------------------------------------------------------------------
| UNMOUNT
|--------------------------------------------------------------------------
*/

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

    <Head title="Combustão Estacionária" />

    <AuthenticatedLayout>

        <!-- ========================================================= -->
        <!-- HEADER -->
        <!-- ========================================================= -->

        <template #header>

            <div class="flex flex-col gap-1">

                <h2 class="text-2xl font-bold text-gray-900">
                    Combustão Estacionária
                </h2>

                <p class="text-sm text-gray-500">
                    Gerencie as fontes estacionárias de emissão do Escopo 1.
                </p>

            </div>

        </template>

        <!-- ========================================================= -->
        <!-- CONTEÚDO -->
        <!-- ========================================================= -->

        <div class="min-h-screen bg-gray-50">

            <div
                class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8"
            >

                <!-- ================================================= -->
                <!-- BANNER -->
                <!-- ================================================= -->

                <div
                    class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-orange-600 via-red-500 to-rose-500 p-6 shadow-lg sm:p-8"
                >

                    <div
                        class="relative z-10 max-w-3xl"
                    >

                        <span
                            class="mb-3 inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white backdrop-blur-sm"
                        >
                            Escopo 1 · Emissões diretas
                        </span>

                        <div class="flex items-start gap-4">

                            <div
                                class="hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-3xl backdrop-blur-sm sm:flex"
                            >
                                🔥
                            </div>

                            <div>

                                <h1
                                    class="text-2xl font-bold text-white sm:text-3xl"
                                >
                                    Combustão estacionária
                                </h1>

                                <p
                                    class="mt-2 max-w-2xl text-sm leading-6 text-orange-50 sm:text-base"
                                >
                                    Registre o consumo de combustíveis em
                                    equipamentos e fontes estacionárias da
                                    organização para apoiar o cálculo das
                                    emissões diretas de GEE.
                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- Decoração -->

                    <div
                        class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"
                    ></div>

                    <div
                        class="absolute -bottom-20 right-24 h-52 w-52 rounded-full bg-white/5"
                    ></div>

                    <div
                        class="absolute right-8 top-8 hidden text-7xl opacity-10 lg:block"
                    >
                        🔥
                    </div>

                </div>

                <!-- ================================================= -->
                <!-- CARDS -->
                <!-- ================================================= -->

                <div
                    class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4"
                >

                    <!-- Registros -->

                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    >

                        <div
                            class="flex items-center justify-between"
                        >

                            <div>

                                <p
                                    class="text-sm font-medium text-gray-500"
                                >
                                    Registros
                                </p>

                                <p
                                    class="mt-1 text-2xl font-bold text-gray-900"
                                >
                                    {{ totalRegistros }}
                                </p>

                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-xl"
                            >
                                📋
                            </div>

                        </div>

                    </div>

                    <!-- Consumo -->

                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    >

                        <div
                            class="flex items-center justify-between"
                        >

                            <div>

                                <p
                                    class="text-sm font-medium text-gray-500"
                                >
                                    Consumo registrado
                                </p>

                                <p
                                    class="mt-1 text-2xl font-bold text-gray-900"
                                >
                                    {{ formatNumber(totalConsumo) }}
                                </p>

                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-xl"
                            >
                                ⛽
                            </div>

                        </div>

                    </div>

                    <!-- Fontes -->

                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    >

                        <div
                            class="flex items-center justify-between"
                        >

                            <div>

                                <p
                                    class="text-sm font-medium text-gray-500"
                                >
                                    Fontes estacionárias
                                </p>

                                <p
                                    class="mt-1 text-2xl font-bold text-gray-900"
                                >
                                    {{ totalFontes }}
                                </p>

                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-xl"
                            >
                                🏭
                            </div>

                        </div>

                    </div>

                    <!-- Combustíveis -->

                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    >

                        <div
                            class="flex items-center justify-between"
                        >

                            <div>

                                <p
                                    class="text-sm font-medium text-gray-500"
                                >
                                    Combustíveis
                                </p>

                                <p
                                    class="mt-1 text-2xl font-bold text-gray-900"
                                >
                                    {{ totalCombustiveis }}
                                </p>

                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl"
                            >
                                🛢️
                            </div>

                        </div>

                    </div>

                </div>

                <!-- ================================================= -->
                <!-- TABELA -->
                <!-- ================================================= -->

                <section
                    class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
                >

                    <!-- Cabeçalho -->

                    <div
                        class="flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:px-6 lg:flex-row lg:items-center lg:justify-between"
                    >

                        <div>

                            <div
                                class="flex flex-wrap items-center gap-2"
                            >

                                <h3
                                    class="text-lg font-bold text-gray-900"
                                >
                                    Registros de combustão
                                </h3>

                                <span
                                    class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold text-orange-700"
                                >
                                    {{ totalRegistros }}

                                    {{
                                        totalRegistros === 1
                                            ? 'registro'
                                            : 'registros'
                                    }}
                                </span>

                            </div>

                            <p
                                class="mt-1 text-sm text-gray-500"
                            >
                                Consulte, edite, exclua e exporte os registros cadastrados.
                            </p>

                        </div>

                        <!-- Novo -->

                        <Link
                            :href="
                                route(
                                    'combustao_estacionaria.create'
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

                            Novo registro

                        </Link>

                    </div>

                    <!-- Tabela -->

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
                <!-- DICA -->
                <!-- ================================================= -->

                <div
                    class="mt-6 flex items-start gap-3 rounded-xl border border-orange-100 bg-orange-50 p-4"
                >

                    <div class="text-lg">
                        💡
                    </div>

                    <div>

                        <p
                            class="text-sm font-semibold text-orange-900"
                        >
                            Sobre a combustão estacionária
                        </p>

                        <p
                            class="mt-1 text-xs leading-5 text-orange-700 sm:text-sm"
                        >
                            Registre os combustíveis consumidos em caldeiras,
                            fornos, geradores e outros equipamentos
                            estacionários. Esses dados são utilizados para
                            determinar as emissões diretas de GEE do Escopo 1.
                        </p>

                    </div>

                </div>

                <!-- ================================================= -->
                <!-- RODAPÉ -->
                <!-- ================================================= -->

                <div
                    class="mt-8 text-center text-xs text-gray-400"
                >
                    Sistema de gerenciamento do Inventário de Gases de Efeito Estufa
                </div>

            </div>

        </div>

        <!-- ========================================================= -->
        <!-- MODAL EXCLUSÃO -->
        <!-- ========================================================= -->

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

                    <h3
                        class="mt-4 text-lg font-bold text-gray-900"
                    >
                        Excluir registro?
                    </h3>

                    <p
                        class="mt-2 text-sm leading-6 text-gray-500"
                    >
                        Você está prestes a excluir este registro de
                        combustão estacionária.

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
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                        >
                            Cancelar
                        </button>

                        <button
                            type="button"
                            @click="deleteItem"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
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
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.165m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12-.562c.34-.059.682-.114 1.022-.165m0 0a48.108 48.108 0 0 1-3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"
                                />
                            </svg>

                            Excluir registro

                        </button>

                    </div>

                </div>

            </div>

        </Transition>

        <!-- ========================================================= -->
        <!-- TOAST -->
        <!-- ========================================================= -->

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

                        <span v-if="toast.type === 'success'">
                            ✓
                        </span>

                        <span v-else>
                            !
                        </span>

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

/*
|--------------------------------------------------------------------------
| DataTables
|--------------------------------------------------------------------------
*/

:deep(.custom-datatable) {
    color: #374151;
    font-size: 0.875rem;
}

/*
|--------------------------------------------------------------------------
| Toolbar
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| Botões
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| Busca
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| Exportação
|--------------------------------------------------------------------------
*/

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
    border-color: #d1d5db !important;
    background: #f9fafb !important;
}

/*
|--------------------------------------------------------------------------
| Tabela
|--------------------------------------------------------------------------
*/

:deep(.custom-datatable table.dataTable) {
    border-collapse: separate !important;
    border-spacing: 0;
    width: 100% !important;
}

:deep(.custom-datatable table.dataTable thead th) {
    border-bottom: 1px solid #e5e7eb !important;
    background: #f9fafb;
    padding: 0.9rem 0.85rem !important;
    color: #6b7280;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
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
    background: #fffaf5 !important;
}

/*
|--------------------------------------------------------------------------
| Ações
|--------------------------------------------------------------------------
*/

:deep(.custom-datatable .dt-actions) {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    white-space: nowrap;
}

:deep(.custom-datatable .dt-action) {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.35rem;
    border-radius: 0.5rem;
    padding: 0.45rem 0.65rem;
    font-size: 0.75rem;
    font-weight: 600;
    transition: 0.2s;
    cursor: pointer;
}

/*
|--------------------------------------------------------------------------
| Editar
|--------------------------------------------------------------------------
*/

:deep(.custom-datatable .dt-edit) {
    border: 1px solid #fed7aa;
    background: #fff7ed;
    color: #c2410c;
}

:deep(.custom-datatable .dt-edit:hover) {
    border-color: #fdba74;
    background: #ffedd5;
}

/*
|--------------------------------------------------------------------------
| Excluir
|--------------------------------------------------------------------------
*/

:deep(.custom-datatable .dt-delete) {
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #dc2626;
}

:deep(.custom-datatable .dt-delete:hover) {
    border-color: #fca5a5;
    background: #fee2e2;
}

/*
|--------------------------------------------------------------------------
| Rodapé
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| Modal
|--------------------------------------------------------------------------
*/

.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

/*
|--------------------------------------------------------------------------
| Toast
|--------------------------------------------------------------------------
*/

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