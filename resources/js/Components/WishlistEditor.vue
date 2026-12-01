<script setup>
import { ref, computed, nextTick } from 'vue';
import { Plus, Trash2, Link as LinkIcon, Gift, FileText, Sparkles, X } from 'lucide-vue-next';

const props = defineProps({
    modelValue: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['update:modelValue']);

const QUICK_IDEAS = [
    'Livro',
    'Caneca criativa',
    'Chocolate / Doces',
    'Camiseta',
    'Perfume',
    'Garrafa térmica',
    'Fone de ouvido',
    'Vale-presente',
];

const expandedNotes = ref(new Set());
const expandedUrls = ref(new Set());
const titleRefs = ref([]);
const notesRefs = ref([]);
const urlRefs = ref([]);

function shiftSetAfterRemove(setRef, removedIndex) {
    const next = new Set();
    for (const idx of setRef.value) {
        if (idx < removedIndex) {
            next.add(idx);
        } else if (idx > removedIndex) {
            next.add(idx - 1);
        }
    }
    setRef.value = next;
}

function isNotesVisible(index) {
    return expandedNotes.value.has(index) || Boolean(props.modelValue[index]?.notes?.trim());
}

function isUrlVisible(index) {
    return expandedUrls.value.has(index) || Boolean(props.modelValue[index]?.url?.trim());
}

function openNotes(index) {
    const next = new Set(expandedNotes.value);
    next.add(index);
    expandedNotes.value = next;
    nextTick(() => {
        notesRefs.value[index]?.focus();
    });
}

function openUrl(index) {
    const next = new Set(expandedUrls.value);
    next.add(index);
    expandedUrls.value = next;
    nextTick(() => {
        urlRefs.value[index]?.focus();
    });
}

function removeNotes(index) {
    const next = new Set(expandedNotes.value);
    next.delete(index);
    expandedNotes.value = next;
    updateField(index, 'notes', '');
}

function removeUrl(index) {
    const next = new Set(expandedUrls.value);
    next.delete(index);
    expandedUrls.value = next;
    updateField(index, 'url', '');
}

function focusItemTitle(index) {
    nextTick(() => {
        const el = titleRefs.value[index];
        if (el) {
            el.focus();
            el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    });
}

function addItem(presetTitle = '') {
    if (presetTitle) {
        const emptyIndex = props.modelValue.findIndex((item) => !item.title?.trim());
        if (emptyIndex !== -1) {
            updateField(emptyIndex, 'title', presetTitle);
            return;
        }
    }

    const updated = [...props.modelValue, { title: presetTitle, url: '', notes: '' }];
    emit('update:modelValue', updated);

    if (!presetTitle) {
        focusItemTitle(updated.length - 1);
    }
}

function removeItem(index) {
    shiftSetAfterRemove(expandedNotes, index);
    shiftSetAfterRemove(expandedUrls, index);
    const updated = props.modelValue.filter((_, i) => i !== index);
    emit('update:modelValue', updated);
}

function updateField(index, field, value) {
    const updated = props.modelValue.map((item, i) => {
        if (i === index) {
            return { ...item, [field]: value };
        }
        return item;
    });
    emit('update:modelValue', updated);
}

function normalizeUrl(index) {
    const raw = (props.modelValue[index]?.url || '').trim();
    if (!raw) return;

    if (!/^https?:\/\//i.test(raw) && /^[^\s]+\.[^\s]{2,}/.test(raw)) {
        updateField(index, 'url', `https://${raw}`);
    }
}

function onTitleEnter(index) {
    const currentTitle = (props.modelValue[index]?.title || '').trim();
    if (currentTitle && index === props.modelValue.length - 1) {
        addItem();
    }
}

const availableQuickIdeas = computed(() => {
    const existing = new Set(
        props.modelValue
            .map((item) => (item.title || '').trim().toLowerCase())
            .filter(Boolean)
    );
    return QUICK_IDEAS.filter((idea) => !existing.has(idea.toLowerCase()));
});
</script>

<template>
    <div class="space-y-3.5">
        <div class="flex items-center justify-between gap-2">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-200">
                    Presentes que você gostaria de ganhar
                </label>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Basta digitar o nome do presente. Detalhes e links são opcionais.
                </p>
            </div>
            <button
                type="button"
                @click="addItem()"
                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold text-rose-300 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/25 transition-colors shrink-0 cursor-pointer"
            >
                <Plus class="w-3.5 h-3.5" />
                <span>Novo item</span>
            </button>
        </div>

        <!-- Empty State -->
        <div
            v-if="modelValue.length === 0"
            class="p-5 rounded-2xl border-2 border-dashed border-slate-700/90 bg-slate-800/35 text-center space-y-3"
        >
            <div class="w-10 h-10 rounded-2xl bg-rose-500/15 text-rose-400 flex items-center justify-center mx-auto">
                <Gift class="w-5 h-5" />
            </div>
            <div class="space-y-1">
                <p class="text-sm font-semibold text-slate-200">
                    Sua lista ainda está vazia
                </p>
                <p class="text-xs text-slate-400">
                    Adicione opções variadas para ajudar quem tirou você a acertar em cheio!
                </p>
            </div>
            <button
                type="button"
                @click="addItem()"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-500 shadow-sm transition-all cursor-pointer"
            >
                <Plus class="w-4 h-4" />
                <span>Adicionar Primeiro Presente</span>
            </button>
        </div>

        <!-- Items List -->
        <div v-else class="space-y-3">
            <div
                v-for="(item, index) in modelValue"
                :key="index"
                class="p-4 rounded-2xl bg-slate-800/80 border border-slate-700/85 space-y-3 transition-all shadow-sm"
            >
                <!-- Card Header -->
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-slate-200 flex items-center gap-1.5">
                        <Gift class="w-3.5 h-3.5 text-rose-400 shrink-0" />
                        <span>Presente {{ index + 1 }}</span>
                    </span>
                    <button
                        type="button"
                        @click="removeItem(index)"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold text-slate-400 hover:text-rose-300 hover:bg-rose-950/40 transition-colors cursor-pointer"
                        aria-label="Remover este presente"
                        title="Remover este presente"
                    >
                        <Trash2 class="w-3.5 h-3.5" />
                        <span>Remover</span>
                    </button>
                </div>

                <!-- Main Gift Name Input -->
                <div>
                    <label :for="`wishlist-title-${index}`" class="block text-[11px] font-semibold text-slate-300 mb-1">
                        Nome do presente <span class="text-rose-400">*</span>
                    </label>
                    <input
                        :id="`wishlist-title-${index}`"
                        :ref="(el) => (titleRefs[index] = el)"
                        :value="item.title"
                        @input="updateField(index, 'title', $event.target.value)"
                        @keydown.enter.prevent="onTitleEnter(index)"
                        type="text"
                        placeholder="Ex: Camisa azul, Livro, Perfume, Caneca..."
                        class="w-full px-3.5 py-2.5 rounded-xl text-sm border border-slate-700 bg-slate-900 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-colors"
                    />
                </div>

                <!-- Optional Notes (Full Width when open/filled) -->
                <div v-if="isNotesVisible(index)" class="space-y-1">
                    <div class="flex items-center justify-between">
                        <label :for="`wishlist-notes-${index}`" class="text-[11px] font-semibold text-slate-300 flex items-center gap-1">
                            <FileText class="w-3 h-3 text-slate-400" />
                            <span>Detalhes (opcional)</span>
                        </label>
                        <button
                            type="button"
                            @click="removeNotes(index)"
                            class="text-[11px] text-slate-400 hover:text-rose-300 inline-flex items-center gap-0.5 cursor-pointer"
                            aria-label="Remover detalhes"
                        >
                            <X class="w-3 h-3" />
                            <span>Limpar</span>
                        </button>
                    </div>
                    <input
                        :id="`wishlist-notes-${index}`"
                        :ref="(el) => (notesRefs[index] = el)"
                        :value="item.notes"
                        @input="updateField(index, 'notes', $event.target.value)"
                        @keydown.enter.prevent
                        type="text"
                        placeholder="Ex: Cor preta, tamanho G, marca ou edição..."
                        class="w-full px-3.5 py-2 rounded-xl text-sm border border-slate-700 bg-slate-900 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-colors"
                    />
                </div>

                <!-- Optional URL (Full Width when open/filled) -->
                <div v-if="isUrlVisible(index)" class="space-y-1">
                    <div class="flex items-center justify-between">
                        <label :for="`wishlist-url-${index}`" class="text-[11px] font-semibold text-slate-300 flex items-center gap-1">
                            <LinkIcon class="w-3 h-3 text-slate-400" />
                            <span>Link da loja (opcional)</span>
                        </label>
                        <button
                            type="button"
                            @click="removeUrl(index)"
                            class="text-[11px] text-slate-400 hover:text-rose-300 inline-flex items-center gap-0.5 cursor-pointer"
                            aria-label="Remover link"
                        >
                            <X class="w-3 h-3" />
                            <span>Limpar</span>
                        </button>
                    </div>
                    <input
                        :id="`wishlist-url-${index}`"
                        :ref="(el) => (urlRefs[index] = el)"
                        :value="item.url"
                        @input="updateField(index, 'url', $event.target.value)"
                        @blur="normalizeUrl(index)"
                        @keydown.enter.prevent
                        type="text"
                        inputmode="url"
                        placeholder="Cole o link da Shopee, Mercado Livre ou outra loja..."
                        class="w-full px-3.5 py-2 rounded-xl text-sm border border-slate-700 bg-slate-900 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-colors"
                    />
                </div>

                <!-- Quick Optional Field Toggles (only shown if hidden) -->
                <div
                    v-if="!isNotesVisible(index) || !isUrlVisible(index)"
                    class="flex flex-wrap items-center gap-2 pt-0.5"
                >
                    <button
                        v-if="!isNotesVisible(index)"
                        type="button"
                        @click="openNotes(index)"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[11px] font-semibold text-slate-300 bg-slate-900/80 hover:bg-slate-900 border border-slate-700/80 hover:border-slate-600 transition-colors cursor-pointer"
                    >
                        <FileText class="w-3 h-3 text-amber-400" />
                        <span>+ Detalhes (cor, marca...)</span>
                    </button>

                    <button
                        v-if="!isUrlVisible(index)"
                        type="button"
                        @click="openUrl(index)"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[11px] font-semibold text-slate-300 bg-slate-900/80 hover:bg-slate-900 border border-slate-700/80 hover:border-slate-600 transition-colors cursor-pointer"
                    >
                        <LinkIcon class="w-3 h-3 text-sky-400" />
                        <span>+ Colar link da loja</span>
                    </button>
                </div>
            </div>

            <button
                type="button"
                @click="addItem()"
                class="w-full py-2.5 rounded-xl border border-dashed border-slate-700 text-xs font-bold text-slate-300 hover:text-rose-300 hover:border-rose-500/60 bg-slate-800/40 hover:bg-slate-800/80 flex items-center justify-center gap-1.5 transition-all shadow-sm cursor-pointer"
            >
                <Plus class="w-4 h-4" />
                <span>Adicionar Outro Presente</span>
            </button>
        </div>

        <!-- One-Tap Quick Suggestions -->
        <div v-if="availableQuickIdeas.length > 0" class="pt-1 space-y-2">
            <div class="text-[11px] font-semibold text-slate-400 flex items-center gap-1.5">
                <Sparkles class="w-3.5 h-3.5 text-amber-400 shrink-0" />
                <span>Sem ideias? Toque para adicionar rápido:</span>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <button
                    v-for="idea in availableQuickIdeas"
                    :key="idea"
                    type="button"
                    @click="addItem(idea)"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-medium text-slate-300 bg-slate-800/90 hover:bg-rose-500/20 hover:text-rose-200 border border-slate-700/80 hover:border-rose-500/40 transition-colors cursor-pointer"
                >
                    <Plus class="w-3 h-3 text-rose-400" />
                    <span>{{ idea }}</span>
                </button>
            </div>
        </div>
    </div>
</template>
