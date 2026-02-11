<script setup>
import { watch, onMounted } from 'vue';
import { useConfetti } from '@/Composables/useConfetti';

const props = defineProps({
    trigger: {
        type: [Boolean, Number],
        default: false,
    },
    options: {
        type: Object,
        default: () => ({}),
    },
});

const { fireConfetti } = useConfetti();

onMounted(() => {
    if (props.trigger) {
        fireConfetti(props.options);
    }
});

watch(
    () => props.trigger,
    (val) => {
        if (val) {
            fireConfetti(props.options);
        }
    },
);
</script>

<template>
    <div class="pointer-events-none" />
</template>
