<script setup lang="ts">
import AppFooter from '@/components/layouts/AppFooter.vue';
import AppNavbar from '@/components/layouts/AppNavbar.vue';
</script>

<template>
    <div class="flex min-h-svh flex-col">
        <AppNavbar />
        <main class="grow overflow-x-clip">
            <slot />
        </main>
        <AppFooter />
    </div>
</template>
