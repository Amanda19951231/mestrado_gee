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
    fugitivas: {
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
    return props.fugitivas.length
        ? props.fugitivas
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

const totalRegistros = computed(() => registros.value.length);

const totalFontes = computed(() => {
    return new Set(
        registros.value
            .map(
                item =>
                    item.fonte ??
                    item.equipamento ??
                    item.tipo_fonte ??
                    item.tipo_equipamento
            )
            .filter(Boolean)
    ).size;
});

const totalTipos = computed(() => {
    return new Set(
        registros.value
            .map(
                item =>
                    item.tipo ??
                    item.tipo_gas ??
                    item.categoria ??
                    item.tipo_emissao
            )
            .filter(Boolean)
    ).size;
});

const totalQuantidade = computed(() => {
    return registros.value.reduce((total, item) => {
        return (
            total +
            (
                Number(
                    item.quantidade ??
                    item.quantidade_emissao ??
                    item.valor ??
                    0
                ) || 0
            )
        );
    }, 0);
});

/*
|--------------------------------------------------------------------------
| Formatação
|--------------------------------------------------------------------------
*/

function formatNumber(value, decimals = 2) {
    return Number(value || 0).toLocaleString('pt-BR', {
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
    router.get(route('fugitivas_nao_quioto.edit', id));
}

function deleteItem() {
    if (!modal.idToDelete) {
        return;
    }

    const id = modal.idToDelete;

    router.delete(
        route('fugitivas_nao_quioto.destroy', id),
        {
            preserveScroll: true,

            onSuccess: () => {
                closeModal();

                showToast(
                    'Registro excluído com sucesso!',
                    'success'
                );

                router.visit(
                    route('fugitivas_nao_quioto.index'),
                    {
                        preserveState: false,
                        preserveScroll: true,
                    }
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
| DataTables
|--------------------------------------------------------------------------
*/

function loadCss(href) {
    if (document.querySelector(`link[href="${href}"]`)) {
        return;
    }

    const link = document.createElement('link');

    link.rel = 'stylesheet';
    link.href = href;

    document.head.appendChild(link);
}

function loadScript(src) {
    return new Promise((resolve, reject) => {
        if (document.querySelector(`script[src="${src}"]`)) {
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

        const dataRows = registros.value.map(item => [
            item.data ?? '',

            item.fonte ??
                item.equipamento ??
                item.tipo_fonte ??
                item.tipo_equipamento ??
                '',

            item.tipo ??
                item.tipo_gas ??
                item.categoria ??
                item.tipo_emissao ??
                '',

            item.descricao ?? '',

            formatNumber(
                item.quantidade ??
                item.quantidade_emissao ??
                item.valor ??
                0
            ),

            item.unidade ??
                item.unidade_medida ??
                '',

            `
                <div class="flex items-center justify-center gap-2 whitespace-nowrap">

                    <button
                        onclick="window.editItem(${item.id_fugitiva_nao_quioto ?? item.id_escopo1_fugitiva_nao_quioto ?? item.id})"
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
                        </svg>

                        Editar
                    </button>

                    <button
                        onclick="window.confirmDelete(${item.id_fugitiva_nao_quioto ?? item.id_escopo1_fugitiva_nao_quioto ?? item.id})"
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
                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M19.5 7.125 18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L6.5 7.125"
                            />
                        </svg>

                        Excluir
                    </button>

                </div>
            `,
        ]);

        dtInstance = window.jQuery(tableRef.value).DataTable({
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
                    title: 'Tipo',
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
                [0, 'desc'],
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
    <Head title="Emissões Fugitivas Não Quioto" />

    <AuthenticatedLayout>

        <!-- ================================================= -->
        <!-- HEADER -->
        <!-- ================================================= -->

        <template #header>

            <div class="flex flex-col gap-1">

                <div class="flex items-center gap-3">

                    <div
                        class="hidden h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-xl sm:flex"
                    >
                        🌱
                    </div>

                    <div>

                        <h2 class="text-2xl font-bold text-gray-900">
                            Fugitivas Não Quioto
                        </h2>

                        <p class="text-sm text-gray-500">
                            Gerenciamento de emissões fugitivas não contempladas pelo Protocolo de Quioto.
                        </p>

                    </div>

                </div>

            </div>

        </template>

        <div class="min-h-screen bg-gray-50">

            <div
                class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8"
            >

                <!-- ================================================= -->
                <!-- BANNER -->
                <!-- ================================================= -->

                <div
                    class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 p-6 shadow-lg sm:p-8"
                >

                    <div class="relative z-10 max-w-3xl">

                        <span
                            class="mb-3 inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white backdrop-blur-sm"
                        >
                            Escopo 1 · Emissões diretas
                        </span>

                        <div
                            class="flex items-start gap-4"
                        >

                            <div
                                class="hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-3xl backdrop-blur-sm sm:flex"
                            >
                                🌿
                            </div>

                            <div>

                                <h1
                                    class="text-2xl font-bold text-white sm:text-3xl"
                                >
                                    Emissões Fugitivas Não Quioto
                                </h1>

                                <p
                                    class="mt-2 max-w-2xl text-sm leading-6 text-emerald-50 sm:text-base"
                                >
                                    Cadastre e acompanhe emissões fugitivas
                                    provenientes de fontes que não são
                                    contabilizadas como gases de efeito estufa
                                    controlados pelo Protocolo de Quioto.
                                </p>

                            </div>

                        </div>

                    </div>

                    <div
                        class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"
                    ></div>

                    <div
                        class="absolute -bottom-20 right-24 h-52 w-52 rounded-full bg-white/5"
                    ></div>

                    <div
                        class="absolute right-8 top-8 hidden text-7xl opacity-10 lg:block"
                    >
                        🌿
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

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm font-medium text-gray-500">
                                    Registros
                                </p>

                                <p class="mt-1 text-2xl font-bold text-gray-900">
                                    {{ totalRegistros }}
                                </p>

                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl"
                            >
                                📋
                            </div>

                        </div>

                    </div>

                    <!-- Quantidade -->

                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    >

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm font-medium text-gray-500">
                                    Quantidade registrada
                                </p>

                                <p class="mt-1 text-2xl font-bold text-gray-900">
                                    {{ formatNumber(totalQuantidade) }}
                                </p>

                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-xl"
                            >
                                📊
                            </div>

                        </div>

                    </div>

                    <!-- Fontes -->

                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    >

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm font-medium text-gray-500">
                                    Fontes
                                </p>

                                <p class="mt-1 text-2xl font-bold text-gray-900">
                                    {{ totalFontes }}
                                </p>

                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 text-xl"
                            >
                                🏭
                            </div>

                        </div>

                    </div>

                    <!-- Tipos -->

                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    >

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm font-medium text-gray-500">
                                    Tipos registrados
                                </p>

                                <p class="mt-1 text-2xl font-bold text-gray-900">
                                    {{ totalTipos }}
                                </p>

                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-xl"
                            >
                                🧪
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

                    <div
                        class="flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:px-6 lg:flex-row lg:items-center lg:justify-between"
                    >

                        <div>

                            <div class="flex flex-wrap items-center gap-2">

                                <h3
                                    class="text-lg font-bold text-gray-900"
                                >
                                    Registros
                                </h3>

                                <span
                                    class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700"
                                >
                                    {{ totalRegistros }}

                                    {{
                                        totalRegistros === 1
                                            ? 'registro'
                                            : 'registros'
                                    }}
                                </span>

                            </div>

                            <p class="mt-1 text-sm text-gray-500">
                                Consulte, edite, exclua e exporte os dados cadastrados.
                            </p>

                        </div>

                        <Link
                            :href="route('fugitivas_nao_quioto.create')"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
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
                <!-- INFORMAÇÃO -->
                <!-- ================================================= -->

                <div
                    class="mt-6 flex items-start gap-3 rounded-xl border border-emerald-100 bg-emerald-50 p-4"
                >

                    <div class="text-lg">
                        ℹ️
                    </div>

                    <div>

                        <p
                            class="text-sm font-semibold text-emerald-900"
                        >
                            Emissões não Quioto
                        </p>

                        <p
                            class="mt-1 text-xs leading-5 text-emerald-700 sm:text-sm"
                        >
                            Esta seção é destinada ao registro de emissões
                            fugitivas que não se enquadram nos gases de efeito
                            estufa contemplados pelo Protocolo de Quioto.
                            Mantenha os dados organizados para facilitar a
                            consolidação e análise do inventário.
                        </p>

                    </div>

                </div>

                <div
                    class="mt-8 text-center text-xs text-gray-400"
                >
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

                    <h3
                        class="mt-4 text-lg font-bold text-gray-900"
                    >
                        Excluir registro?
                    </h3>

                    <p
                        class="mt-2 text-sm leading-6 text-gray-500"
                    >
                        Você está prestes a excluir este registro.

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
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700"
                        >
                            Excluir registro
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

:deep(.custom-datatable .dataTables_filter input:focus) {
    border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.12);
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
    border-color: #a7f3d0 !important;
    background: #ecfdf5 !important;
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
    background: #f0fdf4 !important;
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

:deep(.custom-datatable .dt-edit) {
    border: 1px solid #bfdbfe;
    background: #eff6ff;
    color: #1d4ed8;
}

:deep(.custom-datatable .dt-edit:hover) {
    border-color: #93c5fd;
    background: #dbeafe;
}

:deep(.custom-datatable .dt-delete) {
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #dc2626;
}

:deep(.custom-datatable .dt-delete:hover) {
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
    background: #059669 !important;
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