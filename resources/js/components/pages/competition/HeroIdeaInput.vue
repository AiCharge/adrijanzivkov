<script setup lang="ts">
import { ArrowRight } from '@lucide/vue';
import { usePreferredReducedMotion } from '@vueuse/core';
import { onBeforeUnmount, onMounted, ref } from 'vue';

/** The first thing to do on the page: write the idea, or go on without one. Examples are typed into the empty field. */
const emit = defineEmits<{ start: [idea: string] }>();

const examples = [
    'апликација за заеднички превоз',
    'место каде учиме и работиме заедно',
    'онлајн продавница за домашни производи',
    'игра преку која се учи историја',
];

const idea = ref('');
const typed = ref(examples[0]);
const motion = usePreferredReducedMotion();
let timer = 0;

function wait(milliseconds: number): Promise<void> {
    return new Promise((resolve) => (timer = window.setTimeout(resolve, milliseconds)));
}

async function typeExamples(): Promise<void> {
    for (let index = 0; ; index = (index + 1) % examples.length) {
        for (let length = 0; length <= examples[index].length; length++) {
            typed.value = examples[index].slice(0, length);
            await wait(48);
        }

        await wait(1700);

        for (let length = examples[index].length; length >= 0; length--) {
            typed.value = examples[index].slice(0, length);
            await wait(20);
        }

        await wait(250);
    }
}

onMounted(() => {
    if (motion.value !== 'reduce') {
        typeExamples();
    }
});

onBeforeUnmount(() => clearTimeout(timer));
</script>

<template>
    <div>
        <form
            class="group relative flex items-center rounded-2xl bg-white p-1.5 shadow-[0_1px_2px_rgba(10,31,20,.06),0_12px_40px_-12px_rgba(10,31,20,.22)] ring-1 ring-[#0a1f14]/10 transition focus-within:ring-2 focus-within:ring-[#1f9d5b]"
            @submit.prevent="emit('start', idea)"
        >
            <div class="relative min-w-0 flex-1">
                <label for="hero-idea" class="sr-only">Твојата идеја</label>
                <input
                    id="hero-idea"
                    v-model="idea"
                    type="text"
                    maxlength="300"
                    autocomplete="off"
                    class="w-full bg-transparent px-4 py-3 text-base text-[#0a1f14] outline-none"
                />
                <span
                    v-if="!idea"
                    class="pointer-events-none absolute inset-0 flex items-center overflow-hidden px-4 text-base whitespace-nowrap text-[#7d8f85]"
                    aria-hidden="true"
                >
                    {{ typed }}<span class="ml-px h-5 w-px animate-pulse bg-[#1f9d5b] motion-reduce:hidden"></span>
                </span>
            </div>
            <button
                type="submit"
                class="inline-flex shrink-0 cursor-pointer items-center gap-2 rounded-xl bg-[#054a29] px-5 py-3 text-[15px] font-medium text-white transition hover:bg-[#0b6a3d] active:scale-[.98]"
            >
                Почни тука
                <ArrowRight class="size-4 transition-transform group-hover:translate-x-0.5" />
            </button>
        </form>
        <button
            type="button"
            class="mt-3 cursor-pointer px-1 text-[15px] font-semibold text-[#054a29] underline decoration-[#bef264] decoration-[3px] underline-offset-4 transition hover:text-[#16a34a]"
            @click="emit('start', '')"
        >
            Немаш идеја? Пријави се и без неа →
        </button>
    </div>
</template>
