<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, reactive, onMounted, onBeforeUnmount } from 'vue'

const props = defineProps({
  potencialGases: { type: Array, default: () => [] },
  success: { type: String, default: '' }
})

const tableRef = ref(null)
let dtInstance = null

const modal = reactive({ show: false, idToDelete: null })
const toast = reactive({ show: false, message: '' })

function loadCss(href) {
  if (document.querySelector(`link[href="${href}"]`)) return
  const l = document.createElement('link')
  l.rel = 'stylesheet'
  l.href = href
  document.head.appendChild(l)
}

function loadScript(src) {
  return new Promise((res, rej) => {
    if (document.querySelector(`script[src="${src}"]`)) return res()
    const s = document.createElement('script')
    s.src = src
    s.async = false
    s.onload = res
    s.onerror = rej
    document.head.appendChild(s)
  })
}

function confirmDelete(id) {
  modal.idToDelete = id
  modal.show = true
}

function deleteItem() {
  router.delete(route('potencial_gases.destroy', modal.idToDelete), {
    onSuccess: () => {
      router.visit(route('potencial_gases'), { preserveState: false })
      toast.message = 'Registro excluído com sucesso!'
      toast.show = true
      modal.show = false
      setTimeout(() => (toast.show = false), 3000)
    },
    onError: () => {
      toast.message = 'Erro ao excluir registro.'
      toast.show = true
      modal.show = false
      setTimeout(() => (toast.show = false), 3000)
    }
  })
}

function editItem(id) {
  router.get(route('potencial_gases.edit', id))
}

onMounted(async () => {
  if (props.success) {
    toast.message = props.success
    toast.show = true
    setTimeout(() => (toast.show = false), 3000)
  }

  loadCss('https://cdn.jsdelivr.net/npm/datatables.net-dt@1.13.6/css/jquery.dataTables.min.css')
  loadCss('https://cdn.jsdelivr.net/npm/datatables.net-buttons-dt@2.4.1/css/buttons.dataTables.min.css')

  try {
    if (!window.jQuery) await loadScript('https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js')
    await loadScript('https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js')
    await loadScript('https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/dataTables.buttons.min.js')
    await loadScript('https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js')
    await loadScript('https://cdn.jsdelivr.net/npm/pdfmake@0.2.7/build/pdfmake.min.js')
    await loadScript('https://cdn.jsdelivr.net/npm/pdfmake@0.2.7/build/vfs_fonts.js')
    await loadScript('https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/buttons.html5.min.js')
    await loadScript('https://cdn.jsdelivr.net/npm/datatables.net-buttons@2.4.1/js/buttons.print.min.js')

    const dataRows = props.potencialGases.map(i => [
      i.gas ?? '',
      i.sigla ?? '',
      i.tipo ?? '',
      i.gwp ?? '',
      i.referencial ?? '',
      `
        <button onclick="window.editItem(${i.id_potencial_gas})"
          class="px-2 py-1 text-sm rounded bg-blue-600 text-white mr-1">
          Editar
        </button>
        <button onclick="window.confirmDelete(${i.id_potencial_gas})"
          class="px-2 py-1 text-sm rounded bg-red-600 text-white">
          Excluir
        </button>
      `
    ])

    window.confirmDelete = confirmDelete
    window.editItem = editItem

    dtInstance = window.jQuery(tableRef.value).DataTable({
      data: dataRows,
      columns: [
        { title: 'Gás' },
        { title: 'Sigla' },
        { title: 'Tipo' },
        { title: 'GWP' },
        { title: 'Referencial' },
        { title: 'Ações', orderable: false, searchable: false }
      ],
      dom: 'Bfrtip',
      buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
      pageLength: 10,
      language: {
        url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
      }
    })
  } catch (e) {
    console.error(e)
    toast.message = 'Erro ao carregar DataTables.'
    toast.show = true
    setTimeout(() => (toast.show = false), 3000)
  }
})

onBeforeUnmount(() => {
  if (dtInstance) {
    dtInstance.destroy(true)
    dtInstance = null
  }
})
</script>


<template>

  <Head title="POTENCIAL DE GASES DE EFEITO ESTUFA" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        POTENCIAL DE GASES DE EFEITO ESTUFA
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
          <div class="p-6">
            <div class="flex justify-between items-center">
              <p>
                Esta seção apresenta uma tabela detalhada dos principais gases de efeito estufa
                (GEE) controlados pelo Protocolo de Quioto, juntamente com seus respectivos
                potenciais de aquecimento global (GWP) e referenciais técnicos.:
              </p>

              <Link :href="route('potencial_gases.create')"
                class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
                Novo
              </Link>
            </div>

            <div class="mt-6 overflow-auto">
              <table ref="tableRef" class="min-w-full stripe hover" style="width:100%"></table>
            </div>

          </div>
          <div class="mt-6 space-y-4 text-sm text-gray-700 leading-relaxed">
            <p>
              Esta seção apresenta uma tabela detalhada dos principais gases de efeito estufa
              (GEE) controlados pelo Protocolo de Quioto, juntamente com seus respectivos
              potenciais de aquecimento global (GWP) e referenciais técnicos.:
            </p>

            <p>
              SISTEMA:
            </p>

            <p>
              A tabela acima apresenta o potencial de aquecimento global (GWP) dos principais
              gases de efeito estufa cadastrados no sistema. Esses valores permitem comparar
              o impacto climático relativo de cada gás em um período de referência padrão.
            </p>

            <p>
              As informações exibidas são utilizadas como base para cálculos ambientais,
              inventários de emissões e relatórios técnicos, garantindo consistência e
              confiabilidade nas análises realizadas.
            </p>

            <p>
              Os dados de GWP e seus referenciais são fundamentados em fontes técnicas
              reconhecidas, como relatórios do IPCC e normas ambientais vigentes, podendo
              ser atualizados conforme novas publicações científicas.
            </p>

            <p>
              Utilizado em:
            </p>

            <p>
              - ESCOPO 3 - Emissões indiretas de GEE (uso de produtos que contenham gases controlados pelo Protocolo de
              Quioto) = VIAGENS A TRABALHO NO MODO AÉREO NA PARTE CIVIL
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
