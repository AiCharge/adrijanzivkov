<script setup lang="ts">
/** A moving row of the event's sponsors, with open „your logo here“ spots so other companies see there is room for them. */
interface Sponsor {
    name: string;
    logo: string;
    url: string;
    gift: string;
}

const sponsors: Sponsor[] = [{ name: 'Амор', logo: '/images/sponsors/amor.webp', url: 'https://www.facebook.com/restoranamor/', gift: 'Салата за настанот' }];

/** Every sponsor followed by two open spots, repeated until one copy is wider than a large screen, so the loop never shows a gap. */
const group: (Sponsor | null)[] = [...sponsors, null, null];
const row = Array.from({ length: Math.ceil(9 / group.length) }, () => group).flat();

const offerUrl = '/vo-cest-na-adrijan.pdf';
</script>

<template>
    <div>
        <div class="mx-auto flex max-w-7xl flex-wrap items-end justify-between gap-6 px-5 sm:px-8">
            <div>
                <p v-reveal class="font-[Montserrat] text-sm font-extrabold tracking-[0.2em] text-[#16a34a] uppercase">Партнери</p>
                <h2 v-reveal class="mt-3 max-w-2xl text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                    Го овозможуваат <span class="text-[#16a34a]">за Кочани.</span>
                </h2>
            </div>
            <a
                v-reveal="80"
                :href="offerUrl"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 font-[Montserrat] text-sm font-extrabold tracking-wide text-[#0a1f14] uppercase shadow-[3px_3px_0_0_#054a29] ring-2 ring-[#0a1f14] transition hover:-translate-y-0.5 hover:shadow-[5px_5px_0_0_#054a29]"
            >
                Вашата фирма тука? <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="strip mt-10 overflow-hidden py-3 lg:mt-14">
            <div class="track flex w-max" :style="{ animationDuration: `${row.length * 4.5}s` }">
                <ul v-for="copy in 2" :key="copy" class="flex shrink-0 gap-5 pr-5" :aria-hidden="copy === 2 ? 'true' : undefined">
                    <li v-for="(sponsor, index) in row" :key="index" class="shrink-0">
                        <a
                            v-if="sponsor"
                            :href="sponsor.url"
                            target="_blank"
                            rel="noopener"
                            :tabindex="copy === 2 ? -1 : undefined"
                            :aria-label="`${sponsor.name}, ${sponsor.gift}`"
                            class="flex h-40 w-56 flex-col items-center justify-center gap-2 rounded-2xl bg-white px-5 shadow-[5px_5px_0_0_#054a29] ring-2 ring-[#0a1f14] transition hover:-translate-y-1 sm:w-64"
                        >
                            <img :src="sponsor.logo" :alt="sponsor.name" class="h-24 w-auto object-contain" loading="lazy" />
                            <span class="font-[Montserrat] text-[11px] font-extrabold tracking-[0.12em] text-[#16a34a] uppercase">{{ sponsor.gift }}</span>
                        </a>
                        <a
                            v-else
                            :href="offerUrl"
                            target="_blank"
                            rel="noopener"
                            :tabindex="copy === 2 ? -1 : undefined"
                            class="group flex h-40 w-56 flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-[#054a29]/35 px-5 text-center text-[#054a29]/60 transition hover:border-[#16a34a] hover:bg-white/70 hover:text-[#054a29] sm:w-64"
                        >
                            <span class="grid size-9 place-items-center rounded-full border-2 border-current text-xl leading-none font-bold" aria-hidden="true">+</span>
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
        animation: sponsors linear infinite;
    }

    .strip:hover .track,
    .strip:focus-within .track {
        animation-play-state: paused;
    }
}

@keyframes sponsors {
    to {
        transform: translateX(-50%);
    }
}
</style>
