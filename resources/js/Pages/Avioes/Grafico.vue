<script setup>
import { ref, watch, onMounted } from 'vue';
import * as echarts from 'echarts';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';

// filtros
const dados = ref([]);
const selectedVeiculo = ref('');
const selectedSetor = ref('');
const dataInicial = ref('');
const dataFinal = ref('');
const agrupamento = ref('dia'); // dia, semana, mes, ano
const agruparPor = ref('id_aviao'); // 'id_aviao' ou 'id_setor'

// campos do gráfico
const calcFields = ['emissao_co2', 'emissao_ch4', 'emissao_n2o', 'total_co2e'];

// charts
const charts = ref({});

// converter data yyyy-mm-dd -> timestamp
const dateToTimestamp = (dateStr) => {
  if (!dateStr) return null;
  const [y, m, d] = dateStr.split('-').map(Number);
  return Date.UTC(y, m - 1, d);
};

// semana ISO
const getWeekNumber = (date) => {
  const d = new Date(date);
  d.setHours(0, 0, 0, 0);
  d.setDate(d.getDate() + 4 - (d.getDay() || 7));
  const yearStart = new Date(d.getFullYear(), 0, 1);
  return Math.ceil((((d - yearStart) / 86400000) + 1) / 7);
};

// chave de agrupamento
const getGroupKey = (d) => {
  const [year, month, day] = d.data.split('-');
  switch (agrupamento.value) {
    case 'dia': return d.data;
    case 'semana': return `${d.data.split('-')[0]}-S${String(getWeekNumber(d.data)).padStart(2, '0')}`;
    case 'mes': return `${year}-${month}`;
    case 'ano': return year;
    default: return d.data;
  }
};

// label legível
const formatGroupLabel = (key) => {
  switch (agrupamento.value) {
    case 'dia': {
      const [y, m, d] = key.split('-');
      return `${d}/${m}/${y}`;
    }
    case 'semana': return `Semana ${key}`;
    case 'mes': {
      const [year, month] = key.split('-');
      const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
      return `${meses[parseInt(month) - 1]}/${year}`;
    }
    case 'ano': return key;
    default: return key;
  }
};

// fetch
const fetchDados = async () => {
  const res = await axios.get('/avioes/dados');
  dados.value = res.data.data;
  initCharts();
};

// filtra dados
const filterDados = () => {
  const start = dataInicial.value ? dateToTimestamp(dataInicial.value) : null;
  const end = dataFinal.value ? dateToTimestamp(dataFinal.value) + 86400000 - 1 : null;

  return dados.value.filter(d => {
    const ts = dateToTimestamp(d.data);
    const dataOk = (!start || ts >= start) && (!end || ts <= end);
    const veiculoOk = !selectedVeiculo.value || d.id_aviao == selectedVeiculo.value;
    const setorOk = !selectedSetor.value || d.id_setor == selectedSetor.value;
    return dataOk && veiculoOk && setorOk;
  });
};

// agrupa e soma
const groupAndSumData = (filtered) => {
  const grouped = {};
  filtered.forEach(d => {
    const key = getGroupKey(d) + '_' + d[agruparPor.value];
    if (!grouped[key]) {
      grouped[key] = {
        key,
        label: formatGroupLabel(getGroupKey(d)),
        labelVeiculo: d.descricao, // ✅ Aqui armazenamos a descrição
        [agruparPor.value]: d[agruparPor.value],
        count: 0,
        ...calcFields.reduce((acc, f) => ({ ...acc, [f]: 0 }), {})
      };
    }
    calcFields.forEach(f => {
      grouped[key][f] += Number(d[f]) || 0;
    });
    grouped[key].count++;
  });
  return Object.values(grouped);
};

// renderiza gráficos
const initCharts = () => {
  const filtered = filterDados();
  const grouped = groupAndSumData(filtered);

  calcFields.forEach(f => {
    const container = document.getElementById(f);
    if (!container) return;
    let chart = echarts.getInstanceByDom(container);
    if (!chart) chart = echarts.init(container);
    else chart.clear();
    charts.value[f] = chart;

    chart.setOption({
      title: {
        text: f.toUpperCase(),
        left: 'center',
        textStyle: { fontSize: 14, fontWeight: 600 }
      },
      tooltip: {
        trigger: 'axis',
        formatter: params => {
          if (!params.length) return '';
          const item = grouped[params[0].dataIndex];
          let veiculoLabel = agruparPor.value === 'id_aviao' ? item.labelVeiculo : item[agruparPor.value];
          return `<div><strong>${item.label}</strong><br/>${agruparPor.value.toUpperCase()}: ${veiculoLabel}<br/>Valor: ${Number(params[0].value).toFixed(6)}</div>`;
        }
      },
      xAxis: {
        type: 'category',
        data: grouped.map(d => {
          if (agruparPor.value === 'id_aviao') return d.labelVeiculo;
          if (agruparPor.value === 'id_setor') return d.setor_nome;
          return d.label;
        }),
        axisLabel: { rotate: 45, fontSize: 11 }
      },

      yAxis: { type: 'value', axisLabel: { formatter: v => v.toFixed(6) } },
      series: [{
        name: f,
        type: 'bar',
        data: grouped.map(d => d[f]),
        itemStyle: { color: '#3b82f6' },
        label: { show: true, position: 'inside', formatter: v => v.value > 0.001 ? v.value.toFixed(6) : '', color: '#fff', fontSize: 11, fontWeight: 'bold', textBorderColor: 'rgba(0,0,0,0.3)', textBorderWidth: 2 }
      }],
      grid: { bottom: 100, left: 60, right: 30, top: 50 }
    });
  });
};

// watch filtros
watch([selectedVeiculo, selectedSetor, dataInicial, dataFinal, agrupamento, agruparPor], () => {
  initCharts();
});

onMounted(fetchDados);
</script>

<template>

  <Head title="Análises de Aviões" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Escopo 3 - Emissões de Aviões
      </h2>
    </template>

    <div class="py-6 max-w-7xl mx-auto px-4">
      <!-- filtros -->
      <div class="bg-white p-4 rounded-lg shadow mb-6">
        <h3 class="text-lg font-semibold mb-4">Filtros</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
          <div>
            <label class="block text-sm font-medium mb-2">Tipo de voo</label>
            <select v-model="selectedVeiculo" class="w-full border p-2 rounded">
              <option value="">Todos</option>
              <option v-for="d in [...new Map(dados.map(item => [item.descricao, item])).values()]" :key="d.id_aviao"
                :value="d.id_aviao">
                {{ d.descricao }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium mb-2">Setor</label>
            <select v-model="selectedSetor" class="w-full border p-2 rounded">
              <option value="">Todos</option>
              <option v-for="d in [...new Map(dados.map(item => [item.id_setor, item])).values()]" :key="d.id_setor"
                :value="d.id_setor">
                {{ d.setor_nome }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium mb-2">Data Inicial</label>
            <input type="date" v-model="dataInicial" class="w-full border p-2 rounded" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-2">Data Final</label>
            <input type="date" v-model="dataFinal" class="w-full border p-2 rounded" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-2">Agrupamento</label>
            <select v-model="agrupamento" class="w-full border p-2 rounded">
              <option value="dia">Dia</option>
              <option value="semana">Semana</option>
              <option value="mes">Mês</option>
              <option value="ano">Ano</option>
            </select>
          </div>
        </div>
      </div>

      <!-- gráficos -->
      <div class="space-y-6">
        <div v-for="f in calcFields" :key="f" class="bg-white p-4 rounded-lg shadow">
          <div :id="f" style="width:100%;height:400px;"></div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
