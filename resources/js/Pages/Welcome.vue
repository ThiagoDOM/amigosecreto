<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, defineAsyncComponent } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const GoogleAd = defineAsyncComponent(() => import('@/Components/GoogleAd.vue'));
const AffiliateRecommendations = defineAsyncComponent(() => import('@/Components/AffiliateRecommendations.vue'));
import { 
    Gift, 
    ArrowRight, 
    Share2, 
    Sliders, 
    PartyPopper, 
    CheckCircle2, 
    ShieldCheck, 
    Smartphone,
    Users,
    Calendar,
    MessageCircle,
    Check,
    LogOut,
    Copy,
    AlertTriangle,
    X,
    Lock,
    Bell,
    ShoppingBag,
    HelpCircle,
    ChevronDown,
    ChevronUp,
    BookOpen
} from 'lucide-vue-next';

defineProps({
    canLogin: {
        type: Boolean,
        default: true,
    },
    canRegister: {
        type: Boolean,
        default: true,
    },
    activeParticipations: {
        type: Array,
        default: () => [],
    },
});

const inviteCodeInput = ref('');
const showForgetModal = ref(false);
const selectedParticipation = ref(null);
const copiedModalLink = ref(false);
const isDisconnecting = ref(false);

const openFaqIndex = ref(null);

function toggleFaq(index) {
    openFaqIndex.value = openFaqIndex.value === index ? null : index;
}

const faqs = [
    {
        q: 'O GiftMatch é realmente 100% gratuito ou tem limite de pessoas?',
        a: 'É 100% gratuito para sempre, sem planos pagos, sem taxa surpresa na hora do sorteio e sem limite de participantes! Você pode organizar grupos com 5, 20, 50 ou mais pessoas de graça. Mantemos a plataforma gratuita através de sugestões opcionais de presentes em lojas parceiras como Shopee e Mercado Livre.',
    },
    {
        q: 'Precisa do e-mail de todos os participantes para fazer o sorteio?',
        a: 'Não! No GiftMatch o e-mail é totalmente opcional para os convidados. Você pode cadastrar ou deixar a pessoa entrar apenas com o nome e entregar o link secreto individual dela direto pelo WhatsApp, sem depender de caixa de entrada ou spam.',
    },
    {
        q: 'Os participantes precisam baixar aplicativo ou criar senha?',
        a: 'Zero aplicativos e zero senhas para convidados! Apenas quem organiza o grupo faz um acesso rápido para gerenciar o evento. Os convidados clicam no link de convite, preenchem o nome, escolhem os presentes desejados e acessam tudo direto no navegador do celular.',
    },
    {
        q: 'O GiftMatch envia mensagens automáticas pelo WhatsApp?',
        a: 'Não. O GiftMatch não envia spam e não pede acesso ao seu WhatsApp pessoal. Fornecemos botões práticos que abrem o seu próprio WhatsApp com a mensagem personalizada e o link exclusivo prontos para você apenas tocar em "Enviar".',
    },
    {
        q: 'Como funcionam as regras para casais e familiares não se tirarem?',
        a: 'Antes de sortear, o organizador pode marcar em 1 clique quem não pode tirar quem (marido e esposa, namorados, irmãos ou colegas do mesmo setor). O algoritmo garante um sorteio válido sem falhas e sem que ninguém tire a si mesmo.',
    },
    {
        q: 'Como funciona o Bilhete Secreto anônimo e os Temas?',
        a: 'Depois do sorteio, quem tirou um amigo pode enviar perguntas anônimas (ex: "qual cor prefere?") diretamente pela tela secreta. Você também pode criar eventos Tradicionais ou temáticos (Amigo Chocolate, Caneca, Livro, Chinelo ou Amigo da Onça) em qualquer época do ano.',
    },
];

const faqSchema = {
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    'mainEntity': faqs.map((item) => ({
        '@type': 'Question',
        'name': item.q,
        'acceptedAnswer': {
            '@type': 'Answer',
            'text': item.a,
        },
    })),
};

function goToInvite() {
    if (inviteCodeInput.value.trim()) {
        router.visit(route('invite.show', { code: inviteCodeInput.value.trim().toUpperCase() }));
    }
}

function openForgetModal(p) {
    selectedParticipation.value = p;
    copiedModalLink.value = false;
    showForgetModal.value = true;
}

async function copyToClipboard(text) {
    if (typeof window !== 'undefined' && navigator.clipboard && navigator.clipboard.writeText) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch (e) {}
    }
    try {
        const input = document.createElement('textarea');
        input.value = text;
        input.style.position = 'fixed';
        input.style.opacity = '0';
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        document.body.removeChild(input);
        return true;
    } catch (e) {
        return false;
    }
}

