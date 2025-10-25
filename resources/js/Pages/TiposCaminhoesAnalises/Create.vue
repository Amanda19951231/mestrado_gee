<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import { ref, watchEffect } from 'vue'

const props = defineProps({
  registro: { type: Object, default: null },
  veiculos: { type: Array, default: () => [] },
  method: { type: String, default: 'post' },
  actionUrl: { type: String, default: '/tipos_caminhoes_analises' },
  errors: { type: Object, default: () => ({}) }
})

// Campos do formulário
const idVeiculo = ref(null)
const fatorEmissaoDefraTkm = ref('')
const fatorConsumoLitroTkm = ref('')
const oleoDieselCo2 = ref('')
const oleoDieselCh4 = ref('')
const oleoDieselN2o = ref('')
const biodieselCo2 = ref('')
const biodieselCh4 = ref('')
const biodieselN2o = ref('')
const fatorEmissaoDefraKm = ref('')
const fatorConsumoLitroKm = ref('')
const cargaMediaT = ref('')

// Preenche os campos se for edição
watchEffect(() => {
  if (props.registro) {
    idVeiculo.value = props.registro.id_veiculo ?? null
    fatorEmissaoDefraTkm.value = props.registro.fator_emissao_defra_tkm ?? ''
    fatorConsumoLitroTkm.value = props.registro.fator_consumo_litro_tkm ?? ''
    oleoDieselCo2.value = props.registro.oleo_diesel_co2 ?? ''
    oleoDieselCh4.value = props.registro.oleo_diesel_ch4 ?? ''
    oleoDieselN2o.value = props.registro.oleo_diesel_n2o ?? ''
    biodieselCo2.value = props.registro.biodiesel_co2 ?? ''
    biodieselCh4.value = props.registro.biodiesel_ch4 ?? ''
    biodieselN2o.value = props.registro.biodiesel_n2o ?? ''
    fatorEmissaoDefraKm.value = props.registro.fator_emissao_defra_km ?? ''
    fatorConsumoLitroKm.value = props.registro.fator_consumo_litro_km ?? ''
    cargaMediaT.value = props.registro.carga_media_t ?? ''
  }
})

