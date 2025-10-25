<script setup>
import { ref, watch, onMounted } from 'vue';
import * as echarts from 'echarts';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';

// filtros
const veiculos = ref([]);
const selectedVeiculo = ref('');
const dataInicial = ref('');
const dataFinal = ref('');
const agrupamento = ref('dia');

// dados
const dadosUpstream = ref([]);
const calcFields = [
  'calc_oleo_diesel_co2',
  'calc_oleo_diesel_ch4',
  'calc_oleo_diesel_n2o',
  'calc_biodiesel_co2',
  'calc_biodiesel_ch4',
  'calc_biodiesel_n2o',
  'calc_co2_gee',
  'calc_ch4_gee',
  'calc_n2o_gee',
  'calc_co2_equivalente',
  'calc_co2_biogenico'
];

// gráficos
const charts = ref({});

// Converte data yyyy-mm-dd para timestamp (meia-noite UTC)
const dateToTimestamp = (dateStr) => {
  if (!dateStr) return null;
  const [y, m, d] = dateStr.split('-').map(Number);
  return Date.UTC(y, m - 1, d);
};

// Função para obter o número da semana ISO 8601
const getWeekNumber = (date) => {
  const d = new Date(date);
  d.setHours(0, 0, 0, 0);
  d.setDate(d.getDate() + 4 - (d.getDay() || 7));
  const yearStart = new Date(d.getFullYear(), 0, 1);
  const weekNo = Math.ceil((((d - yearStart) / 86400000) + 1) / 7);
  return `${d.getFullYear()}-S${String(weekNo).padStart(2, '0')}`;
};

// Função para gerar chave de agrupamento
const getGroupKey = (dataISO, tipo) => {
  const [year, month, day] = dataISO.split('-');
  
  switch(tipo) {
    case 'dia':
      return dataISO;
    case 'semana':
      return getWeekNumber(dataISO);
    case 'mes':
      return `${year}-${month}`;
    case 'ano':
      return year;
    default:
      return dataISO;
  }
};

// Função para formatar label de exibição
const formatGroupLabel = (key, tipo) => {
  switch(tipo) {
    case 'dia':
      const [y, m, d] = key.split('-');
      return `${d}/${m}/${y}`;
    case 'semana':
      return `Semana ${key}`;
    case 'mes':
      const [year, month] = key.split('-');
      const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
      return `${meses[parseInt(month) - 1]}/${year}`;
    case 'ano':
      return key;
    default:
      return key;
  }
};

const fetchDados = async () => {
  console.log('📡 Buscando dados de /downstreams/dados...');
  const res = await axios.get('/downstreams/dados');

  console.log('📦 Dados brutos recebidos:', res.data);
  
  dadosUpstream.value = res.data.map((d, idx) => {
    const dataISO = d.data;
    const dataTimestamp = dateToTimestamp(dataISO);
    const dataDisplay = d.data_formatada || dataISO;

    return {
      ...d,
      dataISO,
      dataTimestamp,
      dataDisplay
    };
  });

  console.table(dadosUpstream.value.map(d => ({
    data: d.dataISO,
    timestamp: new Date(d.dataTimestamp).toISOString(),
    display: d.dataDisplay,
    veiculo: d.nome_veiculo
  })));

  veiculos.value = [...new Set(dadosUpstream.value.map(d => d.nome_veiculo).filter(Boolean))];
  console.log('🚗 Veículos únicos detectados:', veiculos.value);

  initCharts();
};

