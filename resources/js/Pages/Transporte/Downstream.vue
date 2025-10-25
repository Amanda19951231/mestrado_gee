<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, reactive, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
  items: Array,
  success: String
});

const tableRef = ref(null);
let dtInstance = null;

// Modal reactive state
const modal = reactive({
  show: false,
  idToDelete: null
});

// Toast reactive state
const toast = reactive({
  show: false,
  message: ''
});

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
  router.delete(route('downstream.destroy', modal.idToDelete), {
    preserveState: true,
    onSuccess: () => {
      toast.message = 'Registro excluído com sucesso!';
      toast.show = true;
      modal.show = false;
      setTimeout(() => toast.show = false, 3000);
    }
  });
}

function editItem(id) {
  router.get(route('downstream.edit', id));
}

onMounted(async () => {
  if (props.success) {
    toast.message = props.success;
    toast.show = true;
    setTimeout(() => toast.show = false, 3000);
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

    const dataRows = (props.items || []).map(i => [
      i.data ?? '',
      i.frota ?? '',
      i.descricao ?? '',
      i.nome_veiculo ?? '',
      i.distancia ?? '',
      i.carga ?? '',
      `
        <button onclick="window.editItem(${i.id_transporte})" class="bg-blue-500 text-white px-2 py-1 rounded mr-1">Editar</button>
        <button onclick="window.confirmDelete(${i.id_transporte})" class="bg-red-500 text-white px-2 py-1 rounded">Excluir</button>
      `
    ]);

    window.confirmDelete = confirmDelete;
    window.editItem = editItem;

    dtInstance = window.jQuery(tableRef.value).DataTable({
      data: dataRows,
      columns: [
        { title: 'Data' },
        { title: 'Frota' },
        { title: 'Descrição' },
        { title: 'Tipo' },
        { title: 'Distância (km)' },
        { title: 'Carga (t)' },
        { title: 'Ações', orderable: false, searchable: false }
      ],
      dom: 'Bfrtip',
      buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
      responsive: true,
      pageLength: 10,
      language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json' },
    });

  } catch (err) {
    console.error('Erro carregando DataTables:', err);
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
  <Head title="ESCOPO 3 - DOWNSTREAM" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        ESCOPO 3 - DOWNSTREAM
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
              <h3 class="text-lg font-semibold text-gray-900"></h3>
              <Link :href="route('downstream.create')" class="inline-block px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 shadow-sm">
                Novo
              </Link>
            </div>

            <div class="mt-6 overflow-auto">
              <table ref="tableRef" class="min-w-full stripe hover" style="width:100%"></table>
            </div>

          </div>
        </div>
      </div>
    </div>

    <!-- Modal de confirmação -->
    <div v-if="modal.show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white p-6 rounded shadow-lg w-80">
        <h3 class="text-lg font-semibold mb-4">Confirmação</h3>
        <p class="mb-4">Deseja realmente excluir este registro?</p>
        <div class="flex justify-end gap-2">
          <button @click="modal.show=false" class="px-3 py-1 rounded border">Cancelar</button>
          <button @click="deleteItem" class="px-3 py-1 rounded bg-red-500 text-white">Excluir</button>
        </div>
      </div>
    </div>

    <!-- Toast -->
    <div v-if="toast.show" class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow-lg z-50">
      {{ toast.message }}
    </div>

  </AuthenticatedLayout>
</template>
