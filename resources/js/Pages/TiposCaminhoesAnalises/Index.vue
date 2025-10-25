<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, reactive, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
  items: { type: Array, default: () => [] },
  success: { type: String, default: '' }
});

const tableRef = ref(null);
let dtInstance = null;

const modal = reactive({ show: false, idToDelete: null, deleteUrl: null });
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

function tryRoute(name, param = null) {
  try {
    if (typeof window.route === 'function') {
      return param !== null ? window.route(name, param) : window.route(name);
    }
  } catch (e) { }
  return null;
}

function openDeleteModal(id, url) {
  modal.idToDelete = id;
  modal.deleteUrl = url;
  modal.show = true;
}

async function deleteItem() {
  if (!modal.idToDelete || !modal.deleteUrl) return;
  router.delete(modal.deleteUrl, {
    preserveState: true,
    onSuccess: () => {
      const indexUrl = tryRoute('tipos_caminhoes_analises.index') ?? '/tipos_caminhoes_analises';
      router.get(indexUrl);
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

    const dataRows = (props.items || []).map(i => {
      const editUrl = tryRoute('tipos_caminhoes_analises.edit', i.id_tipo_analise) ?? `/tipos_caminhoes_analises/${i.id_tipo_analise}/edit`;
      const deleteUrl = tryRoute('tipos_caminhoes_analises.destroy', i.id_tipo_analise) ?? `/tipos_caminhoes_analises/${i.id_tipo_analise}`;

      return [
        i.veiculo?.nome ?? '',
        i.fator_emissao_defra_tkm,
        i.fator_consumo_litro_tkm,
        i.oleo_diesel_co2,
        i.oleo_diesel_ch4,
        i.oleo_diesel_n2o,
        i.biodiesel_co2,
        i.biodiesel_ch4,
        i.biodiesel_n2o,
        i.fator_emissao_defra_km,
        i.fator_consumo_litro_km,
        i.carga_media_t,
        `
        <button class="edit-btn inline-block px-2 py-1 text-sm rounded bg-blue-600 text-white mr-1" data-url="${editUrl}">Editar</button>
        <button class="delete-btn inline-block px-2 py-1 text-sm rounded bg-red-600 text-white" data-url="${deleteUrl}" data-id="${i.id_tipo_analise}">Excluir</button>
        `
      ];
    });

    dtInstance = window.jQuery(tableRef.value).DataTable({
      data: dataRows,
      columns: [
        { title: 'Veículo' },
        { title: 'Fator Emissão (tkm)' },
        { title: 'Fator Consumo (tkm)' },
        { title: 'Óleo Diesel CO₂' },
        { title: 'Óleo Diesel CH₄' },
        { title: 'Óleo Diesel N₂O' },
        { title: 'Biodiesel CO₂' },
        { title: 'Biodiesel CH₄' },
        { title: 'Biodiesel N₂O' },
        { title: 'Fator Emissão (km)' },
        { title: 'Fator Consumo (km)' },
        { title: 'Carga Média (t)' },
        { title: 'Ações', orderable: false, searchable: false }
      ],
      dom: 'Bfrtip',
      buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
      responsive: true,
      pageLength: 10,
      language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json' },
    });

    window.jQuery(tableRef.value).on('click', '.edit-btn', function () {
      const url = window.jQuery(this).data('url');
      if (!url) return;
      router.get(url);
    });

    window.jQuery(tableRef.value).on('click', '.delete-btn', function () {
      const url = window.jQuery(this).data('url');
      const id = window.jQuery(this).data('id');
      openDeleteModal(id, url);
    });

  } catch (err) {
    console.error('Erro carregando DataTables:', err);
    toast.message = 'Erro ao carregar DataTables.';
    toast.show = true;
    setTimeout(() => (toast.show = false), 3000);
  }
});

onBeforeUnmount(() => {
  if (dtInstance) {
    try { window.jQuery(tableRef.value).off('click', '.edit-btn'); window.jQuery(tableRef.value).off('click', '.delete-btn'); } catch (e) { }
    dtInstance.destroy(true);
    dtInstance = null;
  }
});
</script>

<template>

  <Head title="Análises de Tipos de Caminhões" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Análises de Tipos de Caminhões</h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
              <div>
                <h3 class="text-lg font-semibold text-gray-900">Lista de Análises</h3>
                <p class="text-sm text-gray-500 hidden md:inline">Dados para cálculo de upstream (3) e downstream (3)
                </p>
              </div>

              <Link :href="route('tipos_caminhoes_analises.create')"
                class="inline-block px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
              Nova Análise
              </Link>
            </div>

            <div class="mt-6 overflow-auto">
              <table ref="tableRef" class="min-w-full stripe hover" style="width:100%"></table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="modal.show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white p-6 rounded shadow-lg w-80">
        <h3 class="text-lg font-semibold mb-4">Confirmação</h3>
        <p class="mb-4">Deseja realmente excluir este registro?</p>
        <div class="flex justify-end gap-2">
          <button @click="modal.show = false" class="px-3 py-1 rounded border">Cancelar</button>
          <button @click="deleteItem" class="px-3 py-1 rounded bg-red-500 text-white">Excluir</button>
        </div>
      </div>
    </div>

    <div v-if="toast.show" class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow-lg z-50">
      {{ toast.message }}
    </div>
  </AuthenticatedLayout>
</template>
