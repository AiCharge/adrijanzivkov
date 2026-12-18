<script setup lang="ts">
import { MARK_OUTLINE } from '@/lib/competition-logo';

/**
 * Lines spreading out from the association's mark, like warmth. `progress` (0 to 1) says how many of them are lit.
 */
const props = withDefaults(defineProps<{ progress?: number; rings?: number }>(), { progress: 1, rings: 34 });

function scale(ring: number): number {
    return 1.15 + ring * 0.2;
}

function isLit(ring: number): boolean {
    return ring / props.rings <= props.progress;
}
</script>

<template>
    <svg viewBox="-17 -17 200 200" class="warmth" aria-hidden="true">
        <path
            v-for="ring in rings"
            :key="ring"
            :d="MARK_OUTLINE"
            :transform="`translate(83 83) scale(${scale(ring - 1)}) translate(-83 -83)`"
            :class="{ 'is-lit': isLit(ring - 1) }"
            :style="{ '--ring': ring, '--fade': 1 - ring / (rings + 4) }"
            vector-effect="non-scaling-stroke"
        />
    </svg>
</template>

<style scoped>
.warmth {
    overflow: visible;
}

.warmth path {
    fill: none;
    stroke: #8ff0b0;
    stroke-width: 1;
    stroke-opacity: calc(var(--fade) * 0.1);
    transition: stroke-opacity 0.7s ease calc(var(--ring) * 18ms);
}

.warmth path.is-lit {
    stroke-opacity: calc(var(--fade) * 0.5);
}

@media (prefers-reduced-motion: no-preference) {
    .warmth path.is-lit {
        animation: warmth 6s ease-in-out calc(var(--ring) * 110ms) infinite;
    }
}

@keyframes warmth {
    0%,
    100% {
        stroke-opacity: calc(var(--fade) * 0.36);
    }
    35% {
        stroke-opacity: calc(var(--fade) * 0.8);
    }
}
</style>
