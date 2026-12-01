<script setup lang="ts">
import NewsCard from '@/components/base/cards/NewsCard.vue';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import AppPagination from '@/components/base/navigation/AppPagination.vue';
import AppSection from '@/components/base/sections/AppSection.vue';
import EmptyState from '@/components/base/sections/EmptyState.vue';
import PageHero from '@/components/base/sections/PageHero.vue';
import type { NewsInterface } from '@/interfaces/news-interface';
import DefaultLayout from '@/layouts/DefaultLayout.vue';
import { Head } from '@inertiajs/vue3';

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginatedNews {
    data: NewsInterface[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}

interface Props {
    news: PaginatedNews;
}

defineProps<Props>();

defineOptions({
    layout: DefaultLayout,
});
</script>

<template>
    <Head title="Новости" />

    <PageHero title="Новости" />

    <AppSection class="pt-10! md:pt-14!">
        <AppContainer>
            <div v-if="news.data && news.data.length > 0">
                <div class="grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                    <NewsCard v-for="(item, index) in news.data" :key="item.id" v-reveal="(index % 3) * 100" :news="item" />
                </div>

                <AppPagination v-if="news.last_page > 1" :links="news.links" />
            </div>

            <EmptyState v-else text="Нема достапни новости." />
        </AppContainer>
    </AppSection>
</template>
