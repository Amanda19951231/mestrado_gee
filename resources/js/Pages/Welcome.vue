<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String,
});
</script>

<template>
    <Head title="Sistema GEE" />

    <div
        class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 text-white">
        
        <!-- HEADER -->
        <header
            class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6">
            
            <div>
                <h1 class="text-2xl font-black tracking-tight">
                    GEE<span class="text-emerald-400">Monitor</span>
                </h1>

                <p class="text-sm text-slate-400">
                    Sistema de gerenciamento de gases de efeito estufa
                </p>
            </div>

            <nav
                v-if="canLogin"
                class="flex items-center gap-3">
                
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('dashboard')"
                    class="rounded-xl bg-emerald-500 px-5 py-2.5 font-medium text-white transition hover:scale-105 hover:bg-emerald-400">
                    Dashboard
                </Link>

                <template v-else>
                    <Link
                        :href="route('login')"
                        class="rounded-xl border border-slate-700 px-5 py-2.5 text-slate-200 transition hover:border-emerald-400 hover:text-emerald-400">
                        Login
                    </Link>

                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="rounded-xl bg-white px-5 py-2.5 font-medium text-slate-900 transition hover:scale-105 hover:bg-slate-200">
                        Registrar
                    </Link>
                </template>
            </nav>
        </header>

        <!-- HERO -->
        <main
            class="mx-auto flex max-w-7xl flex-1 items-center px-6 py-20">
            
            <div class="grid items-center gap-16 lg:grid-cols-2">
                
                <!-- TEXTO -->
                <div>
                    <div
                        class="mb-5 inline-flex items-center rounded-full border border-emerald-500/30 bg-emerald-500/10 px-4 py-1 text-sm text-emerald-300">
                        Monitoramento Ambiental Inteligente
                    </div>

                    <h2
                        class="text-5xl font-extrabold leading-tight tracking-tight lg:text-6xl">
                        Controle de
                        <span class="text-emerald-400">
                            emissões GEE
                        </span>
                        em tempo real.
                    </h2>

                    <p
                        class="mt-6 max-w-xl text-lg leading-relaxed text-slate-300">
                        Plataforma desenvolvida para monitoramento,
                        gerenciamento e análise de gases de efeito estufa,
                        integrando sensores IoT, dashboards e indicadores
                        ambientais.
                    </p>

                    <div class="mt-10 flex flex-wrap gap-4">
                        <Link
                            v-if="!$page.props.auth.user"
                            :href="route('login')"
                            class="rounded-2xl bg-emerald-500 px-7 py-4 font-semibold text-white shadow-lg shadow-emerald-500/20 transition hover:-translate-y-1 hover:bg-emerald-400">
                            Acessar Sistema
                        </Link>

                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="rounded-2xl bg-emerald-500 px-7 py-4 font-semibold text-white shadow-lg shadow-emerald-500/20 transition hover:-translate-y-1 hover:bg-emerald-400">
                            Ir para Dashboard
                        </Link>

                        <button
                            class="rounded-2xl border border-slate-700 px-7 py-4 font-medium text-slate-200 transition hover:border-white hover:bg-white/5">
                            Saiba Mais
                        </button>
                    </div>
                </div>

            </div>
        </main>

        <!-- FOOTER -->
        <footer
            class="border-t border-slate-800 py-6 text-center text-sm text-slate-500">
            Desenvolvido por Amanda Markus © 2025
        </footer>
    </div>
</template>