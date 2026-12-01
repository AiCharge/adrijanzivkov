<script setup lang="ts">
defineProps<{ text: string }>();
</script>

<template>
    <p class="rounded-3xl bg-mist px-6 py-16 text-center text-lg text-soft">{{ text }}</p>
</template>
