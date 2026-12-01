<script setup lang="ts">
import { ref } from 'vue';

const questions = [
    {
        question: 'Мора ли идејата да биде бизнис?',
        answer: 'Не. Може да биде апликација, производ, услуга или нешто што ќе го направи животот подобар.',
    },
    { question: 'Што ако не знам како да ја претставам?', answer: 'Затоа се тука менторите. Ќе ви покажат како, а потоа ќе вежбате пред финалето.' },
    { question: 'Колку чини?', answer: 'Ништо. Пријавувањето и учеството се бесплатни.' },
    { question: 'Имам помалку од 18 години. Може ли?', answer: 'Може. Потребна е само согласност од родител.' },
    { question: 'Колку тимови може да учествуваат?', answer: 'До 10 тима. Затоа пријавете се навреме.' },
];

const open = ref<number | null>(0);
</script>

<template>
    <div class="divide-y divide-[#0a1f14]/10">
        <div v-for="(item, index) in questions" :key="item.question">
            <button
                :id="`faq-${index}`"
                type="button"
                class="flex w-full cursor-pointer items-center justify-between gap-6 py-5 text-left text-base font-medium tracking-tight sm:text-lg"
                :aria-expanded="open === index"
                :aria-controls="`faq-answer-${index}`"
                @click="open = open === index ? null : index"
            >
                {{ item.question }}
                <span class="relative size-4 shrink-0 text-[#148c4e]" aria-hidden="true">
                    <span class="absolute top-1/2 left-0 h-0.5 w-full -translate-y-1/2 rounded-full bg-current"></span>
                    <span
                        class="absolute top-0 left-1/2 h-full w-0.5 -translate-x-1/2 rounded-full bg-current transition-transform duration-300"
                        :class="{ 'scale-y-0': open === index }"
                    ></span>
                </span>
            </button>
            <div
                :id="`faq-answer-${index}`"
                role="region"
                :aria-labelledby="`faq-${index}`"
                class="grid transition-[grid-template-rows,opacity] duration-400 ease-(--ease-soft) motion-reduce:transition-none"
                :class="open === index ? 'grid-rows-[1fr] opacity-100' : 'invisible grid-rows-[0fr] opacity-0'"
            >
                <p class="overflow-hidden leading-relaxed text-[#3f5348]">
                    <span class="block max-w-xl pb-6">{{ item.answer }}</span>
                </p>
            </div>
        </div>
    </div>
</template>
