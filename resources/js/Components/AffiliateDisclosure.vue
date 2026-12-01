<script setup>
import { ref } from 'vue';
import { Info } from 'lucide-vue-next';

defineProps({
    text: {
        type: String,
        default: 'Os links acima são de parceiros afiliados. Comprando por eles, você paga o mesmo valor (aproveitando os mesmos descontos e cupons) e o GiftMatch recebe uma pequena comissão das lojas parceiras, ajudando a manter nossa plataforma gratuita, rápida e sem cobranças para você e seus amigos!',
    },
});

const isExpanded = ref(false);
</script>

<template>
    <div class="text-[11px] text-slate-400">
        <div class="inline-flex items-center gap-1.5">
            <span class="font-medium text-slate-400">Link de afiliado</span>
            <button
                type="button"
                @click="isExpanded = !isExpanded"
                :aria-expanded="isExpanded"
                aria-label="Ver detalhes sobre link de afiliado"
                title="Saiba mais"
                class="inline-flex items-center justify-center w-4 h-4 rounded-full text-[10px] font-bold border transition-colors cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-500/40"
                :class="isExpanded
                    ? 'bg-amber-500/20 text-amber-300 border-amber-500/40'
                    : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700 hover:text-white'"
            >
                ?
            </button>
        </div>

        <div
            v-if="isExpanded"
            class="mt-2.5 p-3 rounded-xl bg-slate-950/70 border border-slate-800 flex items-start gap-2 text-[11px] text-slate-400 leading-relaxed text-pretty"
        >
            <Info class="w-3.5 h-3.5 text-amber-400/90 shrink-0 mt-0.5" />
            <p>
                <strong class="text-slate-300">Aviso de Transparência:</strong>
                {{ text }}
            </p>
        </div>
    </div>
</template>
