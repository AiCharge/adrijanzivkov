<script setup lang="ts">
import { useElementBounding, usePreferredReducedMotion, useWindowSize } from '@vueuse/core';
import { computed, ref } from 'vue';

/** A statement whose words come into focus one by one while it scrolls past. Words wrapped in * are the ones that matter. */
const props = withDefaults(defineProps<{ text: string; strongClass?: string }>(), { strongClass: 'text-[#148c4e]' });

const element = ref<HTMLElement | null>(null);
const { top, height } = useElementBounding(element);
const { height: windowHeight } = useWindowSize();
const motion = usePreferredReducedMotion();

const words = computed(() => {
    let strong = false;

    return props.text.split(' ').map((raw) => {
        const opens = raw.startsWith('*');
        const isStrong = strong || opens;

        strong = isStrong && !/\*[.,!?]?$/.test(opens ? raw.slice(1) : raw);

        return { text: raw.replaceAll('*', ''), strong: isStrong };
    });
});

const progress = computed(() => {
    if (motion.value === 'reduce') {
        return 1;
    }

    const start = windowHeight.value * 0.85;
    const end = windowHeight.value * 0.4;

    return Math.min(1, Math.max(0, (start - top.value) / (start - end + height.value * 0.6)));
});

function opacity(index: number): number {
    return 0.14 + 0.86 * Math.min(1, Math.max(0, progress.value * (words.value.length + 3) - index));
}
</script>

<template>
    <p ref="element">
        <template v-for="(word, index) in words" :key="index"
            ><span :class="word.strong ? props.strongClass : ''" :style="{ opacity: opacity(index) }" class="transition-opacity duration-200">{{
                word.text
            }}</span
            >{{ ' ' }}</template
        >
    </p>
</template>
