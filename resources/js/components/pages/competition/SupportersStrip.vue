<script setup lang="ts">
/**
 * The event's supporters. The main supporters stand still in rows of big logos, all visible at once, with one open
 * „your logo here“ spot at the end so other companies see there is room for them. Everyone who helped with something smaller is thanked below with a smaller logo,
 * or by name when there is no logo. No amounts or levels are named anywhere: the size of the logo is the only difference.
 * A company that wants to join calls Славче, Adrijan's brother: companies would rather talk to a person than fill in a form.
 */
interface Supporter {
    name: string;
    logo: string;
    url?: string;
}

interface SmallSupporter {
    name: string;
    logo?: string;
    url?: string;
}

const supporters: Supporter[] = [
    { name: 'AutoWelt', logo: '/images/supporters/autowelt.webp', url: 'https://autowelt.mk' },
    { name: 'Jumis Luxury', logo: '/images/supporters/jumisluxury.webp', url: 'https://jumisluxury.mk' },
    { name: 'Колор Тим', logo: '/images/supporters/kolortim.webp', url: 'https://www.instagram.com/kolor_tim/' },
    { name: 'Електро Анев', logo: '/images/supporters/elektroanev.webp', url: 'https://elektro-anev.com/en/' },
    { name: 'Бебеко', logo: '/images/supporters/bebeko.webp', url: 'https://www.instagram.com/bebeko.mk/' },
];

const smallSupporters: SmallSupporter[] = [
    { name: 'Prime Class', logo: '/images/supporters/primeclass.webp', url: 'https://primeclass.mk' },
    { name: 'Амор', logo: '/images/supporters/amor.webp', url: 'https://www.facebook.com/restoranamor/' },
    { name: 'EAM T-Shirt Industry', logo: '/images/supporters/eam.webp', url: 'https://eam.mk/' },
    { name: 'Angels Boutique', logo: '/images/supporters/angels.webp', url: 'https://www.facebook.com/boutiqueangelskochani1/' },
    { name: 'Грга Транс', logo: '/images/supporters/grgatrans.webp', url: 'https://www.grga.mk/' },
    { name: 'ALPIN KOM', logo: '/images/supporters/alpinkom.webp', url: 'https://www.alpinkom.mk/' },
];

/** A main supporter's share of the row: two, three or four to a row, with a short last row centred. */
const cell = 'w-[calc(50%-6px)] sm:w-[calc((100%-40px)/3)] lg:w-[calc((100%-60px)/4)]';

const phone = '+389 77 720 475';
const phoneUrl = `tel:${phone.replaceAll(' ', '')}`;
</script>

<template>
    <div>
        <div class="mx-auto flex max-w-7xl flex-wrap items-end justify-between gap-6 px-5 sm:px-8">
            <div>
                <p v-reveal class="font-mono text-xs tracking-[0.2em] text-[#bef264] uppercase">Поддржувачи</p>
                <h2 v-reveal class="mt-3 max-w-2xl text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                    Го овозможуваат <span class="text-[#bef264]">за Кочани.</span>
                </h2>
            </div>
            <a
                v-reveal="80"
                :href="phoneUrl"
                class="inline-flex items-center gap-2 rounded-full bg-white/[.06] px-5 py-2.5 font-[Montserrat] text-sm font-extrabold tracking-wide text-white uppercase ring-1 ring-white/15 transition hover:-translate-y-0.5 hover:ring-[#bef264]/60"
            >
                Вашата фирма тука? Јавете се на Славче <span class="text-[#bef264] tabular-nums">{{ phone }}</span>
            </a>
        </div>

        <ul class="mx-auto mt-10 flex max-w-7xl flex-wrap justify-center gap-3 px-5 sm:gap-5 sm:px-8 lg:mt-14">
            <li v-for="(supporter, index) in supporters" :key="supporter.name" v-reveal="(index % 4) * 80" :class="cell">
                <component
                    :is="supporter.url ? 'a' : 'div'"
                    :href="supporter.url"
                    :target="supporter.url ? '_blank' : undefined"
                    :rel="supporter.url ? 'noopener' : undefined"
                    :aria-label="supporter.name"
                    class="flex h-28 items-center justify-center rounded-3xl bg-white/[.05] px-5 ring-1 ring-white/12 transition hover:-translate-y-1 hover:ring-[#bef264]/50 sm:h-36 sm:px-6 lg:h-44"
                >
                    <img
                        :src="supporter.logo"
                        :alt="supporter.name"
                        class="max-h-20 w-auto max-w-full object-contain sm:max-h-24 lg:max-h-32"
                        loading="lazy"
                    />
                </component>
            </li>
            <li v-reveal="(supporters.length % 4) * 80" :class="cell">
                <a
                    :href="phoneUrl"
                    :aria-label="`Вашето лого тука: јавете се на Славче, ${phone}`"
                    class="group flex h-28 flex-col items-center justify-center gap-2 rounded-3xl border border-dashed border-white/20 px-4 text-center text-white/45 transition hover:border-[#bef264]/70 hover:bg-white/[.03] hover:text-white sm:h-36 lg:h-44"
                >
                    <span
                        class="grid size-9 place-items-center rounded-full border-2 border-current text-xl leading-none font-bold"
                        aria-hidden="true"
                        >+</span
                    >
                    <span class="font-[Montserrat] text-xs font-black tracking-[0.06em] uppercase sm:text-sm">Вашето лого тука</span>
                    <span class="text-xs font-semibold tabular-nums">Славче · {{ phone }}</span>
                </a>
            </li>
        </ul>

        <div v-if="smallSupporters.length" class="mx-auto mt-12 max-w-7xl px-5 sm:px-8">
            <p class="text-center font-mono text-[11px] tracking-[0.2em] text-white/55 uppercase">Ни помагаат и</p>
            <ul class="mt-6 flex flex-wrap justify-center gap-4 lg:gap-3">
                <li v-for="supporter in smallSupporters" :key="supporter.name">
                    <component
                        :is="supporter.url ? 'a' : 'div'"
                        :href="supporter.url"
                        :target="supporter.url ? '_blank' : undefined"
                        :rel="supporter.url ? 'noopener' : undefined"
                        :aria-label="supporter.logo ? supporter.name : undefined"
                        class="flex h-24 w-36 items-center justify-center rounded-2xl bg-white/[.05] px-4 ring-1 ring-white/12 transition hover:-translate-y-1 hover:ring-[#bef264]/50 sm:h-28 sm:w-44 sm:rounded-3xl lg:w-40"
                    >
                        <img
                            v-if="supporter.logo"
                            :src="supporter.logo"
                            :alt="supporter.name"
                            class="max-h-12 w-auto max-w-full object-contain sm:max-h-16 lg:max-h-20"
                            loading="lazy"
                        />
                        <span v-else class="text-center font-semibold text-white/70">{{ supporter.name }}</span>
                    </component>
                </li>
            </ul>
        </div>
    </div>
</template>
