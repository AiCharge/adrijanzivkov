<script setup lang="ts">
import AppContainer from '@/components/base/containers/AppContainer.vue';

const pillars = [
    {
        strong: 'Мисијата на Фондацијата „Адријан Живков" е да создаде трајна поддршка',
        text: 'за поединци и семејства кои се соочуваат со тешки животни околности. Преку хуманитарни активности, директна помош и општествено ангажирање, се стремиме да бидеме извор на надеж.',
    },
    {
        strong: 'Водени од вредностите на солидарност, емпатија и несебичност',
        text: 'кои Адријан ги живееше, нашата цел е да изградиме заедница која дејствува со одговорност и грижа.',
    },
    {
        strong: 'Нашата мисија е насочена кон создавање трајно позитивно влијание,',
        text: 'преку конкретни дела кои оставаат значење денес и надеж за иднината.',
    },
];
</script>

<template>
    <section id="our-mission" class="px-3 sm:px-5">
        <div class="mx-auto max-w-[88rem] rounded-[2rem] bg-[#04321d] text-white">
            <AppContainer class="grid gap-12 py-16 lg:grid-cols-[22rem_1fr] lg:gap-24 lg:py-28">
                <div>
                    <h2 v-reveal class="heading">Нашата мисија</h2>
                    <img
                        v-reveal="100"
                        src="/images/pages/home/our-mission-section/our-mission.webp"
                        alt="Две раце кои се држат"
                        loading="lazy"
                        width="800"
                        height="974"
                        class="mt-10 w-full max-w-xs rounded-3xl"
                    />
                </div>

                <div class="divide-y divide-white/12">
                    <p
                        v-for="(pillar, index) in pillars"
                        :key="pillar.strong"
                        v-reveal="index * 100"
                        class="py-8 text-xl leading-relaxed text-white/60 first:pt-0"
                    >
                        <span class="font-medium text-white">{{ pillar.strong }}</span> {{ pillar.text }}
                    </p>
                    <p v-reveal="300" class="py-8 text-xl leading-relaxed text-white/60 last:pb-0">
                        Нашите акции ги плаќаат луѓе што лично го познаваа и сакаа Адријан: семејството, пријателите и познаниците. Со тие пари
                        купуваме работи и ги носиме директно кај луѓето во потреба.
                        <strong class="font-medium text-mint"
                            >Од фирми не примаме пари и не организираме јавни собирања. Поддржувачите и донаторите плаќаат директно на добавувачот или
                            на лицето во потреба, а никој од нас нема никаква корист.</strong
                        >
                    </p>
                </div>
            </AppContainer>
        </div>
    </section>
</template>
