<script setup lang="ts">
import { Gift } from '@lucide/vue';
import ApplicationForm from '@/components/pages/competition/ApplicationForm.vue';
import CompetitionMark from '@/components/pages/competition/CompetitionMark.vue';
import '../../css/fonts.css';
import EventTicker from '@/components/pages/competition/EventTicker.vue';
import ForKocani from '@/components/pages/competition/ForKocani.vue';
import VenueSection from '@/components/pages/competition/VenueSection.vue';
import DayTimeline from '@/components/pages/competition/DayTimeline.vue';
import DeadlineCountdown from '@/components/pages/competition/DeadlineCountdown.vue';
import FaqList from '@/components/pages/competition/FaqList.vue';
import IdeaWall from '@/components/pages/competition/IdeaWall.vue';
import HeroIdeaInput from '@/components/pages/competition/HeroIdeaInput.vue';
import MentorsSoon from '@/components/pages/competition/MentorsSoon.vue';
import OpenIdeas from '@/components/pages/competition/OpenIdeas.vue';
import PitchMinutes from '@/components/pages/competition/PitchMinutes.vue';
import PrizePodium from '@/components/pages/competition/PrizePodium.vue';
import SponsorsStrip from '@/components/pages/competition/SponsorsStrip.vue';
import TeamUp from '@/components/pages/competition/TeamUp.vue';
import WordReveal from '@/components/base/effects/WordReveal.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useElementVisibility, useWindowScroll } from '@vueuse/core';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

/** The page behind the flyer's QR code. It has its own look and no site navigation, so nothing leads away from applying. */
const props = defineProps<{ isOpen: boolean; closesAt: string; minMembers: number; maxMembers: number; teams: number }>();

const titleWords = [
    { text: 'Сподели', accent: false },
    { text: 'идеја,', accent: false },
    { text: 'изгради', accent: false },
    { text: 'бизнис', accent: true },
];

const collage = [
    {
        src: '/images/competition/presents.jpg',
        alt: 'Новогодишни пакетчиња',
        caption: '500 пакетчиња, 2025',
        spot: 'left-0 top-0',
        tilt: '-rotate-3',
        position: '50% 80%',
    },
    {
        src: '/images/competition/easter.jpg',
        alt: 'Волонтери на фондацијата со семејство',
        caption: 'Велигден',
        spot: 'right-0 top-[6%]',
        tilt: 'rotate-3',
        position: '50% 40%',
    },
    {
        src: '/images/competition/volunteer.jpg',
        alt: 'Волонтер со маица на фондацијата',
        caption: 'Да внесеме топлина',
        spot: 'left-[10%] bottom-0',
        tilt: 'rotate-2',
        position: '50% 60%',
    },
    {
        src: '/images/competition/beds.jpg',
        alt: 'Волонтери носат кревети',
        caption: 'Кревети за мирен сон',
        spot: 'right-[6%] bottom-[4%]',
        tilt: '-rotate-2',
        position: '50% 55%',
    },
];

const facts = [
    { value: '22 декември', label: 'Амор, Кочани' },
    { value: '5.000 €', label: 'награди + подароци за сите' },
    { value: '3 до 5', label: 'члена во тим' },
    { value: 'Бесплатно', label: 'учество' },
];

const gains = [
    { title: 'Знаење', text: 'Што ќе научиш цел ден од менторите, од идеја до вистински план.' },
    { title: 'Храброст', text: 'Првото претставување пред публика, жири и гости.' },
    { title: 'Сертификат', text: 'Со твоето име, за твоето CV.' },
    { title: 'Познанства', text: 'Луѓе кои можат да ти отворат врата понатаму.' },
];

const form = ref<InstanceType<typeof ApplicationForm> | null>(null);
const formSection = ref<HTMLElement | null>(null);
const isFormVisible = useElementVisibility(formSection);
const { y } = useWindowScroll();

const hasScrolled = computed(() => y.value > 24);
const showsBar = computed(() => props.isOpen && y.value > 520 && !isFormVisible.value);

const deadline = computed(() => {
    const days = Math.ceil((new Date(props.closesAt).getTime() - Date.now()) / 86_400_000);

    if (days > 14) {
        return 'Пријавување до 17 декември';
    }

    return days === 1 ? 'Последен ден за пријавување' : `Уште ${days} дена за пријавување`;
});

