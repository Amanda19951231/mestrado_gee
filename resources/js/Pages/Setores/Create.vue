<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';

const props = defineProps({
  setor: Object | null,
});

// Formulário com Inertia
const form = useForm({
  nomeSetor: props.setor ? (props.setor.nome ?? props.setor.setor ?? '') : '',
});

// Detecta se é edição
const isEdit = ref(!!props.setor);

// Suporta tanto id_setor quanto id
const setorId = computed(() => props.setor ? (props.setor.id_setor ?? props.setor.id ?? null) : null);

// Atualiza o formulário se props.setor mudar (navegação SPA)
watch(
  () => props.setor,
  (newSetor) => {
    if (newSetor) {
      form.nomeSetor = newSetor.setor ?? newSetor.setor ?? '';
      isEdit.value = true;
    } else {
      form.reset();
      isEdit.value = false;
    }
  }
);

function submitForm() {
  // escolhe a rota certa conforme modo
  const action = isEdit.value
    ? form.put(route('setores.update', setorId.value))
    : form.post(route('setores.store'));

  action
    .then(() => {
      // o backend pode redirecionar com Inertia; mas mantemos esse feedback rápido
      // se preferir remoção do alert, troca por toast no layout.
      alert(isEdit.value ? 'Setor atualizado!' : 'Setor cadastrado!');
      if (!isEdit.value) form.reset();
    })
    .catch(() => {
      // erros já aparecem em form.errors automaticamente
      console.log('Erro ao enviar, confira form.errors', form.errors);
    });
}
</script>

<template>
  <Head :title="isEdit ? 'Editar Setor' : 'Novo Setor'" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ isEdit ? 'Editar setor' : 'Novo setor' }}
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
          <form @submit.prevent="submitForm" class="space-y-4">
            <!-- Nome do Setor -->
            <div>
              <label class="block text-gray-700 font-medium mb-1">Nome do setor</label>
              <input
                v-model="form.nomeSetor"
                type="text"
                placeholder="Ex: Produção"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
              />
              <span v-if="form.errors.nomeSetor" class="text-red-500 text-sm">
                {{ form.errors.nomeSetor }}
              </span>
            </div>

            <!-- Botão de Submit -->
            <div class="pt-4">
              <button
                type="submit"
                :disabled="form.processing"
                class="w-full bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700 transition disabled:opacity-50"
              >
                <span v-if="form.processing">{{ isEdit ? 'Atualizando...' : 'Cadastrando...' }}</span>
                <span v-else>{{ isEdit ? 'Atualizar' : 'Cadastrar' }}</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
