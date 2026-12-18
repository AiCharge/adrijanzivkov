<script setup lang="ts">
/**
 * Every outlet that wrote about the competition, each as the same paper clipping with its own headline. Скопје1, Слободен печат,
 * Infomax, IT.mk and Пари come first, in the order Jordancho chose (18 Dec); the rest follow in alphabetical order.
 * The same list is on the press slide of the supporter presentation (deck.py): add a new article to both.
 */
interface Article {
    outlet: string;
    date: string;
    headline: string;
    url: string;
}

const articles: Article[] = [
    {
        outlet: 'Скопје1',
        date: '5.12.2026',
        headline: 'Во чест на Адријан, кој загина во „Пулс“: 5.000 евра за најдобрите бизнис-идеи на младите',
        url: 'https://skopje1.mk/vo-chest-na-adrijan-koj-zagina-vo-puls-5000-evra-za-najdobrite-biznis-idei-na-mladite',
    },
    {
        outlet: 'Слободен печат',
        date: '16.12.2026',
        headline: 'Во спомен на Адријан Живков, 5.000 евра за бизнис-идеи',
        url: 'https://www.slobodenpecat.mk/spomen-adrijan-5-000-evra-za-najdobrite-biznis-idei/',
    },
    {
        outlet: 'Infomax',
        date: '5.12.2026',
        headline: 'Во чест на Адријан, кој загина во „Пулс“: 5.000 евра за најдобрите бизнис-идеи на младите',
        url: 'https://infomax.mk/%D0%B2%D0%BE-%D1%87%D0%B5%D1%81%D1%82-%D0%BD%D0%B0-%D0%B0%D0%B4%D1%80%D0%B8%D1%98%D0%B0%D0%BD-%D0%BA%D0%BE%D1%98-%D0%B7%D0%B0%D0%B3%D0%B8%D0%BD%D0%B0-%D0%B2%D0%BE-%D0%BF%D1%83%D0%BB%D1%81/',
    },
    {
        outlet: 'IT.mk',
        date: '9.12.2026',
        headline: '„Сподели идеја, изгради бизнис“: Натпревар за млади претприемачи со награден фонд од 5.000 евра',
        url: 'https://it.mk/spodeli-ideja-izgradi-biznis-natprevar-za-mladi-pretpriemachi-so-nagraden-fond-od-5-000-evra/',
    },
    {
        outlet: 'Пари',
        date: '5.12.2026',
        headline: 'Фонд од 5.000 евра за младински бизнис-идеи',
        url: 'https://pari.com.mk/fond-od-5-000-evra-za-mladinski-biznis-idei/',
    },
    {
        outlet: 'Журнал',
        date: '16.12.2026',
        headline: 'Во спомен на Адријан Живков, кој загина во „Пулс“: 5.000 евра за најдобрите бизнис-идеи на младите',
        url: 'https://zurnal.mk/vo-spomen-na-adri%D1%98an-zhivkov-ko%D1%98-zagina-vo-puls-5-000-evra-za-na%D1%98dobrite-biznis-idei-na-mladite/',
    },
    {
        outlet: 'Комарец',
        date: '5.12.2026',
        headline: 'Млади со идеи, на сцена во Кочани: 5.000 евра за најдобрите, во спомен на Адријан Живков',
        url: 'https://komarec.com.mk/mladi-so-idei-na-scena-vo-kochani-5.000-evra-za-najdobrite-vo-spomen-na-adrijan-zhivkov',
    },
    {
        outlet: 'Либертас',
        date: '5.12.2026',
        headline: 'Во чест на Адријан, кој загина во „Пулс“: 5.000 евра за најдобрите бизнис-идеи на младите',
        url: 'https://libertas.mk/vo-chest-na-adrijan-koj-zagina-vo-puls-5-000-evra-za-najdobrite-biznis-idei-na-mladite/',
    },
    {
        outlet: 'Радио Кочани',
        date: '5.12.2026',
        headline: 'Во чест на Адријан, кој загина во „Пулс“: 5.000 евра за најдобрите бизнис-идеи на младите',
        url: 'https://radiokocani.mk/30313/',
    },
];

/** The national media that confirmed they will cover the final: shown bigger, before the local media. */
const nationalMedia = ['Кристијан Ландов'];

/** The local media that confirmed they will cover the final, in alphabetical order. */
const localMedia = ['Гласно', 'Комарец', 'Радио Кочани', 'ТВ Кочани'];

/** A small tilt that repeats every three cards, so the clippings look pinned up by hand on wide screens. */
const tilts = ['lg:-rotate-[1.2deg]', 'lg:rotate-[0.9deg]', 'lg:-rotate-[0.6deg]', 'lg:rotate-[1.1deg]'];
</script>

