<script setup lang="ts">
import { useElementVisibility, usePreferredReducedMotion, useRafFn } from '@vueuse/core';
import { computed, ref, watch } from 'vue';

/** Three minutes on stage, shown as a clock that runs once: one minute each for the problem, the solution and the team. */
const parts = [
    { title: 'Проблемот', text: 'Што не е во ред и кому му пречи. Една реченица е доволна.' },
    { title: 'Решението', text: 'Што правите вие и како тоа го менува денот на некого.' },
    { title: 'Вие', text: 'Зошто токму вашиот тим и што ви треба за да почнете.' },
];

const element = ref<HTMLElement | null>(null);
const isVisible = useElementVisibility(element, { threshold: 0.5 });
const motion = usePreferredReducedMotion();
const elapsed = ref(0);
const total = 18;

const { pause, resume } = useRafFn(
    ({ delta }) => {
        elapsed.value = Math.min(total, elapsed.value + delta / 1000);

        if (elapsed.value >= total) {
            pause();
        }
    },
    { immediate: false },
);

watch(isVisible, (visible) => {
    if (visible && motion.value !== 'reduce' && elapsed.value < total) {
        resume();
    } else {
        pause();
    }
});

const progress = computed(() => (motion.value === 'reduce' ? 1 : elapsed.value / total));
const clock = computed(() => {
    const left = Math.ceil(180 * (1 - progress.value));

    return `${Math.floor(left / 60)}:${String(left % 60).padStart(2, '0')}`;
});
const active = computed(() => Math.min(2, Math.floor(progress.value * 3)));
</script>

<template>
    <div ref="element" class="grid gap-10 lg:grid-cols-[22rem_1fr] lg:gap-24">
        <div>
            <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                Три минути. <span class="text-[#93a39a]">Три работи.</span>
            </h2>
            <p v-reveal="80" class="mt-5 max-w-sm text-lg leading-relaxed text-[#4c6156]">
                Не ти треба совршен говор. Менторите ќе вежбаат со тебе, а сцената е твоја само три минути.
            </p>
            <p class="mt-8 font-[Montserrat] text-7xl font-black tracking-[-0.04em] text-[#16a34a] tabular-nums lg:text-8xl" aria-hidden="true">
                {{ clock }}
            </p>
        </div>

        <ol class="grid gap-3 sm:grid-cols-3 lg:content-end">
            <li
                v-for="(part, index) in parts"
                :key="part.title"
                class="relative overflow-hidden rounded-2xl p-6 ring-2 transition duration-500"
                :class="index === active ? 'bg-[#054a29] text-white shadow-[5px_5px_0_0_#bef264] ring-[#054a29]' : 'bg-white ring-[#0a1f14]'"
            >
                <p class="text-sm font-medium tabular-nums" :class="index === active ? 'text-[#bef264]' : 'text-[#16a34a]'">
                    {{ index }}:00 – {{ index + 1 }}:00
                </p>
                <h3 class="mt-3 font-[Montserrat] text-lg font-black tracking-tight uppercase">{{ part.title }}</h3>
                <p class="mt-2 leading-relaxed" :class="index === active ? 'text-white/75' : 'text-[#4c6156]'">{{ part.text }}</p>
                <span
                    class="absolute inset-x-0 bottom-0 h-1.5 origin-left bg-[#bef264]"
                    :style="{ transform: `scaleX(${Math.min(1, Math.max(0, progress * 3 - index))})` }"
                    aria-hidden="true"
                ></span>
            </li>
        </ol>
    </div>
</template>
