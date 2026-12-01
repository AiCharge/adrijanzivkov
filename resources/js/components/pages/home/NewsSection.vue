<script setup lang="ts">
import { index as newsIndex } from '@/actions/App/Http/Controllers/NewsController';
import NewsCard from '@/components/base/cards/NewsCard.vue';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import SectionHeading from '@/components/base/headings/SectionHeading.vue';
import AppSection from '@/components/base/sections/AppSection.vue';
import EmptyState from '@/components/base/sections/EmptyState.vue';
import type { NewsInterface } from '@/interfaces/news-interface';
import { Link } from '@inertiajs/vue3';

interface Props {
    news?: NewsInterface[];
}

defineProps<Props>();
</script>

<template>
    <AppSection id="news">
        <AppContainer>
            <SectionHeading v-reveal title="Новости" link-label="Сите новости" :link-href="newsIndex.url()" class="mb-10 md:mb-12" />

            <template v-if="news && news.length > 0">
                <div class="grid gap-x-10 gap-y-12 lg:grid-cols-[1.55fr_1fr]">
                    <NewsCard v-reveal :news="news[0]" large />
                    <div class="grid content-start gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-1">
                        <NewsCard v-for="(item, index) in news.slice(1)" :key="item.id" v-reveal="(index + 1) * 100" :news="item" />
                    </div>
                </div>
                <Link :href="newsIndex.url()" class="mt-10 block rounded-xl py-3.5 text-center text-[15px] font-medium ring-1 ring-ink/15 md:hidden">
                    Сите новости
                </Link>
            </template>

            <EmptyState v-else text="Нема достапни новости." />
        </AppContainer>
    </AppSection>
</template>
