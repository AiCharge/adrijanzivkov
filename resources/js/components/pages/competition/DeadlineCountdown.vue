<script setup lang="ts">
import { useIntervalFn } from '@vueuse/core';
import { computed, ref } from 'vue';

/** The time left to apply, ticking, big enough to feel the deadline coming. */
const props = defineProps<{ closesAt: string }>();
const emit = defineEmits<{ start: [] }>();

const now = ref(new Date());

useIntervalFn(() => (now.value = new Date()), 1000);
const left = computed(() => Math.max(0, new Date(props.closesAt).getTime() - now.value.getTime()));

const parts = computed(() => [
    { value: Math.floor(left.value / 86_400_000), label: 'дена' },
    { value: Math.floor(left.value / 3_600_000) % 24, label: 'часа' },
    { value: Math.floor(left.value / 60_000) % 60, label: 'минути' },
    { value: Math.floor(left.value / 1000) % 60, label: 'секунди' },
]);

const months = ['јануари', 'февруари', 'март', 'април', 'мај', 'јуни', 'јули', 'август', 'септември', 'октомври', 'ноември', 'декември'];

/** The closing moment in Skopje time, written the Macedonian way, since not every browser ships Macedonian dates. */
const closingDay = computed(() => {
    const parts = Object.fromEntries(
        new Intl.DateTimeFormat('en-GB', {
            day: 'numeric',
            month: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hourCycle: 'h23',
            timeZone: 'Europe/Skopje',
        })
            .formatToParts(new Date(props.closesAt))
            .map((part) => [part.type, part.value]),
    );

    return `${parts.day} ${months[Number(parts.month) - 1]}, ${parts.hour}:${parts.minute}`;
});
</script>

<template>
    <div class="rounded-[2.5rem] bg-[#054a29] px-5 py-10 text-white shadow-[8px_8px_0_0_#bef264] sm:px-10 sm:py-14 lg:px-14">
        <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-4">
            <h2 class="text-white">Пријавувањето се <span class="text-[#bef264]">затвора за</span></h2>
            <p class="text-lg text-white/70">До {{ closingDay }} часот</p>
        </div>

        <dl class="mt-8 grid grid-cols-4 gap-2.5 sm:mt-10 sm:gap-4" aria-live="off">
            <div
                v-for="part in parts"
                :key="part.label"
                class="flex flex-col items-center rounded-2xl bg-white/10 py-4 ring-1 ring-white/15 sm:rounded-3xl sm:py-7"
            >
                <dt class="order-2 mt-1 text-xs font-medium text-white/70 sm:mt-2 sm:text-base">{{ part.label }}</dt>
                <dd class="font-[Montserrat] text-[clamp(2rem,9vw,6rem)] leading-none font-black tracking-[-0.04em] text-[#d9f99d] tabular-nums">
                    {{ String(part.value).padStart(2, '0') }}
                </dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 sm:mt-10">
            <button
                type="button"
                class="cursor-pointer rounded-full bg-[#bef264] px-7 py-3.5 text-lg font-bold text-[#0a1f14] transition duration-300 hover:-translate-y-0.5 hover:bg-[#d9f99d] active:scale-95"
                @click="emit('start')"
            >
                Пријави се сега &rarr;
            </button>
            <p class="text-white/70">Бесплатно, за тимови од 3 до 5 члена, до 24 години.</p>
        </div>
    </div>
</template>
