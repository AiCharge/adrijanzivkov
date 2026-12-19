<script setup lang="ts">
/**
 * The people of the day, grouped by what they do: the moderator, the jury, the masterclasses and sprints, and the mentors.
 * Each group has its label on the left and its people on the right, four to a row on large screens.
 * Question-mark seats complete a group's last row where more people of that group are still being revealed.
 * The jury of five has no seats: its cards keep the same size as everyone's, but its second row starts after three people
 * (three and two), and on smaller screens the fifth card is centred under the others, so nobody is left alone on a row.
 * A centred group (the mentors, since everyone is announced) keeps the same card size and centres a short last row instead.
 */
interface Person {
    name: string;
    title: string;
    photo: string;
    session?: string;
}

interface Seat {
    role: string;
    note: string;
}

interface Group {
    title: string;
    note: string;
    people: Person[];
    seats?: Seat[];
    threeAndTwo?: boolean;
    centred?: boolean;
}

const groups: Group[] = [
    {
        title: 'Модератор',
        note: 'Го води целиот ден, од отворањето до победниците.',
        people: [
            {
                name: 'Благица Ефтимова',
                title: 'Global MRM Lead, Swiss Entrepreneurship Program',
                photo: '/images/competition/mentors/blagica-eftimova.webp',
                session: 'Цел ден на сцената',
            },
        ],
    },
    {
        title: 'Жири',
        note: 'Ги слушаат вашите идеи и ги избираат победниците.',
        threeAndTwo: true,
        people: [
            {
                name: 'Сања Митровска',
                title: 'Founder of The Founder Games | Guinness World Record Holder',
                photo: '/images/competition/mentors/sanja-mitrovska.webp',
            },
            {
                name: 'Моника Ризовска Таневска',
                title: 'Founder of Davleo, President at Women in Tech Macedonia',
                photo: '/images/competition/mentors/monika-rizovska.webp',
            },
            {
                name: 'Гого Рафајловски',
                title: 'Partner at Zephyr Angels',
                photo: '/images/competition/mentors/gogo-rafajlovski.webp',
            },
            {
                name: 'Владимир Трајковиќ',
                title: 'Professor at FINKI, Ss. Cyril and Methodius University',
                photo: '/images/competition/mentors/vladimir-trajkovik.webp',
            },
            {
                name: 'Ели Жабевска',
                title: 'Principal at South Central Ventures',
                photo: '/images/competition/mentors/eli-zhabevska.webp',
            },
        ],
    },
    {
        title: 'Мастеркласи и спринтови',
        note: 'Ве водат од проблемот до решението и до пичот на сцена.',
        people: [
            {
                name: 'Нино Карас',
                title: 'President and Co-founder of Brummell',
                photo: '/images/competition/mentors/nino-karas.webp',
                session: 'Мастерклас 1 · 11:30',
            },
            {
                name: 'Марио Мијатовиќ',
                title: 'Co-founder & CEO of DIA, Head of Partnerships at Startup Club Skopje',
                photo: '/images/competition/mentors/mario-mijatovic.webp',
                session: 'Мастерклас 2 · 13:30',
            },
            {
                name: 'Васко Карангелески',
                title: 'Founder & Managing Director of BRULZ®, Fractional CRO at Factum AI',
                photo: '/images/competition/mentors/vasko-karangeleski.webp',
                session: 'Спринт 1 · 12:15',
            },
            {
                name: 'Александар Целески',
                title: 'Executive Director, DUEL Consulting',
                photo: '/images/competition/mentors/aleksandar-celeski-color.webp',
                session: 'Спринт 2 · 14:00',
            },
        ],
    },
    {
        title: 'Ментори',
        note: 'Цел ден до вашиот тим, од првата идеја до сцената.',
        people: [
            {
                name: 'Игор Маџов',
                title: 'Co-Founder & CIO at Finqup | President of Startup Macedonia',
                photo: '/images/competition/mentors/igor-madzov.webp',
            },
            {
                name: 'Дамјан Дано',
                title: 'Founder of Aqtos',
                photo: '/images/competition/mentors/damjan-dano.webp',
            },
            {
                name: 'Ивана Станковиќ',
                title: 'Country Program Officer, Swiss Entrepreneurship Program',
                photo: '/images/competition/mentors/ivana-stankovic.webp',
            },
            {
                name: 'Сашо Јовановски',
                title: 'President of Startup Club Skopje',
                photo: '/images/competition/mentors/sasho-jovanovski.webp',
            },
            {
                name: 'Бојана Трајковска',
                title: 'Co-Founder and CEO at VITECH',
                photo: '/images/competition/mentors/bojana-trajkovska.webp',
            },
            {
                name: 'Светлана Кордумова',
                title: 'Founder and CEO at Pixyle AI',
                photo: '/images/competition/mentors/svetlana-kordumova.webp',
            },
            {
                name: 'Марина Нацка',
                title: 'Professor at FASF, Ss. Cyril and Methodius University',
                photo: '/images/competition/mentors/marina-nacka.webp',
            },
            {
                name: 'Александар Савов',
                title: 'COO at Microtica',
                photo: '/images/competition/mentors/aleksandar-savov.webp',
            },
            {
                name: 'Димитар Бежановски',
                title: 'Senior Software Engineer',
                photo: '/images/competition/mentors/dimitar-bezhanovski.webp',
            },
        ],
        centred: true,
    },
];

