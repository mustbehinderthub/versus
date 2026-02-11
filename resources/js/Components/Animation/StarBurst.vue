<script setup>
import { watch } from 'vue';
import { useConfetti } from '@/Composables/useConfetti';

const props = defineProps({
    trigger: {
        type: [Boolean, Number],
        default: false,
    },
    x: {
        type: Number,
        default: 0.5,
    },
    y: {
        type: Number,
        default: 0.5,
    },
});

const { fireStarBurst } = useConfetti();

watch(
    () => props.trigger,
    (val) => {
        if (val) {
            fireStarBurst(props.x, props.y);
        }
    },
);
</script>

<template>
    <div class="pointer-events-none" />
</template>
