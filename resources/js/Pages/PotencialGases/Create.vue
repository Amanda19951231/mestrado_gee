<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'

const props = defineProps({
  registro: { type: Object, default: null }, // objeto para edit (pode ser null)
  method: { type: String, default: 'post' }, // 'post' ou 'put'
  actionUrl: { type: String, required: true } // onde enviar
})

// campos do formulário (mesmos nomes do DB onde aplicável)
const id_potencial_gas = ref(props.registro?.id_potencial_gas ?? '')
const gas = ref(props.registro?.gas ?? '')
const sigla = ref(props.registro?.sigla ?? '')
const tipo = ref(props.registro?.tipo ?? '')
const gwp = ref(props.registro?.gwp ?? '')
const referencial = ref(props.registro?.referencial ?? '')

// atualiza se props.registro mudar (editar)
watch(
  () => props.registro,
  (newVal) => {
    if (newVal) {
      id_potencial_gas.value = newVal.id_potencial_gas ?? ''
      gas.value = newVal.gas ?? ''
      sigla.value = newVal.sigla ?? ''
      tipo.value = newVal.tipo ?? ''
      gwp.value = newVal.gwp ?? ''
      referencial.value = newVal.referencial ?? ''
    } else {
      resetForm()
    }
  }
)

// submit
function submitForm() {
  const payload = {
    // id normalmente não é mandado em create, mas não faz mal enviar null
    id_potencial_gas: id_potencial_gas.value ? Number(id_potencial_gas.value) : null,
    gas: gas.value,
    sigla: sigla.value,
    tipo: tipo.value,
    // tenta converter para número; backend deve aceitar string também, mas fica mais limpo
    gwp: gwp.value === '' || gwp.value === null ? null : Number(gwp.value),
    referencial: referencial.value
  }

  if (props.method === 'post') {
    router.post(props.actionUrl, payload, {
      onSuccess: () => resetForm(),
      onError: (errors) => console.error(errors)
    })
  } else {
    router.put(props.actionUrl, payload, {
      onSuccess: () => resetForm(),
      onError: (errors) => console.error(errors)
    })
  }
}

function resetForm() {
  id_potencial_gas.value = ''
  gas.value = ''
  sigla.value = ''
  tipo.value = ''
  gwp.value = ''
  referencial.value = ''
}
</script>

<template>
  <Head :title="props.registro ? 'Editar registro de potencial de gás' : 'Novo registro de potencial de gás - GEE'" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ props.registro ? 'Editar registro de potencial de gás' : 'Novo registro de potencial de gás - GEE' }}
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
          <form @submit.prevent="submitForm" class="space-y-4">
            <div>
              <label class="block mb-1">Gás</label>
              <input v-model="gas" type="text" class="w-full border rounded px-3 py-2" required />
            </div>

            <div>
              <label class="block mb-1">Sigla</label>
              <input v-model="sigla" type="text" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label class="block mb-1">Tipo</label>
              <input v-model="tipo" type="text" class="w-full border rounded px-3 py-2" />
              <!-- se quiser, trocar por select com opções fixas -->
            </div>

            <div>
              <label class="block mb-1">GWP (Global Warming Potential)</label>
              <input v-model="gwp" type="number" step="0.0001" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label class="block mb-1">Referencial / Fonte</label>
              <input v-model="referencial" type="text" class="w-full border rounded px-3 py-2" />
            </div>

            <div class="pt-4">
              <button
                type="submit"
                class="w-full bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700 transition"
              >
                {{ props.registro ? 'Atualizar' : 'Cadastrar' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
