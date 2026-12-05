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
        text: 'Имам идеја за Кочани и сакам ти да си во мојот тим. На 22 декември цел ден ја развиваме со ментори, а попладне ја претставуваме на сцена. Има и 5.000 евра награди. Влегуваш?',
    },
    {
        name: 'Ајде да смислиме',
        text: 'Немам уште идеја, ама знам дека заедно ќе смислиме нешто добро. „Сподели идеја, изгради бизнис“, 22 декември во Кочани, со ментори до нас и 5.000 евра награди. Си со мене?',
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

const { copy, copied } = useClipboard({ source: message, legacy: true });

const links = computed(() => [
    {
        label: 'Испрати на Viber',
        app: 'viber',
        href: `viber://forward?text=${encodeURIComponent(message.value)}`,
        class: 'bg-[#bef264] text-[#04140b] hover:bg-[#d9f99d]',
    },
    {
        label: 'Испрати на WhatsApp',
        app: 'whatsapp',
        href: `https://wa.me/?text=${encodeURIComponent(message.value)}`,
        class: 'bg-white/[.04] text-white ring-1 ring-white/15 hover:ring-[#bef264]/60',
    },
]);

/** The classic handset, drawn inside each app's bubble. */
const handset =
    'M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z';

const teamsText = computed(() => (props.teams >= 3 ? `Веќе се пријавија ${props.teams} тима. Местата се до 20 тима.` : 'Местата се до 20 тима.'));
</script>

<template>
    <div class="grid items-start gap-10 lg:grid-cols-[0.85fr_1.25fr] lg:gap-14">
        <div class="lg:sticky lg:top-28">
            <h2 v-reveal class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em]">
                Кој е првиот што ти паѓа на ум? <span class="text-[#93a39a]">Тој е во твојот тим.</span>
            </h2>
            <p v-reveal="80" class="mt-5 max-w-md text-lg leading-relaxed text-white/65">
                Ти требаат уште двајца. Не мора да се најпаметните во класот, туку луѓе со кои ти е убаво кога работите заедно. Испрати им порака
                сега, додека ти е во глава.
            </p>
            <p
                v-reveal="140"
                class="mt-6 inline-flex items-center gap-2.5 rounded-full bg-white/[.06] py-1.5 pr-4 pl-3 text-sm font-medium text-white/80 ring-1 ring-white/12"
            >
                <span class="size-2 rounded-full bg-[#bef264]"></span>
                {{ teamsText }}
            </p>
        </div>

        <div
            v-reveal="100"
            class="rounded-[2rem] bg-[#062a18]/80 p-5 text-white shadow-[0_40px_120px_-40px_rgba(190,242,100,.3)] ring-1 ring-white/10 backdrop-blur-sm sm:p-8 lg:p-9"
        >
            <label for="friend" class="text-sm font-medium text-white/70">Како се вика?</label>
            <input
                id="friend"
                v-model="friend"
                type="text"
                maxlength="40"
                autocomplete="off"
                placeholder="Име на другарот"
                class="mt-1.5 w-full rounded-2xl bg-white/[.05] px-4 py-3.5 text-base text-white ring-1 ring-white/12 transition duration-200 outline-none placeholder:text-white/35 hover:ring-white/25 focus:bg-white/[.08] focus:ring-2 focus:ring-[#bef264]"
            />

            <p class="mt-5 text-sm font-medium text-white/70">Каква порака?</p>
            <div class="mt-2 flex flex-wrap gap-2">
                <button
                    v-for="(item, index) in moods"
                    :key="item.name"
                    type="button"
                    :aria-pressed="mood === index"
                    class="cursor-pointer rounded-full px-4 py-2 text-sm font-bold ring-1 transition duration-200 active:scale-[.97]"
                    :class="
                        mood === index
                            ? 'bg-[#bef264] text-[#04140b] ring-[#bef264]'
                            : 'bg-white/[.04] text-white/80 ring-white/15 hover:ring-white/35'
                    "
                    @click="mood = index"
                >
                    {{ item.name }}
                </button>
            </div>

            <div class="mt-5 rounded-2xl bg-white/[.03] p-3 ring-1 ring-white/10 sm:p-4" aria-live="polite">
                <p
                    class="ml-auto w-fit max-w-[92%] rounded-2xl rounded-br-md bg-[#0b5a33] px-4 py-3 leading-relaxed wrap-anywhere text-white ring-1 ring-[#bef264]/20"
                >
                    {{ message }}
                </p>
            </div>

            <div class="mt-5 grid gap-3">
                <a
                    v-for="link in links"
                    :key="link.label"
                    :href="link.href"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center justify-center gap-2.5 rounded-full px-5 py-3.5 text-[15px] font-bold transition duration-300 hover:-translate-y-0.5 active:translate-y-0"
                    :class="link.class"
                >
                    <svg v-if="link.app === 'viber'" viewBox="0 0 24 24" class="size-5 shrink-0" aria-hidden="true">
                        <path
                            d="M12 2.5c5.2 0 8.5 2.4 8.5 8s-3.3 8-8.5 8c-.9 0-1.7-.1-2.5-.2L6 21v-3.4C4.2 16.2 3.5 14 3.5 10.5c0-5.6 3.3-8 8.5-8Z"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linejoin="round"
                        />
                        <path :d="handset" fill="currentColor" transform="translate(7.6 6.3) scale(.36)" />
                        <path
                            d="M13.4 6.6a3 3 0 0 1 2.6 2.7M13.6 4.6a5 5 0 0 1 4.4 4.6"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.4"
                            stroke-linecap="round"
                        />
                    </svg>
                    <svg v-else viewBox="0 0 24 24" class="size-5 shrink-0" aria-hidden="true">
                        <path d="M7.9 20A9 9 0 1 0 4 16.1L2.5 21.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                        <path :d="handset" fill="currentColor" transform="translate(7.5 7.4) scale(.38)" />
                    </svg>
                    {{ link.label }}
                </a>
            </div>
            <button
                type="button"
                class="mt-3 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full py-3.5 text-[15px] font-bold ring-1 transition duration-300"
                :class="
                    copied
                        ? 'bg-[#bef264] text-[#04140b] ring-[#bef264]'
                        : 'bg-white/[.04] text-white ring-white/15 hover:-translate-y-0.5 hover:ring-white/35'
                "
                @click="copy()"
            >
                <component :is="copied ? Check : Copy" class="size-4" />
                {{ copied ? 'Пораката е копирана' : 'Копирај ја пораката' }}
            </button>
        </div>
    </div>
</template>
