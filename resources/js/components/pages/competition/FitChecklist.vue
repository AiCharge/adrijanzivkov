<script setup lang="ts">
import { computed, ref } from 'vue';

/** The reader ticks what is true for them, so the page answers "is this for me?" with their own words. */
const emit = defineEmits<{ start: [] }>();

const reasons = [
    { strong: 'Имам идеја,', rest: 'макар и само во глава.' },
    { strong: 'Сакам некој', rest: 'конечно да ја слушне.' },
    { strong: 'Сакам да учам', rest: 'од претприемачи и ментори.' },
    { strong: 'Мислам дека Кочани', rest: 'може повеќе.' },
];

const chosen = ref<boolean[]>(reasons.map(() => false));
const count = computed(() => chosen.value.filter(Boolean).length);

const answer = computed(() => {
    if (count.value === 0) {
        return 'Допри што е точно за тебе.';
    }

    return count.value < 3 ? 'Да, ова е за тебе.' : 'Ова е дефинитивно за тебе.';
});
</script>

<template>
    <div>
        <div class="grid gap-3 sm:grid-cols-2">
            <button
                v-for="(reason, index) in reasons"
                :key="reason.strong"
                v-reveal="index * 80"
                type="button"
                :aria-pressed="chosen[index]"
                class="group flex cursor-pointer items-start gap-4 rounded-2xl p-5 text-left ring-1 transition duration-300 active:scale-[.985] sm:p-6"
                :class="
                    chosen[index] ? 'bg-[#054a29] text-white ring-[#054a29]' : 'bg-white text-[#0a1f14] ring-[#0a1f14]/10 hover:ring-[#0a1f14]/30'
                "
                @click="chosen[index] = !chosen[index]"
            >
                <span
                    class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full ring-1 transition duration-300"
                    :class="chosen[index] ? 'scale-110 bg-[#8ff0b0] ring-[#8ff0b0]' : 'ring-[#0a1f14]/25 group-hover:ring-[#0a1f14]/50'"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="#054a29"
                        stroke-width="3"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="size-3.5"
                    >
                        <path d="m5 12.5 4.5 4.5L19 7.5" pathLength="1" class="check" :class="{ 'is-drawn': chosen[index] }" />
                    </svg>
                </span>
                <span class="text-lg leading-snug tracking-tight">
                    <span class="font-semibold">{{ reason.strong }}</span>{{ ' '
                    }}<span :class="chosen[index] ? 'text-white/75' : 'text-[#5d7066]'"> {{ reason.rest }}</span>
                </span>
            </button>
        </div>

        <div class="mt-6 flex min-h-12 flex-wrap items-center gap-x-5 gap-y-3" aria-live="polite">
            <Transition
                mode="out-in"
                enter-active-class="transition duration-300"
                enter-from-class="translate-y-1 opacity-0"
                leave-active-class="transition duration-150"
                leave-to-class="opacity-0"
            >
                <p :key="answer" class="text-lg font-medium tracking-tight" :class="count ? 'text-[#148c4e]' : 'text-[#5d7066]'">{{ answer }}</p>
            </Transition>
            <Transition enter-active-class="transition duration-300" enter-from-class="-translate-x-2 opacity-0">
                <button
                    v-if="count"
                    type="button"
                    class="cursor-pointer rounded-full bg-[#054a29] px-5 py-2.5 text-[15px] font-medium text-white transition hover:bg-[#0b6a3d]"
                    @click="emit('start')"
                >
                    Пријави се
                </button>
            </Transition>
        </div>
    </div>
</template>

<style scoped>
.check {
    stroke-dasharray: 1;
    stroke-dashoffset: 1;
    transition: stroke-dashoffset 0.35s ease 0.08s;
}

.check.is-drawn {
    stroke-dashoffset: 0;
}
</style>
