<script setup lang="ts" generic="T extends string">
import { Button } from '@/components/ui/button';

/**
 * A few big buttons instead of a dropdown, for a choice made many times in a row, such as on a phone call.
 * With clearable, tapping the chosen button again takes the answer back.
 */
const props = defineProps<{
    options: { value: T; label: string }[];
    clearable?: boolean;
    clearValue?: T;
    label: string;
}>();

const model = defineModel<T>({ required: true });

function choose(value: T): void {
    if (props.clearable && props.clearValue !== undefined && model.value === value) {
        model.value = props.clearValue;

        return;
    }

    model.value = value;
}
</script>

<template>
    <div class="flex flex-wrap gap-2" role="group" :aria-label="label">
        <Button
            v-for="option in options"
            :key="option.value"
            type="button"
            :variant="model === option.value ? 'default' : 'outline'"
            :aria-pressed="model === option.value"
            class="min-w-16"
            @click="choose(option.value)"
        >
            {{ option.label }}
        </Button>
    </div>
</template>
