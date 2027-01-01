<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    item: {
        type: Object,
        default: null,
    },
});

const editando = computed(() => !!props.item);

/*
|--------------------------------------------------------------------------
| Converte valores vindos do banco
|--------------------------------------------------------------------------
| O banco pode retornar números como:
| "44,38008"
| "0,726"
| "70.033,33"
|
| Para input type="number", precisamos transformar em:
| 44.38008
| 0.726
| 70033.33
|--------------------------------------------------------------------------
*/

function numero(valor) {
    if (valor === null || valor === undefined || valor === '') {
        return '';
    }

    let valorString = String(valor).trim();

    // Se tiver ponto e vírgula:
    // 70.033,33 -> 70033.33
    if (
        valorString.includes('.') &&
        valorString.includes(',')
    ) {
        valorString = valorString
            .replace(/\./g, '')
            .replace(',', '.');
    }
    // Se tiver somente vírgula:
    // 44,38008 -> 44.38008
    else if (valorString.includes(',')) {
        valorString = valorString.replace(',', '.');
    }

    return valorString;
}


/*
|--------------------------------------------------------------------------
| Formulário
|--------------------------------------------------------------------------
*/

const form = useForm({
    combustivel: props.item?.combustivel ?? '',

    nome_combustivel:
        props.item?.nome_combustivel ?? '',

    unidade:
        props.item?.unidade ?? '',

    poder_calorifico_inferior_GJ_t:
        numero(props.item?.poder_calorifico_inferior_GJ_t),

    densidade_kg_unidade:
        numero(props.item?.densidade_kg_unidade),

    referencia:
        props.item?.referencia ?? '',

    CO2_kg_TJ:
        numero(props.item?.CO2_kg_TJ),

    fonte:
        props.item?.fonte ?? '',

    CH4_kg_TJ:
        numero(props.item?.CH4_kg_TJ),

    N2O_kg_TJ:
        numero(props.item?.N2O_kg_TJ),

    CO2_kg_un_convertida:
        numero(props.item?.CO2_kg_un_convertida),

    CH4_kg_un_convertida:
        numero(props.item?.CH4_kg_un_convertida),

    N2O_kg_un_convertida:
        numero(props.item?.N2O_kg_un_convertida),

    setor:
        props.item?.setor ?? '',

    tipo_combustivel:
        props.item?.tipo_combustivel ?? '',
});


/*
|--------------------------------------------------------------------------
| Salvar
|--------------------------------------------------------------------------
*/

function salvar() {

    if (editando.value) {

        form.put(
            route(
                'variaveis_combustao_estacionaria.update',
                props.item.id_variaveis_combustao
            ),
            {
                preserveScroll: true,

                onSuccess: () => {
                    console.log('Registro atualizado com sucesso.');
                },

                onError: (errors) => {
                    console.error('Erro ao atualizar:', errors);
                },
            }
        );

        return;
    }


    form.post(
        route('variaveis_combustao_estacionaria.store'),
        {
            preserveScroll: true,

            onSuccess: () => {
                console.log('Registro criado com sucesso.');
            },

            onError: (errors) => {
                console.error('Erro ao cadastrar:', errors);
            },
        }
    );
}
</script>


