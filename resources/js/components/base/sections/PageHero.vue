<script setup lang="ts">
import AppContainer from '@/components/base/containers/AppContainer.vue';

interface Props {
    title: string;
    description?: string;
}

withDefaults(defineProps<Props>(), {
    description: undefined,
});
</script>

<template>
    <AppContainer class="pt-14 pb-4 md:pt-24">
        <div :class="$slots.aside ? 'lg:grid-cols-[1.2fr_1fr]' : ''" class="grid items-center gap-12 lg:gap-20">
            <div>
                <h1 class="animate-rise heading-display">{{ title }}</h1>
                <p v-if="description" class="mt-5 max-w-2xl animate-rise text-lg leading-relaxed text-pretty text-soft [animation-delay:120ms]">
                    {{ description }}
                </p>
                <div v-if="$slots.default" class="mt-6 animate-rise [animation-delay:200ms]">
                    <slot />
                </div>
            </div>

            <div v-if="$slots.aside" class="animate-rise [animation-delay:100ms]">
                <slot name="aside" />
            </div>
        </div>
    </AppContainer>
</template>
