<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import { ref, reactive, watchEffect } from 'vue'

/* declara os props que o Inertia manda (defina no controller: registro, method, actionUrl) */
const props = defineProps({
  registro: { type: Object, default: null },
  method: { type: String, default: 'post' },
  actionUrl: { type: String, default: '/combustiveis' },
  errors: { type: Object, default: () => ({}) }
})

/* Campos simples */
const ano = ref('')
const parametro = ref('')
const unidade = ref('')
const media_anual = ref('')

/* Objeto reativo para os meses */
const meses = reactive({
  jan: '',
  fev: '',
  mar: '',
  abr: '',
  mai: '',
  jun: '',
  jul: '',
  ago: '',
  set: '',
  out: '',
  nov: '',
  dez: ''
})

/* Se o backend enviar `registro`, popula os campos automaticamente.
   watchEffect garante que, mesmo que `registro` chegue depois (async), os campos serão preenchidos. */
watchEffect(() => {
  const r = props.registro
  if (!r) return

  ano.value = r.ano ?? ''
  parametro.value = r.parametro ?? ''
  unidade.value = r.unidade ?? ''
  media_anual.value = r.media_anual ?? ''

  Object.assign(meses, {
    jan: r.jan ?? '',
    fev: r.fev ?? '',
    mar: r.mar ?? '',
    abr: r.abr ?? '',
    mai: r.mai ?? '',
    jun: r.jun ?? '',
    jul: r.jul ?? '',
    ago: r.ago ?? '',
    set: r.set ?? '',
    out: r.out ?? '',
    nov: r.nov ?? '',
    dez: r.dez ?? ''
  })
})

/* monta payload para envio */
const buildPayload = () => ({
  ano: ano.value,
  parametro: parametro.value,
  unidade: unidade.value,
  jan: meses.jan,
  fev: meses.fev,
  mar: meses.mar,
  abr: meses.abr,
  mai: meses.mai,
  jun: meses.jun,
  jul: meses.jul,
  ago: meses.ago,
  set: meses.set,
  out: meses.out,
  nov: meses.nov,
  dez: meses.dez,
  media_anual: media_anual.value
})

/* Envia usando method/actionUrl vindos do backend (seguro e sem strings hardcoded) */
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
  <Head :title="props.registro ? `Editar Variável — ${props.registro.ano ?? ''}` : 'Cadastrar Variável de Energia e Combustível'" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ props.registro ? 'Editar Variável de Energia e Combustível' : 'Cadastrar Variável de Energia e Combustível' }}
      </h2>
    </template>

    <div class="py-8">
      <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-md rounded-2xl p-6">
          <form @submit.prevent="submit" class="space-y-4">
            <div class="grid grid-cols-3 gap-4">
              <div>
                <label class="block text-gray-700 text-sm font-bold mb-1">Ano</label>
                <input v-model="ano" type="text" class="w-full border rounded-lg px-3 py-2" placeholder="2006, 2006e..." />
              </div>

              <div>
                <label class="block text-gray-700 text-sm font-bold mb-1">Parâmetro</label>
                <select v-model="parametro" class="w-full border rounded-lg px-3 py-2">
                  <option value="" disabled>Selecione um parâmetro</option>
                  <option value="FE do SIN">FE do SIN</option>
                  <option value="% etanol na gasolina">% etanol na gasolina</option>
                  <option value="% biodiesel no diesel">% biodiesel no diesel</option>
                </select>
              </div>

              <div>
                <label class="block text-gray-700 text-sm font-bold mb-1">Unidade</label>
                <input v-model="unidade" type="text" class="w-full border rounded-lg px-3 py-2" placeholder="tCO2/MWh, %" />
              </div>
            </div>

            <hr class="my-4" />

            <h3 class="text-lg font-semibold text-gray-800">Valores Mensais</h3>
            <div class="grid grid-cols-6 gap-4">
              <div v-for="(mes, index) in ['jan','fev','mar','abr','mai','jun','jul','ago','set','out','nov','dez']" :key="index">
                <label class="block text-gray-700 text-sm font-bold mb-1 capitalize">{{ mes }}</label>
                <input v-model="meses[mes]" type="number" step="0.0001" class="w-full border rounded-lg px-3 py-2" />
              </div>
            </div>

            <div>
              <label class="block text-gray-700 text-sm font-bold mb-1">Média Anual</label>
              <input v-model="media_anual" type="number" step="0.0001" class="w-full border rounded-lg px-3 py-2" />
            </div>

            <div class="flex justify-end mt-6">
              <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition-all">Salvar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
