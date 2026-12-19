<script setup lang="ts">
/**
 * A running strip with the event's key facts, like the ticker under a live broadcast.
 * It never counts teams or participants: how many applied stays private.
 */
const words = [
    'Сезона 01',
    'За Кочани',
    'За млади од цела Македонија',
    'Ментори цел ден',
    'Жири',
    '1 сцена',
    '10 финалисти',
    '5.000 € награди',
    '22.12 · Амор, Кочани',
    'Бесплатно',
    'Во чест на Адријан',
];
</script>

<template>
    <div class="relative z-10 overflow-hidden border-y border-white/10 bg-white/[.03] py-4 text-white/70" aria-hidden="true">
        <div class="ticker flex w-max gap-8 font-[Montserrat] text-xs font-bold tracking-[0.22em] whitespace-nowrap uppercase sm:text-sm">
            <template v-for="copy in 2" :key="copy">
                <template v-for="word in words" :key="`${copy}-${word}`">
                    <span>{{ word }}</span>
                    <span class="text-[#bef264]">/</span>
                </template>
            </template>
        </div>
    </div>
</template>

<style scoped>
@media (prefers-reduced-motion: no-preference) {
    .ticker {
        animation: ticker 38s linear infinite;
    }
}

@keyframes ticker {
    to {
        transform: translateX(-50%);
    }
}
</style>
