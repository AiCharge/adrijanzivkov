<script setup lang="ts">
/**
 * Mentors, jury and guests are revealed one by one: the confirmed ones are shown with their photo,
 * and question-mark seats fill the rest of the last row of four, so every row is complete.
 */
interface Revealed {
    name: string;
    role: string;
    title: string;
    photo: string;
}

interface Seat {
    role: string;
    note: string;
}

const revealed: Revealed[] = [
    {
        name: 'Благица Ефтимова',
        role: 'Модератор',
        title: 'Global MRM Lead, Swiss Entrepreneurship Program',
        photo: '/images/competition/mentors/blagica-eftimova.webp',
    },
    {
        name: 'Сања Митровска',
        role: 'Жири',
        title: 'Founder of The Founder Games | Guinness World Record Holder',
        photo: '/images/competition/mentors/sanja-mitrovska.webp',
    },
    {
        name: 'Моника Ризовска Таневска',
        role: 'Жири',
        title: 'Founder of Davleo, President at Women in Tech Macedonia',
        photo: '/images/competition/mentors/monika-rizovska.webp',
    },
    {
        name: 'Гого Рафајловски',
        role: 'Жири',
        title: 'Partner at Zephyr Angels',
        photo: '/images/competition/mentors/gogo-rafajlovski.webp',
    },
    {
        name: 'Нино Карас',
        role: 'Мастерклас',
        title: 'President and Co-founder of Brummell',
        photo: '/images/competition/mentors/nino-karas.webp',
    },
    {
        name: 'Марио Мијатовиќ',
        role: 'Мастерклас',
        title: 'Co-founder & CEO of DIA, Head of Partnerships at Startup Club Skopje',
        photo: '/images/competition/mentors/mario-mijatovic.webp',
    },
    {
        name: 'Александар Целески',
        role: 'Спринт',
        title: 'Executive Director, DUEL Consulting',
        photo: '/images/competition/mentors/aleksandar-celeski.webp',
    },
    {
        name: 'Дамјан Дано',
        role: 'Ментор',
        title: 'Founder of Aqtos',
        photo: '/images/competition/mentors/damjan-dano.webp',
    },
    {
        name: 'Ивана Станковиќ',
        role: 'Ментор',
        title: 'Country Program Officer, Swiss Entrepreneurship Program',
        photo: '/images/competition/mentors/ivana-stankovic.webp',
    },
    {
        name: 'Сашо Јовановски',
        role: 'Ментор',
        title: 'President of Startup Club Skopje',
        photo: '/images/competition/mentors/sasho-jovanovski.webp',
    },
    {
        name: 'Васко Карангелески',
        role: 'Ментор',
        title: 'Founder & Managing Director of BRULZ®, Fractional CRO at Factum AI',
        photo: '/images/competition/mentors/vasko-karangeleski.webp',
    },
];

const seatsToReveal: Seat[] = [
    { role: 'Ментор', note: 'цел ден до вашиот тим' },
    { role: 'Гостин', note: 'приказна што инспирира' },
    { role: 'Ментор', note: 'цел ден до вашиот тим' },
];

const seats = seatsToReveal.slice(0, (4 - (revealed.length % 4)) % 4);
</script>

