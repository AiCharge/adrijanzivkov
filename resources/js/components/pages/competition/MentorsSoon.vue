<script setup lang="ts">
/** Mentors and jury are still being confirmed, so the page teases them instead of naming them. */
const seats = [
    { role: 'Ментор', note: 'до твојот тим цел ден', tilt: '-rotate-2' },
    { role: 'Ментор', note: 'од идеја до план', tilt: 'rotate-1' },
    { role: 'Жири', note: 'ги слуша сите идеи', tilt: '-rotate-1' },
    { role: 'Гостин', note: 'приказна што инспирира', tilt: 'rotate-2' },
];
</script>

<template>
    <div>
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <h2 v-reveal>Ментори и жири <span class="text-[#93a39a]">наскоро</span></h2>
                <p v-reveal="80" class="mt-5 max-w-xl text-lg leading-relaxed text-[#4c6156]">
                    Претприемачи и луѓе кои веќе изградиле нешто свое. Ќе бидат до вас цел ден, а попладне ќе ги слушнат идеите на сцена. Имињата ги
                    објавуваме наскоро.
                </p>
            </div>
        </div>

        <ul class="mt-12 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
            <li
                v-for="(seat, index) in seats"
                :key="index"
                v-reveal="index * 90"
                class="rounded-3xl bg-white p-3.5 shadow-[5px_5px_0_0_#054a29] ring-2 ring-[#0a1f14] transition duration-300 hover:rotate-0 sm:p-6"
                :class="seat.tilt"
            >
                <div class="relative grid aspect-square place-items-center overflow-hidden rounded-2xl bg-[#d9f99d]">
                    <svg viewBox="0 0 100 100" class="absolute inset-x-0 bottom-0 w-full text-[#054a29]/15" aria-hidden="true">
                        <circle cx="50" cy="40" r="18" fill="currentColor" />
                        <path d="M14 100c0-22 16-36 36-36s36 14 36 36Z" fill="currentColor" />
                    </svg>
                    <span class="relative mt-4 font-[Montserrat] text-5xl font-black text-[#054a29] sm:mt-0 sm:text-6xl">?</span>
                    <span
                        class="absolute top-2 right-2 rounded-full bg-[#054a29] px-2 py-0.5 text-[9px] font-bold tracking-wide text-[#d9f99d] uppercase sm:top-3 sm:right-3 sm:px-2.5 sm:py-1 sm:text-[11px]"
                    >
                        Наскоро
                    </span>
                </div>
                <p class="mt-3 font-[Montserrat] text-base font-black uppercase sm:mt-4 sm:text-lg">{{ seat.role }}</p>
                <p class="text-sm text-[#5d7066]">{{ seat.note }}</p>
            </li>
        </ul>
    </div>
</template>
