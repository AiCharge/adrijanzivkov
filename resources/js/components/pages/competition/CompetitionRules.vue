<script setup lang="ts">
import { privacy } from '@/actions/App/Http/Controllers/LegalController';
import { ref } from 'vue';

/**
 * The competition's rules in one place, as the association's lawyer advised: who may take part, how the jury decides,
 * how the prizes are paid and taxed, and the consents for minors and for photos. Folded by default so the page stays short.
 */
const rules = [
    {
        title: 'Организатор',
        text: 'Натпреварот „Сподели идеја, изгради бизнис“ го организира Здружение „Адријан Живков“, непрофитно здружение, во чест на Адријан Живков. Никој од организаторите нема корист од натпреварот.',
    },
    {
        title: 'Кој може да учествува',
        text: 'Тимови од 3 до 5 члена, сите до 24 години. Учеството е бесплатно. Секој може да биде член само на еден тим. За секој член помлад од 18 години е потребна писмена согласност од родител или старател, која тимот ја носи најдоцна на регистрацијата.',
    },
    {
        title: 'Тек на натпреварот',
        text: 'Натпреварот е на 22 декември 2026 во Амор, Кочани. Тимовите ги развиваат идеите со менторите, а потоа ги претставуваат пред жирито. Десетте тима со најмногу поени продолжуваат во финалето.',
    },
    {
        title: 'Оценување',
        text: 'Жирито оценува: проблем и валидација, глобален потенцијал за раст и иновативност, а во финалето и бизнис моделот и изводливоста, и презентацијата и тимот. При нерешен резултат одлучуваат поените за глобален потенцијал за раст. Резултатите се запишуваат во записник, кој го потпишуваат членовите на жирито, и одлуката на жирито е конечна.',
    },
    {
        title: 'Награди',
        text: 'Прво место 2.500 €, второ 1.500 € и трето 1.000 €. Износите се бруто, по тим, и се исплаќаат во денарска противвредност. Наградниот фонд го обезбедуваат поддржувачите, со договори за донација, на сметката на Здружението. Секој учесник добива и пакет подароци.',
    },
    {
        title: 'Исплата и данок',
        text: 'Наградата се дели подеднакво меѓу членовите на тимот. Здружението го плаќа данокот од 10% и на секој член му го уплаќа остатокот, на неговата сметка. Исплатата следи по одлуката на Здружението, донесена врз основа на записникот на жирито.',
    },
    {
        title: 'Податоци од наградените',
        text: 'За исплатата и за данокот, од секој член на наградените тимови земаме име и презиме, матичен број и број на сметка. Ги користиме само за тоа и ги доставуваме само на банката и на Управата за јавни приходи. За наградениот член помлад од 18 години потпишува родител или старател, а наградата се води на име на детето.',
    },
    {
        title: 'Фотографии и снимки',
        text: 'Цел ден фотографираме и снимаме. Фотографии и снимки на кои некој јасно се гледа ги објавуваме за промоција само со негова посебна согласност, а за помладите од 18 години согласноста ја дава родител или старател.',
    },
];

const isOpen = ref(false);
</script>

<template>
    <div
        class="rounded-2xl bg-white/[.03] ring-1 transition duration-300"
        :class="isOpen ? 'ring-[#bef264]/50' : 'ring-white/10 hover:ring-white/25'"
    >
        <button
            id="rules-toggle"
            type="button"
            class="flex w-full cursor-pointer items-center justify-between gap-6 px-5 py-4 text-left text-base font-bold tracking-tight sm:px-6 sm:py-5 sm:text-lg"
            :aria-expanded="isOpen"
            aria-controls="rules-list"
            @click="isOpen = !isOpen"
        >
            Прочитај ги правилата
            <span class="relative grid size-8 shrink-0 place-items-center rounded-full bg-[#bef264] text-[#04140b]" aria-hidden="true"
                ><span class="relative size-3">
                    <span class="absolute top-1/2 left-0 h-0.5 w-full -translate-y-1/2 rounded-full bg-current"></span>
                    <span
                        class="absolute top-0 left-1/2 h-full w-0.5 -translate-x-1/2 rounded-full bg-current transition-transform duration-300"
                        :class="{ 'scale-y-0': isOpen }"
                    ></span> </span
            ></span>
        </button>
        <div
            id="rules-list"
            role="region"
            aria-labelledby="rules-toggle"
            class="grid transition-[grid-template-rows,opacity] duration-400 ease-(--ease-soft) motion-reduce:transition-none"
            :class="isOpen ? 'grid-rows-[1fr] opacity-100' : 'invisible grid-rows-[0fr] opacity-0'"
        >
            <div class="overflow-hidden">
                <ol class="max-w-2xl space-y-5 px-5 pb-6 sm:px-6">
                    <li v-for="(rule, index) in rules" :key="rule.title" class="flex gap-4">
                        <span class="font-mono text-sm font-bold text-[#bef264] tabular-nums">{{ String(index + 1).padStart(2, '0') }}</span>
                        <div>
                            <h3 class="font-bold text-white">{{ rule.title }}</h3>
                            <p class="mt-1 leading-relaxed text-white/65">{{ rule.text }}</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span class="font-mono text-sm font-bold text-[#bef264] tabular-nums">{{ String(rules.length + 1).padStart(2, '0') }}</span>
                        <div>
                            <h3 class="font-bold text-white">Лични податоци</h3>
                            <p class="mt-1 leading-relaxed text-white/65">
                                Како ги чуваме и користиме податоците на учесниците е опишано во
                                <a :href="privacy.url()" target="_blank" class="text-[#bef264] underline underline-offset-4"
                                    >Политиката за приватност</a
                                >.
                            </p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</template>