function start(idea = ''): void {
    if (form.value) {
        form.value.start(idea);
        form.value.reveal();

        return;
    }

    formSection.value?.scrollIntoView({ block: 'start' });
}

/** The logo keeps visitors on this page: many arrive from the flyer and would not find their way back from the home page. */
function scrollToTop(): void {
    window.scrollTo({ top: 0 });
}

onMounted(() => (document.documentElement.style.backgroundColor = '#fff'));
onBeforeUnmount(() => (document.documentElement.style.backgroundColor = ''));
</script>

<template>
    <div class="competition paper overflow-x-clip bg-[#f3f8ee] text-base text-[#0a1f14] selection:bg-[#8ff0b0] selection:text-[#04321d]">
        <Head title="Сподели идеја, изгради бизнис" />

        <nav
            class="fixed inset-x-0 top-0 z-40 transition duration-300"
            :class="hasScrolled ? 'bg-white/80 shadow-[0_1px_0_rgba(10,31,20,.08)] backdrop-blur-lg' : ''"
        >
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 sm:px-8">
                <button
                    type="button"
                    class="flex cursor-pointer items-center gap-2.5 text-sm font-medium tracking-tight"
                    aria-label="Назад на врвот"
                    @click="scrollToTop"
                >
                    <CompetitionMark class="size-7 text-[#054a29]" />
                    Фондација „Адријан Живков“
                </button>
                <button
                    v-if="isOpen"
                    type="button"
                    class="hidden cursor-pointer rounded-full bg-[#054a29] px-5 py-2 text-sm font-bold text-white shadow-[3px_3px_0_0_#bef264] transition duration-300 hover:-translate-y-0.5 hover:bg-[#0b6a3d] sm:block"
                    @click="start()"
                >
                    Пријави се
                </button>
            </div>
        </nav>

        <header
            class="relative isolate mx-auto grid min-h-svh max-w-7xl content-center px-5 pt-24 pb-10 sm:px-8 lg:grid-cols-[0.9fr_1fr] lg:items-center lg:gap-12 lg:pt-16"
        >
            <div>
                <p
                    class="rise inline-flex items-center gap-2.5 rounded-full bg-white py-1.5 pr-3.5 pl-3 text-sm font-medium text-[#0b5a33] ring-1 ring-[#0a1f14]/10"
                    style="--delay: 0ms"
                >
                    <span class="relative flex size-2">
                        <span v-if="isOpen" class="absolute size-full animate-ping rounded-full bg-[#1f9d5b] opacity-60 motion-reduce:hidden"></span>
                        <span class="relative size-2 rounded-full" :class="isOpen ? 'bg-[#1f9d5b]' : 'bg-[#8a9a91]'"></span>
                    </span>
                    {{ isOpen ? deadline : 'Пријавувањето е завршено' }}
                </p>

                <p class="rise mt-6 font-[Montserrat] text-sm font-extrabold tracking-[0.08em] text-[#16a34a] uppercase" style="--delay: 80ms">
                    За младите од Кочани &bull; до 24 години &bull; 22 декември
                </p>
                <h1 class="mt-3 font-[Montserrat] text-[clamp(2.25rem,5.4vw,3.9rem)] leading-[1.02] font-black tracking-[-0.025em] uppercase">
                    <template v-for="(word, index) in titleWords" :key="index"
                        ><span
                            class="focus-in relative inline-block"
                            :class="{ 'text-[#16a34a]': word.accent }"
                            :style="{ '--delay': `${140 + index * 90}ms` }"
                            >{{ word.text
                            }}<svg
                                v-if="word.accent"
                                class="squiggle absolute -bottom-2 left-0 w-full"
                                viewBox="0 0 200 14"
                                preserveAspectRatio="none"
                                aria-hidden="true"
                            >
                                <path
                                    d="M3 9c22-6 40-6 58 0s38 6 56 0 38-6 56 0 18 3 24 1"
                                    fill="none"
                                    stroke="#bef264"
                                    stroke-width="6"
                                    stroke-linecap="round"
                                    pathLength="1"
                                /></svg></span
                        >{{ ' ' }}</template
                    >
                </h1>
                <p class="rise mt-5 text-[clamp(1.15rem,1.8vw,1.35rem)] leading-snug font-semibold tracking-[-0.02em]" style="--delay: 600ms">
                    Немаш идеја? <span class="text-[#93a39a]">Не ти треба. Дојди, ќе ја најдеме заедно.</span>
                </p>

                <p class="rise mt-3 max-w-md leading-relaxed text-[#4c6156] sm:text-[17px]" style="--delay: 750ms">
                    Еден ден, <span class="font-medium text-[#0a1f14]">ментор до тебе</span>, <span class="font-medium text-[#0a1f14]">сцена</span> и
                    <span class="font-medium text-[#0a1f14]">5.000 евра награди</span> за најдобрите три тима, плус подароци за сите.
                    <span class="font-medium text-[#0a1f14]">Првиот чекор кон нешто големо</span>, за младите од Кочани, во чест на Адријан.
                </p>

                <HeroIdeaInput v-if="isOpen" class="rise mt-7 max-w-lg" style="--delay: 1000ms" @start="start" />
                <p v-else class="rise mt-8 text-lg font-medium text-[#148c4e]" style="--delay: 1000ms">Се гледаме на 22 декември во Амор, Кочани.</p>

                <dl
                    class="rise mt-8 grid max-w-lg grid-cols-2 gap-x-5 gap-y-4 border-t border-[#0a1f14]/10 pt-6 sm:grid-cols-4 lg:grid-cols-2 xl:grid-cols-4"
                    style="--delay: 1150ms"
                >
                    <div v-for="fact in facts" :key="fact.value" class="flex min-w-0 flex-col">
                        <dt class="order-2 text-[13px] leading-snug text-balance text-[#5d7066]">{{ fact.label }}</dt>
                        <dd class="font-semibold tracking-tight">{{ fact.value }}</dd>
                    </div>
                </dl>
            </div>

            <IdeaWall class="mt-6 lg:mt-0" @start="start()" />
        </header>

        <EventTicker />

        <section class="mx-auto max-w-7xl px-5 pt-20 sm:px-8 lg:pt-32">
            <ForKocani />
        </section>

        <section class="px-3 pt-16 sm:px-5 lg:pt-24">
            <div class="mx-auto max-w-[96rem] overflow-hidden rounded-[2.5rem] bg-[#054a29] text-white">
                <div class="mx-auto grid max-w-7xl gap-12 px-5 py-16 sm:px-8 lg:grid-cols-[1fr_1.15fr] lg:items-end lg:gap-20 lg:py-28">
                    <div>
                        <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                            Победуваш <span class="text-[#bef264]">уште кога ќе излезеш на сцена.</span>
                        </h2>
                        <p v-reveal="80" class="mt-5 max-w-sm leading-relaxed text-white/70">Без разлика на местото, од овој ден си носиш:</p>
                        <ul class="mt-7 grid gap-x-6 gap-y-5 sm:grid-cols-2">
                            <li v-for="(gain, index) in gains" :key="gain.title" v-reveal="140 + index * 80" class="border-t border-white/12 pt-4">
                                <span class="block font-[Montserrat] font-extrabold tracking-tight text-[#bef264] uppercase">{{ gain.title }}</span>
                                <span class="mt-1 block text-sm leading-relaxed text-white/70">{{ gain.text }}</span>
                            </li>
                        </ul>
                        <div
                            v-reveal="460"
                            class="mt-8 flex -rotate-1 items-center gap-4 rounded-2xl bg-[#bef264] p-4 text-[#0a1f14] shadow-[5px_5px_0_0_#0a1f14] ring-2 ring-[#0a1f14] sm:p-5"
                        >
                            <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-[#0a1f14] text-[#bef264]" aria-hidden="true">
                                <Gift class="size-6" />
                            </span>
                            <span>
                                <span class="block font-[Montserrat] font-black tracking-tight uppercase">И пакет подароци за секого</span>
                                <span class="mt-0.5 block text-sm leading-snug text-[#0a1f14]/80">
                                    Секој член на секој тим добива пакет изненадувања од поддржувачите на настанот.
                                </span>
                            </span>
                        </div>
                    </div>
                    <div class="order-first lg:order-none">
                        <div v-reveal class="mb-8">
                            <p class="font-[Montserrat] text-sm font-extrabold tracking-[0.2em] text-[#bef264] uppercase">Награден фонд</p>
                            <p class="mt-2 font-[Montserrat] text-[clamp(4rem,9vw,7rem)] leading-[0.9] font-black tracking-[-0.04em] text-white">
                                5.000 <span class="text-[#bef264]">€</span>
                            </p>
                            <p class="mt-4 max-w-sm leading-relaxed text-white/75">
                                За трите најдобри идеи, <span class="font-semibold text-white">плус уште многу награди и подароци</span> од
                                поддржувачите на настанот.
                            </p>
                            <p class="mt-3 max-w-sm text-[11px] leading-snug text-white/45">
                                Наградите ги исплаќаат поддржувачите директно на победниците. Фондацијата не прима пари и нема никаква корист.
                            </p>
                        </div>
                        <PrizePodium />
                    </div>
                </div>
            </div>
        </section>

        <section class="pt-20 lg:pt-32">
            <SponsorsStrip />
        </section>

        <section class="mx-auto max-w-7xl px-5 py-24 sm:px-8 lg:py-40">
            <WordReveal
                class="max-w-4xl text-[clamp(1.75rem,4.6vw,3.25rem)] leading-[1.16] font-semibold tracking-[-0.035em]"
                text="Не ти треба идеја за да дојдеш. *Ти* *треба* *само* *желба.* Идејата ја наоѓаме *заедно,* на 22 декември. Ова е *првиот* *чекор* кон нешто *големо.*"
            />
        </section>

        <section class="bg-white/70">
            <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-32">
                <OpenIdeas @start="start()" />
            </div>
        </section>

        <section class="px-3 py-16 sm:px-5 lg:py-24">
            <MentorsSoon class="mx-auto max-w-[96rem]" />
        </section>

        <section class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-36">
            <h2 v-reveal class="max-w-2xl text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                Наутро идеја. <span class="text-[#93a39a]">Попладне на сцена.</span>
            </h2>
            <DayTimeline class="mt-10 lg:mt-20" />
        </section>

        <section class="bg-white/70">
            <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-32">
                <PitchMinutes />
            </div>
        </section>

        <section v-if="isOpen" class="mx-auto max-w-7xl px-5 pt-20 sm:px-8 lg:pt-36">
            <TeamUp :teams="teams" />
            <DeadlineCountdown :closes-at="closesAt" class="mt-16 lg:mt-24" @start="start()" />
        </section>

        <section id="prijava" ref="formSection" class="scroll-mt-[-2rem]">
            <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-36">
                <ApplicationForm v-if="isOpen" ref="form" :min-members="minMembers" :max-members="maxMembers" />
                <p v-else class="max-w-2xl text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                    Пријавувањето е завршено. <span class="text-[#148c4e]">Дојди на 22 декември и поддржи ги тимовите.</span>
                </p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-32">
            <VenueSection />
        </section>

        <section class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-32">
            <div class="grid gap-12 lg:grid-cols-[1fr_1.2fr] lg:items-center lg:gap-16">
                <div>
                    <h2 v-reveal>Кој стои <span class="text-[#93a39a]">зад ова?</span></h2>
                    <p v-reveal="80" class="mt-5 max-w-md text-lg leading-relaxed text-[#4c6156]">
                        Пријателите на Адријан. Лани за неговиот роденден подаривме 500 пакетчиња на децата, годинава ви даваме шанса за вашите идеи.
                    </p>
                </div>
                <div class="relative h-[24rem] sm:h-[28rem]">
                    <figure
                        v-for="(photo, index) in collage"
                        :key="photo.src"
                        v-reveal="index * 110"
                        class="absolute w-[46%] bg-white p-2.5 pb-9 shadow-[0_18px_40px_-18px_rgba(10,31,20,.5)] sm:p-3 sm:pb-10"
                        :class="[photo.spot, photo.tilt]"
                    >
                        <img
                            :src="photo.src"
                            :alt="photo.alt"
                            loading="lazy"
                            class="aspect-square w-full object-cover"
                            :style="{ objectPosition: photo.position }"
                        />
                        <figcaption class="absolute inset-x-3 bottom-2.5 text-xs font-semibold sm:text-sm">{{ photo.caption }}</figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <section class="bg-white/70">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-20 sm:px-8 lg:grid-cols-[22rem_1fr] lg:gap-24 lg:py-32">
                <img
                    v-reveal
                    src="/images/pages/about-adrijan/5.webp"
                    alt="Адријан Живков се смее, седнат во парк"
                    loading="lazy"
                    width="1066"
                    height="1600"
                    class="w-full max-w-sm -rotate-2 rounded-3xl bg-white p-3 shadow-[8px_8px_0_0_#054a29] ring-2 ring-[#0a1f14]"
                />
                <div>
                    <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">Во чест на Адријан</h2>
                    <p v-reveal="80" class="mt-6 max-w-lg text-lg leading-relaxed text-[#3f5348]">
                        Адријан Живков имаше <span class="font-medium text-[#0a1f14]">брилијантни идеи</span> и секогаш сакаше да помогне. Затоа, во
                        негова чест, сакаме и <span class="font-medium text-[#0a1f14]">твојата идеја</span> да добие шанса.
                    </p>
                    <p
                        v-reveal="160"
                        class="mt-8 max-w-lg -rotate-1 rounded-2xl bg-[#bef264] px-6 py-5 text-2xl leading-snug font-bold tracking-[-0.025em] text-[#0a1f14] ring-2 ring-[#0a1f14]"
                    >
                        „Да внесеме топлина таму каде што е студено.“
                    </p>
                </div>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl gap-8 px-5 py-20 sm:px-8 lg:grid-cols-[18rem_1fr] lg:gap-20 lg:py-32">
            <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">Прашања</h2>
            <FaqList />
        </section>

        <footer class="border-t border-[#0a1f14]/10">
            <div
                class="mx-auto flex max-w-7xl flex-col gap-4 px-5 pt-8 pb-28 text-sm text-[#5d7066] sm:flex-row sm:items-center sm:justify-between sm:px-8 sm:pb-8"
            >
                <p>
                    Имаш прашање?
                    <a href="tel:+38977720475" class="font-medium text-[#0a1f14] hover:underline">+389 77 720 475</a>
                    или
                    <a
                        href="https://www.instagram.com/adrijanzivkov"
                        target="_blank"
                        rel="noopener"
                        class="font-medium text-[#0a1f14] hover:underline"
                        >@adrijanzivkov</a
                    >
                </p>
                <Link href="/" class="hover:text-[#0a1f14] hover:underline">adrijanzivkov.org</Link>
            </div>
        </footer>

        <Transition
            enter-active-class="transition duration-300"
            enter-from-class="translate-y-full"
            leave-active-class="transition duration-200"
            leave-to-class="translate-y-full"
        >
            <div
                v-if="showsBar"
                class="pointer-events-none fixed inset-x-0 bottom-0 z-40 px-4 pb-[max(1.75rem,calc(env(safe-area-inset-bottom)+1rem))] sm:hidden"
            >
                <button
                    type="button"
                    class="pointer-events-auto flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#054a29] py-[1.15rem] text-lg font-bold text-white shadow-[5px_5px_0_0_#bef264,0_18px_40px_-12px_rgba(10,31,20,.55)] ring-2 ring-[#0a1f14] active:scale-[.98]"
                    @click="start()"
                >
                    Пријави се &rarr;
                </button>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
.competition :deep(h2) {
    font-family: 'Montserrat', sans-serif;
    font-size: clamp(1.9rem, 4vw, 3.1rem);
    font-weight: 900;
    line-height: 1.02;
    letter-spacing: -0.02em;
    text-transform: uppercase;
}

.competition :deep(h2 .text-\[\#93a39a\]) {
    color: #16a34a;
}

.paper {
    background-image: radial-gradient(rgba(10, 31, 20, 0.09) 1px, transparent 1px);
    background-size: 22px 22px;
}

.squiggle path {
    stroke-dasharray: 1;
    stroke-dashoffset: 1;
}

@media (prefers-reduced-motion: no-preference) {
    .squiggle path {
        animation: squiggle 0.8s ease-out 1.1s forwards;
    }
}

@media (prefers-reduced-motion: reduce) {
    .squiggle path {
        stroke-dashoffset: 0;
    }
}

@keyframes squiggle {
    to {
        stroke-dashoffset: 0;
    }
}

.competition {
    font-family: 'Inter Variable', sans-serif;
    font-optical-sizing: auto;
    letter-spacing: -0.011em;
}

.lines {
    mask-image: radial-gradient(closest-side, #000 45%, transparent);
}

@media (prefers-reduced-motion: no-preference) {
    .rise {
        animation: competition-rise 0.9s cubic-bezier(0.22, 1, 0.36, 1) var(--delay) both;
    }

    .focus-in {
        animation: competition-focus 0.9s cubic-bezier(0.22, 1, 0.36, 1) var(--delay) both;
    }
}

@keyframes competition-rise {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
}

@keyframes competition-focus {
    from {
        opacity: 0;
        filter: blur(12px);
        transform: translateY(10px);
    }
}
</style>
