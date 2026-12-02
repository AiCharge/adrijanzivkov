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

const places = [
    { place: 'Второ место', amount: 300, height: 62, class: 'bg-white/10 text-white' },
    { place: 'Прво место', amount: 500, height: 100, class: 'bg-[#8ff0b0] text-[#04321d]' },
    { place: 'Трето место', amount: 200, height: 42, class: 'bg-white/10 text-white' },
];
</script>

<template>
    <div ref="element" class="flex h-60 items-end gap-2.5 sm:h-72 sm:gap-3">
        <div
            v-for="prize in places"
            :key="prize.place"
            class="flex flex-1 flex-col justify-between overflow-hidden rounded-2xl p-3.5 sm:rounded-3xl sm:p-6"
            :class="prize.class"
            :style="{ height: `max(${prize.height * shown}%, 6.2rem)` }"
        >
            <p class="text-2xl font-semibold tracking-[-0.04em] whitespace-nowrap tabular-nums sm:text-4xl">
                {{ Math.round(prize.amount * shown) }} €
            </p>
            <p class="text-xs font-medium opacity-80 sm:text-base">{{ prize.place }}</p>
        </div>
    </div>
</template>
