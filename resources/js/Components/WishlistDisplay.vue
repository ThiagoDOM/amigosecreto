<script setup>
import { computed } from 'vue';
import { parseWishlist } from '@/Utils/formatters';
import { Gift, ExternalLink, FileText, ShoppingBag, Truck } from 'lucide-vue-next';

const props = defineProps({
    wishlist: {
        type: [String, Array],
        default: () => [],
    },
    showSearchSuggestions: {
        type: Boolean,
        default: true,
    },
    emptyText: {
        type: String,
        default: 'Nenhum presente ou link especificado.',
    },
});

const items = computed(() => {
    return parseWishlist(props.wishlist);
});

const mlTool = import.meta.env.VITE_MERCADOLIVRE_AFFILIATE_TOOL || '';
const mlWord = import.meta.env.VITE_MERCADOLIVRE_AFFILIATE_WORD || '';
const shopeePid = import.meta.env.VITE_SHOPEE_AFFILIATE_PID || '';

function safeExternalUrl(url) {
    const raw = (url || '').trim();
    if (!raw) return '';
    if (/^https?:\/\//i.test(raw)) return raw;
    return `https://${raw}`;
}

function getShopeeSearchUrl(query) {
    const encoded = encodeURIComponent(query);
    if (shopeePid) {
        return `https://shopee.com.br/search?keyword=${encoded}&utm_source=${shopeePid}&utm_medium=affiliates&mmp_pid=${shopeePid}`;
    }
    return `https://shopee.com.br/search?keyword=${encoded}`;
}

function getMercadoLivreSearchUrl(query) {
    const encoded = encodeURIComponent(query);
    if (mlTool) {
        return `https://lista.mercadolivre.com.br/${encoded}?matt_tool=${mlTool}&matt_word=${mlWord}&forceInApp=true`;
    }
    return `https://lista.mercadolivre.com.br/${encoded}`;
}
</script>

<template>
    <div class="space-y-2.5">
        <div
            v-if="items.length === 0"
            class="text-xs text-slate-400 py-5 px-4 rounded-2xl bg-slate-950/40 border border-dashed border-slate-800 text-center font-medium"
        >
            {{ emptyText }}
        </div>

        <div v-else class="space-y-2.5">
            <div
                v-for="(item, idx) in items"
                :key="idx"
                class="p-3.5 sm:p-4 rounded-2xl bg-slate-800/75 border border-slate-700/80 shadow-sm space-y-2.5 transition-all hover:border-slate-600"
            >
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2.5">
                    <div class="space-y-1 min-w-0">
                        <div class="font-bold text-sm text-white flex items-start gap-2 leading-snug">
                            <Gift class="w-4 h-4 text-rose-400 shrink-0 mt-0.5" />
                            <span class="break-words">{{ item.title }}</span>
                        </div>
                        <div v-if="item.notes" class="text-xs text-slate-300 flex items-start gap-1.5 pl-6 leading-relaxed">
                            <FileText class="w-3.5 h-3.5 text-slate-400 shrink-0 mt-0.5" />
                            <span class="break-words">{{ item.notes }}</span>
                        </div>
                    </div>

                    <!-- User Provided Direct Link -->
                    <a
                        v-if="item.url"
                        :href="safeExternalUrl(item.url)"
                        target="_blank"
                        rel="noopener noreferrer sponsored"
                        class="self-start shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-rose-200 bg-rose-500/15 border border-rose-500/30 hover:bg-rose-500/25 transition-colors"
                        title="Abrir link indicado"
                    >
                        <span>Ver link indicado</span>
                        <ExternalLink class="w-3.5 h-3.5" />
                    </a>
                </div>

                <!-- Smart Search Shortcuts (Only shown when browsing friend's wishlist) -->
                <div
                    v-if="showSearchSuggestions"
                    class="pt-2 border-t border-slate-700/50 flex flex-wrap items-center gap-2 pl-0 sm:pl-6"
                >
                    <span class="text-[11px] font-medium text-slate-400">Buscar em:</span>
                    <a
                        :href="getShopeeSearchUrl(item.title)"
                        target="_blank"
                        rel="noopener noreferrer sponsored"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-semibold text-[#ff7b59] bg-[#EE4D2D]/10 hover:bg-[#EE4D2D]/20 border border-[#EE4D2D]/25 transition-colors"
                        title="Pesquisar este produto na Shopee"
                    >
                        <ShoppingBag class="w-3 h-3 text-[#EE4D2D]" />
                        <span>Shopee</span>
                    </a>

                    <a
                        :href="getMercadoLivreSearchUrl(item.title)"
                        target="_blank"
                        rel="noopener noreferrer sponsored"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-semibold text-amber-300 bg-amber-400/10 hover:bg-amber-400/20 border border-amber-400/25 transition-colors"
                        title="Pesquisar este produto no Mercado Livre"
                    >
                        <Truck class="w-3 h-3 text-amber-400" />
                        <span>Mercado Livre</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>