<template>
    <div class="relative isolate overflow-hidden rounded-[2.5rem] bg-[#062a18] px-5 py-14 text-white ring-1 ring-white/10 sm:px-10 lg:px-14 lg:py-20">
        <div
            class="absolute -top-40 left-1/2 -z-10 size-[42rem] -translate-x-1/2 rounded-full bg-[radial-gradient(circle,rgba(190,242,100,.16),transparent_65%)]"
            aria-hidden="true"
        ></div>

        <div class="mx-auto max-w-7xl">
            <p
                v-reveal
                class="inline-flex items-center gap-2 rounded-full bg-white/8 px-3.5 py-1.5 font-mono text-xs tracking-[0.2em] text-[#bef264] uppercase ring-1 ring-white/15"
            >
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.5"
                    stroke-linecap="round"
                    class="size-3.5"
                    aria-hidden="true"
                >
                    <rect x="5" y="11" width="14" height="10" rx="2" />
                    <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                </svg>
                Ги откриваме еден по еден
            </p>
            <h2 v-reveal class="mt-5 max-w-3xl text-white">Големи имиња. <span class="text-[#bef264]">Еден ден со тебе.</span></h2>
            <p v-reveal="80" class="mt-5 max-w-2xl text-lg leading-relaxed text-white/70">
                Познати претприемачи и луѓе кои изградиле нешто големо од нула. Цел ден ќе бидат до вашиот тим, а попладне ќе ги слушнат вашите идеи
                на сцена.
            </p>

            <ul class="mt-12 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                <li
                    v-for="(person, index) in revealed"
                    :key="person.name"
                    v-reveal="index * 90"
                    class="relative overflow-hidden rounded-3xl bg-white/[.04] p-3 ring-1 ring-white/12 transition duration-500 hover:ring-[#bef264]/60 sm:p-4"
                >
                    <div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-[#0d2a1b]">
                        <img :src="person.photo" :alt="person.name" width="600" height="750" loading="lazy" class="size-full object-cover" />
                        <span
                            class="absolute top-2 left-2 rounded-full bg-[#bef264] px-2 py-1 font-[Montserrat] text-[9px] font-black tracking-[0.04em] whitespace-nowrap text-[#04140b] uppercase sm:top-2.5 sm:left-2.5 sm:px-2.5 sm:text-[11px] sm:tracking-[0.1em]"
                            >{{ person.role }}</span
                        >
                    </div>
                    <p class="mt-4 font-[Montserrat] text-[13px] font-black break-words uppercase sm:text-lg sm:tracking-wide">{{ person.name }}</p>
                    <p class="mt-0.5 text-sm leading-snug text-white/60">{{ person.title }}</p>
                </li>
                <li
                    v-for="(seat, index) in seats"
                    :key="index"
                    v-reveal="(index + revealed.length) * 90"
                    class="group relative overflow-hidden rounded-3xl bg-white/[.04] p-3 ring-1 ring-white/12 transition duration-500 hover:ring-[#bef264]/60 sm:p-4"
                >
                    <div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-[radial-gradient(circle_at_50%_30%,#1c6b3f,#0d2a1b_70%)]">
                        <svg viewBox="0 0 100 125" class="absolute inset-x-0 bottom-0 w-full text-white/12 blur-[1.5px]" aria-hidden="true">
                            <circle cx="50" cy="50" r="21" fill="currentColor" />
                            <path d="M8 125c0-27 19-45 42-45s42 18 42 45Z" fill="currentColor" />
                        </svg>
                        <span
                            class="absolute inset-0 grid place-items-center font-[Montserrat] text-6xl font-black text-[#bef264] transition duration-500 group-hover:scale-110 sm:text-7xl"
                            >?</span
                        >
                        <span
                            class="shine absolute inset-0 motion-reduce:hidden"
                            :style="{ animationDelay: `${(index + revealed.length) * 0.6}s` }"
                            aria-hidden="true"
                        ></span>
                    </div>
                    <p class="mt-4 font-[Montserrat] text-[13px] font-black break-words uppercase sm:text-lg sm:tracking-wide">{{ seat.role }}</p>
                    <p class="mt-0.5 text-sm text-white/60">{{ seat.note }}</p>
                </li>
            </ul>

            <p v-reveal class="mt-10 text-white/70">
                За повеќе детали, провери ја нашата
                <a
                    href="https://www.instagram.com/adrijanzivkov"
                    target="_blank"
                    rel="noopener"
                    class="font-semibold text-white underline decoration-[#bef264] decoration-2 underline-offset-4 transition hover:text-[#bef264]"
                    >Instagram страница</a
                >.
            </p>
        </div>
    </div>
</template>

<style scoped>
.shine {
    background: linear-gradient(110deg, transparent 35%, rgba(255, 255, 255, 0.14) 50%, transparent 65%);
    background-size: 250% 100%;
    animation: shine 4.5s ease-in-out infinite;
}

@keyframes shine {
    0% {
        background-position: 150% 0;
    }

    45%,
    100% {
        background-position: -100% 0;
    }
}
</style>
