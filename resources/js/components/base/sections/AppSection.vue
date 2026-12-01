<script setup lang="ts">
interface Props {
    id?: string;
}

withDefaults(defineProps<Props>(), {
    id: undefined,
});
</script>

<template>
    <section :id="id" class="py-16 md:py-24 lg:py-32">
        <slot />
    </section>
</template>

<style scoped></style>
