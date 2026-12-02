<script setup lang="ts">
import ApplicationForm from '@/components/pages/competition/ApplicationForm.vue';
import CompetitionMark from '@/components/pages/competition/CompetitionMark.vue';
import DayTimeline from '@/components/pages/competition/DayTimeline.vue';
import DeadlineCountdown from '@/components/pages/competition/DeadlineCountdown.vue';
import FaqList from '@/components/pages/competition/FaqList.vue';
import FitChecklist from '@/components/pages/competition/FitChecklist.vue';
import HeroIdeaInput from '@/components/pages/competition/HeroIdeaInput.vue';
import IdeaSparks from '@/components/pages/competition/IdeaSparks.vue';
import PitchMinutes from '@/components/pages/competition/PitchMinutes.vue';
import LivingLines from '@/components/base/effects/LivingLines.vue';
import PrizePodium from '@/components/pages/competition/PrizePodium.vue';
import TeamUp from '@/components/pages/competition/TeamUp.vue';
import WordReveal from '@/components/base/effects/WordReveal.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useElementVisibility, useWindowScroll } from '@vueuse/core';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

/** The page behind the flyer's QR code. It has its own look and no site navigation, so nothing leads away from applying. */
const props = defineProps<{ isOpen: boolean; closesAt: string; minMembers: number; maxMembers: number; teams: number }>();

const headline = [
    { text: 'Имаш', muted: false },
    { text: 'идеја,', muted: false },
    { text: 'ама', muted: true },
    { text: 'не', muted: true },
    { text: 'знаеш', muted: true },
    { text: 'од', muted: true },
    { text: 'каде', muted: true },
    { text: 'да', muted: true },
    { text: 'почнеш?', muted: true },
];

const facts = [
    { value: '22 декември', label: 'Амор, Кочани' },
    { value: '1.000 €', label: 'награди за три тима' },
    { value: '3 до 5', label: 'члена во тим' },
    { value: 'Бесплатно', label: 'учество' },
];

const gains = [
    { title: 'Ментор до тебе', text: 'Претприемач кој цел ден работи со вашиот тим.' },
    { title: 'Прва сцена', text: 'Твојата идеја пред публика, жири и гости.' },
    { title: 'Сертификат', text: 'За биографијата и за пријавата на факултет.' },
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
        return 'Пријавување до 15 декември';
    }

    return days === 1 ? 'Последен ден за пријавување' : `Уште ${days} дена за пријавување`;
});

function start(idea = ''): void {
    form.value?.start(idea);
    formSection.value?.scrollIntoView({ block: 'start' });
}

onMounted(() => (document.documentElement.style.backgroundColor = '#fff'));
onBeforeUnmount(() => (document.documentElement.style.backgroundColor = ''));
</script>

