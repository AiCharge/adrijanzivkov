<script setup lang="ts">
import { useIntervalFn } from '@vueuse/core';
import { computed, ref } from 'vue';

/** The time left to apply, ticking. */
const props = defineProps<{ closesAt: string }>();

const now = ref(new Date());

useIntervalFn(() => (now.value = new Date()), 1000);
const left = computed(() => Math.max(0, new Date(props.closesAt).getTime() - now.value.getTime()));

const parts = computed(() => [
    { value: Math.floor(left.value / 86_400_000), label: 'дена' },
    { value: Math.floor(left.value / 3_600_000) % 24, label: 'часа' },
    { value: Math.floor(left.value / 60_000) % 60, label: 'минути' },
    { value: Math.floor(left.value / 1000) % 60, label: 'секунди' },
]);
</script>

<template>
    <div class="flex flex-wrap items-end gap-x-8 gap-y-4">
        <p class="w-full text-sm font-medium text-[#148c4e] sm:w-auto sm:pb-2">Пријавувањето се затвора за</p>
        <dl class="flex gap-5 sm:gap-7" aria-live="off">
            <div v-for="part in parts" :key="part.label" class="flex flex-col">
                <dt class="order-2 text-sm text-[#5d7066]">{{ part.label }}</dt>
                <dd class="text-4xl font-semibold tracking-[-0.04em] tabular-nums sm:text-5xl">{{ String(part.value).padStart(2, '0') }}</dd>
            </div>
        </dl>
    </div>
</template>
