<script setup lang="ts">
import AppContainer from '@/components/base/containers/AppContainer.vue';
import AppSection from '@/components/base/sections/AppSection.vue';
import HelpCtaSection from '@/components/base/sections/HelpCtaSection.vue';
import PageHero from '@/components/base/sections/PageHero.vue';
import DefaultLayout from '@/layouts/DefaultLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: DefaultLayout,
});

const facts = [
    { label: 'Основана', value: '2025 година', text: 'Во чест на Адријан Живков, по трагедијата во Кочани.' },
    { label: 'Основачи', value: 'Пријатели и семејство', text: 'Луѓе кои го познаваа и сакаа Адријан лично.' },
    {
        label: 'Мисија',
        value: 'Помош на луѓе во потреба',
        text: 'Директна поддршка за поединци и семејства кои поминуваат низ тешки животни околности.',
    },
];

const values = [
    {
        title: 'Солидарност',
        text: 'Да стоиш рамо до рамо со некого во неговиот најтежок момент. Не зашто мораш, туку зашто сакаш.',
    },
    {
        title: 'Емпатија',
        text: 'Да ја почувствуваш болката на другиот како своја. Да гледаш човек таму каде другите гледаат само проблем.',
    },
    {
        title: 'Несебичност',
        text: 'Да дадеш без да очекуваш нешто назад. Да ставиш некој друг пред себе, дури и кога е најтешко.',
    },
];

const principles = [
    {
        title: 'Поддржани од пријатели, семејство и добри луѓе',
        text: 'Фондацијата ја поддржуваат пријателите и семејството на Адријан, а поголемите акции и спонзори и добри луѓе кои сакаат да помогнат.',
    },
    {
        title: 'Донациите одат директно до луѓето',
        text: 'Фондацијата не собира, не прима и не посредува со пари. Секоја донација оди директно од донаторот до лицето во потреба или до добавувачот, без посредник.',
    },
    {
        title: 'Нашата улога е видливост',
        text: 'Ги презентираме приказните на луѓето кои имаат потреба, ги верификуваме колку е можно и ги поврзуваме со добронамерни луѓе кои сакаат да помогнат.',
    },
    {
        title: 'Доброволно и со почит',
        text: 'Секоја приказна се објавува со согласност на засегнатото лице. Никогаш не вршиме притисок, ниту кон оние кои бараат помош, ниту кон оние кои сакаат да дадат.',
    },
];
</script>

