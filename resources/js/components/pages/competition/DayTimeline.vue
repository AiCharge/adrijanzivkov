<script setup lang="ts">
import { useElementBounding, useWindowSize } from '@vueuse/core';
import { computed, ref } from 'vue';

/** The day, told by a clock that stays in place and moves on with whatever moment is being read. */
const phases = ['Инспирација', 'Развој', 'Финале', 'Награди'];

const moments = [
    { time: '11:00', phase: 0, title: 'Отворање', text: 'Добредојде и неколку зборови за Адријан.' },
    { time: '11:10', phase: 0, title: 'Од идеја до реалност', text: 'Претприемач ја раскажува својата приказна.' },
    { time: '11:30', phase: 0, title: 'Мастерклас', text: 'Што ја прави една идеја силна и како се претставува.' },
    { time: '12:00', phase: 1, title: 'Проблемот', text: 'Кому му помага твојата идеја и зошто.' },
    { time: '12:40', phase: 1, title: 'Решението', text: 'Со ментор до тебе ја градиш идејата и бизнис-моделот.' },
    { time: '13:30', phase: 1, title: 'Пауза за храна', text: 'Здив, разговори и нови познанства.' },
    { time: '14:00', phase: 1, title: 'Проба', text: 'Ја подготвувате и вежбате презентацијата.' },
    { time: '14:30', phase: 2, title: 'На сцена', text: 'Три минути за идејата, три минути за прашања од жирито.' },
    { time: '15:45', phase: 3, title: 'Одлука', text: 'Жирито избира, а вие се дружите со менторите и гостите.' },
    { time: '16:05', phase: 3, title: 'Победниците', text: 'Награди за најдобрите три тима и сертификат за секого.' },
];

const list = ref<HTMLElement | null>(null);
const { top, height } = useElementBounding(list);
const { height: windowHeight } = useWindowSize();

const progress = computed(() => Math.min(1, Math.max(0, (windowHeight.value * 0.5 - top.value) / Math.max(height.value, 1))));
const active = computed(() => Math.min(moments.length - 1, Math.floor(progress.value * moments.length)));
const current = computed(() => moments[active.value]);
</script>

<template>
    <div class="grid gap-8 lg:grid-cols-[22rem_1fr] lg:gap-24">
        <div
            class="sticky top-16 z-10 -mx-5 self-start bg-white/85 px-5 py-4 backdrop-blur-md sm:-mx-8 sm:px-8 lg:top-32 lg:mx-0 lg:bg-transparent lg:p-0 lg:backdrop-blur-none"
        >
            <div class="flex items-baseline justify-between gap-4 lg:block">
                <div
                    class="flex overflow-hidden font-[Montserrat] text-5xl leading-none font-black tracking-[-0.04em] text-[#16a34a] tabular-nums lg:text-8xl"
                    aria-hidden="true"
                >
                    <template v-for="(_, position) in current.time" :key="position">
                        <span class="relative inline-block overflow-hidden" :class="current.time[position] === ':' ? 'w-[.32em]' : 'w-[.62em]'">
                            <Transition name="digit">
                                <span :key="current.time[position]" class="block text-center">{{ current.time[position] }}</span>
                            </Transition>
                        </span>
                    </template>
                </div>
                <p
                    class="inline-block rounded-full bg-[#bef264] px-3.5 py-1 font-[Montserrat] text-xs font-extrabold tracking-wide uppercase ring-2 ring-[#0a1f14] lg:mt-5 lg:text-sm"
                >
                    {{ phases[current.phase] }}
                </p>
            </div>
            <div class="mt-4 flex gap-1.5 lg:mt-7">
                <span v-for="(phase, index) in phases" :key="phase" class="h-2 flex-1 overflow-hidden rounded-full bg-[#0a1f14]/10">
                    <span
                        class="block h-full origin-left rounded-full bg-[#16a34a] transition-transform duration-500"
                        :class="index <= current.phase ? 'scale-x-100' : 'scale-x-0'"
                    ></span>
                </span>
            </div>
        </div>

        <ol ref="list" class="relative">
            <span class="absolute top-2 bottom-2 left-[7px] w-1 rounded-full bg-[#0a1f14]/10" aria-hidden="true"></span>
            <span
                class="absolute top-2 bottom-2 left-[7px] w-1 origin-top rounded-full bg-[#16a34a]"
                :style="{ transform: `scaleY(${progress})` }"
                aria-hidden="true"
            ></span>
            <li
                v-for="(moment, index) in moments"
                :key="moment.time"
                class="relative pb-9 pl-9 transition-opacity duration-500 last:pb-0 lg:pb-14"
                :class="index === active ? 'opacity-100' : 'opacity-55'"
            >
                <span
                    class="absolute top-1 left-0 size-[18px] rounded-full ring-2 ring-[#0a1f14] transition duration-500"
                    :class="index <= active ? 'bg-[#bef264]' : 'bg-white'"
                    aria-hidden="true"
                >
                    <span v-if="index === active" class="absolute inset-0 animate-ping rounded-full bg-[#bef264] motion-reduce:hidden"></span>
                </span>
                <p class="font-[Montserrat] text-sm font-extrabold text-[#16a34a] tabular-nums">{{ moment.time }}</p>
                <h3 class="mt-1 font-[Montserrat] text-xl font-black tracking-tight uppercase lg:text-2xl">{{ moment.title }}</h3>
                <p class="mt-1 max-w-md leading-relaxed text-[#3f5348]">{{ moment.text }}</p>
            </li>
        </ol>
    </div>
</template>

<style scoped>
.digit-enter-active,
.digit-leave-active {
    transition:
        transform 0.45s cubic-bezier(0.22, 1, 0.36, 1),
        opacity 0.3s;
}

.digit-leave-active {
    position: absolute;
    inset: 0;
}

.digit-enter-from {
    transform: translateY(80%);
    opacity: 0;
}

.digit-leave-to {
    transform: translateY(-80%);
    opacity: 0;
}

@media (prefers-reduced-motion: reduce) {
    .digit-enter-active,
    .digit-leave-active {
        transition: none;
    }
}
</style>