const filterDados = () => {
  const startTimestamp = dataInicial.value ? dateToTimestamp(dataInicial.value) : null;
  const endTimestamp = dataFinal.value ? dateToTimestamp(dataFinal.value) + (24 * 60 * 60 * 1000) - 1 : null;

  console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
  console.log('🔍 [FILTRO ATIVO]');
  console.log('📅 Data Inicial INPUT:', dataInicial.value || '(vazio)');
  console.log('📅 Data Final INPUT:', dataFinal.value || '(vazio)');
  console.log('📊 Agrupamento:', agrupamento.value.toUpperCase());
  console.log('⏰ Start Timestamp:', startTimestamp ? new Date(startTimestamp).toISOString() : 'null');
  console.log('⏰ End Timestamp:', endTimestamp ? new Date(endTimestamp).toISOString() : 'null');
  console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

  const excluded = [];
  const included = [];
  
  const filtrados = dadosUpstream.value.filter(d => {
    const veiculoOk = selectedVeiculo.value ? d.nome_veiculo === selectedVeiculo.value : true;
    
    const dataTimestamp = d.dataTimestamp;
    let dataOk = true;
    let motivoExclusao = '';
    
    if (startTimestamp && dataTimestamp < startTimestamp) {
      dataOk = false;
      motivoExclusao = `Data ${d.dataISO} é ANTERIOR a ${dataInicial.value}`;
    }
    
    if (endTimestamp && dataTimestamp > endTimestamp) {
      dataOk = false;
      motivoExclusao = `Data ${d.dataISO} é POSTERIOR a ${dataFinal.value}`;
    }

    const passou = veiculoOk && dataOk;

    if (!passou) {
      excluded.push({
        data: d.dataISO,
        display: d.dataDisplay,
        timestamp: new Date(d.dataTimestamp).toISOString(),
        nome_veiculo: d.nome_veiculo,
        motivo: !veiculoOk ? 'Veículo não selecionado' : motivoExclusao
      });
    } else {
      included.push({
        data: d.dataISO,
        display: d.dataDisplay,
        timestamp: new Date(d.dataTimestamp).toISOString(),
        nome_veiculo: d.nome_veiculo
      });
    }
    
    return passou;
  });

  if (excluded.length) {
    console.warn(`❌ ${excluded.length} registros EXCLUÍDOS:`);
    console.table(excluded);
  }

  if (included.length) {
    console.log(`✅ ${included.length} registros INCLUÍDOS:`);
    console.table(included);
  }

  console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
  console.log('📊 RESULTADO: Filtrados:', filtrados.length, 'de', dadosUpstream.value.length);
  console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n');
  
  return filtrados;
};

// Agrupa e soma os dados
const groupAndSumData = (filtered) => {
  if (agrupamento.value === 'dia') {
    return filtered;
  }

  console.log('🔀 Agrupando dados por:', agrupamento.value.toUpperCase());

  const grouped = {};

  filtered.forEach(d => {
    const groupKey = getGroupKey(d.dataISO, agrupamento.value);
    
    if (!grouped[groupKey]) {
      grouped[groupKey] = {
        groupKey,
        label: formatGroupLabel(groupKey, agrupamento.value),
        nome_veiculo: d.nome_veiculo,
        count: 0,
        ...calcFields.reduce((acc, field) => ({ ...acc, [field]: 0 }), {})
      };
    }

    calcFields.forEach(field => {
      grouped[groupKey][field] += Number(d[field]) || 0;
    });
    
    grouped[groupKey].count++;
  });

  const result = Object.values(grouped);
  
  console.log(`📦 Agrupado: ${filtered.length} registros → ${result.length} grupos`);
  console.table(result.map(r => ({
    periodo: r.label,
    veiculo: r.nome_veiculo,
    registros: r.count,
    co2_total: r.calc_co2_equivalente?.toFixed(4)
  })));

  return result;
};

const initCharts = () => {
  console.log('📈 Iniciando render dos gráficos...');
  const filtered = filterDados();
  const grouped = groupAndSumData(filtered);

  calcFields.forEach(field => {
    const container = document.getElementById(field);
    if (!container) {
      console.warn(`⚠️ [Chart] Container não encontrado para: ${field}`);
      return;
    }

    let instance = echarts.getInstanceByDom(container);
    if (!instance) {
      console.log(`🔧 [Chart] Criando instância para ${field}`);
      charts.value[field] = echarts.init(container);
    } else {
      if (!charts.value[field]) {
        charts.value[field] = instance;
      }
      charts.value[field].clear();
    }

    const option = {
      title: {
        text: field.replace('calc_', '').replace(/_/g, ' ').toUpperCase(),
        left: 'center',
        textStyle: {
          fontSize: 14,
          fontWeight: 600
        }
      },
      tooltip: { 
        trigger: 'axis',
        formatter: (params) => {
          if (params.length === 0) return '';
          const p = params[0];
          const item = grouped[p.dataIndex];
          
          // NOVO: Tooltip com veículo e valor
          let tooltip = `<div style="padding: 8px;">`;
          tooltip += `<strong style="font-size: 13px;">${p.axisValue}</strong><br/>`;
          tooltip += `<div style="margin-top: 6px;">`;
          tooltip += `🚗 <strong>Veículo:</strong> ${item.nome_veiculo}<br/>`;
          tooltip += `${p.marker} <strong>Valor:</strong> ${Number(p.value).toFixed(6)}<br/>`;
          
          if (item?.count > 1) {
            tooltip += `<em style="color: #666; font-size: 11px; margin-top: 4px; display: block;">📊 ${item.count} registros somados</em>`;
          }
          
          tooltip += `</div></div>`;
          return tooltip;
        }
      },
      xAxis: {
        type: 'category',
        // NOVO: Apenas data no eixo X
        data: grouped.map(d => agrupamento.value === 'dia' 
          ? (d.dataDisplay || d.label) 
          : d.label
        ),
        axisLabel: {
          rotate: 45,
          fontSize: 11
        }
      },
      yAxis: { 
        type: 'value',
        axisLabel: {
          formatter: (value) => value.toFixed(2)
        }
      },
      series: [{
        name: field.replace('calc_', '').replace(/_/g, ' '),
        data: grouped.map(d => Number(d[field]) || 0),
        type: 'bar',
        itemStyle: { 
          color: '#3b82f6' 
        },
        // NOVO: Valores dentro das barras
        label: {
          show: true,
          position: 'inside',
          formatter: (params) => {
            const value = Number(params.value);
            // Mostra apenas se valor > 0.001 para evitar poluição visual
            if (value > 0.001) {
              return value.toFixed(3);
            }
            return '';
          },
          fontSize: 11,
          fontWeight: 'bold',
          color: '#fff',
          textBorderColor: 'rgba(0,0,0,0.3)',
          textBorderWidth: 2
        }
      }],
      grid: { 
        bottom: 100,
        left: 60,
        right: 30,
        top: 50
      }
    };

    charts.value[field].setOption(option);
  });
};

