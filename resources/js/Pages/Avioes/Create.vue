<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
  avioes: { type: Array, default: () => [] },   // enviado pelo controller: 'avioes'
  setores: { type: Array, default: () => [] },  // enviado pelo controller: 'setores'
  registro: { type: Object, default: null },    // objeto para edit
  method: { type: String, default: 'post' },
  actionUrl: { type: String, required: true }
});

// campos do formulário (mesmos nomes do DB onde aplicável)
const id_aviao = ref(props.registro?.id_aviao ?? '');
const id_setor = ref(props.registro?.id_setor ?? '');
const registroField = ref(props.registro?.registro ?? '');
const descricao = ref(props.registro?.descricao ?? '');
const n_passageiro = ref(props.registro?.n_passageiro ?? '');
const km = ref(props.registro?.km ?? '');
const dataTransporte = ref(props.registro?.data ?? '');

// atualiza se props.registro mudar (editar)
watch(() => props.registro, (newVal) => {
  if (newVal) {
    id_aviao.value = newVal.id_aviao ?? '';
    id_setor.value = newVal.id_setor ?? '';
    registroField.value = newVal.registro ?? '';
    descricao.value = newVal.descricao ?? '';
    n_passageiro.value = newVal.n_passageiro ?? '';
    km.value = newVal.km ?? '';
    dataTransporte.value = newVal.data ?? '';
  } else {
    resetForm();
  }
});

// submit
function submitForm() {
  const payload = {
    id_aviao: id_aviao.value ? Number(id_aviao.value) : null,
    id_setor: id_setor.value ? Number(id_setor.value) : null,
    registro: registroField.value,
    descricao: descricao.value,
    n_passageiro: n_passageiro.value,
    km: km.value,
    data: dataTransporte.value
  };

  if (props.method === 'post') {
    router.post(props.actionUrl, payload, {
      onSuccess: () => resetForm(),
      onError: (errors) => console.error(errors)
    });
  } else {
    router.put(props.actionUrl, payload, {
      onSuccess: () => resetForm(),
      onError: (errors) => console.error(errors)
    });
  }
}

function resetForm() {
  id_aviao.value = '';
  id_setor.value = '';
  registroField.value = '';
  descricao.value = '';
  n_passageiro.value = '';
  km.value = '';
  dataTransporte.value = '';
}
</script>

<template>
  <Head :title="props.registro ? 'Editar viagem de voo' : 'Novo cadastro de viagem de voo'" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ props.registro ? 'Editar viagem de voo' : 'Novo cadastro de viagem de voo' }}
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
          <form @submit.prevent="submitForm" class="space-y-4">
            <div>
              <label class="block mb-1">Data do voo</label>
              <input v-model="dataTransporte" type="date" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label class="block mb-1">Setor</label>
              <select v-model="id_setor" class="w-full border rounded px-3 py-2">
                <option value="">Selecione o setor</option>
                <option v-for="setor in props.setores" :key="setor.id_setor" :value="setor.id_setor">
                  {{ setor.setor }}
                </option>
              </select>
            </div>

            <div>
              <label class="block mb-1">Tipo de viagem</label>
              <select v-model="id_aviao" class="w-full border rounded px-3 py-2">
                <option value="">Selecione o tipo</option>
                <option v-for="aviao in props.avioes" :key="aviao.id_aviao" :value="aviao.id_aviao">
                  {{ aviao.descricao }}
                </option>
              </select>
            </div>

            <div>
              <label class="block mb-1">Registro</label>
              <input v-model="registroField" type="text" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label class="block mb-1">Descrição</label>
              <input v-model="descricao" type="text" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label class="block mb-1">Número de passageiros</label>
              <input v-model="n_passageiro" type="number" min="0" class="w-full border rounded px-3 py-2" />
            </div>

            <div>
              <label class="block mb-1">Distância (km)</label>
              <input v-model="km" type="number" min="0" step="0.01" class="w-full border rounded px-3 py-2" />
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
