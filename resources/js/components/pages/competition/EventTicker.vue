<script setup lang="ts">
/** A running strip with the event's key words, like a stage banner. */
const words = [
    'За Кочани',
    'Сподели идеја, изгради бизнис',
    'Натпревар за идеи на млади',
    '22.12.2026',
    'Амор, Кочани',
    '1.000 € награди',
    'Ментори',
    'Бесплатно',
    'Во чест на Адријан',
];
</script>

<template>
    <div class="relative z-10 -mx-4 -rotate-1 overflow-hidden border-y-2 border-[#054a29] bg-[#bef264] py-3.5 text-[#04321d]" aria-hidden="true">
        <div class="ticker flex w-max gap-8 font-[Montserrat] text-sm font-extrabold tracking-[0.06em] whitespace-nowrap uppercase sm:text-base">
            <template v-for="copy in 2" :key="copy">
                <template v-for="word in words" :key="`${copy}-${word}`">
                    <span>{{ word }}</span>
                    <span>&bull;</span>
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
