<script setup lang="ts">
import BibleVerseSection from '@/components/pages/home/BibleVerseSection.vue';
import ContactSection from '@/components/pages/home/ContactSection.vue';
import DonationNeedsSection from '@/components/pages/home/DonationNeedsSection.vue';
import HeroSection from '@/components/pages/home/HeroSection.vue';
import CompetitionNote from '@/components/pages/home/CompetitionNote.vue';
import NewsSection from '@/components/pages/home/NewsSection.vue';
import OurMissionSection from '@/components/pages/home/OurMissionSection.vue';
import WhoIsAdrijanSection from '@/components/pages/home/WhoIsAdrijanSection.vue';
import type { HomeActionsInterface, HomeCompetitionInterface } from '@/interfaces/home-interface';
import type { DonationNeedInterface } from '@/interfaces/donation-need-interface';
import type { NewsInterface } from '@/interfaces/news-interface';
import DefaultLayout from '@/layouts/DefaultLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: DefaultLayout,
});

interface Props {
    latestNews?: NewsInterface[];
    actions: HomeActionsInterface;
    competition: HomeCompetitionInterface | null;
    donationNeeds?: DonationNeedInterface[];
}

defineProps<Props>();
</script>

<template>
    <Head title="Почетна" />

    <div>
        <HeroSection />
        <NewsSection :news="latestNews" :actions="actions" />
        <CompetitionNote v-if="competition" :competition="competition" />
        <WhoIsAdrijanSection />
        <BibleVerseSection />
        <OurMissionSection />
        <DonationNeedsSection :donation-needs="donationNeeds" />
        <ContactSection />
    </div>
</template>
