<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
  veiculos: Array,
  registro: { type: Object, default: null },
  method: { type: String, default: 'post' },
  actionUrl: { type: String }
});

// Campos do formulário
const frotaRegistro = ref(props.registro?.frota ?? '');
const frotaDescricao = ref(props.registro?.descricao ?? '');
const tipoVeiculo = ref(props.registro?.id_veiculo ?? '');
const distancia = ref(props.registro?.distancia ?? '');
const carga = ref(props.registro?.carga ?? '');
const dataTransporte = ref(props.registro?.data ?? ''); // aqui adiciona a data

// Atualiza campos se registro mudar
watch(() => props.registro, (newVal) => {
  if (newVal) {
    frotaRegistro.value = newVal.frota;
    frotaDescricao.value = newVal.descricao;
    tipoVeiculo.value = newVal.tipo_veiculo;
    distancia.value = newVal.distancia;
    carga.value = newVal.carga;
    dataTransporte.value = newVal.data ?? '';
  }
});

// Submit do formulário
function submitForm() {
  const data = {
    frotaRegistro: frotaRegistro.value,
    frotaDescricao: frotaDescricao.value,
    tipoVeiculo: tipoVeiculo.value,
    distancia: distancia.value,
    carga: carga.value,
    data: dataTransporte.value // envia a data também
  };

  if (props.method === 'post') {
    router.post(props.actionUrl, data, {
      onSuccess: () => resetForm(),
      onError: (errors) => console.error(errors)
    });
  } else {
    router.put(props.actionUrl, data, {
      onSuccess: () => resetForm(),
      onError: (errors) => console.error(errors)
    });
  }
}

// Reset do formulário
function resetForm() {
  frotaRegistro.value = '';
  frotaDescricao.value = '';
  tipoVeiculo.value = '';
  distancia.value = '';
  carga.value = '';
  dataTransporte.value = '';
}
</script>

<template>

  <Head :title="props.registro ? 'Editar Transporte Upstream' : 'Novo Transporte Upstream'" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ props.registro ? 'Editar Transporte - Upstream' : 'Novo Transporte - Upstream' }}
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
          <form @submit.prevent="submitForm" class="space-y-4">
            <div>
              <label>Data</label>
              <input v-model="dataTransporte" type="date" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label>Registro da Frota</label>
              <input v-model="frotaRegistro" type="text" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label>Descrição</label>
              <input v-model="frotaDescricao" type="text" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label>Tipo de Veículo</label>
              <select v-model="tipoVeiculo" class="w-full border rounded px-3 py-2">
                <option value="">Selecione o tipo</option>
                <option v-for="tipo in props.veiculos" :key="tipo.id_lista" :value="tipo.id_tipo_caminhao">
                  {{ tipo.nome }}
                </option>
              </select>
            </div>

            <div>
              <label>Distância (km)</label>
              <input v-model="distancia" type="text" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label>Carga (t)</label>
              <input v-model.number="carga" type="number" step="0.01" min="0" class="w-full border rounded px-3 py-2" />
            </div>

            <div class="pt-4">
              <button type="submit"
                class="w-full bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700 transition">
                {{ props.registro ? 'Atualizar' : 'Cadastrar' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
