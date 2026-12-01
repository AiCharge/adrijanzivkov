<script setup lang="ts">
import DonationNeedCard from '@/components/base/cards/DonationNeedCard.vue';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import AppPagination from '@/components/base/navigation/AppPagination.vue';
import AppSection from '@/components/base/sections/AppSection.vue';
import EmptyState from '@/components/base/sections/EmptyState.vue';
import PageHero from '@/components/base/sections/PageHero.vue';
import type { DonationNeedInterface } from '@/interfaces/donation-need-interface';
import DefaultLayout from '@/layouts/DefaultLayout.vue';
import { Head } from '@inertiajs/vue3';

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginatedDonationNeeds {
    data: DonationNeedInterface[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}

interface Props {
    donationNeeds: PaginatedDonationNeeds;
}

defineProps<Props>();

defineOptions({
    layout: DefaultLayout,
});
</script>

<template>
    <Head title="Потреба за донации" />

    <PageHero title="Потреба за донации" />

    <AppSection class="pt-10! md:pt-14!">
        <AppContainer>
            <div v-if="donationNeeds.data.length > 0">
                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    <DonationNeedCard v-for="(item, index) in donationNeeds.data" :key="item.id" v-reveal="(index % 3) * 100" :donation-need="item" />
                </div>

                <AppPagination v-if="donationNeeds.last_page > 1" :links="donationNeeds.links" />
            </div>

            <EmptyState v-else text="Моментално нема активни потреби за донации." />
        </AppContainer>
    </AppSection>
</template>
