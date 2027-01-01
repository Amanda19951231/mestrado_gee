<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, reactive, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
    fatores_avioes: { type: Array, default: () => [] },
    tipo: { type: String, default: 'civil' },
    success: { type: String, default: '' }
});

const tableRef = ref(null);
let dtInstance = null;

// modal + toast
const modal = reactive({ show: false, idToDelete: null });
const toast = reactive({ show: false, message: '' });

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

function confirmDelete(id) {
    modal.idToDelete = id;
    modal.show = true;
}

function deleteItem() {
    if (!modal.idToDelete) return;

    router.delete(route('variaveis_avioes.destroy', modal.idToDelete), {
        onSuccess: () => {
            // Recarrega a página / index após delete
            router.visit(route('variaveis_avioes'), { preserveState: false });
            toast.message = 'Registro excluído com sucesso!';
            toast.show = true;
            modal.show = false;
            setTimeout(() => (toast.show = false), 3000);
        },
        onError: () => {
            toast.message = 'Erro ao excluir registro.';
            toast.show = true;
            modal.show = false;
            setTimeout(() => (toast.show = false), 3000);
        }
    });
}

function editItem(id) {
    router.get(route('variaveis_avioes.edit', id));
}

onMounted(async () => {
    if (props.success) {
        toast.message = props.success;
        toast.show = true;
        setTimeout(() => (toast.show = false), 3000);
    }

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

        // Monta linhas com os campos do seu fillable
        const dataRows = props.fatores_avioes.map(i => [
            i.descricao ?? '',
            (i.acrescimo_percentual !== undefined && i.acrescimo_percentual !== null) ? Number(i.acrescimo_percentual).toFixed(2) : '',
            (i.fator_emissao_co2 !== undefined && i.fator_emissao_co2 !== null) ? Number(i.fator_emissao_co2).toFixed(7) : '',
            (i.fator_emissao_ch4 !== undefined && i.fator_emissao_ch4 !== null) ? Number(i.fator_emissao_ch4).toFixed(7) : '',
            (i.fator_emissao_n2o !== undefined && i.fator_emissao_n2o !== null) ? Number(i.fator_emissao_n2o).toFixed(7) : '',
            (i.convertido_emissao_co2 !== undefined && i.convertido_emissao_co2 !== null) ? Number(i.convertido_emissao_co2).toFixed(7) : '',
            (i.convertido_emissao_ch4 !== undefined && i.convertido_emissao_ch4 !== null) ? Number(i.convertido_emissao_ch4).toFixed(7) : '',
            (i.convertido_emissao_n2o !== undefined && i.convertido_emissao_n2o !== null) ? Number(i.convertido_emissao_n2o).toFixed(7) : '',
            `
        <button onclick="window.editItem(${i.id_aviao})"
          class="px-2 py-1 text-sm rounded bg-blue-600 text-white mr-1">
          Editar
        </button>
        <button onclick="window.confirmDelete(${i.id_aviao})"
          class="px-2 py-1 text-sm rounded bg-red-600 text-white">
          Excluir
        </button>
      `
        ]);

        // expose funções para os botões inline
        window.confirmDelete = confirmDelete;
        window.editItem = editItem;

        dtInstance = window.jQuery(tableRef.value).DataTable({
            data: dataRows,
            columns: [
                { title: 'Descrição' },
                { title: '%' },
                { title: 'Emissão CO₂' },
                { title: 'Emissão CH₄' },
                { title: 'Emissão N₂O' },
                { title: 'Convertido CO₂' },
                { title: 'Convertido CH₄' },
                { title: 'Convertido N₂O' },
                { title: 'Ações', orderable: false, searchable: false }
            ],
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            pageLength: 10,
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
            }
        });
    } catch (e) {
        console.error(e);
        toast.message = 'Erro ao carregar DataTables.';
        toast.show = true;
        setTimeout(() => (toast.show = false), 3000);
    }
});

onBeforeUnmount(() => {
    if (dtInstance) {
        dtInstance.destroy(true);
        dtInstance = null;
    }
});
</script>

<template>

    <Head title="Variáveis de Aviões" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Variáveis de Aviões
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <div>
                                <h3 class="text-lg font-semibold">Fatores (tipo: <span class="font-medium">{{ props.tipo
                                }}</span>)</h3>
                                <div class="mt-2 flex gap-2">
                                    <Link :href="route('variaveis_avioes', { tipo: 'civil' })"
                                        :class="['px-3 py-1 rounded', props.tipo === 'civil' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-800']">
                                        Civil
                                    </Link>
                                    <Link :href="route('variaveis_avioes', { tipo: 'carga' })"
                                        :class="['px-3 py-1 rounded', props.tipo === 'carga' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-800']">
                                        Carga
                                    </Link>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <Link :href="route('variaveis_avioes.create', { tipo: props.tipo })"
                                    class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
                                    Novo
                                </Link>
                            </div>
                        </div>

                        <div class="mt-6 overflow-auto">
                            <table ref="tableRef" class="min-w-full stripe hover" style="width:100%"></table>
                        </div>
                    </div>

                    <div class="mt-6 space-y-4 text-sm text-gray-700 leading-relaxed">
                        <p>
                            Esta seção apresenta uma tabela detalhada dos fatores de emissão para diferentes tipos
                            de aviões, incluindo voos de passageiros e cargas. Esses fatores são essenciais para
                            cálculos de emissões de gases de efeito estufa (GEE) relacionados a viagens aéreas.
                        </p>

                        <p>
                            SISTEMA:
                        </p>

                        <p>
                            A tabela acima apresenta os fatores de emissão específicos para aviões, diferenciando
                            entre voos de passageiros (civil) e voos de carga. Esses fatores são utilizados para
                            calcular as emissões de CO₂, CH₄ e N₂O associadas às viagens aéreas, contribuindo para
                            inventários de emissões e relatórios ambientais.
                        </p>

                        <p>
                            As informações exibidas são utilizadas como base para cálculos ambientais,
                            inventários de emissões e relatórios técnicos, garantindo consistência e
                            confiabilidade nas análises realizadas.
                        </p>

                        <p>
                            Utilizado em:
                        </p>

                        <p>
                            - ESCOPO 3 - Emissões indiretas de GEE (uso de produtos que contenham gases controlados pelo
                            Protocolo de Quioto) = VIAGENS A TRABALHO NO MODO AÉREO NA PARTE CIVIL
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="modal.show" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded w-80">
                <h3 class="text-lg font-semibold mb-4">Confirmação</h3>
                <p class="mb-4">Deseja realmente excluir este registro?</p>
                <div class="flex justify-end gap-2">
                    <button @click="modal.show = false" class="px-3 py-1 border rounded">Cancelar</button>
                    <button @click="deleteItem" class="px-3 py-1 bg-red-600 text-white rounded">Excluir</button>
                </div>
            </div>
        </div>

        <!-- Toast -->
        <div v-if="toast.show" class="fixed bottom-4 right-4 bg-green-600 text-white px-4 py-2 rounded shadow">
            {{ toast.message }}
        </div>
    </AuthenticatedLayout>
</template>
