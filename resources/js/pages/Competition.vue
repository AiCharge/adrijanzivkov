<script setup lang="ts">
import { Gift } from '@lucide/vue';
import ApplicationForm from '@/components/pages/competition/ApplicationForm.vue';
import CompetitionMark from '@/components/pages/competition/CompetitionMark.vue';
import CompetitionRules from '@/components/pages/competition/CompetitionRules.vue';
import '../../css/fonts.css';
import EventTicker from '@/components/pages/competition/EventTicker.vue';
import ForKocani from '@/components/pages/competition/ForKocani.vue';
import VenueSection from '@/components/pages/competition/VenueSection.vue';
import DayTimeline from '@/components/pages/competition/DayTimeline.vue';
import DeadlineCountdown from '@/components/pages/competition/DeadlineCountdown.vue';
import FaqList from '@/components/pages/competition/FaqList.vue';
import ForTheTeams from '@/components/pages/competition/ForTheTeams.vue';
import HeroIdeaInput from '@/components/pages/competition/HeroIdeaInput.vue';
import MentorsSoon from '@/components/pages/competition/MentorsSoon.vue';
import OpenIdeas from '@/components/pages/competition/OpenIdeas.vue';
import PitchMinutes from '@/components/pages/competition/PitchMinutes.vue';
import PressCoverage from '@/components/pages/competition/PressCoverage.vue';
import PrizePodium from '@/components/pages/competition/PrizePodium.vue';
import SupportersStrip from '@/components/pages/competition/SupportersStrip.vue';
import TeamUp from '@/components/pages/competition/TeamUp.vue';
import WordReveal from '@/components/base/effects/WordReveal.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { useElementVisibility, useWindowScroll } from '@vueuse/core';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

/** The page behind the flyer's QR code. It has its own look and no site navigation, so nothing leads away from applying. */
const props = defineProps<{ isOpen: boolean; closesAt: string; minMembers: number; maxMembers: number }>();

const prizes = [
    { place: '1. место', amount: '2.500', first: true },
    { place: '2. место', amount: '1.500', first: false },
    { place: '3. место', amount: '1.000', first: false },
];

