<script setup lang="ts">
/** What every young person takes home from the day. */
const gains = [
    { value: '1', unit: 'ментор', text: 'до твојот тим цел ден, за идејата да стане вистински план.' },
    { value: '3', unit: 'минути', text: 'на сцена, пред жири и публика. Искуство што не се учи на час.' },
    { value: '1.000', unit: 'евра', text: 'награди за трите најдобри тима: 500, 300 и 200 €.' },
    { value: '1', unit: 'сертификат', text: 'за секој учесник, за твоето CV и следниот чекор.' },
];
</script>

<template>
    <div class="mx-auto max-w-6xl">
        <h2 v-reveal class="max-w-2xl text-white">Што <span class="text-[#d9f99d]">добиваш</span> за еден ден</h2>

        <dl class="mt-10 grid gap-4 sm:grid-cols-2 lg:mt-14 lg:grid-cols-4">
            <div
                v-for="(gain, index) in gains"
                :key="gain.unit"
                v-reveal="index * 90"
                class="flex flex-col rounded-3xl bg-white/10 p-6 ring-1 ring-white/15 sm:p-7"
            >
                <dt class="font-[Montserrat] leading-none font-black tracking-[-0.03em] uppercase">
                    <span class="text-[clamp(2.75rem,5vw,3.75rem)] text-[#d9f99d]">{{ gain.value }}</span>
                    <span class="mt-2 block text-xl">{{ gain.unit }}</span>
                </dt>
                <dd class="mt-4 leading-relaxed text-white/85">{{ gain.text }}</dd>
            </div>
        </dl>

        <p v-reveal class="mt-8 text-lg font-semibold text-white">
            <span class="text-[#d9f99d]">0 денари</span> за учество. <span class="text-[#d9f99d]">0 искуство</span> потребно.
        </p>
    </div>
</template>
