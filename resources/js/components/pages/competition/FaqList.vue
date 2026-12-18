<script setup lang="ts">
import { ref } from 'vue';

const questions = [
    {
        question: 'Немам идеја. Може ли да се пријавам?',
        answer: 'Да, и токму затоа постои овој ден. Не ти треба идеја за да се пријавиш. На 22 декември, со менторите, ќе ја најдете заедно, од проблем што го гледате секој ден. Ова е првиот чекор кон нешто големо.',
    },
    {
        question: 'Мора ли идејата да биде бизнис?',
        answer: 'Не. Идејата може да биде за било што: апликација, производ, услуга, уметност, нешто за твоето маало или нешто што сè уште нема име. Нема погрешна тема.',
    },
    { question: 'Што ако не знам како да ја претставам?', answer: 'Затоа се тука менторите. Ќе ви покажат како, а потоа ќе вежбате пред финалето.' },
    { question: 'Колку чини?', answer: 'Ништо. Пријавувањето и учеството се бесплатни.' },
    {
        question: 'Колку години треба да имам?',
        answer: 'Најмногу 24. Ако некој од тимот нема 18 години, ќе му треба писмена согласност од родител. Формуларот ќе ви го пратиме пред натпреварот.',
    },
    { question: 'Може ли да се пријавам ако не сум од Кочани?', answer: 'Да! Натпреварот е во Кочани, но е отворен за млади од цела Македонија.' },
    {
        question: 'Дали уште може да се пријавам?',
        answer: 'Пријавувањето заврши на 17 декември. Сите пријавени тимови ги повикуваме пред натпреварот.',
    },
    {
        question: 'Кој ги плаќа наградите?',
        answer: 'Поддржувачите. Тие ги донираат парите на сметката на Здружението, со писмен договор, а Здружението ги исплаќа наградите на победниците. Никој од нас нема корист, а по настанот секој што помогнал добива детален извештај.',
    },
    {
        question: 'Дали наградите се оданочуваат?',
        answer: 'Да. Износите се бруто, по тим, и се исплаќаат во денари. Наградата се дели подеднакво меѓу членовите, а Здружението го плаќа данокот од 10% и на секој член му го уплаќа остатокот. На пример, тим од 5 члена на прво место добива по 450 € на член.',
    },
    {
        question: 'Дали ќе се фотографира?',
        answer: 'Да, цел ден ќе фотографираме и снимаме. За да објавиме фотографија на која јасно се гледаш, ќе те прашаме за посебна согласност, а за помладите од 18 ја дава родител.',
    },
];

const open = ref<number | null>(0);
</script>

<template>
    <div class="space-y-3">
        <div
            v-for="(item, index) in questions"
            :key="item.question"
            class="rounded-2xl bg-white/[.03] ring-1 transition duration-300"
            :class="open === index ? 'ring-[#bef264]/50' : 'ring-white/10 hover:ring-white/25'"
        >
            <button
                :id="`faq-${index}`"
                type="button"
                class="flex w-full cursor-pointer items-center justify-between gap-6 px-5 py-4 text-left text-base font-bold tracking-tight sm:px-6 sm:py-5 sm:text-lg"
                :aria-expanded="open === index"
                :aria-controls="`faq-answer-${index}`"
                @click="open = open === index ? null : index"
            >
                {{ item.question }}
                <span class="relative grid size-8 shrink-0 place-items-center rounded-full bg-[#bef264] text-[#04140b]" aria-hidden="true"
                    ><span class="relative size-3">
                        <span class="absolute top-1/2 left-0 h-0.5 w-full -translate-y-1/2 rounded-full bg-current"></span>
                        <span
                            class="absolute top-0 left-1/2 h-full w-0.5 -translate-x-1/2 rounded-full bg-current transition-transform duration-300"
                            :class="{ 'scale-y-0': open === index }"
                        ></span> </span
                ></span>
            </button>
            <div
                :id="`faq-answer-${index}`"
                role="region"
                :aria-labelledby="`faq-${index}`"
                class="grid transition-[grid-template-rows,opacity] duration-400 ease-(--ease-soft) motion-reduce:transition-none"
                :class="open === index ? 'grid-rows-[1fr] opacity-100' : 'invisible grid-rows-[0fr] opacity-0'"
            >
                <p class="overflow-hidden leading-relaxed text-white/65">
                    <span class="block max-w-xl px-5 pb-5 sm:px-6 sm:pb-6">{{ item.answer }}</span>
                </p>
            </div>
        </div>
    </div>
</template>
