<script setup lang="ts">
import { index as donationIndex } from '@/actions/App/Http/Controllers/DonationNeedController';
import DonationNeedCard from '@/components/base/cards/DonationNeedCard.vue';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import SectionHeading from '@/components/base/headings/SectionHeading.vue';
import AppSection from '@/components/base/sections/AppSection.vue';
import EmptyState from '@/components/base/sections/EmptyState.vue';
import type { DonationNeedInterface } from '@/interfaces/donation-need-interface';
import { Link } from '@inertiajs/vue3';

interface Props {
    donationNeeds?: DonationNeedInterface[];
}

defineProps<Props>();
</script>

<template>
    <AppSection id="donations">
        <AppContainer>
            <SectionHeading v-reveal title="Потреба за донации" link-label="Сите потреби" :link-href="donationIndex.url()" class="mb-10 md:mb-12" />

            <template v-if="donationNeeds && donationNeeds.length > 0">
                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    <DonationNeedCard v-for="(item, index) in donationNeeds" :key="item.id" v-reveal="(index % 3) * 100" :donation-need="item" />
                </div>
                <Link
                    :href="donationIndex.url()"
                    class="mt-8 block rounded-xl py-3.5 text-center text-[15px] font-medium ring-1 ring-ink/15 md:hidden"
                >
                    Сите потреби
                </Link>
            </template>

            <EmptyState v-else text="Моментално нема активни донациски потреби." />
        </AppContainer>
    </AppSection>
</template>
