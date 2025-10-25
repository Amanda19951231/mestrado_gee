<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import { ref, watchEffect } from 'vue'

const props = defineProps({
  registro: { type: Object, default: null },
  method: { type: String, default: 'post' },
  actionUrl: { type: String, default: '/tipos_caminhoes' },
  errors: { type: Object, default: () => ({}) }
})

const nome = ref('')

watchEffect(() => {
  if (props.registro) nome.value = props.registro.nome ?? ''
})

const buildPayload = () => ({
  nome: nome.value
})

const submit = () => {
  const payload = buildPayload()
  const m = (props.method ?? 'post').toLowerCase()
  if (m === 'put' || m === 'patch') {
    router.put(props.actionUrl, payload)
  } else {
    router.post(props.actionUrl, payload)
  }
}
</script>

<template>

  <Head
    :title="props.registro ? `Editar Tipo de Caminhão — ${props.registro.nome ?? ''}` : 'Cadastrar Tipo de Caminhão'" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ props.registro ? 'Editar Tipo de Caminhão' : 'Cadastrar Tipo de Caminhão' }}
      </h2>
    </template>

    <div class="py-8">
      <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-md rounded-2xl p-6">
          <form @submit.prevent="submit" class="space-y-4">
            <div>
              <label class="block text-gray-700 text-sm font-bold mb-1">Nome do Veículo</label>
              <input v-model="nome" type="text" class="w-full border rounded-lg px-3 py-2"
                placeholder="Ex: Caminhão Baú, Carreta, Truck..." />
              <div v-if="errors.nome" class="text-red-500 text-sm mt-1">{{ errors.nome }}</div>
            </div>

            <div class="flex justify-end mt-6">
              <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition-all">
                Salvar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
