<script setup lang="ts">
import { useElementBounding, useWindowSize } from '@vueuse/core';
import { computed, ref } from 'vue';

/** The day, told by a clock that stays in place and moves on with whatever moment is being read. */
const phases = ['Инспирација', 'Развој', 'Финале', 'Награди'];

const moments = [
    { time: '10:30', phase: 0, title: 'Регистрација', text: 'Пристигнување, кафе и запознавање со менторите.' },
    { time: '11:00', phase: 0, title: 'Отворање', text: 'Добредојде и неколку зборови за Адријан.' },
    { time: '11:15', phase: 0, title: 'Запознавање', text: 'Кратка игра за да се запознаете со другите тимови.' },
    { time: '11:30', phase: 0, title: 'Работилница 1', text: 'Претприемач покажува како од проблем се стигнува до силна идеја.' },
    { time: '12:15', phase: 1, title: 'Проблемот', text: 'Со менторот го проверувате проблемот и разговарате со луѓе што го имаат.' },
    { time: '13:00', phase: 1, title: 'Ручек', text: 'Здив, разговори и нови познанства.' },
    { time: '13:30', phase: 1, title: 'Работилница 2', text: 'Кој плаќа за идејата и како се претставува.' },
    { time: '14:00', phase: 1, title: 'Решението', text: 'Го градите решението, бизнис-моделот и едноставен прототип.' },
    { time: '14:45', phase: 1, title: 'Подготовка', text: 'Менторот работи со секој тим, а вие ја вежбате презентацијата.' },
    { time: '16:00', phase: 2, title: 'Прв круг', text: 'Секој тим има една минута на сцена. Жирито избира 10 финалисти.' },
    { time: '16:45', phase: 2, title: 'Финале', text: 'Десет тима, три минути за идејата и две минути за прашања од жирито.' },
    { time: '17:30', phase: 3, title: 'Одлука', text: 'Жирито избира, а вие се дружите со менторите и гостите.' },
    { time: '17:55', phase: 3, title: 'Победниците', text: 'Награди за најдобрите три тима, сертификат за секого и заедничка фотографија.' },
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
            class="sticky top-16 z-10 -mx-5 self-start bg-[#03190e]/85 px-5 py-4 backdrop-blur-md sm:-mx-8 sm:px-8 lg:top-32 lg:mx-0 lg:bg-transparent lg:p-0 lg:backdrop-blur-none"
        >
            <div class="flex items-baseline justify-between gap-4 lg:block">
                <div
                    class="flex overflow-hidden font-[Montserrat] text-5xl leading-none font-black tracking-[-0.04em] text-[#bef264] tabular-nums lg:text-8xl"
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
                    class="inline-block rounded-full bg-[#bef264] px-3.5 py-1 font-[Montserrat] text-xs font-extrabold tracking-wide text-[#04140b] uppercase lg:mt-5 lg:text-sm"
                >
                    {{ phases[current.phase] }}
                </p>
            </div>
            <div class="mt-4 flex gap-1.5 lg:mt-7">
                <span v-for="(phase, index) in phases" :key="phase" class="h-2 flex-1 overflow-hidden rounded-full bg-white/10">
                    <span
                        class="block h-full origin-left rounded-full bg-[#bef264] transition-transform duration-500"
                        :class="index <= current.phase ? 'scale-x-100' : 'scale-x-0'"
                    ></span>
                </span>
            </div>
        </div>

        <ol ref="list" class="relative">
            <span class="absolute top-2 bottom-2 left-[7px] w-1 rounded-full bg-white/10" aria-hidden="true"></span>
            <span
                class="absolute top-2 bottom-2 left-[7px] w-1 origin-top rounded-full bg-[#bef264]"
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
                    class="absolute top-1 left-0 size-[18px] rounded-full ring-2 ring-white/25 transition duration-500"
                    :class="index <= active ? 'bg-[#bef264]' : 'bg-[#03190e]'"
                    aria-hidden="true"
                >
                    <span v-if="index === active" class="absolute inset-0 animate-ping rounded-full bg-[#bef264] motion-reduce:hidden"></span>
                </span>
                <p class="font-[Montserrat] text-sm font-extrabold text-[#bef264] tabular-nums">{{ moment.time }}</p>
                <h3 class="mt-1 font-[Montserrat] text-xl font-black tracking-tight uppercase lg:text-2xl">{{ moment.title }}</h3>
                <p class="mt-1 max-w-md leading-relaxed text-white/65">{{ moment.text }}</p>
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
