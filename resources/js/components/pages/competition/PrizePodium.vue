<script setup lang="ts">
import { TransitionPresets, useElementVisibility, usePreferredReducedMotion, useTransition, whenever } from '@vueuse/core';
import { computed, ref } from 'vue';

/** The three prizes as a podium: it rises and the amounts count up when it comes on screen. */
const element = ref<HTMLElement | null>(null);
const isVisible = useElementVisibility(element, { threshold: 0.3 });
const motion = usePreferredReducedMotion();
const target = ref(0);
const progress = useTransition(target, { duration: 1500, transition: TransitionPresets.easeOutCubic });

whenever(isVisible, () => (target.value = 1), { immediate: true });

const shown = computed(() => (motion.value === 'reduce' ? 1 : progress.value));

/** Whole euros with a dot between thousands, the Macedonian way: 2.500. */
function euros(value: number): string {
    return String(Math.round(value / 10) * 10).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

const places = [
    { place: 'Второ место', amount: 1500, height: 62, class: 'bg-white/[.05] text-white ring-1 ring-white/12' },
    { place: 'Прво место', amount: 2500, height: 100, class: 'bg-[#bef264] text-[#04140b] shadow-[0_30px_80px_-20px_rgba(190,242,100,.45)]' },
    { place: 'Трето место', amount: 1000, height: 44, class: 'bg-white/[.05] text-white ring-1 ring-white/12' },
];
</script>

<template>
    <div ref="element" class="flex h-64 items-end gap-2.5 sm:h-80 sm:gap-3">
        <div
            v-for="prize in places"
            :key="prize.place"
            class="flex min-w-0 flex-1 basis-0 flex-col justify-between rounded-2xl p-3.5 sm:rounded-3xl sm:p-6"
            :class="prize.class"
            :style="{ height: `max(${prize.height * shown}%, 6.2rem)` }"
        >
            <p class="relative font-[Montserrat] text-xl font-black tracking-[-0.04em] whitespace-nowrap tabular-nums sm:text-4xl lg:text-5xl">
                <span class="invisible" aria-hidden="true">{{ euros(prize.amount) }} €</span>
                <span class="absolute inset-0">{{ euros(prize.amount * shown) }} €</span>
            </p>
            <p class="font-[Montserrat] text-[10px] font-extrabold tracking-wide uppercase opacity-85 sm:text-sm">{{ prize.place }}</p>
        </div>
    </div>
</template>
