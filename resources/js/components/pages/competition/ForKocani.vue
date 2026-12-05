<script setup lang="ts">
/** The bigger picture: this is not only a contest, it is young people from Kočani building something for their town. */
const pillars = [
    { title: 'Млади од цела Македонија', text: 'Ученици и студенти до 24 години, со идеи и желба да пробаат. Од Кочани и од секаде.' },
    { title: 'Идеи за Кочани', text: 'Решенија за работите што ги гледаш секој ден на улица, во школо, дома.' },
    { title: 'Во чест на Адријан', text: 'Кој секогаш имаше идеи и секогаш сакаше да помогне.' },
];
</script>

<template>
    <div class="relative">
        <p v-reveal class="font-mono text-xs tracking-[0.2em] text-[#bef264] uppercase">Повеќе од натпревар</p>

        <h2 v-reveal="80" class="mt-4 !text-[clamp(3.5rem,15vw,15.5rem)] !leading-[0.84] !tracking-[-0.045em]">
            <span class="block">За</span>
            <span class="relative isolate inline-block text-[#04140b]">
                <span class="absolute inset-x-[-0.08em] top-[0.02em] bottom-[0.02em] -z-10 rounded-[0.12em] bg-[#bef264]" aria-hidden="true"></span>
                Кочани
            </span>
        </h2>

        <p v-reveal="160" class="mt-10 max-w-3xl text-[clamp(1.25rem,2.3vw,1.75rem)] leading-snug font-semibold tracking-[-0.02em] text-balance">
            Ова е почеток на нешто поголемо: млади од цела Македонија што доаѓаат во Кочани за да градат заедно.
            <span class="text-[#bef264]">Кочани помина низ многу. Сега е време да покажеме што можеме, заедно.</span>
        </p>

        <ul class="mt-12 grid gap-4 sm:grid-cols-3 lg:mt-16">
            <li
                v-for="(pillar, index) in pillars"
                :key="pillar.title"
                v-reveal="220 + index * 90"
                class="rounded-3xl bg-white/[.04] p-6 ring-1 ring-white/10 sm:p-7"
            >
                <p class="font-[Montserrat] text-lg font-black uppercase">{{ pillar.title }}</p>
                <p class="mt-2 leading-relaxed text-white/65">{{ pillar.text }}</p>
            </li>
        </ul>
    </div>
</template>
