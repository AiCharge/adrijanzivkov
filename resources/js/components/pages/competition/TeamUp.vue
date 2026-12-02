<script setup lang="ts">
import { Check, Copy } from '@lucide/vue';
import { useClipboard } from '@vueuse/core';
import { computed, ref } from 'vue';

/** Most people come alone: a few ready messages to bring two friends in, in their own voice. */
const props = defineProps<{ teams: number }>();

const url = 'https://adrijanzivkov.org/natprevar';

const moods = [
    {
        name: 'Имам идеја',
        text: 'Имам идеја за Кочани и сакам ти да си во мојот тим. На 22 декември цел ден ја развиваме со ментори, а попладне ја претставуваме на сцена. Има и 1.000 евра награди. Влегуваш?',
    },
    {
        name: 'Ајде да смислиме',
        text: 'Немам уште идеја, ама знам дека заедно ќе смислиме нешто добро. „Сподели идеја, изгради бизнис“, 22 декември во Кочани, со ментори до нас и 1.000 евра награди. Си со мене?',
    },
    {
        name: 'За Кочани',
        text: 'Сите велат дека во Кочани нема ништо за младите. Ајде ние да смислиме што треба да има. „Сподели идеја, изгради бизнис“, 22 декември. Ти си прв во мојот тим.',
    },
    {
        name: 'За Адријан',
        text: '„Сподели идеја, изгради бизнис“, натпревар за млади во чест на Адријан. Тој секогаш имаше идеи и сакаше да помогне. Ајде и ние да покажеме што можеме, 22 декември во Кочани.',
    },
];

const mood = ref(0);
const friend = ref('');

const message = computed(() => {
    const name = friend.value.trim();
    const text = moods[mood.value].text;

    return `${name ? `${name}, ${text.charAt(0).toLowerCase()}${text.slice(1)}` : text} ${url}`;
});

const { copy, copied } = useClipboard({ source: message });

const links = computed(() => [
    {
        label: 'Испрати на Viber',
        href: `viber://forward?text=${encodeURIComponent(message.value)}`,
        class: 'bg-[#7360f2] text-white hover:bg-[#5e4ce0]',
    },
    {
        label: 'Испрати на WhatsApp',
        href: `https://wa.me/?text=${encodeURIComponent(message.value)}`,
        class: 'bg-[#25d366] text-[#063b1d] hover:bg-[#1fbf5b]',
    },
]);

const teamsText = computed(() => (props.teams >= 3 ? `Веќе се пријавија ${props.teams} тима. Местата се до 10 тима.` : 'Местата се до 10 тима.'));
</script>

<template>
    <div class="grid items-start gap-10 lg:grid-cols-[1fr_1.05fr] lg:gap-20">
        <div class="lg:sticky lg:top-28">
            <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                Кој е првиот што ти паѓа на ум? <span class="text-[#93a39a]">Тој е во твојот тим.</span>
            </h2>
            <p v-reveal="80" class="mt-5 max-w-md text-lg leading-relaxed text-[#4c6156]">
                Ти требаат уште двајца. Не мора да се најпаметните во класот, туку луѓе со кои ти е убаво кога работите заедно. Испрати им порака
                сега, додека ти е во глава.
            </p>
            <p
                v-reveal="140"
                class="mt-6 inline-flex items-center gap-2.5 rounded-full bg-[#eef6f1] py-1.5 pr-4 pl-3 text-sm font-medium text-[#0b5a33]"
            >
                <span class="size-2 rounded-full bg-[#1f9d5b]"></span>
                {{ teamsText }}
            </p>
        </div>

        <div v-reveal="100" class="rounded-3xl bg-white p-5 shadow-[5px_5px_0_0_#054a29] ring-2 ring-[#0a1f14] sm:p-7">
            <label for="friend" class="text-sm font-medium text-[#3f5348]">Како се вика?</label>
            <input
                id="friend"
                v-model="friend"
                type="text"
                maxlength="40"
                autocomplete="off"
                placeholder="Име на другарот"
                class="mt-1.5 w-full rounded-xl bg-white px-4 py-3 text-base ring-1 ring-[#0a1f14]/15 transition outline-none placeholder:text-[#93a39a] hover:ring-[#0a1f14]/30 focus:ring-2 focus:ring-[#1f9d5b]"
            />

            <p class="mt-5 text-sm font-medium text-[#3f5348]">Каква порака?</p>
            <div class="mt-2 flex flex-wrap gap-2">
                <button
                    v-for="(item, index) in moods"
                    :key="item.name"
                    type="button"
                    :aria-pressed="mood === index"
                    class="cursor-pointer rounded-full px-3.5 py-1.5 text-sm font-medium ring-1 transition duration-200 active:scale-[.97]"
                    :class="mood === index ? 'bg-[#054a29] text-white ring-[#054a29]' : 'ring-[#0a1f14]/15 hover:ring-[#0a1f14]/40'"
                    @click="mood = index"
                >
                    {{ item.name }}
                </button>
            </div>

            <div class="mt-5 rounded-2xl bg-[#e9f1ec] p-3 sm:p-4" aria-live="polite">
                <p class="ml-auto w-fit max-w-[92%] rounded-2xl rounded-br-md bg-[#054a29] px-4 py-3 leading-relaxed wrap-anywhere text-white">
                    {{ message }}
                </p>
            </div>

            <div class="mt-5 grid gap-2.5 sm:grid-cols-2">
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
                {{ copied ? 'Пораката е копирана' : 'Копирај ја пораката' }}
            </button>
        </div>
    </div>
</template>