const buildPayload = () => ({
  id_veiculo: idVeiculo.value,
  fator_emissao_defra_tkm: fatorEmissaoDefraTkm.value,
  fator_consumo_litro_tkm: fatorConsumoLitroTkm.value,
  oleo_diesel_co2: oleoDieselCo2.value,
  oleo_diesel_ch4: oleoDieselCh4.value,
  oleo_diesel_n2o: oleoDieselN2o.value,
  biodiesel_co2: biodieselCo2.value,
  biodiesel_ch4: biodieselCh4.value,
  biodiesel_n2o: biodieselN2o.value,
  fator_emissao_defra_km: fatorEmissaoDefraKm.value,
  fator_consumo_litro_km: fatorConsumoLitroKm.value,
  carga_media_t: cargaMediaT.value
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

  <Head :title="props.registro ? `Editar Análise — ${props.registro.id_tipo_analise}` : 'Cadastrar Análise'" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ props.registro ? 'Editar Análise de Caminhão' : 'Cadastrar Análise de Caminhão' }}
      </h2>
    </template>

    <div class="py-8">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-md rounded-2xl p-6">
          <form @submit.prevent="submit" class="space-y-4">

            <!-- Dropdown Veículo -->
            <div>
              <label class="block text-gray-700 text-sm font-bold mb-1">Veículo</label>
              <select v-model="idVeiculo" class="w-full border rounded-lg px-3 py-2">
                <option value="" disabled>Selecione um veículo</option>
                <option v-for="v in props.veiculos" :key="v.id_tipo_caminhao" :value="v.id_tipo_caminhao">
                  {{ v.nome }}
                </option>
              </select>
              <div v-if="errors.id_veiculo" class="text-red-500 text-sm mt-1">{{ errors.id_veiculo }}</div>
            </div>

            <!-- Campos de decimal -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label>Fator Emissão DEFRA (tkm)</label>
                <input v-model="fatorEmissaoDefraTkm" type="number" step="0.00001"
                  class="w-full border rounded-lg px-2 py-1" />
                <div v-if="errors.fator_emissao_defra_tkm" class="text-red-500 text-sm">{{
                  errors.fator_emissao_defra_tkm }}
                </div>
              </div>
              <div>
                <label>Fator Consumo Litro (tkm)</label>
                <input v-model="fatorConsumoLitroTkm" type="number" step="0.00001"
                  class="w-full border rounded-lg px-2 py-1" />
                <div v-if="errors.fator_consumo_litro_tkm" class="text-red-500 text-sm">{{
                  errors.fator_consumo_litro_tkm }}
                </div>
              </div>

              <div>
                <label>Óleo Diesel CO₂</label>
                <input v-model="oleoDieselCo2" type="number" step="0.000001"
                  class="w-full border rounded-lg px-2 py-1" />
                <div v-if="errors.oleo_diesel_co2" class="text-red-500 text-sm">{{ errors.oleo_diesel_co2 }}</div>
              </div>
              <div>
                <label>Óleo Diesel CH₄</label>
                <input v-model="oleoDieselCh4" type="number" step="0.00000001"
                  class="w-full border rounded-lg px-2 py-1" />
                <div v-if="errors.oleo_diesel_ch4" class="text-red-500 text-sm">{{ errors.oleo_diesel_ch4 }}</div>
              </div>

              <div>
                <label>Óleo Diesel N₂O</label>
                <input v-model="oleoDieselN2o" type="number" step="0.00000001"
                  class="w-full border rounded-lg px-2 py-1" />
                <div v-if="errors.oleo_diesel_n2o" class="text-red-500 text-sm">{{ errors.oleo_diesel_n2o }}</div>
              </div>
              <div>
                <label>Biodiesel CO₂</label>
                <input v-model="biodieselCo2" type="number" step="0.000001"
                  class="w-full border rounded-lg px-2 py-1" />
                <div v-if="errors.biodiesel_co2" class="text-red-500 text-sm">{{ errors.biodiesel_co2 }}</div>
              </div>

              <div>
                <label>Biodiesel CH₄</label>
                <input v-model="biodieselCh4" type="number" step="0.00000001"
                  class="w-full border rounded-lg px-2 py-1" />
                <div v-if="errors.biodiesel_ch4" class="text-red-500 text-sm">{{ errors.biodiesel_ch4 }}</div>
              </div>
              <div>
                <label>Biodiesel N₂O</label>
                <input v-model="biodieselN2o" type="number" step="0.00000001"
                  class="w-full border rounded-lg px-2 py-1" />
                <div v-if="errors.biodiesel_n2o" class="text-red-500 text-sm">{{ errors.biodiesel_n2o }}</div>
              </div>

              <div>
                <label>Fator Emissão DEFRA (km)</label>
                <input v-model="fatorEmissaoDefraKm" type="number" step="0.00001"
                  class="w-full border rounded-lg px-2 py-1" />
                <div v-if="errors.fator_emissao_defra_km" class="text-red-500 text-sm">{{ errors.fator_emissao_defra_km
                  }}
                </div>
              </div>
              <div>
                <label>Fator Consumo Litro (km)</label>
                <input v-model="fatorConsumoLitroKm" type="number" step="0.00001"
                  class="w-full border rounded-lg px-2 py-1" />
                <div v-if="errors.fator_consumo_litro_km" class="text-red-500 text-sm">{{ errors.fator_consumo_litro_km
                  }}
                </div>
              </div>

              <div class="col-span-2">
                <label>Carga Média (t)</label>
                <input v-model="cargaMediaT" type="number" step="0.01" class="w-full border rounded-lg px-2 py-1" />
                <div v-if="errors.carga_media_t" class="text-red-500 text-sm">{{ errors.carga_media_t }}</div>
              </div>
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