<template>

    <Head
        :title="
            editando
                ? 'Editar variável - Combustão estacionária'
                : 'Nova variável - Combustão estacionária'
        "
    />

    <AuthenticatedLayout>

        <!-- HEADER -->
        <template #header>

            <div class="flex flex-col gap-1">

                <div class="flex items-center gap-2">

                    <span class="text-2xl">
                        🔥
                    </span>

                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        Variáveis de combustão estacionária
                    </h2>

                </div>

                <p class="text-sm text-gray-500">
                    {{ editando
                        ? 'Edite os dados do fator de emissão.'
                        : 'Cadastre um novo fator de emissão.'
                    }}
                </p>

            </div>

        </template>


        <!-- CONTEÚDO -->
        <div class="min-h-screen bg-gray-50 py-6 sm:py-10">

            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">


                <!-- CABEÇALHO DA PÁGINA -->
                <div
                    class="mb-6 overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 to-blue-700 shadow-lg"
                >

                    <div class="p-6 sm:p-8">

                        <div
                            class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between"
                        >

                            <div>

                                <div class="mb-3 flex items-center gap-2">

                                    <span
                                        class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white"
                                    >
                                        {{ editando
                                            ? 'EDITANDO REGISTRO'
                                            : 'NOVO REGISTRO'
                                        }}
                                    </span>

                                </div>

                                <h1
                                    class="text-2xl font-bold text-white sm:text-3xl"
                                >
                                    {{ editando
                                        ? 'Editar variável'
                                        : 'Nova variável'
                                    }}
                                </h1>

                                <p class="mt-2 max-w-2xl text-sm text-blue-100">
                                    Informe os dados do combustível e os fatores
                                    utilizados no cálculo das emissões de GEE.
                                </p>

                            </div>


                            <Link
                                :href="route(
                                    'variaveis_combustao_estacionaria'
                                )"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/15 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/25"
                            >
                                ← Voltar
                            </Link>

                        </div>

                    </div>

                </div>


                <!-- FORMULÁRIO -->
                <form
                    @submit.prevent="salvar"
                    class="space-y-6"
                >


                    <!-- ================================================= -->
                    <!-- INFORMAÇÕES DO COMBUSTÍVEL -->
                    <!-- ================================================= -->

                    <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">

                        <div class="border-b border-gray-100 px-5 py-5 sm:px-6">

                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl"
                                >
                                    ⛽
                                </div>

                                <div>

                                    <h3 class="font-semibold text-gray-900">
                                        Informações do combustível
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Identificação e classificação.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">


                            <!-- COMBUSTÍVEL -->
                            <div>

                                <label class="form-label">
                                    Combustível
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    v-model="form.combustivel"
                                    type="text"
                                    class="form-input"
                                    placeholder="Ex.: Gás natural"
                                />

                                <p
                                    v-if="form.errors.combustivel"
                                    class="form-error"
                                >
                                    {{ form.errors.combustivel }}
                                </p>

                            </div>


                            <!-- NOME -->
                            <div>

                                <label class="form-label">
                                    Nome do combustível
                                </label>

                                <input
                                    v-model="form.nome_combustivel"
                                    type="text"
                                    class="form-input"
                                    placeholder="Ex.: Gás natural veicular"
                                />

                                <p
                                    v-if="form.errors.nome_combustivel"
                                    class="form-error"
                                >
                                    {{ form.errors.nome_combustivel }}
                                </p>

                            </div>


                            <!-- UNIDADE -->
                            <div>

                                <label class="form-label">
                                    Unidade
                                </label>

                                <input
                                    v-model="form.unidade"
                                    type="text"
                                    class="form-input"
                                    placeholder="Ex.: L, kg, m³, t"
                                />

                                <p
                                    v-if="form.errors.unidade"
                                    class="form-error"
                                >
                                    {{ form.errors.unidade }}
                                </p>

                            </div>


                            <!-- TIPO -->
                            <div>

                                <label class="form-label">
                                    Tipo de combustível
                                </label>

                                <input
                                    v-model="form.tipo_combustivel"
                                    type="text"
                                    class="form-input"
                                    placeholder="Ex.: Fóssil"
                                />

                                <p
                                    v-if="form.errors.tipo_combustivel"
                                    class="form-error"
                                >
                                    {{ form.errors.tipo_combustivel }}
                                </p>

                            </div>


                            <!-- SETOR -->
                            <div>

                                <label class="form-label">
                                    Setor
                                </label>

                                <input
                                    v-model="form.setor"
                                    type="text"
                                    class="form-input"
                                    placeholder="Ex.: Industrial"
                                />

                                <p
                                    v-if="form.errors.setor"
                                    class="form-error"
                                >
                                    {{ form.errors.setor }}
                                </p>

                            </div>


                            <!-- REFERÊNCIA -->
                            <div>

                                <label class="form-label">
                                    Referência
                                </label>

                                <input
                                    v-model="form.referencia"
                                    type="text"
                                    class="form-input"
                                    placeholder="Ex.: IPCC 2006"
                                />

                                <p
                                    v-if="form.errors.referencia"
                                    class="form-error"
                                >
                                    {{ form.errors.referencia }}
                                </p>

                            </div>


                            <!-- FONTE -->
                            <div class="sm:col-span-2">

                                <label class="form-label">
                                    Fonte
                                </label>

                                <input
                                    v-model="form.fonte"
                                    type="text"
                                    class="form-input"
                                    placeholder="Fonte dos dados utilizados"
                                />

                                <p
                                    v-if="form.errors.fonte"
                                    class="form-error"
                                >
                                    {{ form.errors.fonte }}
                                </p>

                            </div>

                        </div>

                    </section>



                    <!-- ================================================= -->
                    <!-- PROPRIEDADES -->
                    <!-- ================================================= -->

                    <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">

                        <div class="border-b border-gray-100 px-5 py-5 sm:px-6">

                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-xl"
                                >
                                    📊
                                </div>

                                <div>

                                    <h3 class="font-semibold text-gray-900">
                                        Propriedades do combustível
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Características físicas e energéticas.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">


                            <!-- PCI -->
                            <div>

                                <label class="form-label">
                                    Poder calorífico inferior
                                    <span class="text-gray-400">
                                        (GJ/t)
                                    </span>
                                </label>

                                <input
                                    v-model="form.poder_calorifico_inferior_GJ_t"
                                    type="number"
                                    step="any"
                                    class="form-input"
                                    placeholder="Ex.: 38.5"
                                />

                                <p
                                    v-if="form.errors.poder_calorifico_inferior_GJ_t"
                                    class="form-error"
                                >
                                    {{ form.errors.poder_calorifico_inferior_GJ_t }}
                                </p>

                            </div>


                            <!-- DENSIDADE -->
                            <div>

                                <label class="form-label">
                                    Densidade
                                    <span class="text-gray-400">
                                        (kg/unidade)
                                    </span>
                                </label>

                                <input
                                    v-model="form.densidade_kg_unidade"
                                    type="number"
                                    step="any"
                                    class="form-input"
                                    placeholder="Ex.: 0.75"
                                />

                                <p
                                    v-if="form.errors.densidade_kg_unidade"
                                    class="form-error"
                                >
                                    {{ form.errors.densidade_kg_unidade }}
                                </p>

                            </div>

                        </div>

                    </section>



                    <!-- ================================================= -->
                    <!-- FATORES DE EMISSÃO -->
                    <!-- ================================================= -->

                    <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">

                        <div class="border-b border-gray-100 px-5 py-5 sm:px-6">

                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-xl"
                                >
                                    🌱
                                </div>

                                <div>

                                    <h3 class="font-semibold text-gray-900">
                                        Fatores de emissão
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Valores dos gases emitidos.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <div class="grid gap-5 p-5 sm:grid-cols-3 sm:p-6">


                            <!-- CO2 -->
                            <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">

                                <label class="form-label">
                                    CO₂
                                    <span class="text-gray-400">
                                        (kg/TJ)
                                    </span>
                                </label>

                                <input
                                    v-model="form.CO2_kg_TJ"
                                    type="number"
                                    step="any"
                                    class="form-input bg-white"
                                    placeholder="Ex.: 56100"
                                />

                                <p
                                    v-if="form.errors.CO2_kg_TJ"
                                    class="form-error"
                                >
                                    {{ form.errors.CO2_kg_TJ }}
                                </p>

                            </div>


                            <!-- CH4 -->
                            <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">

                                <label class="form-label">
                                    CH₄
                                    <span class="text-gray-400">
                                        (kg/TJ)
                                    </span>
                                </label>

                                <input
                                    v-model="form.CH4_kg_TJ"
                                    type="number"
                                    step="any"
                                    class="form-input bg-white"
                                    placeholder="Ex.: 1"
                                />

                                <p
                                    v-if="form.errors.CH4_kg_TJ"
                                    class="form-error"
                                >
                                    {{ form.errors.CH4_kg_TJ }}
                                </p>

                            </div>


                            <!-- N2O -->
                            <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">

                                <label class="form-label">
                                    N₂O
                                    <span class="text-gray-400">
                                        (kg/TJ)
                                    </span>
                                </label>

                                <input
                                    v-model="form.N2O_kg_TJ"
                                    type="number"
                                    step="any"
                                    class="form-input bg-white"
                                    placeholder="Ex.: 0.1"
                                />

                                <p
                                    v-if="form.errors.N2O_kg_TJ"
                                    class="form-error"
                                >
                                    {{ form.errors.N2O_kg_TJ }}
                                </p>

                            </div>

                        </div>

                    </section>



                    <!-- ================================================= -->
                    <!-- FATORES CONVERTIDOS -->
                    <!-- ================================================= -->

                    <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">

                        <div class="border-b border-gray-100 px-5 py-5 sm:px-6">

                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-xl"
                                >
                                    🔄
                                </div>

                                <div>

                                    <h3 class="font-semibold text-gray-900">
                                        Fatores convertidos
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Fatores convertidos para a unidade do combustível.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <div class="grid gap-5 p-5 sm:grid-cols-3 sm:p-6">


                            <!-- CO2 -->
                            <div>

                                <label class="form-label">
                                    CO₂ convertido
                                    <span class="text-gray-400">
                                        (kg/unidade)
                                    </span>
                                </label>

                                <input
                                    v-model="form.CO2_kg_un_convertida"
                                    type="number"
                                    step="any"
                                    class="form-input"
                                    placeholder="kg/unidade"
                                />

                                <p
                                    v-if="form.errors.CO2_kg_un_convertida"
                                    class="form-error"
                                >
                                    {{ form.errors.CO2_kg_un_convertida }}
                                </p>

                            </div>


                            <!-- CH4 -->
                            <div>

                                <label class="form-label">
                                    CH₄ convertido
                                    <span class="text-gray-400">
                                        (kg/unidade)
                                    </span>
                                </label>

                                <input
                                    v-model="form.CH4_kg_un_convertida"
                                    type="number"
                                    step="any"
                                    class="form-input"
                                    placeholder="kg/unidade"
                                />

                                <p
                                    v-if="form.errors.CH4_kg_un_convertida"
                                    class="form-error"
                                >
                                    {{ form.errors.CH4_kg_un_convertida }}
                                </p>

                            </div>


                            <!-- N2O -->
                            <div>

                                <label class="form-label">
                                    N₂O convertido
                                    <span class="text-gray-400">
                                        (kg/unidade)
                                    </span>
                                </label>

                                <input
                                    v-model="form.N2O_kg_un_convertida"
                                    type="number"
                                    step="any"
                                    class="form-input"
                                    placeholder="kg/unidade"
                                />

                                <p
                                    v-if="form.errors.N2O_kg_un_convertida"
                                    class="form-error"
                                >
                                    {{ form.errors.N2O_kg_un_convertida }}
                                </p>

                            </div>

                        </div>

                    </section>



                    <!-- ================================================= -->
                    <!-- BOTÕES -->
                    <!-- ================================================= -->

                    <div
                        class="sticky bottom-0 z-20 rounded-2xl border border-gray-200 bg-white/95 p-4 shadow-lg backdrop-blur sm:p-5"
                    >

                        <div
                            class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between"
                        >

                            <Link
                                :href="route(
                                    'variaveis_combustao_estacionaria'
                                )"
                                class="w-full rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-medium text-gray-700 transition hover:bg-gray-50 sm:w-auto"
                            >
                                Cancelar
                            </Link>


                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="w-full rounded-xl bg-blue-600 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                            >

                                <span v-if="form.processing">
                                    Salvando...
                                </span>

                                <span v-else>
                                    {{ editando
                                        ? 'Salvar alterações'
                                        : 'Cadastrar variável'
                                    }}
                                </span>

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </AuthenticatedLayout>

</template>


<style scoped>

.form-label {
    @apply mb-1.5 block text-sm font-medium text-gray-700;
}

.form-input {
    @apply w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition;
    @apply placeholder:text-gray-400;
    @apply focus:border-blue-500 focus:ring-2 focus:ring-blue-100;
}

.form-error {
    @apply mt-1.5 text-xs font-medium text-red-600;
}

</style>