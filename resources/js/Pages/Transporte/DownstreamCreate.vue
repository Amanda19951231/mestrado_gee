<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
  veiculos: Array,
  registro: { type: Object, default: null }, // se vier null, é create
  method: { type: String, default: 'post' }, // 'post' para create, 'put' para update
  actionUrl: { type: String } // rota para post ou put
});

// helper para garantir formato YYYY-MM-DD (compatível com <input type="date">)
const formatDate = (d) => {
  if (!d) return '';
  if (typeof d === 'string') return d.slice(0, 10); // '2025-10-22T...' -> '2025-10-22'
  try { return new Date(d).toISOString().slice(0, 10); } catch { return ''; }
};

// Campos do formulário
const frotaRegistro = ref(props.registro?.frota ?? '');
const frotaDescricao = ref(props.registro?.descricao ?? '');
const tipoVeiculo = ref(props.registro?.id_veiculo ?? '');
const distancia = ref(props.registro?.distancia ?? '');
const carga = ref(props.registro?.carga ?? '');
const dataTransporte = ref(formatDate(props.registro?.data ?? props.registro?.data_transporte)); // nome flexível

// Atualiza campos se props.registro mudar (edit)
watch(() => props.registro, (newVal) => {
  if (newVal) {
    frotaRegistro.value = newVal.frota ?? '';
    frotaDescricao.value = newVal.descricao ?? '';
    tipoVeiculo.value = newVal.id_veiculo ?? '';
    distancia.value = newVal.distancia ?? '';
    carga.value = newVal.carga ?? '';
    // tenta preencher data de forma segura (pode vir como 'data' ou 'data_transporte')
    dataTransporte.value = formatDate(newVal.data ?? newVal.data_transporte);
  }
});

function submitForm() {
  const payload = {
    frotaRegistro: frotaRegistro.value,
    frotaDescricao: frotaDescricao.value,
    tipoVeiculo: tipoVeiculo.value,
    distancia: distancia.value,
    carga: carga.value,
    data: dataTransporte.value // ajuste a chave se o backend esperar outro nome (ex: data_transporte)
  };

  if (props.method === 'post') {
    router.post(props.actionUrl, payload);
  } else {
    router.put(props.actionUrl, payload);
  }
}
</script>

<template>
  <Head :title="props.registro ? 'Editar Transporte' : 'Novo Transporte'" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ props.registro ? 'Editar Transporte - Downstream' : 'Novo Transporte - Downstream' }}
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
          <form @submit.prevent="submitForm" class="space-y-4">
            <div>
              <label>Data</label>
              <!-- v-model ligado à variável real -->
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
                <option v-for="tipo in props.veiculos" :key="tipo.id_lista" :value="tipo.id_tipo_caminhao">{{ tipo.nome }}</option>
              </select>
            </div>

            <div>
              <label>Distância (km)</label>
              <input v-model="distancia" type="number" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label>Carga (t)</label>
              <input v-model="carga" type="number" class="w-full border rounded px-3 py-2" />
            </div>

            <div class="pt-4">
              <button type="submit" class="w-full bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700 transition">
                {{ props.registro ? 'Atualizar' : 'Cadastrar' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