const collage = [
    {
        src: '/images/competition/presents.webp',
        alt: 'Новогодишни пакетчиња',
        caption: '500 пакетчиња, 2025',
        spot: 'left-0 top-0',
        tilt: '-rotate-1',
        position: '50% 80%',
    },
    {
        src: '/images/competition/easter.webp',
        alt: 'Волонтери на здружението со семејство',
        caption: 'Велигден',
        spot: 'right-0 top-[6%]',
        tilt: 'rotate-1',
        position: '50% 40%',
    },
    {
        src: '/images/competition/volunteer.webp',
        alt: 'Волонтер со маица на здружението',
        caption: 'Да внесеме топлина',
        spot: 'left-[10%] bottom-0',
        tilt: 'rotate-0',
        position: '50% 60%',
    },
    {
        src: '/images/competition/beds.webp',
        alt: 'Волонтери носат кревети',
        caption: 'Кревети за мирен сон',
        spot: 'right-[6%] bottom-[4%]',
        tilt: '-rotate-1',
        position: '50% 55%',
    },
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

/** Browsers fire a timer at once when its delay does not fit in 32 bits, so a deadline further away than that waits for the next visit. */
const longestTimerDelay = 2_147_483_647;
let closingTimer: ReturnType<typeof setTimeout> | undefined;

/** A page left open past the deadline asks the server again, so the form gives way to „Пријавувањето е завршено“ without a refresh. */
function closeWhenTimeIsUp(): void {
    const delay = new Date(props.closesAt).getTime() - Date.now() + 1000;

    if (props.isOpen && delay < longestTimerDelay) {
        closingTimer = setTimeout(() => router.reload({ only: ['isOpen'] }), Math.max(delay, 0));
    }
}

onMounted(() => {
    document.documentElement.style.backgroundColor = '#03190e';
    closeWhenTimeIsUp();
});
onBeforeUnmount(() => {
    document.documentElement.style.backgroundColor = '';
    clearTimeout(closingTimer);
});
</script>

<template>
    <div class="competition stage overflow-x-clip bg-[#03190e] text-base text-white selection:bg-[#bef264] selection:text-[#04140b]">
        <Head title="Сподели идеја, изгради бизнис" />

        <nav
            class="fixed inset-x-0 top-0 z-40 transition duration-300"
            :class="hasScrolled ? 'bg-[#03190e]/75 shadow-[0_1px_0_rgba(255,255,255,.08)] backdrop-blur-xl' : ''"
        >
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 sm:px-8">
                <button
                    type="button"
                    class="flex cursor-pointer items-center gap-2.5 text-sm font-medium tracking-tight"
                    aria-label="Назад на врвот"
                    @click="scrollToTop"
                >
                    <CompetitionMark class="size-7 text-[#bef264]" />
                    Здружение „Адријан Живков“
                </button>
                <p class="mono hidden items-center gap-2.5 rounded-full px-4 py-2 text-[11px] text-white/70 ring-1 ring-white/12 md:flex">
                    <span class="size-1.5 rounded-full bg-[#ff5a5a] shadow-[0_0_0_4px_rgba(255,90,90,.18)]"></span>
                    Финале · 22.12 · Амор, Кочани
                </p>
                <button
                    v-if="isOpen"
                    type="button"
                    class="hidden cursor-pointer rounded-full bg-[#bef264] px-5 py-2 text-sm font-bold text-[#04140b] transition duration-300 hover:-translate-y-0.5 hover:bg-[#d9f99d] sm:block"
                    @click="start()"
                >
                    Пријави се
                </button>
            </div>
        </nav>

        <header class="relative isolate overflow-hidden">
            <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                <span class="beam beam-left"></span>
                <span class="beam beam-right"></span>
                <span class="floor"></span>
                <span class="scan"></span>
            </div>

            <div
                class="mx-auto grid min-h-svh max-w-7xl content-center gap-14 px-5 pt-28 pb-16 sm:px-8 lg:grid-cols-[1.3fr_0.7fr] lg:items-center lg:gap-12 lg:pt-24"
            >
                <div>
                    <p
                        class="rise inline-flex items-center gap-2.5 rounded-full bg-white/[.06] py-1.5 pr-3.5 pl-3 text-sm font-medium text-white/80 ring-1 ring-white/12"
                        style="--delay: 0ms"
                    >
                        <span class="relative flex size-2">
                            <span
                                v-if="isOpen"
                                class="absolute size-full animate-ping rounded-full bg-[#bef264] opacity-60 motion-reduce:hidden"
                            ></span>
                            <span class="relative size-2 rounded-full" :class="isOpen ? 'bg-[#bef264]' : 'bg-white/40'"></span>
                        </span>
                        {{ isOpen ? deadline : 'Пријавувањето е завршено' }}
                    </p>

                    <p class="rise mono mt-7 text-[11px] text-white/50 sm:text-xs" style="--delay: 80ms">
                        <span class="text-[#bef264]">Сезона 01</span> &middot; Во Кочани &middot; За млади од цела Македонија &middot; до 24 години
                    </p>
                    <h1 class="mt-5 font-[Montserrat] text-[clamp(2.5rem,5.6vw,4.6rem)] leading-[0.95] tracking-[-0.035em] uppercase">
                        <span class="block font-light sm:whitespace-nowrap">
                            <span class="focus-in inline-block" style="--delay: 140ms">Сподели</span>{{ ' ' }}
                            <span class="focus-in inline-block" style="--delay: 230ms">идеја,</span>
                        </span>
                        <span class="block font-black sm:whitespace-nowrap">
                            <span class="focus-in inline-block" style="--delay: 320ms">изгради</span>{{ ' ' }}
                            <span class="focus-in relative inline-block text-[#bef264]" style="--delay: 410ms"
                                >бизнис.<svg
                                    class="squiggle absolute -bottom-2 left-0 w-full"
                                    viewBox="0 0 200 14"
                                    preserveAspectRatio="none"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M3 9c22-6 40-6 58 0s38 6 56 0 38-6 56 0 18 3 24 1"
                                        fill="none"
                                        stroke="#bef264"
                                        stroke-width="5"
                                        stroke-linecap="round"
                                        pathLength="1"
                                    /></svg
                            ></span>
                        </span>
                    </h1>
                    <p class="rise mt-8 font-[Lora] text-[clamp(1.35rem,2.2vw,1.8rem)] leading-snug text-[#e7f6d5] italic" style="--delay: 600ms">
                        <template v-if="isOpen"> Немаш идеја? Не ти треба. <span class="text-white/50">Дојди, ќе ја најдеме заедно.</span> </template>
                        <template v-else> Тимовите се спремни. <span class="text-white/50">Идејата ја градиме заедно, цел ден.</span> </template>
                    </p>

                    <p class="rise mt-4 max-w-lg leading-relaxed text-white/60 sm:text-[17px]" style="--delay: 750ms">
                        Еден ден, <span class="text-white">ментор до тебе</span>, <span class="text-white">сцена</span> и
                        <span class="text-white">5.000 евра награди</span> за најдобрите три тима, плус подароци за сите.
                        <span class="text-white">Првиот чекор кон нешто големо</span>, во чест на Адријан.
                    </p>

                    <HeroIdeaInput v-if="isOpen" class="rise mt-8 max-w-lg" style="--delay: 1000ms" @start="start" />
                    <p v-else class="rise mt-8 text-lg font-medium text-[#bef264]" style="--delay: 1000ms">
                        Се гледаме на 22 декември во Амор, Кочани.
                    </p>
                </div>

                <aside class="rise hud relative rounded-3xl bg-white/[.02] p-6 sm:p-8" style="--delay: 500ms" aria-label="Награден фонд">
                    <div class="flex items-center justify-between">
                        <p class="mono text-[11px] text-white/50">Награден фонд</p>
                        <p class="mono flex items-center gap-2 text-[11px] text-white/50">
                            <span class="size-1.5 rounded-full bg-[#ff5a5a] shadow-[0_0_0_4px_rgba(255,90,90,.18)]"></span>22.12 · Финале
                        </p>
                    </div>
                    <p class="mt-5 font-[Montserrat] text-[clamp(4.25rem,9vw,7.5rem)] leading-[0.85] font-black tracking-[-0.05em] whitespace-nowrap">
                        5.000<span class="ml-1 text-[0.6em] text-[#bef264]">€</span>
                    </p>
                    <dl class="mt-7 grid grid-cols-3 border-t border-white/10 pt-5">
                        <div v-for="prize in prizes" :key="prize.place">
                            <dt class="mono text-[10px] text-white/45">{{ prize.place }}</dt>
                            <dd class="mt-1 font-[Montserrat] text-lg font-bold tabular-nums sm:text-xl" :class="prize.first ? 'text-[#bef264]' : ''">
                                {{ prize.amount }} €
                            </dd>
                        </div>
                    </dl>
                    <p class="mono mt-3 text-[10px] text-white/40">Бруто, по тим</p>
                    <div class="mt-6 flex items-center gap-4 rounded-2xl bg-[#bef264]/[.06] px-5 py-4 ring-1 ring-[#bef264]/30">
                        <span class="font-mono text-3xl font-bold text-[#bef264] tabular-nums">03:00</span>
                        <span class="mono text-[10px] leading-relaxed text-white/60">на сцена<br />во финалето</span>
                    </div>
                    <p class="mt-5 text-sm text-white/55">+ пакет подароци за секој учесник</p>
                </aside>
            </div>
        </header>

        <EventTicker />

        <section class="mx-auto max-w-7xl px-5 pt-20 sm:px-8 lg:pt-32">
            <ForKocani />
        </section>

        <section class="px-3 pt-16 sm:px-5 lg:pt-24">
            <div class="relative isolate mx-auto max-w-[96rem] overflow-hidden rounded-[2.5rem] bg-[#062a18] text-white ring-1 ring-white/10">
                <span
                    class="spot pointer-events-none absolute -top-40 left-1/2 -z-10 size-[44rem] -translate-x-1/2 rounded-full"
                    aria-hidden="true"
                ></span>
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
                        <div v-reveal="460" class="mt-8 flex items-center gap-4 rounded-2xl bg-[#bef264] p-4 text-[#04140b] sm:p-5">
                            <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-[#04140b] text-[#bef264]" aria-hidden="true">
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
                            <p class="font-mono text-xs tracking-[0.2em] text-[#bef264] uppercase">Награден фонд</p>
                            <p class="mt-2 font-[Montserrat] text-[clamp(4rem,9vw,7rem)] leading-[0.9] font-black tracking-[-0.04em] text-white">
                                5.000<span class="ml-1 text-[0.6em] text-[#bef264]">€</span>
                            </p>
                            <p class="mt-4 max-w-sm leading-relaxed text-white/75">
                                За трите најдобри идеи, <span class="font-semibold text-white">плус пакет подароци за секој учесник</span> од
                                поддржувачите на настанот.
                            </p>
                            <p class="mt-3 max-w-sm text-[11px] leading-snug text-white/45">
                                Износите се бруто, по тим, и се исплаќаат во денари. Поддржувачите ги донираат на Здружението, кое ги исплаќа на
                                победниците. Никој од нас нема никаква корист.
                            </p>
                        </div>
                        <PrizePodium />
                    </div>
                </div>
            </div>
        </section>

        <section class="pt-20 lg:pt-32">
            <SupportersStrip />
        </section>

        <section class="pt-24 lg:pt-36">
            <PressCoverage />
        </section>

        <section v-if="isOpen" class="mx-auto max-w-7xl px-5 py-24 sm:px-8 lg:py-40">
            <WordReveal
                class="max-w-4xl font-[Montserrat] text-[clamp(1.75rem,4.6vw,3.25rem)] leading-[1.12] font-light tracking-[-0.035em]"
                strong-class="font-bold text-[#bef264]"
                text="Не ти треба идеја за да дојдеш. *Ти* *треба* *само* *желба.* Идејата ја наоѓаме *заедно,* на 22 декември. Ова е *првиот* *чекор* кон нешто *големо.*"
            />
        </section>

        <section v-if="isOpen" class="border-y border-white/10 bg-white/[.02]">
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

        <section class="border-y border-white/10 bg-white/[.02]">
            <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-32">
                <PitchMinutes />
            </div>
        </section>

        <section v-if="isOpen" class="mx-auto max-w-7xl px-5 pt-20 sm:px-8 lg:pt-36">
            <TeamUp />
            <DeadlineCountdown :closes-at="closesAt" class="mt-16 lg:mt-24" @start="start()" />
        </section>

        <section id="prijava" ref="formSection" class="scroll-mt-[-2rem]">
            <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-36">
                <ApplicationForm v-if="isOpen" ref="form" :min-members="minMembers" :max-members="maxMembers" />
                <template v-else>
                    <p class="max-w-2xl text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                        Пријавувањето е завршено. <span class="text-[#bef264]">Дојди на 22 декември и поддржи ги тимовите.</span>
                    </p>
                    <ForTheTeams />
                </template>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-32">
            <VenueSection />
        </section>

        <section class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-32">
            <div class="grid gap-12 lg:grid-cols-[1fr_1.2fr] lg:items-center lg:gap-16">
                <div>
                    <h2 v-reveal>Кој стои <span class="text-[#93a39a]">зад ова?</span></h2>
                    <p v-reveal="80" class="mt-5 max-w-md text-lg leading-relaxed text-white/65">
                        Пријателите на Адријан. Лани за неговиот роденден подаривме 500 пакетчиња на децата, годинава ви даваме шанса за вашите идеи.
                    </p>
                </div>
                <div class="relative h-[24rem] sm:h-[28rem]">
                    <figure
                        v-for="(photo, index) in collage"
                        :key="photo.src"
                        v-reveal="index * 110"
                        class="absolute w-[46%] rounded-2xl bg-[#062a18] p-2 pb-9 text-white/75 shadow-[0_30px_60px_-20px_rgba(0,0,0,.8)] ring-1 ring-white/12 sm:p-2.5 sm:pb-10"
                        :class="[photo.spot, photo.tilt]"
                    >
                        <img
                            :src="photo.src"
                            :alt="photo.alt"
                            loading="lazy"
                            class="aspect-square w-full rounded-xl object-cover"
                            :style="{ objectPosition: photo.position }"
                        />
                        <figcaption class="absolute inset-x-3 bottom-3 font-mono text-[10px] tracking-[0.12em] uppercase sm:text-[11px]">
                            {{ photo.caption }}
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <section class="warm-section relative isolate overflow-hidden border-y border-white/10">
            <span
                class="warm-glow pointer-events-none absolute top-1/2 left-[22%] -z-10 size-[52rem] -translate-x-1/2 -translate-y-1/2 rounded-full"
                aria-hidden="true"
            ></span>
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-24 sm:px-8 lg:grid-cols-[24rem_1fr] lg:gap-24 lg:py-36">
                <figure v-reveal class="relative mx-auto w-full max-w-sm">
                    <img
                        src="/images/pages/about-adrijan/5.webp"
                        alt="Адријан Живков се смее, седнат во парк"
                        loading="lazy"
                        width="1066"
                        height="1600"
                        class="w-full rounded-[2rem] shadow-[0_40px_120px_-30px_rgba(255,190,120,.4)] ring-1 ring-[#f6d7a7]/25"
                    />
                    <figcaption class="mt-4 text-center font-[Lora] text-base text-[#f3dcb8]/80 italic">Адријан Живков</figcaption>
                </figure>
                <div>
                    <p v-reveal class="font-[Lora] text-lg text-[#f3dcb8] italic">За него, и за вас</p>
                    <h2 v-reveal="60" class="warm-title mt-3">Во чест на Адријан</h2>
                    <p v-reveal="120" class="mt-7 max-w-xl text-lg leading-relaxed text-white/75">
                        Адријан имаше големо срце, прекрасна насмевка и <span class="text-white">брилијантни идеи</span>. Секогаш беше првиот што ќе
                        помогне.
                    </p>
                    <p v-reveal="180" class="mt-4 max-w-xl text-lg leading-relaxed text-white/75">
                        Го загубивме премногу рано. Овој ден е нашиот начин да го продолжиме она што тој најмногу го сакаше: да веруваме во добрите
                        идеи и во <span class="text-white">младите</span>, од Кочани и од цела Македонија. Секоја идеја што ќе ја споделите на 22
                        декември е и малку негова.
                    </p>
                    <blockquote v-reveal="240" class="mt-10 max-w-xl border-l-2 border-[#f0b46b]/70 pl-6">
                        <p class="font-[Lora] text-[clamp(1.5rem,2.6vw,2rem)] leading-snug text-[#f8ead2] italic">
                            „Да внесеме топлина таму каде што е студено.“
                        </p>
                        <footer class="mt-4 text-sm text-white/55">Семејството и пријателите на Адријан</footer>
                    </blockquote>
                </div>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl gap-8 px-5 py-20 sm:px-8 lg:grid-cols-[18rem_1fr] lg:gap-20 lg:py-32">
            <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">Прашања</h2>
            <FaqList />
        </section>

        <section class="mx-auto grid max-w-7xl gap-8 px-5 pb-20 sm:px-8 lg:grid-cols-[18rem_1fr] lg:gap-20 lg:pb-32">
            <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">Правила</h2>
            <CompetitionRules />
        </section>

        <footer class="border-t border-white/10">
            <div
                class="mx-auto flex max-w-7xl flex-col gap-4 px-5 pt-8 pb-28 text-sm text-white/55 sm:flex-row sm:items-center sm:justify-between sm:px-8 sm:pb-8"
            >
                <p>
                    Имаш прашање?
                    <a href="tel:+38977720475" class="font-medium text-white hover:text-[#bef264]">+389 77 720 475</a>
                    или
                    <a
                        href="https://www.instagram.com/adrijanzivkov"
                        target="_blank"
                        rel="noopener"
                        class="font-medium text-white hover:text-[#bef264]"
                        >@adrijanzivkov</a
                    >
                </p>
                <Link href="/" class="hover:text-white">adrijanzivkov.org</Link>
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
                    class="pointer-events-auto flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#bef264] py-[1.15rem] text-lg font-bold text-[#04140b] shadow-[0_18px_50px_-12px_rgba(190,242,100,.5)] active:scale-[.98]"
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
    font-weight: 300;
    line-height: 1.02;
    letter-spacing: -0.03em;
    text-transform: uppercase;
}

.competition :deep(h2 span) {
    font-weight: 900;
}

.competition :deep(h2 .text-\[\#93a39a\]) {
    color: #bef264;
}

.competition {
    font-family: 'Inter Variable', sans-serif;
    font-optical-sizing: auto;
    letter-spacing: -0.011em;
}

/** The whole page is a dark green stage with a faint technical grid. */
.stage {
    background-image:
        linear-gradient(rgba(190, 242, 100, 0.035) 1px, transparent 1px), linear-gradient(90deg, rgba(190, 242, 100, 0.035) 1px, transparent 1px);
    background-size: 64px 64px;
}

/** The section about Adrijan stays personal: a serif title in normal case and warm candle light instead of the stage's lime. */
.competition :deep(h2.warm-title) {
    font-family: 'Lora', serif;
    font-size: clamp(2.4rem, 5vw, 3.75rem);
    font-weight: 500;
    line-height: 1.05;
    letter-spacing: -0.01em;
    text-transform: none;
    color: #fbf1e1;
}

.warm-section {
    background: linear-gradient(180deg, rgba(255, 196, 120, 0.035), rgba(255, 196, 120, 0.015));
}

.warm-glow {
    background: radial-gradient(circle, rgba(255, 190, 120, 0.16), transparent 62%);
}

/** Small data labels in a monospace face, like a broadcast overlay. */
.mono {
    font-family: ui-monospace, 'SF Mono', Menlo, Consolas, 'Roboto Mono', monospace;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

/** Corner brackets around a panel, like a camera viewfinder. */
.hud {
    --corner: rgba(190, 242, 100, 0.75);
    background-image:
        linear-gradient(var(--corner), var(--corner)), linear-gradient(var(--corner), var(--corner)), linear-gradient(var(--corner), var(--corner)),
        linear-gradient(var(--corner), var(--corner)), linear-gradient(var(--corner), var(--corner)), linear-gradient(var(--corner), var(--corner)),
        linear-gradient(var(--corner), var(--corner)), linear-gradient(var(--corner), var(--corner));
    background-size:
        18px 2px,
        2px 18px,
        18px 2px,
        2px 18px,
        18px 2px,
        2px 18px,
        18px 2px,
        2px 18px;
    background-position:
        top left,
        top left,
        top right,
        top right,
        bottom left,
        bottom left,
        bottom right,
        bottom right;
    background-repeat: no-repeat;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.07);
}

/** Stage lights in the hero. */
.beam {
    position: absolute;
    top: -8rem;
    width: 34rem;
    height: 120%;
    transform-origin: 50% 0;
    background: conic-gradient(from 180deg at 50% 0%, transparent 167deg, rgba(217, 249, 157, 0.13) 180deg, transparent 193deg);
    filter: blur(6px);
}

.beam-left {
    left: 8%;
    transform: rotate(18deg);
}

.beam-right {
    right: 4%;
    transform: rotate(-20deg);
}

.floor {
    position: absolute;
    inset: auto -10% -14rem;
    height: 30rem;
    border-radius: 50%;
    background: radial-gradient(closest-side, rgba(190, 242, 100, 0.12), transparent 70%);
}

.scan {
    position: absolute;
    inset: 0;
    background: linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px) 0 0 / 100% 4px;
}

.spot {
    background: radial-gradient(circle, rgba(190, 242, 100, 0.14), transparent 65%);
}

@media (prefers-reduced-motion: no-preference) {
    .beam-left {
        animation: sweep-left 9s ease-in-out infinite alternate;
    }

    .beam-right {
        animation: sweep-right 11s ease-in-out infinite alternate;
    }
}

@keyframes sweep-left {
    to {
        transform: rotate(8deg);
    }
}

@keyframes sweep-right {
    to {
        transform: rotate(-9deg);
    }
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
