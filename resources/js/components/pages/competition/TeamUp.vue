<script setup lang="ts">
import { Check, Copy } from '@lucide/vue';
import { useClipboard } from '@vueuse/core';
import { computed } from 'vue';

/** Most people come alone: a ready message to invite two friends, and how many teams are already in. */
const props = defineProps<{ teams: number }>();

const url = 'https://adrijanzivkov.org/natprevar';
const message = `Ајде да се пријавиме заедно на Натпреварот за идеи на млади во Кочани! Бесплатно е, со ментори и 1.000 евра награди. ${url}`;
const { copy, copied } = useClipboard({ source: url });

const links = [
    { label: 'Испрати на Viber', href: `viber://forward?text=${encodeURIComponent(message)}`, class: 'bg-[#7360f2] text-white hover:bg-[#5e4ce0]' },
    {
        label: 'Испрати на WhatsApp',
        href: `https://wa.me/?text=${encodeURIComponent(message)}`,
        class: 'bg-[#25d366] text-[#063b1d] hover:bg-[#1fbf5b]',
    },
];

const teamsText = computed(() => (props.teams >= 3 ? `Веќе се пријавија ${props.teams} тима. Местата се до 10 тима.` : 'Местата се до 10 тима.'));
</script>

<template>
    <div class="grid items-center gap-10 lg:grid-cols-[1fr_1fr] lg:gap-20">
        <div>
            <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                Немаш тим? <span class="text-[#93a39a]">Двајца другари се доволни.</span>
            </h2>
            <p v-reveal="80" class="mt-5 max-w-md text-lg leading-relaxed text-[#4c6156]">
                Испрати им порака сега. Најдобрите тимови често се другари што никогаш не работеле заедно.
            </p>
            <p
                v-reveal="140"
                class="mt-6 inline-flex items-center gap-2.5 rounded-full bg-[#eef6f1] py-1.5 pr-4 pl-3 text-sm font-medium text-[#0b5a33]"
            >
                <span class="size-2 rounded-full bg-[#1f9d5b]"></span>
                {{ teamsText }}
            </p>
        </div>

        <div v-reveal="100" class="rounded-3xl bg-white p-6 ring-1 ring-[#0a1f14]/10 sm:p-8">
            <p class="text-sm text-[#5d7066]">Пораката што ќе ја добијат</p>
            <p class="mt-3 rounded-2xl rounded-tl-md bg-[#eef6f1] p-4 leading-relaxed">{{ message }}</p>
            <div class="mt-6 grid gap-2.5 sm:grid-cols-2">
                <a
                    v-for="link in links"
                    :key="link.label"
                    :href="link.href"
                    target="_blank"
                    rel="noopener"
                    class="rounded-xl px-4 py-3 text-center text-[15px] font-medium transition active:scale-[.98]"
                    :class="link.class"
                    >{{ link.label }}</a
                >
            </div>
            <button
                type="button"
                class="mt-2.5 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl py-3 text-[15px] font-medium ring-1 ring-[#0a1f14]/15 transition hover:ring-[#0a1f14]/40 active:scale-[.98]"
                @click="copy()"
            >
                <component :is="copied ? Check : Copy" class="size-4" />
                {{ copied ? 'Линкот е копиран' : 'Копирај го линкот' }}
            </button>
        </div>
    </div>
</template>
