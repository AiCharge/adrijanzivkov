<script setup lang="ts">
import CompetitionMark from '@/components/pages/competition/CompetitionMark.vue';
import WarmthLines from '@/components/pages/competition/WarmthLines.vue';
import { computed, ref } from 'vue';

const props = defineProps<{ idea: string; teamName: string; members: string[]; progress: number }>();

const ideaText = computed(() => {
    const idea = props.idea.trim();

    return idea.length > 130 ? `${idea.slice(0, 127).trimEnd()}…` : idea;
});

const ideaSize = computed(() => {
    if (ideaText.value.length > 85) {
        return 'text-xl';
    }

    return ideaText.value.length > 40 ? 'text-2xl' : 'text-4xl';
});

const filledMembers = computed(() => props.members.filter((member) => member.trim() !== ''));

const tilt = ref({ x: 0, y: 0 });

function onPointerMove(event: PointerEvent): void {
    const bounds = (event.currentTarget as HTMLElement).getBoundingClientRect();

    tilt.value = {
        x: ((event.clientX - bounds.left) / bounds.width - 0.5) * 10,
        y: ((event.clientY - bounds.top) / bounds.height - 0.5) * -10,
    };
}
</script>

<template>
    <div
        class="relative isolate flex aspect-4/5 w-full flex-col overflow-hidden rounded-[2rem] bg-[#054a29] p-7 text-white shadow-[0_40px_120px_-40px_rgba(190,242,100,.45)] ring-1 ring-[#bef264]/30 transition-transform duration-300 ease-out motion-reduce:transform-none"
        :style="{ transform: `perspective(900px) rotate(1.5deg) rotateX(${tilt.y}deg) rotateY(${tilt.x}deg)` }"
        @pointermove="onPointerMove"
        @pointerleave="tilt = { x: 0, y: 0 }"
    >
        <div
            class="absolute inset-0 -z-10 bg-radial-[at_50%_62%] from-[#16a34a] to-[#054a29] to-65%"
            :style="{ opacity: 0.25 + progress * 0.75 }"
        ></div>
        <WarmthLines :progress="progress" class="absolute top-[62%] left-1/2 -z-10 w-[62%] -translate-x-1/2 -translate-y-1/2" />

        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 font-[Montserrat] text-[11px] leading-snug font-extrabold tracking-[0.06em] text-white/85 uppercase">
                <CompetitionMark class="size-8 text-white" />
                <span>Сподели идеја,<br />изгради бизнис</span>
            </div>
            <span class="rounded-full bg-[#bef264] px-2.5 py-1 font-[Montserrat] text-[10px] font-black tracking-wide text-[#04140b] uppercase">
                22.12
            </span>
        </div>

        <p
            class="mt-8 font-[Montserrat] leading-[1.12] font-extrabold tracking-[-0.02em] text-balance wrap-anywhere"
            :class="[ideaSize, ideaText ? 'text-white' : 'text-white/35']"
        >
            {{ ideaText || (progress >= 1 ? 'Идејата ја наоѓаме на 22 декември' : 'Твојата идеја') }}
        </p>

        <div class="mt-auto">
            <p
                class="font-[Montserrat] text-lg font-black tracking-tight wrap-anywhere uppercase"
                :class="teamName.trim() ? 'text-[#bef264]' : 'text-white/35'"
            >
                {{ teamName.trim() || 'Име на тимот' }}
            </p>
            <p class="mt-1 min-h-5 text-sm leading-snug wrap-anywhere text-white/75">{{ filledMembers.join(', ') }}</p>
            <p class="mt-4 border-t border-white/20 pt-3 text-xs text-white/70">22 декември 2026, Амор, Кочани</p>
        </div>
    </div>
</template>
