<template>
    <div class="form-field-container">
        <Label :for="forValue">{{ label }}</Label>
        <slot/>
        <p class="form-field-container__description">{{ description }}</p>
    </div>
</template>

<script setup>
import {Label} from '@/components/ui/label';

defineProps({
    label: {
        type: String,
        required: true
    },
    forValue: {
        type: String,
        required: true
    },
    description: {
        type: String,
    }
});
</script>

<style lang="scss" scoped>
.form-field-container {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 8px;

    &__description {
        font-size: 14px;
        color: var(--muted-foreground);
    }
}
</style>
