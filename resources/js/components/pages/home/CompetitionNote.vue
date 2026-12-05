<script setup lang="ts">
import { create as competitionPage } from '@/actions/App/Http/Controllers/CompetitionApplicationController';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import type { HomeCompetitionInterface } from '@/interfaces/home-interface';
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import { computed } from 'vue';

const props = defineProps<{ competition: HomeCompetitionInterface }>();

/** Shown from three teams on, so an early, almost empty list does not discourage anyone. */
const teams = computed(() => (props.competition.teams >= 3 ? `Досега се пријавија ${props.competition.teams} тима.` : null));

const status = computed(() => {
    if (!props.competition.isOpen) {
        return 'Пријавувањето е завршено. Дојди и поддржи ги младите.';
    }

    const days = Math.ceil((new Date(props.competition.closesAt).getTime() - Date.now()) / 86_400_000);

    return days <= 1 ? 'Денес е последниот ден за пријавување.' : `Пријавувањето трае уште ${days} дена.`;
});
</script>

<template>
    <AppContainer class="pb-16 md:pb-24">
        <Link
            v-reveal
            :href="competitionPage.url()"
            class="group grid gap-6 rounded-3xl bg-mist p-7 transition-colors duration-300 hover:bg-[#f1ebe0] sm:p-10 md:grid-cols-[1fr_auto] md:items-center md:gap-12"
        >
            <div>
                <p class="text-[15px] text-leaf">Натпревар за млади, 22 декември, Амор, Кочани</p>
                <h2 class="mt-2 font-serif text-[clamp(1.5rem,2.8vw,2rem)] leading-tight font-medium tracking-[-0.015em] text-balance">
                    Сподели идеја, изгради бизнис
                </h2>
                <p class="mt-3 max-w-xl leading-relaxed text-soft">
                    Адријан веруваше во добрите идеи. Затоа млади од цела Македонија ќе ги претстават своите во Кочани, пред публика и жири, а трите
                    најдобри тима добиваат 5.000 евра награди. {{ status }}
                    {{ teams }}
                </p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white px-5 py-3 text-[15px] font-medium ring-1 ring-ink/10">
                Дознај повеќе
                <ArrowRight class="size-4 transition-transform duration-300 group-hover:translate-x-0.5" />
            </span>
        </Link>
    </AppContainer>
</template>
