<script setup lang="ts">
/** What every young person takes home from the day. */
const gains = [
    { value: 'ТОП', unit: 'ментори', text: 'Познати претприемачи до твојот тим цел ден. Имињата ги откриваме наскоро.', featured: true },
    { value: '5.000', unit: 'евра', text: 'за трите најдобри тима: 2.500, 1.500 и 1.000 €, плус подароци за секој учесник.' },
    { value: '1', unit: 'сертификат', text: 'за секој учесник, за твоето CV и следниот чекор.' },
];
</script>

<template>
    <div class="mx-auto max-w-7xl">
        <h2 v-reveal class="max-w-2xl text-white">Што <span class="text-[#d9f99d]">добиваш</span> за еден ден</h2>

        <dl class="mt-10 grid gap-4 sm:grid-cols-3 lg:mt-14">
            <div
                v-for="(gain, index) in gains"
                :key="gain.unit"
                v-reveal="index * 90"
                class="relative flex flex-col rounded-3xl p-6 sm:p-7"
                :class="
                    gain.featured
                        ? '-rotate-1 bg-[#bef264] text-[#0a1f14] shadow-[6px_6px_0_0_#0a1f14] ring-2 ring-[#0a1f14]'
                        : 'bg-white/10 ring-1 ring-white/15'
                "
            >
                <span
                    v-if="gain.featured"
                    class="absolute top-5 right-5 rounded-full bg-[#0a1f14] px-2.5 py-1 font-[Montserrat] text-[10px] font-black tracking-wide text-[#bef264] uppercase"
                >
                    Наскоро
                </span>
                <dt class="font-[Montserrat] leading-none font-black tracking-[-0.03em] uppercase">
                    <span class="text-[clamp(2.75rem,5vw,3.75rem)]" :class="gain.featured ? 'text-[#0a1f14]' : 'text-[#d9f99d]'">{{
                        gain.value
                    }}</span>
                    <span class="mt-2 block text-xl">{{ gain.unit }}</span>
                </dt>
                <dd class="mt-4 leading-relaxed" :class="gain.featured ? 'font-medium text-[#0a1f14]/80' : 'text-white/85'">{{ gain.text }}</dd>
            </div>
        </dl>

        <p v-reveal class="mt-8 text-lg font-semibold text-white">
            <span class="text-[#d9f99d]">0 денари</span> за учество. <span class="text-[#d9f99d]">0 искуство</span> потребно.
        </p>
    </div>
</template>
