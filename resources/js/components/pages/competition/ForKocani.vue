<script setup lang="ts">
/** The bigger picture: this is not only a contest, it is young people from Kočani building something for their town. */
const pillars = [
    { title: 'Млади од Кочани', text: 'Ученици и студенти до 24 години, со идеи и желба да пробаат.' },
    { title: 'Идеи за Кочани', text: 'Решенија за работите што ги гледаш секој ден на улица, во школо, дома.' },
    { title: 'Во чест на Адријан', text: 'Кој секогаш имаше идеи и секогаш сакаше да помогне.' },
];
</script>

<template>
    <div class="relative">
        <p v-reveal class="font-[Montserrat] text-sm font-extrabold tracking-[0.2em] text-[#16a34a] uppercase">Повеќе од натпревар</p>

        <h2 v-reveal="80" class="mt-4 !text-[clamp(4.5rem,17vw,15.5rem)] !leading-[0.84] !tracking-[-0.045em]">
            <span class="block">За</span>
            <span class="relative isolate inline-block">
                <span
                    class="absolute inset-x-[-0.06em] top-[0.18em] bottom-[0.06em] -z-10 -rotate-1 rounded-[0.12em] bg-[#bef264]"
                    aria-hidden="true"
                ></span>
                Кочани
            </span>
        </h2>

        <p v-reveal="160" class="mt-10 max-w-3xl text-[clamp(1.25rem,2.3vw,1.75rem)] leading-snug font-semibold tracking-[-0.02em] text-balance">
            Ова е почеток на нешто поголемо: млади од Кочани што градат за својот град.
            <span class="text-[#16a34a]">Кочани помина низ многу. Сега е време да покажеме што можеме, заедно.</span>
        </p>

        <ul class="mt-12 grid gap-4 sm:grid-cols-3 lg:mt-16">
            <li
                v-for="(pillar, index) in pillars"
                :key="pillar.title"
                v-reveal="220 + index * 90"
                class="rounded-3xl bg-white p-6 shadow-[5px_5px_0_0_#054a29] ring-2 ring-[#0a1f14] sm:p-7"
            >
                <p class="font-[Montserrat] text-lg font-black uppercase">{{ pillar.title }}</p>
                <p class="mt-2 leading-relaxed text-[#4c6156]">{{ pillar.text }}</p>
            </li>
        </ul>
    </div>
</template>