function handleCopyModalLink() {
    if (!selectedParticipation.value) return;
    copyToClipboard(selectedParticipation.value.magic_url);
    copiedModalLink.value = true;
    setTimeout(() => {
        copiedModalLink.value = false;
    }, 2500);
}

function handleConfirmForget() {
    if (!selectedParticipation.value) return;
    isDisconnecting.value = true;
    router.post(route('participant.session.forget'), {
        token: selectedParticipation.value.token
    }, {
        onFinish: () => {
            isDisconnecting.value = false;
            showForgetModal.value = false;
            selectedParticipation.value = null;
        }
    });
}
</script>

<template>
    <Head>
        <title>Amigo Secreto Online Grátis — Sorteio no WhatsApp Sem E-mail | GiftMatch</title>
        <meta name="description" content="Organize e faça o sorteio de Amigo Secreto Online 100% grátis e sem limite de pessoas! Envie os links no WhatsApp sem exigir aplicativo, senha ou e-mail dos convidados." />
        <meta name="keywords" content="amigo secreto online, sorteio amigo secreto gratis, organizar amigo secreto online, amigo secreto whatsapp, amigo oculto online sem email, sorteador amigo secreto" />
        <link rel="canonical" href="https://giftmatch.online/" />
        <meta property="og:type" content="website" />
        <meta property="og:site_name" content="GiftMatch" />
        <meta property="og:title" content="Amigo Secreto Online Grátis — Sorteio no WhatsApp Sem E-mail | GiftMatch" />
        <meta property="og:description" content="Faça seu sorteio de Amigo Secreto Online 100% grátis! Sem planos pagos, sem app e sem exigir e-mail dos participantes." />
        <meta property="og:url" content="https://giftmatch.online/" />
        <meta property="og:image" content="https://giftmatch.online/og-home.jpg" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="Amigo Secreto Online Grátis — Sorteio no WhatsApp Sem E-mail | GiftMatch" />
        <meta name="twitter:description" content="Faça seu sorteio de Amigo Secreto Online 100% grátis! Sem planos pagos, sem app e sem exigir e-mail dos participantes." />
        <meta name="twitter:image" content="https://giftmatch.online/og-home.jpg" />
        <component :is="'script'" type="application/ld+json">
            {{ JSON.stringify(faqSchema) }}
        </component>
    </Head>

    <div class="min-h-screen min-h-dvh bg-slate-950 text-slate-100 selection:bg-rose-500 selection:text-white font-sans antialiased relative overflow-hidden flex flex-col justify-between">
        <!-- Ambient lighting (subtle & elegant) -->
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-gradient-to-b from-rose-600/15 via-rose-500/5 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute top-1/3 -right-40 w-[500px] h-[500px] bg-amber-500/10 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute bottom-10 -left-40 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-[140px] pointer-events-none"></div>

        <!-- Header / Navigation -->
        <header class="relative z-20 border-b border-slate-800/80 bg-slate-950/75 backdrop-blur-md sticky top-0">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-2">
                <Link :href="route('home')" class="flex items-center gap-2 transition-transform hover:scale-[1.02] shrink-0">
                    <ApplicationLogo />
                </Link>

                <nav class="flex items-center gap-2 sm:gap-3">
                    <a
                        href="#como-funciona"
                        class="hidden md:inline-block px-3 py-2 text-xs sm:text-sm font-semibold text-slate-300 hover:text-white transition-colors"
                    >
                        Como Funciona
                    </a>

                    <Link
                        :href="route('guides.index')"
                        class="px-2.5 sm:px-3 py-2 text-xs sm:text-sm font-semibold text-slate-300 hover:text-white transition-colors"
                    >
                        Guias e Dicas
                    </Link>

                    <template v-if="$page.props.auth.user">
                        <Link
                            :href="route('dashboard')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-rose-600 hover:bg-rose-500 text-white transition-all shadow-md shadow-rose-900/30"
                        >
                            <span>Meus Sorteios</span>
                            <ArrowRight class="w-4 h-4" />
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            v-if="canLogin"
                            :href="route('login')"
                            class="px-2.5 sm:px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-slate-300 hover:text-white transition-colors"
                        >
                            Entrar
                        </Link>
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="inline-flex items-center gap-1.5 px-3.5 sm:px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-rose-600 hover:bg-rose-500 shadow-md shadow-rose-900/30 transition-all hover:scale-[1.02] whitespace-nowrap"
                        >
                            <span>Criar Sorteio Grátis</span>
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="relative z-10 flex-grow">
            <!-- Hero Section -->
            <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-20 sm:pt-16 sm:pb-24 text-center">
                <!-- Active Participant Sessions Detected -->
                <div v-if="activeParticipations && activeParticipations.length > 0" class="mb-10 max-w-2xl mx-auto text-left space-y-3">
                    <div
                        v-for="p in activeParticipations"
                        :key="p.token"
                        class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-rose-950/70 via-slate-900/90 to-amber-950/50 border border-rose-500/35 p-5 shadow-xl shadow-rose-950/40 backdrop-blur-md"
                    >
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                    <CheckCircle2 class="w-3 h-3 text-rose-400" />
                                    <span>Sua Inscrição Ativa</span>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-white flex flex-wrap items-center gap-1.5">
                                    <span>Você está participando do evento:</span>
                                    <span class="text-rose-400 font-extrabold underline decoration-rose-500/40 underline-offset-4">{{ p.event_title }}</span>
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-300">
                                    Inscrito como <strong class="text-white font-semibold">{{ p.participant_name }}</strong>
                                    <span v-if="p.event_date" class="text-slate-400"> &bull; Festa: {{ p.event_date }}</span>
                                    <span v-else-if="p.draw_date" class="text-slate-400"> &bull; Sorteio: {{ p.draw_date }}</span>
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <Link
                                    :href="p.magic_url"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-rose-600 hover:bg-rose-500 text-white transition-all shadow-md shadow-rose-900/30 hover:scale-[1.02]"
                                >
                                    <Gift class="w-4 h-4" />
                                    <span>Acessar Meu Amigo</span>
                                    <ArrowRight class="w-3.5 h-3.5" />
                                </Link>

                                <button
                                    @click="openForgetModal(p)"
                                    type="button"
                                    class="inline-flex items-center gap-1.5 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-400 hover:text-rose-300 bg-slate-900/80 hover:bg-rose-950/40 border border-slate-800 hover:border-rose-800/50 transition-all cursor-pointer"
                                    title="Sair deste dispositivo"
                                >
                                    <LogOut class="w-3.5 h-3.5" />
                                    <span>Sair</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trust Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-950/60 border border-emerald-500/30 text-emerald-300 text-xs font-bold mb-6 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>100% Grátis para Sempre • Sem Planos Pagos • Sem E-mail Obrigatório</span>
                </div>

                <!-- Main SEO H1 Title -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black font-display tracking-tight text-white leading-tight max-w-4xl mx-auto text-balance">
                    Sorteio de Amigo Secreto Online <span class="inline-block pb-1 bg-gradient-to-r from-rose-400 via-rose-300 to-amber-300 bg-clip-text text-transparent">100% Grátis no WhatsApp</span>
                </h1>

                <!-- Anti-SaaS / Zero Friction Subtitle -->
                <p class="mt-6 text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl mx-auto font-normal text-pretty">
                    Organize seu amigo secreto (ou amigo oculto) para família, amigos ou empresa sem pagar nada e sem limite de participantes. Ninguém precisa baixar app, criar senha ou ter e-mail — envie tudo direto no WhatsApp.
                </p>

                <!-- Primary CTAs -->
                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3.5 max-w-md mx-auto sm:max-w-none">
                    <Link
                        :href="$page.props.auth.user ? route('events.create') : route('register')"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-xl text-sm sm:text-base font-bold text-white bg-rose-600 hover:bg-rose-500 shadow-lg shadow-rose-600/25 transition-all hover:scale-[1.01]"
                    >
                        <Gift class="w-5 h-5" />
                        <span>Começar Sorteio Grátis</span>
                    </Link>

                    <Link
                        :href="route('simulation')"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm sm:text-base font-bold text-amber-300 hover:text-white bg-slate-900/90 hover:bg-slate-800 border border-amber-500/30 hover:border-amber-400/50 shadow-md transition-all hover:scale-[1.01]"
                    >
                        <Gift class="w-4 h-4 text-amber-400" />
                        <span>Testar Simulação sem Cadastro</span>
                    </Link>

                    <a
                        href="#como-funciona"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm sm:text-base font-semibold text-slate-300 hover:text-white bg-slate-900 border border-slate-800 hover:border-slate-700 transition-colors"
                    >
                        <span>Como funciona</span>
                    </a>
                </div>

                <!-- Immediate "No Paywall" Reassurance Strip -->
                <div class="mt-5 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs text-slate-400 font-medium">
                    <span class="inline-flex items-center gap-1.5">
                        <Check class="w-3.5 h-3.5 text-emerald-400 shrink-0" />
                        <span>Não pede cartão de crédito</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <Check class="w-3.5 h-3.5 text-emerald-400 shrink-0" />
                        <span>Participantes ilimitados (10, 50 ou 100+)</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <Check class="w-3.5 h-3.5 text-emerald-400 shrink-0" />
                        <span>Convidados entram só com o nome</span>
                    </span>
                </div>

                <!-- 3-Step Micro Funnel (Clarity & Friction Reduction) -->
                <div class="mt-8 max-w-2xl mx-auto grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-3 text-left">
                    <div class="p-3.5 rounded-2xl bg-slate-900/80 border border-slate-800/80 flex items-center sm:flex-col sm:items-start gap-3 sm:gap-1.5 shadow-sm">
                        <div class="w-7 h-7 rounded-lg bg-rose-500/15 text-rose-400 font-extrabold text-xs flex items-center justify-center shrink-0">1</div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Crie em 30 segundos</h4>
                            <p class="text-[11px] text-slate-400">Nome, data e valor sugerido</p>
                        </div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-900/80 border border-slate-800/80 flex items-center sm:flex-col sm:items-start gap-3 sm:gap-1.5 shadow-sm">
                        <div class="w-7 h-7 rounded-lg bg-emerald-500/15 text-emerald-400 font-extrabold text-xs flex items-center justify-center shrink-0">2</div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Envie no WhatsApp</h4>
                            <p class="text-[11px] text-slate-400">Ninguém precisa baixar aplicativo</p>
                        </div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-900/80 border border-slate-800/80 flex items-center sm:flex-col sm:items-start gap-3 sm:gap-1.5 shadow-sm">
                        <div class="w-7 h-7 rounded-lg bg-amber-500/15 text-amber-400 font-extrabold text-xs flex items-center justify-center shrink-0">3</div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Sorteio sem spoilers</h4>
                            <p class="text-[11px] text-slate-400">Regras para casais não se tirarem</p>
                        </div>
                    </div>
                </div>

                <!-- Fast Join by Invite Code -->
                <div class="mt-10 max-w-md mx-auto">
                    <form @submit.prevent="goToInvite" class="relative flex items-center">
                        <input
                            v-model="inviteCodeInput"
                            type="text"
                            placeholder="Tem um código de convite? Ex: AS8K92"
                            class="w-full pl-4 pr-24 py-3 rounded-xl bg-slate-900/90 border border-slate-800 text-white placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 uppercase tracking-wider font-mono transition-all"
                        />
                        <button
                            type="submit"
                            :disabled="!inviteCodeInput.trim()"
                            class="absolute right-1.5 px-3.5 py-1.5 rounded-lg text-xs font-bold text-white bg-rose-600 hover:bg-rose-500 disabled:opacity-40 transition-all flex items-center gap-1"
                        >
                            <span>Entrar</span>
                            <ArrowRight class="w-3.5 h-3.5" />
                        </button>
                    </form>
                </div>

                <!-- Value Highlights -->
                <div class="mt-10 flex flex-wrap items-center justify-center gap-3 sm:gap-4 text-xs font-semibold text-slate-300">
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-900/90 border border-slate-800">
                        <CheckCircle2 class="w-4 h-4 text-emerald-400 shrink-0" />
                        <span>Grátis sem pegadinhas</span>
                    </div>
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-900/90 border border-slate-800">
                        <Smartphone class="w-4 h-4 text-sky-400 shrink-0" />
                        <span>Sem App e Sem Senha</span>
                    </div>
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-900/90 border border-slate-800">
                        <MessageCircle class="w-4 h-4 text-emerald-400 shrink-0" />
                        <span>Links Prontos para WhatsApp</span>
                    </div>
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-900/90 border border-slate-800">
                        <ShoppingBag class="w-4 h-4 text-amber-400 shrink-0" />
                        <span>Lista de Presentes e Tamanhos</span>
                    </div>
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-900/90 border border-slate-800">
                        <Sliders class="w-4 h-4 text-rose-400 shrink-0" />
                        <span>Regras para Casais</span>
                    </div>
                </div>
            </section>

            <!-- Anti-SaaS Free Guarantee & Transparency Section -->
            <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
                <div class="rounded-3xl bg-gradient-to-br from-emerald-950/35 via-slate-900/95 to-slate-900 border border-emerald-500/25 p-6 sm:p-8 shadow-xl">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                        <div class="lg:col-span-7 space-y-3">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                <ShieldCheck class="w-4 h-4 text-emerald-400" />
                                <span>Sem Planos Pagos • R$ 0,00 para Sempre</span>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-extrabold font-display text-white">
                                Tudo liberado de graça — sem trava depois do cadastro
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed text-pretty">
                                Sabe aqueles sites que deixam você cadastrar todo mundo e depois cobram para liberar o sorteio ou limitar acima de 5 pessoas? <strong class="text-white">Aqui não existe isso.</strong> O GiftMatch se mantém 100% gratuito apenas exibindo sugestões opcionais de presentes em lojas parceiras (Shopee e Mercado Livre).
                            </p>
                        </div>

                        <div class="lg:col-span-5 rounded-2xl bg-slate-950/70 border border-slate-800 p-4 sm:p-5 space-y-2.5 text-xs">
                            <div class="font-bold text-slate-200 uppercase tracking-wider text-[11px] pb-1 border-b border-slate-800">
                                Incluso gratuitamente em todo evento:
                            </div>
                            <div class="flex items-center gap-2 text-slate-200">
                                <CheckCircle2 class="w-4 h-4 text-emerald-400 shrink-0" />
                                <span>Participantes e grupos ilimitados o ano todo</span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-200">
                                <CheckCircle2 class="w-4 h-4 text-emerald-400 shrink-0" />
                                <span>Sorteio sem e-mail obrigatório para convidados</span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-200">
                                <CheckCircle2 class="w-4 h-4 text-emerald-400 shrink-0" />
                                <span>Bloqueio de casais e familiares sem custo extra</span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-200">
                                <CheckCircle2 class="w-4 h-4 text-emerald-400 shrink-0" />
                                <span>Lista de desejos, tamanhos e Bilhete Secreto</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Feature Cards Section -->
            <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20 mb-3">
                        Feito para Qualquer Pessoa Usar
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold font-display text-white">
                        Por que organizar seu amigo secreto aqui?
                    </h2>
                    <p class="mt-2 text-slate-400 text-xs sm:text-sm">
                        Fácil para quem organiza na firma, família ou turma, e sem burocracia para quem participa.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Feature 1: WhatsApp -->
                    <div class="p-6 sm:p-7 rounded-2xl bg-slate-900/80 border border-slate-800 transition-all hover:border-slate-700 space-y-3.5">
                        <div class="w-11 h-11 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                            <MessageCircle class="w-5 h-5" />
                        </div>
                        <h3 class="text-base sm:text-lg font-bold font-display text-white">Sorteio Direto no WhatsApp</h3>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            Não precisa do e-mail de ninguém! O GiftMatch cria links individuais secretos e mensagens prontas para você enviar em 1 clique no WhatsApp para cada pessoa, sem ninguém descobrir quem tirou quem.
                        </p>
                    </div>

                    <!-- Feature 2: Wishlist with Links & Sizes -->
                    <div class="p-6 sm:p-7 rounded-2xl bg-slate-900/80 border border-slate-800 transition-all hover:border-slate-700 space-y-3.5">
                        <div class="w-11 h-11 rounded-xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400">
                            <ShoppingBag class="w-5 h-5" />
                        </div>
                        <h3 class="text-base sm:text-lg font-bold font-display text-white">Lista de Presentes e Tamanhos</h3>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            Chega de errar no presente! Cada amigo informa o que gostaria de ganhar (com links da Shopee, Mercado Livre ou qualquer loja), numeração de roupa e calçado, gostos e alergias.
                        </p>
                    </div>

                    <!-- Feature 3: Anonymous Secret Notes -->
                    <div class="p-6 sm:p-7 rounded-2xl bg-slate-900/80 border border-slate-800 transition-all hover:border-slate-700 space-y-3.5">
                        <div class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                            <Lock class="w-5 h-5" />
                        </div>
                        <h3 class="text-base sm:text-lg font-bold font-display text-white">Bilhete Secreto 100% Anônimo</h3>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            Ficou com dúvida sobre uma cor, tamanho ou gosto? Mande uma pergunta anônima para quem você tirou. Ele(a) responde na tela dele(a) sem jamais descobrir quem tirou ele(a).
                        </p>
                    </div>

                    <!-- Feature 4: Themed Secret Santa -->
                    <div class="p-6 sm:p-7 rounded-2xl bg-slate-900/80 border border-slate-800 transition-all hover:border-slate-700 space-y-3.5">
                        <div class="w-11 h-11 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                            <Gift class="w-5 h-5" />
                        </div>
                        <h3 class="text-base sm:text-lg font-bold font-display text-white">Amigo Secreto Temático</h3>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            Tradicional, Amigo Chocolate, Caneca, Livro, Chinelo ou Amigo da Onça! Escolha o tema do evento e conte com um botão exclusivo que abre as sugestões de presentes ideais.
                        </p>
                    </div>

                    <!-- Feature 5: Zero Apps & Zero Passwords -->
                    <div class="p-6 sm:p-7 rounded-2xl bg-slate-900/80 border border-slate-800 transition-all hover:border-slate-700 space-y-3.5">
                        <div class="w-11 h-11 rounded-xl bg-sky-500/10 border border-sky-500/20 flex items-center justify-center text-sky-400">
                            <Smartphone class="w-5 h-5" />
                        </div>
                        <h3 class="text-base sm:text-lg font-bold font-display text-white">Zero Apps e Zero E-mail Obrigatório</h3>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            Os convidados não baixam nada na Play Store, não criam senha e nem precisam informar e-mail. Tudo funciona na hora no navegador de qualquer celular ou computador.
                        </p>
                    </div>

                    <!-- Feature 6: Couple Restrictions & Safety -->
                    <div class="p-6 sm:p-7 rounded-2xl bg-slate-900/80 border border-slate-800 transition-all hover:border-slate-700 space-y-3.5">
                        <div class="w-11 h-11 rounded-xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center text-purple-400">
                            <Sliders class="w-5 h-5" />
                        </div>
                        <h3 class="text-base sm:text-lg font-bold font-display text-white">Regras para Casais e Famílias</h3>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            Defina com apenas 1 clique quem não pode tirar quem (namorados, maridos e esposas, irmãos). Nosso algoritmo garante um sorteio matematicamente válido sem falhas.
                        </p>
                    </div>
                </div>
            </section>

            <!-- How It Works Section -->
            <section id="como-funciona" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
                <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-16">
                    <h2 class="text-2xl sm:text-3xl font-extrabold font-display text-white">
                        Como funciona em 3 passos
                    </h2>
                    <p class="mt-2 text-slate-400 text-xs sm:text-sm">
                        O organizador cria o grupo e todo o processo flui naturalmente.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Step 1 -->
                    <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 text-center flex flex-col items-center space-y-3">
                        <div class="w-10 h-10 rounded-full bg-rose-600 text-white font-bold text-sm flex items-center justify-center shadow-md shadow-rose-900/40">
                            1
                        </div>
                        <h3 class="text-base font-bold text-white">Cadastre o Evento</h3>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            Defina o nome do grupo, tema (ex: chocolate, tradicional), valor sugerido, data e local da festa.
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 text-center flex flex-col items-center space-y-3">
                        <div class="w-10 h-10 rounded-full bg-amber-500 text-slate-950 font-bold text-sm flex items-center justify-center shadow-md shadow-amber-900/40">
                            2
                        </div>
                        <h3 class="text-base font-bold text-white">Encaminhe o Link no WhatsApp</h3>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            Envie o convite pelo botão pronto. Cada amigo entra direto pelo navegador e cadastra seus presentes favoritos.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 text-center flex flex-col items-center space-y-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-500 text-white font-bold text-sm flex items-center justify-center shadow-md shadow-emerald-900/40">
                            3
                        </div>
                        <h3 class="text-base font-bold text-white">Sorteie & Compartilhe</h3>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            O sistema sorteia respeitando as restrições e disponibiliza os links de revelação protegidos para cada participante.
                        </p>
                    </div>
                </div>

                <!-- Call to action card -->
                <div class="mt-14 p-8 sm:p-10 rounded-2xl bg-slate-900 border border-slate-800 text-center space-y-5">
                    <h3 class="text-xl sm:text-2xl font-bold font-display text-white">
                        Pronto para sortear seu amigo secreto de graça?
                    </h3>
                    <p class="text-slate-400 text-xs sm:text-sm max-w-xl mx-auto">
                        Sem mensalidade, sem cartão e sem limite de participantes. Crie seu grupo em menos de 2 minutos!
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-1">
                        <Link
                            :href="$page.props.auth.user ? route('events.create') : route('register')"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm font-bold text-white bg-rose-600 hover:bg-rose-500 shadow-md shadow-rose-900/30 transition-all hover:scale-[1.01]"
                        >
                            <Gift class="w-4 h-4" />
                            <span>Criar Sorteio 100% Grátis</span>
                        </Link>
                        <Link
                            :href="route('simulation')"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm font-bold text-amber-300 hover:text-white bg-slate-800/90 hover:bg-slate-800 border border-amber-500/30 hover:border-amber-400/60 shadow-md shadow-amber-950/20 transition-all hover:scale-[1.01]"
                        >
                            <Gift class="w-4 h-4 text-amber-400" />
                            <span>Testar Simulação sem Cadastro</span>
                        </Link>
                    </div>
                </div>
            </section>

            <!-- FAQ (Perguntas Frequentes) Section -->
            <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20 mb-3">
                        <HelpCircle class="w-3.5 h-3.5" />
                        <span>Dúvidas Frequentes</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold font-display text-white">
                        Perguntas e Respostas
                    </h2>
                    <p class="mt-2 text-slate-400 text-xs sm:text-sm">
                        Tudo o que você precisa saber sobre como funciona o GiftMatch.
                    </p>
                </div>

                <div class="space-y-3">
                    <div
                        v-for="(faq, idx) in faqs"
                        :key="idx"
                        class="rounded-2xl bg-slate-900/80 border border-slate-800 overflow-hidden transition-colors"
                        :class="{ 'border-slate-700': openFaqIndex === idx }"
                    >
                        <button
                            @click="toggleFaq(idx)"
                            type="button"
                            class="w-full p-4 sm:p-5 flex items-center justify-between text-left gap-4 cursor-pointer hover:bg-slate-800/30 transition-colors"
                        >
                            <span class="text-sm sm:text-base font-bold text-white">
                                {{ faq.q }}
                            </span>
                            <ChevronDown
                                class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180 text-rose-400': openFaqIndex === idx }"
                            />
                        </button>

                        <div
                            v-show="openFaqIndex === idx"
                            class="px-4 pb-5 sm:px-5 sm:pb-6 text-xs sm:text-sm text-slate-300 leading-relaxed font-normal border-t border-slate-800/60 pt-3 animate-in fade-in"
                        >
                            {{ faq.a }}
                        </div>
                    </div>
                </div>
            </section>

            <!-- Central de Guias e Dicas em Destaque (SEO Hub) -->
            <section class="max-w-5xl mx-auto px-4 sm:px-6 w-full mt-14 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-800 pb-4">
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20 mb-2">
                            <BookOpen class="w-3.5 h-3.5" />
                            <span>Guias e Dicas de Amigo Secreto</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold font-display text-white">
                            Tudo para o seu Amigo Secreto ser Inesquecível
                        </h2>
                    </div>
                    <Link
                        :href="route('guides.index')"
                        class="inline-flex items-center gap-1 text-xs sm:text-sm font-bold text-rose-400 hover:text-rose-300 transition-colors shrink-0"
                    >
                        <span>Ver todos os 14 guias</span>
                        <ArrowRight class="w-4 h-4" />
                    </Link>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <Link
                        :href="route('guides.show', 'como-organizar-amigo-secreto-online')"
                        class="p-5 rounded-2xl bg-slate-900/80 border border-emerald-500/30 hover:border-emerald-500/60 hover:bg-slate-900 transition-all space-y-2 flex flex-col justify-between group shadow-sm"
                    >
                        <div class="space-y-1.5">
                            <span class="text-[11px] font-bold text-emerald-400 uppercase tracking-wide">Guia Completo • Sem E-mail</span>
                            <h3 class="text-sm font-bold text-white group-hover:text-emerald-300 transition-colors line-clamp-2">
                                Organizar Amigo Secreto Online Sem E-mail
                            </h3>
                            <p class="text-xs text-slate-400 line-clamp-2">
                                Passo a passo 2026: sorteio rápido no WhatsApp, sem senhas e sem exigir e-mail dos convidados.
                            </p>
                        </div>
                        <span class="text-xs font-semibold text-emerald-400 inline-flex items-center gap-1 pt-2">
                            <span>Ler guia</span>
                            <ArrowRight class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" />
                        </span>
                    </Link>

                    <Link
                        :href="route('guides.show', 'amigo-secreto-da-onca-como-funciona-regras-ideias')"
                        class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-rose-500/40 hover:bg-slate-900 transition-all space-y-2 flex flex-col justify-between group shadow-sm"
                    >
                        <div class="space-y-1.5">
                            <span class="text-[11px] font-bold text-amber-400 uppercase tracking-wide">Brincadeiras</span>
                            <h3 class="text-sm font-bold text-white group-hover:text-rose-300 transition-colors line-clamp-2">
                                Amigo da Onça: Regras e 30 Ideias de Presentes
                            </h3>
                            <p class="text-xs text-slate-400 line-clamp-2">
                                Dinâmica de roubo de presentes e brincadeiras sem constranger ninguém.
                            </p>
                        </div>
                        <span class="text-xs font-semibold text-rose-400 inline-flex items-center gap-1 pt-2">
                            <span>Ler guia</span>
                            <ArrowRight class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" />
                        </span>
                    </Link>

                    <Link
                        :href="route('guides.show', 'amigo-secreto-whatsapp-sem-spoiler')"
                        class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-rose-500/40 hover:bg-slate-900 transition-all space-y-2 flex flex-col justify-between group shadow-sm"
                    >
                        <div class="space-y-1.5">
                            <span class="text-[11px] font-bold text-emerald-400 uppercase tracking-wide">Organização</span>
                            <h3 class="text-sm font-bold text-white group-hover:text-rose-300 transition-colors line-clamp-2">
                                Como Fazer Amigo Secreto no WhatsApp Sem Spoiler
                            </h3>
                            <p class="text-xs text-slate-400 line-clamp-2">
                                Envie os links secretos individuais sem ninguém descobrir quem tirou quem.
                            </p>
                        </div>
                        <span class="text-xs font-semibold text-rose-400 inline-flex items-center gap-1 pt-2">
                            <span>Ler guia</span>
                            <ArrowRight class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" />
                        </span>
                    </Link>

                    <Link
                        :href="route('guides.show', 'regras-restricoes-casais-amigo-secreto')"
                        class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-rose-500/40 hover:bg-slate-900 transition-all space-y-2 flex flex-col justify-between group shadow-sm"
                    >
                        <div class="space-y-1.5">
                            <span class="text-[11px] font-bold text-indigo-400 uppercase tracking-wide">Regras</span>
                            <h3 class="text-sm font-bold text-white group-hover:text-rose-300 transition-colors line-clamp-2">
                                Como Evitar que Casais se Tirem no Sorteio
                            </h3>
                            <p class="text-xs text-slate-400 line-clamp-2">
                                Como funciona o algoritmo de restrições para casais e familiares.
                            </p>
                        </div>
                        <span class="text-xs font-semibold text-rose-400 inline-flex items-center gap-1 pt-2">
                            <span>Ler guia</span>
                            <ArrowRight class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" />
                        </span>
                    </Link>
                </div>
            </section>

            <!-- Affiliate Partner Deals (Shopee & Mercado Livre) -->
            <div class="max-w-4xl mx-auto px-4 w-full mt-8">
                <AffiliateRecommendations
                    title="Ideias e Ofertas de Presentes para Amigo Secreto"
                    subtitle="Garanta seu presente com descontos exclusivos, cupons e frete grátis nas maiores lojas do Brasil:"
                />
            </div>
        </main>

        <!-- Footer -->
        <footer class="relative z-10 border-t border-slate-800/80 py-6 text-xs text-slate-500 bg-slate-950">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <ApplicationLogo />
                </div>
                <div class="flex flex-wrap items-center justify-center gap-4 text-xs text-slate-400">
                    <Link :href="route('guides.index')" class="hover:text-rose-400 transition-colors text-rose-300/90 font-medium">Guias e Dicas</Link>
                    <span>&bull;</span>
                    <Link :href="route('terms')" class="hover:text-rose-400 transition-colors">Termos de Uso</Link>
                    <span>&bull;</span>
                    <Link :href="route('privacy')" class="hover:text-rose-400 transition-colors">Política de Privacidade</Link>
                    <span>&bull;</span>
                    <span>GiftMatch &bull; Amigo Secreto Online sem complicações</span>
                </div>
            </div>
        </footer>

        <!-- Modal de Confirmação para Sair da Sessão -->
        <div
            v-if="showForgetModal && selectedParticipation"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm animate-in fade-in"
        >
            <div class="relative w-full max-w-lg rounded-2xl bg-slate-900 border border-slate-700/80 p-6 shadow-2xl text-left space-y-5">
                <!-- Close button -->
                <button
                    @click="showForgetModal = false"
                    class="absolute top-4 right-4 p-1 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition-colors"
                >
                    <X class="w-5 h-5" />
                </button>

                <!-- Header -->
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0">
                        <AlertTriangle class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">
                            Atenção: Guarde seu link antes de sair!
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Evento: <strong class="text-slate-200">{{ selectedParticipation.event_title }}</strong>
                        </p>
                    </div>
                </div>

                <!-- Body / Warning -->
                <div class="space-y-3 text-xs sm:text-sm text-slate-300 leading-relaxed bg-slate-950/60 p-4 rounded-xl border border-slate-800">
                    <p>
                        Você não possui senha cadastrada. Para acessar novamente o seu amigo secreto e visualizar os presentes neste ou em outro aparelho, <strong>você precisará deste link exclusivo</strong>.
                    </p>
                    <p class="text-rose-300/90 font-medium">
                        Se você sair sem copiar o link, não conseguirá abrir seu amigo secreto a não ser que peça o link novamente para o organizador.
                    </p>
                </div>

                <!-- Link Copy Box -->
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        Seu Link Exclusivo de Acesso:
                    </label>
                    <div class="flex items-center gap-2">
                        <input
                            type="text"
                            readonly
                            :value="selectedParticipation.magic_url"
                            class="flex-1 px-3 py-2 text-xs bg-slate-950 border border-slate-800 rounded-xl text-slate-200 font-mono focus:outline-none select-all"
                        />
                        <button
                            @click="handleCopyModalLink"
                            type="button"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold text-white transition-all shrink-0 cursor-pointer"
                            :class="copiedModalLink ? 'bg-emerald-600' : 'bg-rose-600 hover:bg-rose-500'"
                        >
                            <Check v-if="copiedModalLink" class="w-3.5 h-3.5" />
                            <Copy v-else class="w-3.5 h-3.5" />
                            <span>{{ copiedModalLink ? 'Copiado!' : 'Copiar Link' }}</span>
                        </button>
                    </div>
                    <p class="text-[11px] text-slate-400">
                        💡 Cole no seu WhatsApp ou guarde nos favoritos antes de confirmar a saída.
                    </p>
                </div>

                <!-- Modal Footer Actions -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-2">
                    <button
                        @click="showForgetModal = false"
                        type="button"
                        class="w-full sm:w-auto px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-300 hover:text-white bg-slate-800 hover:bg-slate-700 transition-colors"
                    >
                        Cancelar e Continuar Conectado
                    </button>
                    <button
                        @click="handleConfirmForget"
                        :disabled="isDisconnecting"
                        type="button"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-red-600 hover:bg-red-500 disabled:opacity-50 transition-all cursor-pointer shadow-md shadow-red-950/40"
                    >
                        <LogOut class="w-4 h-4" />
                        <span>{{ isDisconnecting ? 'Saindo...' : 'Confirmar e Sair' }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
