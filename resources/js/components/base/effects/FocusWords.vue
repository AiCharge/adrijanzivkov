<script setup lang="ts">
import { computed } from 'vue';

/** A headline whose words come into focus one after another. `muted` is its quieter second half. */
const props = defineProps<{ text: string; muted?: string }>();

const words = computed(() => [
    ...props.text.split(' ').map((text) => ({ text, muted: false })),
    ...(props.muted ? props.muted.split(' ').map((text) => ({ text, muted: true })) : []),
]);
</script>

<template>
    <span>
        <template v-for="(word, index) in words" :key="index"
            ><span class="inline-block animate-focus-in" :class="{ 'text-faint': word.muted }" :style="{ animationDelay: `${80 + index * 65}ms` }">{{
                word.text
            }}</span
            >{{ ' ' }}</template
        >
    </span>
</template>
