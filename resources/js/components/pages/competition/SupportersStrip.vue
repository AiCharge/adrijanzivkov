<script setup lang="ts">
/**
 * The event's supporters, all thanked the same way: one row of equal cards, all visible at once, with one open
 * „your logo here“ spot at the end so other companies see there is room for them. A supporter without a logo is thanked by name.
 * No amounts or levels are named or shown anywhere; the order is the only difference, with the biggest help first.
 * A company that wants to join calls Славче, Adrijan's brother: companies would rather talk to a person than fill in a form.
 */
interface Supporter {
    name: string;
    logo?: string;
    url?: string;
}

const supporters: Supporter[] = [
    { name: 'AutoWelt', logo: '/images/supporters/autowelt.webp', url: 'https://autowelt.mk' },
    { name: 'Електро Анев', logo: '/images/supporters/elektroanev.webp', url: 'https://elektro-anev.com/en/' },
    { name: 'Jumis Luxury', logo: '/images/supporters/jumisluxury.webp', url: 'https://jumisluxury.mk' },
    { name: 'Колор Тим', logo: '/images/supporters/kolortim.webp', url: 'https://www.instagram.com/kolor_tim/' },
    { name: 'Бебеко', logo: '/images/supporters/bebeko.webp', url: 'https://www.instagram.com/bebeko.mk/' },
    { name: 'Aleks Stanovi', logo: '/images/supporters/aleks-stanovi.webp', url: 'https://aleks-stanovi.mk/' },
    { name: 'ALPIN KOM', logo: '/images/supporters/alpinkom.webp', url: 'https://www.alpinkom.mk/' },
    { name: 'Амор', logo: '/images/supporters/amor.webp', url: 'https://www.facebook.com/restoranamor/' },
    { name: 'Грга Транс', logo: '/images/supporters/grgatrans.webp', url: 'https://www.grga.mk/' },
    { name: 'EAM T-Shirt Industry', logo: '/images/supporters/eam.webp', url: 'https://eam.mk/' },
    { name: 'Angels Boutique', logo: '/images/supporters/angels.webp', url: 'https://www.facebook.com/boutiqueangelskochani1/' },
    { name: 'Prime Class', logo: '/images/supporters/primeclass.webp', url: 'https://primeclass.mk' },
];

/** A card's share of the row: two, three, four or six to a row, with a short last row centred. */
const cell = 'w-[calc(50%-6px)] sm:w-[calc((100%-32px)/3)] md:w-[calc((100%-48px)/4)] lg:w-[calc((100%-80px)/6)]';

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

        <ul class="mx-auto mt-10 flex max-w-7xl flex-wrap justify-center gap-3 px-5 sm:gap-4 sm:px-8 lg:mt-14">
            <li v-for="(supporter, index) in supporters" :key="supporter.name" v-reveal="(index % 6) * 60" :class="cell">
                <component
                    :is="supporter.url ? 'a' : 'div'"
                    :href="supporter.url"
                    :target="supporter.url ? '_blank' : undefined"
                    :rel="supporter.url ? 'noopener' : undefined"
                    :aria-label="supporter.logo ? supporter.name : undefined"
                    class="flex h-28 items-center justify-center rounded-3xl bg-white/[.05] px-4 ring-1 ring-white/12 transition hover:-translate-y-1 hover:ring-[#bef264]/50 sm:h-32 sm:px-5 lg:h-36"
                >
                    <img
                        v-if="supporter.logo"
                        :src="supporter.logo"
                        :alt="supporter.name"
                        class="max-h-16 w-auto max-w-full object-contain sm:max-h-20 lg:max-h-24"
                        loading="lazy"
                    />
                    <span v-else class="text-center font-[Montserrat] text-base font-black tracking-wide text-white uppercase sm:text-lg">{{
                        supporter.name
                    }}</span>
                </component>
            </li>
            <li v-reveal="(supporters.length % 6) * 60" :class="cell">
                <a
                    :href="phoneUrl"
                    :aria-label="`Вашето лого тука: јавете се на Славче, ${phone}`"
                    class="group flex h-28 flex-col items-center justify-center gap-1.5 rounded-3xl border border-dashed border-white/20 px-3 text-center text-white/45 transition hover:border-[#bef264]/70 hover:bg-white/[.03] hover:text-white sm:h-32 lg:h-36"
                >
                    <span
                        class="grid size-8 place-items-center rounded-full border-2 border-current text-lg leading-none font-bold"
                        aria-hidden="true"
                        >+</span
                    >
                    <span class="font-[Montserrat] text-xs font-black tracking-[0.06em] uppercase">Вашето лого тука</span>
                    <span class="text-[11px] font-semibold tabular-nums">Славче · {{ phone }}</span>
                </a>
            </li>
        </ul>
    </div>
</template>