<template>
    <Head title="За фондацијата" />

    <PageHero
        title='Фондација „Адријан Живков"'
        description="Основана во чест на Адријан Живков, млад херој кој го даде животот за другите. Нашата мисија е да ја продолжиме неговата приказна преку дела на солидарност и помош."
    >
        <template #aside>
            <img
                src="/images/pages/home/who-is-adrijan-section/adrijan-mobile.webp"
                alt="Адријан Живков"
                width="762"
                height="954"
                class="w-full max-w-sm lg:ml-auto"
            />
        </template>
    </PageHero>

    <AppContainer class="py-20 lg:py-36">
        <blockquote
            v-reveal
            class="max-w-4xl font-serif text-[clamp(1.5rem,3.8vw,2.6rem)] leading-[1.3] font-normal tracking-[-0.01em] text-balance italic"
        >
            „Во тие кобни моменти, Адријан <span class="text-leaf">херојски и без двоумење</span> го жртвуваше сопствениот живот, обидувајќи се
            <span class="text-leaf">да спаси</span> што е можно поголем број луѓе.“
        </blockquote>
    </AppContainer>

    <AppSection class="bg-mist">
        <AppContainer>
            <div class="grid gap-8 lg:grid-cols-[18rem_1fr] lg:gap-20">
                <h2 v-reveal class="heading">Кој беше Адријан?</h2>

                <div v-reveal="100" class="flex max-w-2xl flex-col gap-6 text-lg leading-relaxed text-soft">
                    <p>
                        <span class="font-medium text-ink">Адријан Живков беше млад човек со исклучително голема душа.</span> Пријател, син и брат кој
                        воодушевуваше со својата топлина, насмевка и несебичност. Животот го живееше со грижа за луѓето околу него.
                    </p>
                    <p>
                        На 16 март 2025 година, во дискотеката „Пулс" во Кочани, настана трагедија која засекогаш ја промени Македонија. Во настанот
                        загинаа 63 лица, а уште 193 беа повредени.
                    </p>
                    <p>
                        Во тие хаотични моменти, Адријан покажа каков човек навистина беше. Наместо да побегне, се врати по своите пријатели, помагаше
                        на непознати и го жртвуваше сопствениот живот за другите. <span class="font-medium text-ink">Неговото дело останува.</span>
                    </p>
                </div>
            </div>
        </AppContainer>
    </AppSection>

    <AppSection>
        <AppContainer>
            <div class="grid gap-12 lg:grid-cols-[1.25fr_1fr] lg:gap-24">
                <div>
                    <h2 v-reveal class="heading">Зошто ја основавме фондацијата?</h2>
                    <div v-reveal="100" class="mt-7 flex max-w-xl flex-col gap-5 text-lg leading-relaxed text-soft">
                        <p>
                            Фондацијата „Адријан Живков" ја основавме неговите пријатели и семејство, луѓе кои го познаваа, го сакаа и сè уште го
                            носат во срцето. <span class="font-medium text-ink">Не сакавме болката да остане само болка.</span> Сакавме да ја
                            претвориме во нешто трајно: во помош, во надеж и во светлина за оние кои имаат потреба.
                        </p>
                        <p>
                            Адријан живееше за другите. Најмалку што можевме да направиме е да го продолжиме тоа. Секој пат кога помагаме на некого,
                            тој е присутен.
                        </p>
                    </div>
                </div>

                <dl class="divide-y divide-ink/10">
                    <div v-for="(fact, index) in facts" :key="fact.label" v-reveal="index * 100" class="py-6 first:pt-0">
                        <dt class="text-sm text-soft">{{ fact.label }}</dt>
                        <dd class="mt-1 text-xl font-semibold tracking-[-0.02em]">{{ fact.value }}</dd>
                        <dd class="mt-1 text-soft">{{ fact.text }}</dd>
                    </div>
                </dl>
            </div>
        </AppContainer>
    </AppSection>

    <section class="overflow-hidden">
        <AppContainer class="pb-16 md:pb-24 lg:pb-32">
            <h2 v-reveal class="heading">Од нашите акции</h2>
            <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-[1.3fr_1fr_1fr]">
                <img
                    v-reveal
                    src="/images/pages/home/actions/presents.jpg"
                    alt="Новогодишни пакетчиња под елка"
                    loading="lazy"
                    class="col-span-2 aspect-[4/3] w-full rounded-3xl object-cover object-[50%_80%] lg:col-span-1 lg:row-span-2 lg:aspect-auto lg:h-full"
                />
                <img
                    v-reveal="80"
                    src="/images/pages/home/actions/food.jpg"
                    alt="Пакети со храна за семејствата"
                    loading="lazy"
                    class="aspect-square w-full rounded-2xl object-cover"
                />
                <img
                    v-reveal="140"
                    src="/images/pages/home/actions/easter.jpg"
                    alt="Волонтери со семејство на Велигден"
                    loading="lazy"
                    class="aspect-square w-full rounded-2xl object-cover"
                />
                <img
                    v-reveal="200"
                    src="/images/pages/home/actions/beds.jpg"
                    alt="Волонтери носат кревети во дом"
                    loading="lazy"
                    class="aspect-square w-full rounded-2xl object-cover"
                />
                <img
                    v-reveal="260"
                    src="/images/pages/home/actions/furniture.jpg"
                    alt="Волонтери носат мебел во дом"
                    loading="lazy"
                    class="aspect-square w-full rounded-2xl object-cover"
                />
            </div>
        </AppContainer>
    </section>

    <section class="px-3 sm:px-5">
        <div class="mx-auto max-w-[88rem] rounded-[2rem] bg-[#04321d] text-white">
            <AppContainer class="py-16 lg:py-28">
                <h2 v-reveal class="max-w-2xl heading">Вредностите кои го водеа Адријан</h2>
                <p v-reveal="80" class="mt-5 max-w-xl text-lg leading-relaxed text-white/70">
                    Овие вредности не се само зборови. Тие беа начинот на кој Адријан живееше секој ден.
                </p>
                <div class="mt-14 grid gap-10 md:grid-cols-3 lg:mt-20">
                    <div v-for="(value, index) in values" :key="value.title" v-reveal="index * 120">
                        <h3 class="text-2xl font-semibold tracking-[-0.03em] text-mint">{{ value.title }}</h3>
                        <p class="mt-3 leading-relaxed text-white/75">{{ value.text }}</p>
                    </div>
                </div>
            </AppContainer>
        </div>
    </section>

    <AppSection>
        <AppContainer>
            <div class="grid gap-8 lg:grid-cols-[18rem_1fr] lg:gap-20">
                <h2 v-reveal class="heading">Како работиме</h2>

                <div class="grid gap-x-12 gap-y-10 sm:grid-cols-2">
                    <div
                        v-for="(principle, index) in principles"
                        :key="principle.title"
                        v-reveal="(index % 2) * 100"
                        class="border-t border-ink/10 pt-6"
                    >
                        <h3 class="text-xl font-semibold tracking-[-0.02em]">{{ principle.title }}</h3>
                        <p class="mt-2.5 leading-relaxed text-soft">{{ principle.text }}</p>
                    </div>
                </div>
            </div>
        </AppContainer>
    </AppSection>

    <HelpCtaSection />
</template>
