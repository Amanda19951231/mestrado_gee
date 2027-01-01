<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

/*
|--------------------------------------------------------------------------
| Props
|--------------------------------------------------------------------------
*/

const props = defineProps({
    registro: {
        type: Object,
        default: null,
    },

    method: {
        type: String,
        default: 'post',
    },

    actionUrl: {
        type: String,
        default: '',
    },

    tipos_combustiveis: {
        type: Array,
        default: () => [],
    },

    equipamentos: {
        type: Array,
        default: () => [],
    },
});

/*
|--------------------------------------------------------------------------
| Formulário
|--------------------------------------------------------------------------
|
| Campos correspondentes ao $fillable do Model:
|
| descricao
| data
| id_combustivel
| registro_fonte
| quantidade
|
*/

const form = useForm({
    data_consumo: props.registro?.data ?? '',

    id_combustivel:
        props.registro?.id_combustivel ?? '',

    registro_fonte:
        props.registro?.registro_fonte ?? '',

    quantidade:
        props.registro?.quantidade ?? '',

    descricao:
        props.registro?.descricao ?? '',
});

/*
|--------------------------------------------------------------------------
| Modo
|--------------------------------------------------------------------------
*/

const modoEdicao = computed(() => {
    return !!props.registro;
});

const titulo = computed(() => {
    return modoEdicao.value
        ? 'Editar registro'
        : 'Novo registro';
});

const subtitulo = computed(() => {
    return modoEdicao.value
        ? 'Atualize os dados do consumo de combustível.'
        : 'Cadastre o consumo de combustível de uma fonte estacionária.';
});

/*
|--------------------------------------------------------------------------
| Combustíveis
|--------------------------------------------------------------------------
|
| Mantém o ID da variável no formulário.
|
*/

const combustiveis = computed(() => {
    return props.tipos_combustiveis
        .map((item) => ({
            id:
                item.id_combustivel ??
                item.id ??
                item.id_variavel,

            nome:
                item.combustivel ??
                item.nome_combustivel ??
                item.nome ??
                '',
        }))
        .filter((item) => item.id && item.nome);
});

/*
|--------------------------------------------------------------------------
| Submit
|--------------------------------------------------------------------------
*/

function submit() {
    const dados = {
        data: form.data_consumo,
        id_combustivel: form.id_combustivel,
        registro_fonte: form.registro_fonte,
        quantidade: form.quantidade,
        descricao: form.descricao,
    };

    if (modoEdicao.value) {
        const id =
            props.registro.id_combustao_estacionaria ??
            props.registro.id;

        form.transform(() => dados).put(
            props.actionUrl ||
                route('combustao_estacionaria.update', id),
            {
                preserveScroll: true,
            }
        );

        return;
    }

    form.transform(() => dados).post(
        props.actionUrl ||
            route('combustao_estacionaria.store'),
        {
            preserveScroll: true,
        }
    );
}

/*
|--------------------------------------------------------------------------
| Cancelar
|--------------------------------------------------------------------------
*/

function cancelar() {
    window.history.back();
}
</script>

