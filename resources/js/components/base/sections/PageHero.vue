<script setup lang="ts">
import AppContainer from '@/components/base/containers/AppContainer.vue';
import FocusWords from '@/components/base/effects/FocusWords.vue';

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
                <h1 class="heading-display"><FocusWords :text="title" /></h1>
                <p v-if="description" class="mt-5 max-w-2xl animate-rise text-lg leading-relaxed text-pretty text-soft [animation-delay:350ms]">
                    {{ description }}
                </p>
                <div v-if="$slots.default" class="mt-6 animate-rise [animation-delay:450ms]">
                    <slot />
                </div>
            </div>

            <div v-if="$slots.aside" class="animate-rise [animation-delay:300ms]">
                <slot name="aside" />
            </div>
        </div>
    </AppContainer>
</template>
