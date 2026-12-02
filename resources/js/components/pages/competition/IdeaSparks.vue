<script setup lang="ts">
import { ArrowRight } from '@lucide/vue';
import { computed, ref } from 'vue';

/** For whoever has no idea yet: a topic close to home, and three questions that start one. */
const emit = defineEmits<{ start: [idea: string] }>();

const topics = [
    {
        name: 'Слободно време',
        draft: 'Идеја за слободното време на младите во Кочани: ',
        questions: ['Каде се собираат младите после училиште?', 'Што ти недостига за викенд во градот?', 'Што би организирал/а, да имаш простор?'],
    },
    {
        name: 'Природа',
        draft: 'Идеја за природата околу Кочани: ',
        questions: ['Што би го направило Осогово попознато?', 'Како да има помалку отпад на улиците?', 'Што може да се прави со рециклирање?'],
    },
    {
        name: 'Туризам',
        draft: 'Идеја за туризмот во Кочани: ',
        questions: [
            'Зошто би дошол некој во Кочани за викенд?',
            'Што треба да види туристот на Пониква?',
            'Која приказна за градот треба да се раскаже?',
        ],
    },
    {
        name: 'Ориз и земјоделство',
        draft: 'Идеја за кочанскиот ориз и земјоделството: ',
        questions: [
            'Како кочанскиот ориз да стигне до повеќе луѓе?',
            'Каков производ би направил/а од него?',
            'Како да им помогнеме на земјоделците онлајн?',
        ],
    },
    {
        name: 'Училиште',
        draft: 'Идеја за учењето и училиштата: ',
        questions: [
            'Што би го направило учењето полесно?',
            'Каква апликација би ти помогнала за испити?',
            'Како учениците да си помагаат меѓу себе?',
        ],
    },
    {
        name: 'Превоз',
        draft: 'Идеја за превозот во Кочани и селата: ',
        questions: [
            'Како стигнуваат младите од селата до градот?',
            'Може ли заеднички превоз да е поевтин?',
            'Што би го подобрило патувањето до Скопје?',
        ],
    },
    {
        name: 'Локален бизнис',
        draft: 'Идеја за малите бизниси во Кочани: ',
        questions: [
            'Кој локален производ заслужува да се продава онлајн?',
            'Што бараш, а мора да одиш во друг град?',
            'Како да купуваме повеќе од домашните?',
        ],
    },
    {
        name: 'Заедница',
        draft: 'Идеја за луѓето во Кочани: ',
        questions: ['Кој во градот најмногу има потреба од помош?', 'Како младите да им помагаат на постарите?', 'Што би нè зближило како град?'],
    },
];

const chosen = ref(0);
const topic = computed(() => topics[chosen.value]);
</script>

<template>
    <div class="grid gap-10 lg:grid-cols-[1fr_1.1fr] lg:gap-20">
        <div>
            <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                Немаш идеја? <span class="text-[#93a39a]">Почни од Кочани.</span>
            </h2>
            <p v-reveal="80" class="mt-5 max-w-md text-lg leading-relaxed text-[#4c6156]">
                Најдобрите идеи решаваат нешто што го гледаш секој ден. Одбери тема и одговори на едно од прашањата.
            </p>
            <div v-reveal="140" class="mt-8 flex flex-wrap gap-2" role="tablist" aria-label="Теми">
                <button
                    v-for="(item, index) in topics"
                    :key="item.name"
                    type="button"
                    role="tab"
                    :aria-selected="chosen === index"
                    class="cursor-pointer rounded-full px-4 py-2 text-[15px] font-medium ring-1 transition duration-200 active:scale-[.97]"
                    :class="chosen === index ? 'bg-[#054a29] text-white ring-[#054a29]' : 'ring-[#0a1f14]/15 hover:ring-[#0a1f14]/40'"
                    @click="chosen = index"
                >
                    {{ item.name }}
                </button>
            </div>
        </div>

        <div v-reveal="100" class="rounded-3xl bg-white p-6 ring-1 ring-[#0a1f14]/10 sm:p-8" role="tabpanel">
            <Transition
                mode="out-in"
                enter-active-class="transition duration-300 motion-reduce:transition-none"
                enter-from-class="translate-y-2 opacity-0"
                leave-active-class="transition duration-150 motion-reduce:transition-none"
                leave-to-class="opacity-0"
            >
                <div :key="topic.name">
                    <p class="text-sm font-medium text-[#148c4e]">{{ topic.name }}</p>
                    <ol class="mt-4 space-y-4">
                        <li v-for="(question, index) in topic.questions" :key="question" class="flex gap-4">
                            <span
                                class="grid size-7 shrink-0 place-items-center rounded-full bg-[#eef6f1] text-sm font-semibold text-[#0b5a33] tabular-nums"
                                >{{ index + 1 }}</span
                            >
                            <span class="pt-0.5 text-lg leading-snug font-medium tracking-tight">{{ question }}</span>
                        </li>
                    </ol>
                    <button
                        type="button"
                        class="group mt-8 inline-flex cursor-pointer items-center gap-2 rounded-xl bg-[#054a29] px-5 py-3 text-[15px] font-medium text-white transition hover:bg-[#0b6a3d] active:scale-[.98]"
                        @click="emit('start', topic.draft)"
                    >
                        Почни со оваа тема
                        <ArrowRight class="size-4 transition-transform group-hover:translate-x-0.5" />
                    </button>
                </div>
            </Transition>
        </div>
    </div>
</template>