<template>
    <Head :title="`${titulo} - Combustão Estacionária`" />

    <AuthenticatedLayout>

        <!-- ========================================================= -->
        <!-- HEADER -->
        <!-- ========================================================= -->

        <template #header>

            <div class="flex flex-col gap-1">

                <h2 class="text-2xl font-bold text-gray-900">
                    {{ titulo }}
                </h2>

                <p class="text-sm text-gray-500">
                    {{ subtitulo }}
                </p>

            </div>

        </template>

        <div class="min-h-screen bg-gray-50">

            <div
                class="mx-auto max-w-5xl px-4 py-6 sm:px-6 lg:px-8"
            >

                <!-- ================================================= -->
                <!-- BANNER -->
                <!-- ================================================= -->

                <div
                    class="relative mb-6 overflow-hidden rounded-2xl bg-gradient-to-r from-orange-600 via-red-500 to-rose-500 p-6 shadow-lg sm:p-8"
                >

                    <div class="relative z-10">

                        <span
                            class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white backdrop-blur-sm"
                        >
                            Escopo 1 · Emissões diretas
                        </span>

                        <div class="mt-4 flex items-center gap-4">

                            <div
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-3xl backdrop-blur-sm"
                            >
                                🔥
                            </div>

                            <div>

                                <h1
                                    class="text-2xl font-bold text-white"
                                >
                                    {{ titulo }}
                                </h1>

                                <p
                                    class="mt-1 text-sm text-orange-50"
                                >
                                    Informe os dados do consumo de combustível.
                                </p>

                            </div>

                        </div>

                    </div>

                    <div
                        class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"
                    ></div>

                    <div
                        class="absolute -bottom-20 right-20 h-52 w-52 rounded-full bg-white/5"
                    ></div>

                    <div
                        class="absolute right-8 top-5 hidden text-7xl opacity-10 lg:block"
                    >
                        🔥
                    </div>

                </div>

                <!-- ================================================= -->
                <!-- FORMULÁRIO -->
                <!-- ================================================= -->

                <form
                    @submit.prevent="submit"
                    class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
                >

                    <!-- Cabeçalho -->

                    <div
                        class="border-b border-gray-100 px-6 py-5"
                    >

                        <h3
                            class="text-lg font-bold text-gray-900"
                        >
                            Dados do consumo
                        </h3>

                        <p
                            class="mt-1 text-sm text-gray-500"
                        >
                            Preencha as informações utilizadas no inventário de GEE.
                        </p>

                    </div>

                    <!-- Campos -->

                    <div
                        class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2"
                    >

                        <!-- ================================================= -->
                        <!-- DATA -->
                        <!-- ================================================= -->

                        <div>

                            <label
                                for="data"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Data
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="data"
                                v-model="form.data_consumo"
                                type="date"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                                :class="{
                                    'border-red-400':
                                        form.errors.data
                                }"
                            />

                            <p
                                v-if="form.errors.data"
                                class="mt-1 text-xs text-red-600"
                            >
                                {{ form.errors.data }}
                            </p>

                        </div>

                        <!-- ================================================= -->
                        <!-- FONTE -->
                        <!-- ================================================= -->

                        <div>

                            <label
                                for="registro_fonte"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Fonte / Equipamento
                                <span class="text-red-500">*</span>
                            </label>

                            <!-- Select se houver equipamentos -->

                            <select
                                v-if="equipamentos.length"
                                id="registro_fonte"
                                v-model="form.registro_fonte"
                                required
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                                :class="{
                                    'border-red-400':
                                        form.errors.registro_fonte
                                }"
                            >

                                <option value="">
                                    Selecione a fonte...
                                </option>

                                <option
                                    v-for="equipamento in equipamentos"
                                    :key="
                                        equipamento.id ??
                                        equipamento.id_equipamento ??
                                        equipamento.nome ??
                                        equipamento.nome_equipamento
                                    "
                                    :value="
                                        equipamento.nome ??
                                        equipamento.nome_equipamento ??
                                        equipamento
                                    "
                                >
                                    {{
                                        equipamento.nome ??
                                        equipamento.nome_equipamento ??
                                        equipamento
                                    }}
                                </option>

                            </select>

                            <!-- Campo manual -->

                            <input
                                v-else
                                id="registro_fonte"
                                v-model="form.registro_fonte"
                                type="text"
                                required
                                placeholder="Ex.: Caldeira, forno, gerador..."
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                                :class="{
                                    'border-red-400':
                                        form.errors.registro_fonte
                                }"
                            />

                            <p
                                v-if="form.errors.registro_fonte"
                                class="mt-1 text-xs text-red-600"
                            >
                                {{ form.errors.registro_fonte }}
                            </p>

                        </div>

                        <!-- ================================================= -->
                        <!-- COMBUSTÍVEL -->
                        <!-- ================================================= -->

                        <div class="md:col-span-2">

                            <label
                                for="id_combustivel"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Combustível
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="id_combustivel"
                                v-model="form.id_combustivel"
                                required
                                :disabled="!combustiveis.length"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100 disabled:cursor-not-allowed disabled:bg-gray-100"
                                :class="{
                                    'border-red-400':
                                        form.errors.id_combustivel
                                }"
                            >

                                <option value="">
                                    Selecione o combustível...
                                </option>

                                <option
                                    v-for="combustivel in combustiveis"
                                    :key="combustivel.id"
                                    :value="combustivel.id"
                                >
                                    {{ combustivel.nome }}
                                </option>

                            </select>

                            <p
                                v-if="!combustiveis.length"
                                class="mt-2 text-xs text-amber-600"
                            >
                                Nenhum combustível cadastrado na tabela de
                                variáveis de combustão estacionária.
                            </p>

                            <p
                                v-if="form.errors.id_combustivel"
                                class="mt-1 text-xs text-red-600"
                            >
                                {{ form.errors.id_combustivel }}
                            </p>

                            <p
                                v-if="form.id_combustivel"
                                class="mt-2 text-xs text-gray-500"
                            >
                                O combustível selecionado será relacionado
                                automaticamente à variável cadastrada.
                            </p>

                        </div>

                        <!-- ================================================= -->
                        <!-- QUANTIDADE -->
                        <!-- ================================================= -->

                        <div>

                            <label
                                for="quantidade"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Quantidade consumida
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="quantidade"
                                v-model="form.quantidade"
                                type="number"
                                step="0.0001"
                                min="0"
                                required
                                placeholder="0,00"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                                :class="{
                                    'border-red-400':
                                        form.errors.quantidade
                                }"
                            />

                            <p
                                v-if="form.errors.quantidade"
                                class="mt-1 text-xs text-red-600"
                            >
                                {{ form.errors.quantidade }}
                            </p>

                            <p class="mt-2 text-xs text-gray-400">
                                Informe a quantidade consumida conforme
                                a unidade definida para o combustível.
                            </p>

                        </div>

                        <!-- ================================================= -->
                        <!-- DESCRIÇÃO -->
                        <!-- ================================================= -->

                        <div>

                            <label
                                for="descricao"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Descrição
                            </label>

                            <textarea
                                id="descricao"
                                v-model="form.descricao"
                                rows="3"
                                placeholder="Informe observações ou detalhes adicionais..."
                                class="w-full resize-none rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                                :class="{
                                    'border-red-400':
                                        form.errors.descricao
                                }"
                            ></textarea>

                            <p
                                v-if="form.errors.descricao"
                                class="mt-1 text-xs text-red-600"
                            >
                                {{ form.errors.descricao }}
                            </p>

                        </div>

                    </div>

                    <!-- ================================================= -->
                    <!-- RODAPÉ -->
                    <!-- ================================================= -->

                    <div
                        class="flex flex-col-reverse gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4 sm:flex-row sm:justify-end"
                    >

                        <button
                            type="button"
                            @click="cancelar"
                            :disabled="form.processing"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            Cancelar
                        </button>

                        <button
                            type="submit"
                            :disabled="
                                form.processing ||
                                !combustiveis.length
                            "
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-orange-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                        >

                            <!-- Loading -->

                            <svg
                                v-if="form.processing"
                                class="h-4 w-4 animate-spin"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                            >

                                <circle
                                    class="opacity-25"
                                    cx="12"
                                    cy="12"
                                    r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                />

                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                                />

                            </svg>

                            <!-- Ícone -->

                            <svg
                                v-else
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="2"
                                stroke="currentColor"
                                class="h-5 w-5"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                                />

                            </svg>

                            {{
                                form.processing
                                    ? 'Salvando...'
                                    : modoEdicao
                                        ? 'Atualizar registro'
                                        : 'Salvar registro'
                            }}

                        </button>

                    </div>

                </form>

                <!-- ================================================= -->
                <!-- INFORMAÇÃO -->
                <!-- ================================================= -->

                <div
                    class="mt-6 flex items-start gap-3 rounded-xl border border-orange-100 bg-orange-50 p-4"
                >

                    <div class="text-lg">
                        💡
                    </div>

                    <div>

                        <p
                            class="text-sm font-semibold text-orange-900"
                        >
                            Sobre o cadastro
                        </p>

                        <p
                            class="mt-1 text-sm leading-5 text-orange-700"
                        >
                            Selecione o combustível cadastrado na tabela de
                            variáveis de combustão estacionária e informe a
                            quantidade efetivamente consumida. A unidade de
                            medida é determinada pela variável do combustível
                            e não precisa ser cadastrada neste formulário.
                        </p>

                    </div>

                </div>

                <!-- ================================================= -->
                <!-- RODAPÉ -->
                <!-- ================================================= -->

                <div
                    class="mt-8 text-center text-xs text-gray-400"
                >
                    Sistema de gerenciamento do Inventário de Gases de Efeito Estufa
                </div>

            </div>

        </div>

    </AuthenticatedLayout>
</template>