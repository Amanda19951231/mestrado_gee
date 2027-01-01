# Sistema de Inventário de Gases de Efeito Estufa (GEE)

## 1. Visão Geral

Este repositório contém o **Sistema de Inventário de Gases de Efeito Estufa (GEE)**, desenvolvido com o objetivo de registrar, organizar e calcular emissões de GEE associadas às atividades da organização, seguindo a lógica dos **escopos do GHG Protocol**, com foco inicial no **Escopo 3**.

O sistema visa apoiar processos de **gestão ambiental**, **relatórios de sustentabilidade**, **inventários corporativos de emissões** e análises técnicas para tomada de decisão.

---

## 2. Objetivo do Sistema

O sistema tem como principais objetivos:

- Centralizar informações relacionadas às emissões de GEE
- Padronizar o cálculo de emissões indiretas
- Apoiar a elaboração de relatórios ambientais e de sustentabilidade
- Fornecer base técnica para estratégias de mitigação e redução de emissões

---

## 3. Funcionalidades Implementadas

Até o momento, o sistema contempla os seguintes itens do **Escopo 3**:

### 3.1 Escopo 3 – Viagens de Trabalho (Aéreo)

- Cadastro de viagens aéreas corporativas  
- Classificação por faixa de distância (curta, média e longa distância)  
- Aplicação de fatores de emissão reconhecidos  
- Cálculo das emissões em CO₂ equivalente (CO₂e)  

### 3.2 Escopo 3 – Transporte Upstream e Downstream

- Registro de transporte **upstream** (fornecedores para a organização)  
- Registro de transporte **downstream** (organização para clientes)  
- Consideração de distância, tipo de transporte e fatores de emissão  
- Estrutura preparada para consolidação e análise dos dados logísticos  

---

## 4. Tecnologias Utilizadas

- **Backend:** Laravel  
- **Frontend / Build:** Vite  
- **Linguagens:** PHP, JavaScript  
- **Gerenciador de pacotes:** NPM  

---

## 5. Configuração do Ambiente

### 5.1 Ajuste de IP e CORS

Antes de executar o sistema, é necessário configurar o endereço de rede utilizado pelo Vite.

Edite o arquivo:

```
vite.config.js
```

Altere a variável `HOST` para o IP da máquina onde a aplicação será executada.

Exemplo:
```js
HOST=192.168.0.100
```

Em alguns ambientes, pode ser necessário **ajustar a porta configurada para CORS**, garantindo a comunicação correta entre o frontend (Vite) e o backend (Laravel).

---

### 5.2 Instalação das Dependências

Execute o comando abaixo para instalar as dependências do frontend:

```bash
npm install
```

---

### 5.3 Build do Frontend

Após a configuração, gere o build do frontend:

```bash
npm run build
```

---

### 5.4 Build do Backend

Após a configuração do frontend, gere o banco de dados:

```bash
php artisan migrate
php artisan db:seed

```

---

### 5.5 Execução do Ambiente de Desenvolvimento

O sistema deve ser executado com os serviços de frontend e backend ativos.

#### Frontend (Vite)
```bash
npm run dev
```

#### Backend (Laravel)
```bash
php artisan serve --host=0.0.0.0 --port=8080
```

Essa configuração permite o acesso à aplicação a partir da rede local.

---

## 6. Considerações Finais

O sistema encontra-se em fase de evolução, com possibilidade de ampliação para outros escopos, fontes de emissão e funcionalidades adicionais, conforme a necessidade do inventário corporativo de GEE.

A arquitetura adotada permite manutenção, escalabilidade e adaptação a diferentes contextos organizacionais.
