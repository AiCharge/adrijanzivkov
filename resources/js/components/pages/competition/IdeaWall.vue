<script setup lang="ts">
/** A wall of sticky notes: ideas from Kočani, and an empty one waiting for theirs. */
const emit = defineEmits<{ start: [] }>();

const notes = [
    { text: 'Апликација за заеднички превоз меѓу селата', color: 'bg-[#d9f99d]', tilt: '-rotate-3', spot: 'left-[2%] top-[4%]' },
    { text: 'Викенд тура низ Осогово за туристи', color: 'bg-white', tilt: 'rotate-2', spot: 'right-[4%] top-[0%]' },
    { text: 'Онлајн продавница за кочански ориз', color: 'bg-[#bbf7d0]', tilt: 'rotate-[4deg]', spot: 'left-[8%] top-[38%]' },
    { text: 'Место каде учиме и работиме заедно', color: 'bg-[#fef9c3]', tilt: '-rotate-2', spot: 'right-[0%] top-[33%]' },
];
</script>

<template>
    <div class="relative h-[26rem] sm:h-[30rem]">
        <div
            v-for="(note, index) in notes"
            :key="note.text"
            class="note absolute w-[46%] p-5 text-[15px] leading-snug font-semibold shadow-[0_14px_30px_-14px_rgba(10,31,20,.45)] sm:p-6 sm:text-lg"
            :class="[note.color, note.tilt, note.spot]"
            :style="{ '--delay': `${450 + index * 120}ms` }"
        >
            <span class="absolute -top-2.5 left-1/2 h-5 w-14 -translate-x-1/2 rotate-2 bg-[#0a1f14]/10" aria-hidden="true"></span>
            {{ note.text }}
        </div>

        <button
            type="button"
            class="note group absolute bottom-[2%] left-[24%] w-[52%] -rotate-1 cursor-pointer border-[2.5px] border-dashed border-[#054a29] bg-white/70 p-5 text-left backdrop-blur-sm transition hover:-rotate-2 hover:bg-white sm:p-6"
            style="--delay: 1000ms"
            @click="emit('start')"
        >
            <span class="block font-[Montserrat] text-xl font-black text-[#054a29] uppercase sm:text-2xl">Твојата идеја?</span>
            <span class="mt-1 block text-sm text-[#4c6156] group-hover:text-[#0a1f14]">Залепи ја тука &rarr;</span>
        </button>

        <span
            class="sticker absolute right-[3%] bottom-[6%] grid size-24 rotate-[-12deg] place-items-center rounded-full bg-[#16a34a] text-center font-[Montserrat] text-[13px] leading-tight font-black text-white uppercase shadow-[3px_3px_0_#054a29] sm:size-28 sm:text-sm"
            aria-hidden="true"
            >Бесплатно<br />учество</span
        >
    </div>
</template>

<style scoped>
@media (prefers-reduced-motion: no-preference) {
    .note,
    .sticker {
        animation: note-in 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) var(--delay, 300ms) both;
    }

    .sticker {
        --delay: 1200ms;
    }
}

@keyframes note-in {
    from {
        opacity: 0;
        transform: translateY(-24px) rotate(-8deg) scale(0.9);
    }
}
</style>