<template>
    <div class="competition overflow-x-clip bg-white text-base text-[#0a1f14] selection:bg-[#8ff0b0] selection:text-[#04321d]">
        <Head title="Натпревар за идеи на млади" />

        <nav
            class="fixed inset-x-0 top-0 z-40 transition duration-300"
            :class="hasScrolled ? 'bg-white/80 shadow-[0_1px_0_rgba(10,31,20,.08)] backdrop-blur-lg' : ''"
        >
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-5 sm:px-8">
                <Link href="/" class="flex items-center gap-2.5 text-sm font-medium tracking-tight">
                    <CompetitionMark class="size-7 text-[#054a29]" />
                    Фондација „Адријан Живков“
                </Link>
                <button
                    v-if="isOpen"
                    type="button"
                    class="hidden cursor-pointer rounded-full bg-[#054a29] px-4 py-2 text-sm font-medium text-white transition hover:bg-[#0b6a3d] sm:block"
                    @click="start()"
                >
                    Пријави се
                </button>
            </div>
        </nav>

        <header
            class="relative isolate mx-auto grid min-h-svh max-w-6xl content-center px-5 pt-24 pb-10 sm:px-8 lg:grid-cols-[1.05fr_1fr] lg:items-center lg:gap-10 lg:pt-16"
        >
            <div>
                <p
                    class="rise inline-flex items-center gap-2.5 rounded-full bg-[#eef6f1] py-1.5 pr-3.5 pl-3 text-sm font-medium text-[#0b5a33]"
                    style="--delay: 0ms"
                >
                    <span class="relative flex size-2">
                        <span v-if="isOpen" class="absolute size-full animate-ping rounded-full bg-[#1f9d5b] opacity-60 motion-reduce:hidden"></span>
                        <span class="relative size-2 rounded-full" :class="isOpen ? 'bg-[#1f9d5b]' : 'bg-[#8a9a91]'"></span>
                    </span>
                    {{ isOpen ? deadline : 'Пријавувањето е завршено' }}
                </p>

                <h1 class="mt-6 max-w-[13ch] text-[clamp(2.5rem,6vw,4rem)] leading-[1.04] font-semibold tracking-[-0.045em]">
                    <template v-for="(word, index) in headline" :key="index"
                        ><span
                            class="focus-in inline-block"
                            :class="word.muted ? 'text-[#93a39a]' : ''"
                            :style="{ '--delay': `${120 + index * 70}ms` }"
                            >{{ word.text }}</span
                        >{{ ' ' }}</template
                    >
                </h1>

                <p class="rise mt-5 max-w-md text-lg leading-relaxed text-[#4c6156]" style="--delay: 850ms">
                    Еден ден, <span class="font-medium text-[#0a1f14]">ментор до тебе</span>,
                    <span class="font-medium text-[#0a1f14]">сцена за твојата идеја</span> и
                    <span class="font-medium text-[#0a1f14]">1.000 евра награди</span> за најдобрите три тима. Натпревар за идеи на млади во Кочани,
                    во чест на Адријан.
                </p>

                <HeroIdeaInput v-if="isOpen" class="rise mt-8 max-w-lg" style="--delay: 1000ms" @start="start" />
                <p v-else class="rise mt-8 text-lg font-medium text-[#148c4e]" style="--delay: 1000ms">Се гледаме на 22 декември во Амор, Кочани.</p>

                <dl class="rise mt-10 grid max-w-lg grid-cols-2 gap-x-6 gap-y-4 sm:grid-cols-4" style="--delay: 1150ms">
                    <div v-for="fact in facts" :key="fact.value" class="flex flex-col">
                        <dt class="order-2 text-sm text-[#5d7066]">{{ fact.label }}</dt>
                        <dd class="font-semibold tracking-tight whitespace-nowrap">{{ fact.value }}</dd>
                    </div>
                </dl>
            </div>

            <div class="lines rise -mx-5 h-72 sm:h-96 lg:-mr-32 lg:ml-0 lg:h-[44rem]" style="--delay: 300ms">
                <LivingLines />
            </div>
        </header>

        <section class="mx-auto max-w-6xl px-5 py-24 sm:px-8 lg:py-40">
            <WordReveal
                class="max-w-4xl text-[clamp(1.75rem,4.6vw,3.25rem)] leading-[1.16] font-semibold tracking-[-0.035em]"
                text="Не ти треба искуство. Не ти треба готов бизнис. Ти треба *идеја,* *тим* и *желба* *да* *пробаш.* Сè друго ќе го градиме заедно."
            />
        </section>

        <section class="bg-[#f4f8f5]">
            <div class="mx-auto grid max-w-6xl gap-10 px-5 py-20 sm:px-8 lg:grid-cols-[18rem_1fr] lg:gap-20 lg:py-32">
                <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">Дали е ова за&nbsp;тебе?</h2>
                <FitChecklist @start="start()" />
            </div>
        </section>

        <section v-if="isOpen" class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-32">
            <IdeaSparks @start="start" />
        </section>

        <section class="bg-[#f4f8f5]">
            <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-32">
                <PitchMinutes />
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-36">
            <h2 v-reveal class="max-w-2xl text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                Наутро идеја. <span class="text-[#93a39a]">Попладне на сцена.</span>
            </h2>
            <DayTimeline class="mt-10 lg:mt-20" />
        </section>

        <section class="px-3 sm:px-5">
            <div class="mx-auto max-w-[88rem] overflow-hidden rounded-[2rem] bg-[#04321d] text-white">
                <div class="mx-auto grid max-w-6xl gap-12 px-5 py-16 sm:px-8 lg:grid-cols-[1fr_1.15fr] lg:items-end lg:gap-20 lg:py-28">
                    <div>
                        <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                            Победуваш <span class="text-[#8ff0b0]">уште кога ќе излезеш на сцена.</span>
                        </h2>
                        <p v-reveal="80" class="mt-5 max-w-sm leading-relaxed text-white/70">Ова го носиш дома секако, без разлика на местото:</p>
                        <ul class="mt-7 grid gap-x-6 gap-y-5 sm:grid-cols-2">
                            <li v-for="(gain, index) in gains" :key="gain.title" v-reveal="140 + index * 80" class="border-t border-white/12 pt-4">
                                <span class="block font-semibold tracking-tight text-[#8ff0b0]">{{ gain.title }}</span>
                                <span class="mt-1 block text-sm leading-relaxed text-white/70">{{ gain.text }}</span>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <p v-reveal class="mb-6 max-w-xs leading-relaxed text-white/70">
                            А трите најдобри идеи добиваат и <span class="font-medium text-white">1.000 евра награди</span>, за да го направат
                            следниот чекор.
                        </p>
                        <PrizePodium />
                    </div>
                </div>
            </div>
        </section>

        <section v-if="isOpen" class="mx-auto max-w-6xl px-5 pt-20 sm:px-8 lg:pt-36">
            <TeamUp :teams="teams" />
            <DeadlineCountdown :closes-at="closesAt" class="mt-16 border-t border-[#0a1f14]/10 pt-10 lg:mt-24" />
        </section>

        <section id="prijava" ref="formSection" class="scroll-mt-[-2rem]">
            <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-36">
                <ApplicationForm v-if="isOpen" ref="form" :min-members="minMembers" :max-members="maxMembers" />
                <p v-else class="max-w-2xl text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                    Пријавувањето е завршено. <span class="text-[#148c4e]">Дојди на 22 декември и поддржи ги тимовите.</span>
                </p>
            </div>
        </section>

        <section class="bg-[#f4f8f5]">
            <div class="mx-auto grid max-w-6xl items-center gap-12 px-5 py-20 sm:px-8 lg:grid-cols-[22rem_1fr] lg:gap-24 lg:py-32">
                <img
                    v-reveal
                    src="/images/pages/about-adrijan/5.webp"
                    alt="Адријан Живков се смее, седнат во парк"
                    loading="lazy"
                    width="1066"
                    height="1600"
                    class="w-full max-w-sm rounded-3xl"
                />
                <div>
                    <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">Во чест на Адријан</h2>
                    <p v-reveal="80" class="mt-6 max-w-lg text-lg leading-relaxed text-[#3f5348]">
                        Адријан Живков имаше <span class="font-medium text-[#0a1f14]">брилијантни идеи</span> и секогаш сакаше да помогне. Затоа, во
                        негова чест, сакаме и <span class="font-medium text-[#0a1f14]">твојата идеја</span> да добие шанса.
                    </p>
                    <p v-reveal="160" class="mt-8 max-w-lg text-2xl leading-snug font-medium tracking-[-0.025em] text-[#148c4e]">
                        „Да внесеме топлина таму каде што е студено.“
                    </p>
                </div>
            </div>
        </section>

        <section class="mx-auto grid max-w-6xl gap-8 px-5 py-20 sm:px-8 lg:grid-cols-[18rem_1fr] lg:gap-20 lg:py-32">
            <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">Прашања</h2>
            <FaqList />
        </section>

        <footer class="border-t border-[#0a1f14]/10">
            <div
                class="mx-auto flex max-w-6xl flex-col gap-4 px-5 pt-8 pb-28 text-sm text-[#5d7066] sm:flex-row sm:items-center sm:justify-between sm:px-8 sm:pb-8"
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
                class="fixed inset-x-0 bottom-0 z-40 bg-white/85 p-3 shadow-[0_-1px_0_rgba(10,31,20,.08)] backdrop-blur-lg sm:hidden"
            >
                <button type="button" class="w-full cursor-pointer rounded-xl bg-[#054a29] py-3.5 text-base font-medium text-white" @click="start()">
                    Пријави се
                </button>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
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