// Reagir quando filtros mudam
watch([selectedVeiculo, dataInicial, dataFinal, agrupamento], () => {
  console.log('🔄 Filtros alterados, atualizando gráficos...');
  initCharts();
});

onMounted(async () => {
  console.log('🏁 onMounted - iniciando fetch...');
  await fetchDados();
});
</script>

<template>
  <Head title="Análises de Downstream" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Escopo 3 - Análises de Downstream
      </h2>
    </template>

    <div class="py-6 max-w-7xl mx-auto px-4">
      <!-- filtros -->
      <div class="bg-white p-4 rounded-lg shadow mb-6">
        <h3 class="text-lg font-semibold mb-4">Filtros</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          <!-- Veículo -->
          <div>
            <label class="block text-sm font-medium mb-2">Veículo</label>
            <select v-model="selectedVeiculo" class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-blue-500">
              <option value="">Todos os veículos</option>
              <option v-for="v in veiculos" :key="v" :value="v">{{ v }}</option>
            </select>
          </div>

          <!-- Data Inicial -->
          <div>
            <label class="block text-sm font-medium mb-2">Data Inicial</label>
            <input 
              type="date" 
              v-model="dataInicial" 
              class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-blue-500" 
            />
          </div>

          <!-- Data Final -->
          <div>
            <label class="block text-sm font-medium mb-2">Data Final</label>
            <input 
              type="date" 
              v-model="dataFinal" 
              class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-blue-500" 
            />
          </div>

          <!-- Agrupamento -->
          <div>
            <label class="block text-sm font-medium mb-2">
              <span class="inline-flex items-center gap-1">
                📊 Agrupar por
              </span>
            </label>
            <select v-model="agrupamento" class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-blue-500">
              <option value="dia">📅 Dia</option>
              <option value="semana">📆 Semana</option>
              <option value="mes">🗓️ Mês</option>
              <option value="ano">📊 Ano</option>
            </select>
          </div>
        </div>
        
        <!-- Indicador de registros -->
        <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded">
          <div class="flex items-center gap-2">
            <span class="text-2xl">📊</span>
            <div class="flex-1">
              <p class="font-semibold text-blue-900">
                Exibindo {{ filterDados().length }} de {{ dadosUpstream.length }} registros
                <span v-if="agrupamento !== 'dia'" class="text-sm font-normal">
                  (agrupados por {{ agrupamento }})
                </span>
              </p>
              <p class="text-sm text-blue-700" v-if="dadosUpstream.length > 0">
                Datas disponíveis: 
                <span class="font-mono">
                  {{ dadosUpstream[0]?.dataDisplay }}
                  <span v-if="dadosUpstream.length > 1">
                    até {{ dadosUpstream[dadosUpstream.length - 1]?.dataDisplay }}
                  </span>
                </span>
              </p>
              <p class="text-sm text-red-600 font-medium mt-1" v-if="filterDados().length === 0 && (dataInicial || dataFinal)">
                ⚠️ Nenhum registro encontrado no período selecionado. Verifique as datas!
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- gráficos -->
      <div class="space-y-6">
        <div v-for="field in calcFields" :key="field" class="bg-white p-4 rounded-lg shadow">
          <div :id="field" style="width: 100%; height: 400px;"></div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