<template>
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-10 lg:grid-cols-[1fr_auto] lg:items-end">
            <div>
                <p v-reveal class="font-mono text-xs tracking-[0.2em] text-[#bef264] uppercase">Во медиумите</p>
                <h2 v-reveal class="mt-3">Кочани <span>се слушна.</span></h2>
                <p v-reveal="80" class="mt-5 max-w-xl text-lg leading-relaxed text-white/65">
                    Уште пред финалето, за натпреварот пишуваа национални и локални медиуми. Ви благодариме што ја раскажувате приказната.
                </p>
            </div>
            <p v-reveal="120" class="flex items-end gap-4">
                <span class="font-[Montserrat] text-[clamp(5rem,10vw,8.5rem)] leading-[0.78] font-black tracking-[-0.06em] text-[#bef264]">{{
                    articles.length
                }}</span>
                <span class="pb-1 font-[Montserrat] text-sm leading-tight font-extrabold tracking-wide uppercase"
                    >медиуми<br />пишуваа<br />за нас</span
                >
            </p>
        </div>

        <ul class="mt-14 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:mt-20 lg:grid-cols-3">
            <li v-for="(article, index) in articles" :key="article.url" v-reveal="(index % 3) * 90">
                <a
                    :href="article.url"
                    target="_blank"
                    rel="noopener"
                    class="clipping group relative flex h-full flex-col rounded-[4px] px-6 pt-6 pb-5 text-[#111] shadow-[0_30px_60px_-24px_rgba(0,0,0,.9)] transition duration-300 hover:-translate-y-1.5 hover:rotate-0 focus-visible:rotate-0"
                    :class="tilts[index % tilts.length]"
                >
                    <span class="tape absolute -top-3 left-1/2 h-6 w-24 -translate-x-1/2 -rotate-3 bg-[#bef264]/80" aria-hidden="true"></span>
                    <span class="flex items-baseline justify-between gap-3 border-b-2 border-[#111] pb-2.5">
                        <span class="font-[Montserrat] text-base font-black tracking-wide uppercase">{{ article.outlet }}</span>
                        <span class="font-mono text-[11px] tracking-wider text-[#555]">{{ article.date }}</span>
                    </span>
                    <span class="mt-4 block font-[Lora] text-[1.3rem] leading-[1.22] font-medium">{{ article.headline }}</span>
                    <span
                        class="mt-auto inline-flex items-center gap-1.5 pt-6 font-[Montserrat] text-xs font-extrabold tracking-[0.14em] text-[#1c6b3f] uppercase group-hover:text-[#111]"
                    >
                        Прочитај <span aria-hidden="true" class="transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5">↗</span>
                    </span>
                </a>
            </li>
        </ul>

        <div
            v-reveal
            class="mt-16 flex flex-col gap-4 rounded-3xl bg-white/[.04] px-6 py-5 ring-1 ring-white/12 sm:flex-row sm:items-center sm:gap-6 sm:px-8"
        >
            <p class="flex shrink-0 items-center gap-2.5 font-mono text-[11px] tracking-[0.16em] text-white/70 uppercase">
                <span class="size-2 rounded-full bg-[#ff5a5a] shadow-[0_0_0_4px_rgba(255,90,90,.18)]"></span>
                На финалето · 22.12
            </p>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-4">
                <ul class="flex flex-wrap gap-2" aria-label="Национални медиуми">
                    <li
                        v-for="guest in nationalMedia"
                        :key="guest"
                        class="inline-flex items-center gap-3 rounded-full bg-[#bef264] py-2 pr-6 pl-2 text-[#062a18]"
                    >
                        <span class="rounded-full bg-[#062a18] px-3 py-1.5 font-mono text-[10px] tracking-[0.16em] text-[#bef264] uppercase"
                            >Национално</span
                        >
                        <span class="font-[Montserrat] text-lg font-black tracking-wide uppercase sm:text-xl">{{ guest }}</span>
                    </li>
                </ul>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="mr-1 font-mono text-[10px] tracking-[0.16em] text-white/50 uppercase">Локални</span>
                    <ul class="contents" aria-label="Локални медиуми">
                        <li
                            v-for="guest in localMedia"
                            :key="guest"
                            class="rounded-full px-3.5 py-1.5 font-[Montserrat] text-xs font-extrabold tracking-wide uppercase ring-1 ring-white/15"
                        >
                            {{ guest }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/** Newsprint: warm paper with faint ruled lines. */
.clipping {
    background-color: #f6f3ea;
    background-image: linear-gradient(rgba(0, 0, 0, 0.035) 1px, transparent 1px);
    background-size: 100% 28px;
}

.clipping:focus-visible {
    outline: 3px solid #bef264;
    outline-offset: 4px;
}
</style>
