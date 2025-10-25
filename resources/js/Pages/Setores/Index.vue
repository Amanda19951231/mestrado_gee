<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Inertia } from '@inertiajs/inertia';
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';

// Recebe a lista enviada pelo controller: Inertia::render('Setores/Index', ['setores' => $setores])
const props = defineProps({
    setores: {
        type: Array,
        default: () => ([]),
    },
});

const tableRef = ref(null);
let dtInstance = null;

function loadCss(href) {
    if (document.querySelector(`link[href="${href}"]`)) return;
    const l = document.createElement('link');
    l.rel = 'stylesheet';
    l.href = href;
    document.head.appendChild(l);
}

function loadScript(src) {
    return new Promise((res, rej) => {
        if (document.querySelector(`script[src="${src}"]`)) return res();
        const s = document.createElement('script');
        s.src = src;
        s.async = false;
        s.onload = res;
        s.onerror = rej;
        document.head.appendChild(s);
    });
}

// Gera HTML de ações (editar/excluir)
function actionHtml(id) {
    // usa Ziggy route() se disponível no window; caso não tenha, ajuste a URL manualmente
    const editUrl = (typeof route === 'function') ? route('setores.edit', id) : `/setores/${id}/edit`;
    return `
        <a href="${editUrl}" class="inline-block px-3 py-1 mr-2 border rounded hover:bg-gray-100">Editar</a>
        <button data-id="${id}" class="btn-delete inline-block px-3 py-1 border rounded hover:bg-red-50 text-red-600">Excluir</button>
    `;
}

async function initDataTable() {
    // Se já existe, destrói antes de recriar
    if (dtInstance) {
        dtInstance.destroy(true);
        dtInstance = null;
        tableRef.value.innerHTML = ''; // limpa
    }

    // Mapear dados
    const dataRows = props.setores.map(s => [
        s.id_setor ?? s.id ?? '', // fallback caso seu PK seja 'id' em vez de 'id_setor'
        s.setor ?? s.nome ?? '',
        actionHtml(s.id_setor ?? s.id ?? ''),
    ]);

    dtInstance = window.jQuery(tableRef.value).DataTable({
        data: dataRows,
        columns: [
            { title: 'ID' },
            { title: 'Setor' },
            { title: 'Ações', orderable: false, searchable: false },
        ],
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        responsive: true,
        pageLength: 10,
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json' },
    });
}

onMounted(async () => {
    // Carrega libs
    loadCss('https://cdn.jsdelivr.net/npm/datatables.net-dt@1.13.6/css/jquery.dataTables.min.css');
    loadCss('https://cdn.jsdelivr.net/npm/datatables.net-buttons-dt@2.4.1/css/buttons.dataTables.min.css');

    try {
        if (!window.jQuery) await loadScript('https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js');
        await loadScript('https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js');
        await loadScript('https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/dataTables.buttons.min.js');
        await loadScript('https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js');
        await loadScript('https://cdn.jsdelivr.net/npm/pdfmake@0.2.7/build/pdfmake.min.js');
        await loadScript('https://cdn.jsdelivr.net/npm/pdfmake@0.2.7/build/vfs_fonts.js');
        await loadScript('https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/buttons.html5.min.js');
        await loadScript('https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/buttons.print.min.js');

        // Inicializa com os dados iniciais
        initDataTable();

        // Delegation: captura cliques em "Excluir"
        tableRef.value.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-delete');
            if (!btn) return;
            const id = btn.dataset.id;
            if (!id) return;
            if (confirm('Tem certeza que deseja excluir este setor?')) {
                // usa Inertia.delete na rota destroy
                const destroyUrl = (typeof route === 'function') ? route('setores.destroy', id) : `/setores/${id}`;
                Inertia.delete(destroyUrl, {
                    onSuccess: () => {
                        // opcional: recarrega a página para atualizar a lista via backend
                        // Inertia.visit(route('setores.index'));
                        // ou apenas remove a linha do DataTable (melhor UX)
                        if (dtInstance) {
                            const row = btn.closest('tr');
                            dtInstance.row(row).remove().draw();
                        }
                    },
                    onError: (err) => {
                        console.error('Erro ao excluir:', err);
                        alert('Erro ao excluir setor');
                    }
                });
            }
        });
    } catch (err) {
        console.error('Erro carregando DataTables:', err);
    }
});

// Se o prop 'setores' mudar (Ex: após criação/edição sem reload completo), atualiza a tabela
watch(() => props.setores, (newVal) => {
    if (!dtInstance) {
        initDataTable();
    } else {
        const dataRows = newVal.map(s => [
            s.id_setor ?? s.id ?? '',
            s.setor ?? s.nome ?? '',
            actionHtml(s.id_setor ?? s.id ?? ''),
        ]);
        dtInstance.clear();
        dtInstance.rows.add(dataRows);
        dtInstance.draw();
    }
}, { deep: true });

onBeforeUnmount(() => {
    if (dtInstance) {
        dtInstance.destroy(true);
        dtInstance = null;
    }
});
</script>

<template>
    <Head title="SETORES" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                SETORES
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div class="flex items-center space-x-3">
                                <h3 class="text-lg font-semibold text-gray-900">Lista de setores</h3>
                            </div>

                            <Link :href="route('setores.create')"
                                class="inline-block px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                                Novo
                            </Link>
                        </div>

                        <div class="mt-6">
                            <div class="overflow-auto">
                                <table ref="tableRef" class="min-w-full stripe hover" style="width:100%"></table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
