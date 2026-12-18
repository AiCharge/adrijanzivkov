<script setup lang="ts">
/**
 * Who already wrote about the competition. The articles with their own headline are paper clippings that open the article;
 * the outlets that ran the same text are named below. The same list is on the press slide of the supporter presentation (deck.py):
 * add a new article to both.
 */
interface Article {
    outlet: string;
    date: string;
    headline: string;
    url: string;
    tilt: string;
}

interface Mention {
    outlet: string;
    url: string;
}

const articles: Article[] = [
    {
        outlet: 'Слободен печат',
        date: '16.12.2026',
        headline: 'Во спомен на Адријан Живков, 5.000 евра за бизнис-идеи',
        url: 'https://www.slobodenpecat.mk/spomen-adrijan-5-000-evra-za-najdobrite-biznis-idei/',
        tilt: 'lg:-rotate-[1.5deg]',
    },
    {
        outlet: 'IT.mk',
        date: '9.12.2026',
        headline: '„Сподели идеја, изгради бизнис“: Натпревар за млади претприемачи со награден фонд од 5.000 евра',
        url: 'https://it.mk/spodeli-ideja-izgradi-biznis-natprevar-za-mladi-pretpriemachi-so-nagraden-fond-od-5-000-evra/',
        tilt: 'lg:rotate-[1.2deg]',
    },
    {
        outlet: 'Скопје1',
        date: '5.12.2026',
        headline: 'Во чест на Адријан, кој загина во „Пулс“: 5.000 евра за најдобрите бизнис-идеи на младите',
        url: 'https://skopje1.mk/vo-chest-na-adrijan-koj-zagina-vo-puls-5000-evra-za-najdobrite-biznis-idei-na-mladite',
        tilt: 'lg:rotate-[0.8deg]',
    },
    {
        outlet: 'Комарец',
        date: '5.12.2026',
        headline: 'Млади со идеи, на сцена во Кочани: 5.000 евра за најдобрите, во спомен на Адријан Живков',
        url: 'https://komarec.com.mk/mladi-so-idei-na-scena-vo-kochani-5.000-evra-za-najdobrite-vo-spomen-na-adrijan-zhivkov',
        tilt: 'lg:-rotate-[1deg]',
    },
    {
        outlet: 'Пари',
        date: '5.12.2026',
        headline: 'Фонд од 5.000 евра за младински бизнис-идеи',
        url: 'https://pari.com.mk/fond-od-5-000-evra-za-mladinski-biznis-idei/',
        tilt: 'lg:rotate-[1.4deg]',
    },
];

const mentions: Mention[] = [
    {
        outlet: 'Infomax',
        url: 'https://infomax.mk/%D0%B2%D0%BE-%D1%87%D0%B5%D1%81%D1%82-%D0%BD%D0%B0-%D0%B0%D0%B4%D1%80%D0%B8%D1%98%D0%B0%D0%BD-%D0%BA%D0%BE%D1%98-%D0%B7%D0%B0%D0%B3%D0%B8%D0%BD%D0%B0-%D0%B2%D0%BE-%D0%BF%D1%83%D0%BB%D1%81/',
    },
    {
        outlet: 'Журнал',
        url: 'https://zurnal.mk/vo-spomen-na-adri%D1%98an-zhivkov-ko%D1%98-zagina-vo-puls-5-000-evra-za-na%D1%98dobrite-biznis-idei-na-mladite/',
    },
    {
        outlet: 'Либертас',
        url: 'https://libertas.mk/vo-chest-na-adrijan-koj-zagina-vo-puls-5-000-evra-za-najdobrite-biznis-idei-na-mladite/',
    },
    { outlet: 'Радио Кочани', url: 'https://radiokocani.mk/30313/' },
];

const outletCount = articles.length + mentions.length;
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
                    outletCount
                }}</span>
                <span class="pb-1 font-[Montserrat] text-sm leading-tight font-extrabold tracking-wide uppercase"
                    >медиуми<br />пишуваа<br />за нас</span
                >
            </p>
        </div>

        <ul class="mt-14 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:mt-20 lg:grid-cols-3">
            <li v-for="(article, index) in articles" :key="article.url" v-reveal="index * 90" :class="index === 0 ? 'lg:col-span-2' : ''">
                <a
                    :href="article.url"
                    target="_blank"
                    rel="noopener"
                    class="clipping group relative flex h-full flex-col rounded-[4px] px-6 pt-6 pb-5 text-[#111] shadow-[0_30px_60px_-24px_rgba(0,0,0,.9)] transition duration-300 hover:-translate-y-1.5 hover:rotate-0 focus-visible:rotate-0"
                    :class="article.tilt"
                >
                    <span class="tape absolute -top-3 left-1/2 h-6 w-24 -translate-x-1/2 -rotate-3 bg-[#bef264]/80" aria-hidden="true"></span>
                    <span class="flex items-baseline justify-between gap-3 border-b-2 border-[#111] pb-2.5">
                        <span class="font-[Montserrat] text-base font-black tracking-wide uppercase">{{ article.outlet }}</span>
                        <span class="font-mono text-[11px] tracking-wider text-[#555]">{{ article.date }}</span>
                    </span>
                    <span
                        class="mt-4 block font-[Lora] leading-[1.22] font-medium"
                        :class="index === 0 ? 'text-[clamp(1.6rem,3vw,2.4rem)]' : 'text-[1.35rem]'"
                        >{{ article.headline }}</span
                    >
                    <span
                        class="mt-auto inline-flex items-center gap-1.5 pt-6 font-[Montserrat] text-xs font-extrabold tracking-[0.14em] text-[#1c6b3f] uppercase group-hover:text-[#111]"
                    >
                        Прочитај <span aria-hidden="true" class="transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5">↗</span>
                    </span>
                </a>
            </li>
        </ul>

        <div v-reveal class="mt-14 flex flex-wrap items-center justify-center gap-x-2 gap-y-3 border-y border-white/10 py-5">
            <span class="mr-2 font-mono text-[11px] tracking-[0.2em] text-white/50 uppercase">Пишуваа и</span>
            <a
                v-for="mention in mentions"
                :key="mention.url"
                :href="mention.url"
                target="_blank"
                rel="noopener"
                class="rounded-full px-4 py-2 font-[Montserrat] text-sm font-extrabold tracking-wide text-white uppercase ring-1 ring-white/15 transition hover:-translate-y-0.5 hover:text-[#bef264] hover:ring-[#bef264]/60"
            >
                {{ mention.outlet }} <span aria-hidden="true" class="text-white/40">↗</span>
            </a>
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
