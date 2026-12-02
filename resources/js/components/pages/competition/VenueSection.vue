<script setup lang="ts">
import { ArrowUpRight, MapPin } from '@lucide/vue';

/** Where the day happens: Hotel & Restoran Amor, in the light industry zone of Kočani, pinned exactly. */
const latitude = 41.9044513;
const longitude = 22.3897181;

const mapUrl = `https://www.google.com/maps/search/?api=1&query=${latitude},${longitude}`;

const embedUrl = `https://www.google.com/maps?q=${latitude},${longitude}&z=15&hl=mk&output=embed`;
</script>

<template>
    <div class="grid gap-10 lg:grid-cols-[1fr_1.1fr] lg:items-center lg:gap-20">
        <div>
            <p v-reveal class="font-[Montserrat] text-sm font-extrabold tracking-[0.08em] text-[#16a34a] uppercase">Каде</p>
            <h2 v-reveal="60" class="mt-3">Амор, Кочани</h2>
            <p v-reveal="120" class="mt-5 max-w-md text-lg leading-relaxed text-[#4c6156]">
                Конференциската сала на хотел и ресторан Амор, во зоната Лесна индустрија во Кочани. Цел ден е наша: работа во тимови, ручек и сцена
                за финалето.
            </p>
            <dl v-reveal="180" class="mt-8 grid grid-cols-2 gap-6 border-t border-[#0a1f14]/10 pt-6">
                <div>
                    <dt class="text-sm text-[#5d7066]">Адреса</dt>
                    <dd class="mt-1 font-semibold">ул. Крижевска 15А, Кочани</dd>
                </div>
                <div>
                    <dt class="text-sm text-[#5d7066]">Кога</dt>
                    <dd class="mt-1 font-semibold">22 декември, 11:00–16:30</dd>
                </div>
            </dl>
            <a
                v-reveal="240"
                :href="mapUrl"
                target="_blank"
                rel="noopener"
                class="group mt-8 inline-flex items-center gap-2 rounded-full bg-[#054a29] px-6 py-3.5 text-base font-bold text-white shadow-[4px_4px_0_0_#bef264] transition duration-300 hover:-translate-y-0.5 hover:bg-[#0b6a3d] active:scale-95"
            >
                <MapPin class="size-4" />
                Отвори на мапа
                <ArrowUpRight class="size-4 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
            </a>
        </div>

        <div v-reveal="100" class="relative rotate-1">
            <div class="overflow-hidden rounded-[2rem] bg-[#e8efe4] shadow-[8px_8px_0_0_#bef264] ring-2 ring-[#0a1f14]">
                <iframe
                    :src="embedUrl"
                    title="Мапа: хотел и ресторан Амор, Кочани"
                    loading="lazy"
                    referrerpolicy="no-referrer"
                    class="block aspect-[4/3] w-full border-0 grayscale-[35%]"
                ></iframe>
            </div>
            <span
                class="absolute -top-4 -left-3 -rotate-6 rounded-2xl bg-[#054a29] px-4 py-2 font-[Montserrat] text-2xl font-black text-white shadow-[4px_4px_0_0_#bef264] ring-2 ring-[#0a1f14]"
            >
                22.12
            </span>
        </div>
    </div>
</template>
