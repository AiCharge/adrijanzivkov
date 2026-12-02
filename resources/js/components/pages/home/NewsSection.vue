<script setup lang="ts">
import { index as newsIndex } from '@/actions/App/Http/Controllers/NewsController';
import NewsCard from '@/components/base/cards/NewsCard.vue';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import AppSection from '@/components/base/sections/AppSection.vue';
import EmptyState from '@/components/base/sections/EmptyState.vue';
import type { HomeActionsInterface } from '@/interfaces/home-interface';
import type { NewsInterface } from '@/interfaces/news-interface';
import dayjs from '@/lib/dayjs';
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import { computed } from 'vue';

interface Props {
    news?: NewsInterface[];
    actions: HomeActionsInterface;
}

const props = defineProps<Props>();

/** "9 акции од декември 2025 досега", from the published news. */
const summary = computed(() => {
    if (!props.actions.since || props.actions.count === 0) {
        return null;
    }

    const count = props.actions.count === 1 ? '1 акција' : `${props.actions.count} акции`;

    return `${count} од ${dayjs(props.actions.since).format('MMMM YYYY')} досега. Секоја е мал чекор во неговото име.`;
});
</script>

<template>
    <AppSection id="news">
        <AppContainer>
            <div class="mb-10 flex flex-col gap-5 md:mb-14 md:flex-row md:items-end md:justify-between">
                <div v-reveal class="max-w-2xl">
                    <h2 class="heading">Добрина во негово име</h2>
                    <p v-if="summary" class="mt-4 text-lg leading-relaxed text-soft">{{ summary }}</p>
                </div>
                <Link
                    :href="newsIndex.url()"
                    class="group hidden shrink-0 items-center gap-2 pb-1 text-[15px] font-medium text-leaf transition-colors hover:text-primary md:inline-flex"
                >
                    Сите акции
                    <ArrowRight class="size-4 transition-transform duration-300 group-hover:translate-x-0.5" />
                </Link>
            </div>

            <template v-if="news && news.length > 0">
                <div class="grid gap-x-10 gap-y-12 lg:grid-cols-[1.55fr_1fr]">
                    <NewsCard v-reveal :news="news[0]" large />
                    <div class="grid content-start gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-1">
                        <NewsCard v-for="item in news.slice(1)" :key="item.id" v-reveal :news="item" />
                    </div>
                </div>
                <Link
                    :href="newsIndex.url()"
                    class="mt-10 block rounded-full py-3.5 text-center text-[15px] font-medium ring-1 ring-ink/15 md:hidden"
                >
                    Сите акции
                </Link>
            </template>

            <EmptyState v-else text="Нема достапни новости." />
        </AppContainer>
    </AppSection>
</template>
