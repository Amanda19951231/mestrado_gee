<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
  registro: { type: Object, default: null }, // edição
  method: { type: String, default: 'post' },
  actionUrl: { type: String, required: true },
  tipo: { type: String, default: 'civil' } // 👈 ESSENCIAL
});

// campos conforme fillable
const descricao = ref(props.registro?.descricao ?? '');
const acrescimo_percentual = ref(props.registro?.acrescimo_percentual ?? '');
const fator_emissao_co2 = ref(props.registro?.fator_emissao_co2 ?? '');
const fator_emissao_ch4 = ref(props.registro?.fator_emissao_ch4 ?? '');
const fator_emissao_n2o = ref(props.registro?.fator_emissao_n2o ?? '');

// sincroniza ao editar
watch(() => props.registro, (val) => {
  if (!val) return resetForm();

  descricao.value = val.descricao ?? '';
  acrescimo_percentual.value = val.acrescimo_percentual ?? '';
  fator_emissao_co2.value = val.fator_emissao_co2 ?? '';
  fator_emissao_ch4.value = val.fator_emissao_ch4 ?? '';
  fator_emissao_n2o.value = val.fator_emissao_n2o ?? '';
});

// submit
function submitForm() {
  const payload = {
    descricao: descricao.value,
    tipo: props.tipo, // 👈 ESSENCIAL
    acrescimo_percentual: acrescimo_percentual.value,
    fator_emissao_co2: fator_emissao_co2.value,
    fator_emissao_ch4: fator_emissao_ch4.value,
    fator_emissao_n2o: fator_emissao_n2o.value,
  };

  if (props.method === 'post') {
    router.post(props.actionUrl, payload);
  } else {
    router.put(props.actionUrl, payload);
  }
}

function resetForm() {
  descricao.value = '';
  acrescimo_percentual.value = '';
  fator_emissao_co2.value = '';
  fator_emissao_ch4.value = '';
  fator_emissao_n2o.value = '';
}
</script>

<template>
  <Head :title="props.registro ? 'Editar fator de avião' : 'Novo fator de avião'" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ props.registro ? 'Editar fator de avião' : 'Novo fator de avião' }}
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
          <form @submit.prevent="submitForm" class="space-y-4">
            <input type="hidden" :value="props.tipo"/>
            <div>
              <label class="block mb-1">Descrição</label>
              <input v-model="descricao" type="text" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label class="block mb-1">Acréscimo percentual (%)</label>
              <input v-model="acrescimo_percentual" type="number" step="0.01"
                     class="w-full border rounded px-3 py-2" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block mb-1">Fator de emissão - CO₂</label>
                <input v-model="fator_emissao_co2" type="number" step="0.0000001"
                       class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block mb-1">Fator de emissão - CH₄</label>
                <input v-model="fator_emissao_ch4" type="number" step="0.0000001"
                       class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block mb-1">Fator de emissão - N₂O</label>
                <input v-model="fator_emissao_n2o" type="number" step="0.0000001"
                       class="w-full border rounded px-3 py-2" />
              </div>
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
