<script setup lang="ts">
import AppFooter from '@/components/layouts/AppFooter.vue';
import AppNavbar from '@/components/layouts/AppNavbar.vue';
import CompetitionBanner from '@/components/layouts/CompetitionBanner.vue';
</script>

<template>
    <div class="flex min-h-svh flex-col">
        <CompetitionBanner />
        <AppNavbar />
        <main class="grow overflow-x-clip">
            <slot />
        </main>
        <AppFooter />
    </div>
</template>