/** Only as many seats as it takes to complete the last row of four. */
function seatsFor(group: Group): Seat[] {
    return (group.seats ?? []).slice(0, (4 - (group.people.length % 4)) % 4);
}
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
                    <path d="M5 12.5l4.5 4.5L19 7.5" />
                </svg>
                Сите се потврдени
            </p>
            <h2 v-reveal class="mt-5 max-w-3xl text-white">Големи имиња. <span class="text-[#bef264]">Еден ден со тебе.</span></h2>
            <p v-reveal="80" class="mt-5 max-w-2xl text-lg leading-relaxed text-white/70">
                Познати претприемачи и луѓе кои изградиле нешто големо од нула. Цел ден ќе бидат до вашиот тим, а попладне ќе ги слушнат вашите идеи
                на сцена.
            </p>

            <section
                v-for="(group, groupIndex) in groups"
                :key="group.title"
                :class="groupIndex === 0 ? 'mt-14' : 'mt-12'"
                class="grid gap-5 border-t border-white/12 pt-8 lg:grid-cols-5 lg:gap-6"
            >
                <div v-reveal>
                    <p class="font-mono text-xs tracking-[0.2em] text-[#bef264] uppercase">{{ String(groupIndex + 1).padStart(2, '0') }}</p>
                    <h3 class="mt-2 font-[Montserrat] text-2xl font-black text-white uppercase">{{ group.title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/60">{{ group.note }}</p>
                </div>
                <ul :class="group.centred ? 'flex flex-wrap justify-center' : 'grid grid-cols-2 lg:grid-cols-4'" class="gap-3 sm:gap-5 lg:col-span-4">
                    <li
                        v-for="(person, index) in group.people"
                        :key="person.name"
                        v-reveal="index * 90"
                        :class="
                            group.centred
                                ? 'w-[calc(50%-0.375rem)] sm:w-[calc(50%-0.625rem)] lg:w-[calc(25%-0.9375rem)]'
                                : group.threeAndTwo && index === 3
                                  ? 'lg:col-start-1'
                                  : group.threeAndTwo && index === group.people.length - 1
                                    ? 'col-span-2 mx-auto w-[calc(50%-0.375rem)] sm:w-[calc(50%-0.625rem)] lg:col-span-1 lg:mx-0 lg:w-auto'
                                    : ''
                        "
                        class="relative overflow-hidden rounded-3xl bg-white/[.04] p-3 ring-1 ring-white/12 transition duration-500 hover:ring-[#bef264]/60 sm:p-4"
                    >
                        <div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-[#0d2a1b]">
                            <img :src="person.photo" :alt="person.name" width="600" height="750" loading="lazy" class="size-full object-cover" />
                            <span
                                v-if="person.session"
                                class="absolute top-2 left-2 rounded-full bg-[#bef264] px-2 py-1 font-[Montserrat] text-[9px] font-black tracking-[0.04em] whitespace-nowrap text-[#04140b] uppercase sm:top-2.5 sm:left-2.5 sm:px-2.5 sm:text-[11px] sm:tracking-[0.1em]"
                                >{{ person.session }}</span
                            >
                        </div>
                        <p class="mt-4 font-[Montserrat] text-[13px] font-black break-words uppercase sm:text-lg sm:tracking-wide">
                            {{ person.name }}
                        </p>
                        <p class="mt-0.5 text-sm leading-snug text-white/60">{{ person.title }}</p>
                    </li>
                    <li
                        v-for="(seat, index) in seatsFor(group)"
                        :key="`seat-${index}`"
                        v-reveal="(index + group.people.length) * 90"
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
                                :style="{ animationDelay: `${(index + group.people.length) * 0.6}s` }"
                                aria-hidden="true"
                            ></span>
                        </div>
                        <p class="mt-4 font-[Montserrat] text-[13px] font-black break-words uppercase sm:text-lg sm:tracking-wide">{{ seat.role }}</p>
                        <p class="mt-0.5 text-sm text-white/60">{{ seat.note }}</p>
                    </li>
                </ul>
            </section>

            <p v-reveal class="mt-12 text-white/70">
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
