<script setup lang="ts">
import { create } from '@/actions/App/Http/Controllers/SupporterOfferController';
/** A moving row of the event's supporters, with open „your logo here“ spots so other companies see there is room for them. */
interface Supporter {
    name: string;
    logo: string;
    url: string;
}

const supporters: Supporter[] = [
    { name: 'Амор', logo: '/images/supporters/amor.webp', url: 'https://www.facebook.com/restoranamor/' },
    { name: 'AutoWelt', logo: '/images/supporters/autowelt.webp', url: 'https://autowelt.mk' },
    { name: 'Prime Class', logo: '/images/supporters/primeclass.webp', url: 'https://primeclass.mk' },
    { name: 'Jumis Luxury', logo: '/images/supporters/jumisluxury.webp', url: 'https://jumisluxury.mk' },
];

/** Every supporter followed by an open spot, repeated until one copy is wider than a large screen, so the loop never shows a gap. */
const group: (Supporter | null)[] = supporters.flatMap((supporter) => [supporter, null]);
const row = Array.from({ length: Math.ceil(9 / group.length) }, () => group).flat();

const offerUrl = create.url();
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
                :href="offerUrl"
                class="inline-flex items-center gap-2 rounded-full bg-white/[.06] px-5 py-2.5 font-[Montserrat] text-sm font-extrabold tracking-wide text-white uppercase ring-1 ring-white/15 transition hover:-translate-y-0.5 hover:ring-[#bef264]/60"
            >
                Вашата фирма тука? <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="strip mt-10 overflow-hidden py-3 lg:mt-14">
            <div class="track flex w-max" :style="{ animationDuration: `${row.length * 4.5}s` }">
                <ul v-for="copy in 2" :key="copy" class="flex shrink-0 gap-5 pr-5" :aria-hidden="copy === 2 ? 'true' : undefined">
                    <li v-for="(supporter, index) in row" :key="index" class="shrink-0">
                        <a
                            v-if="supporter"
                            :href="supporter.url"
                            target="_blank"
                            rel="noopener"
                            :tabindex="copy === 2 ? -1 : undefined"
                            :aria-label="supporter.name"
                            class="flex h-40 w-56 items-center justify-center rounded-2xl bg-white/[.04] px-5 ring-1 ring-white/10 transition hover:-translate-y-1 hover:ring-[#bef264]/50 sm:w-64"
                        >
                            <img :src="supporter.logo" :alt="supporter.name" class="h-28 w-auto max-w-full object-contain" loading="lazy" />
                        </a>
                        <a
                            v-else
                            :href="offerUrl"
                            :tabindex="copy === 2 ? -1 : undefined"
                            class="group flex h-40 w-56 flex-col items-center justify-center gap-2 rounded-2xl border border-dashed border-white/20 px-5 text-center text-white/45 transition hover:border-[#bef264]/70 hover:bg-white/[.03] hover:text-white sm:w-64"
                        >
                            <span
                                class="grid size-9 place-items-center rounded-full border-2 border-current text-xl leading-none font-bold"
                                aria-hidden="true"
                                >+</span
                            >
                            <span class="font-[Montserrat] text-sm font-black tracking-[0.06em] uppercase">Вашето лого тука</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>

<style scoped>
.strip {
    mask-image: linear-gradient(90deg, transparent, #000 6%, #000 94%, transparent);
}

@media (prefers-reduced-motion: no-preference) {
    .track {
        animation: supporters linear infinite;
    }

    .strip:hover .track,
    .strip:focus-within .track {
        animation-play-state: paused;
    }
}

@keyframes supporters {
    to {
        transform: translateX(-50%);
    }
}
</style>
