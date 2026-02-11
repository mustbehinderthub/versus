<script setup>
import { ref, onMounted } from 'vue';

const props = defineProps({
    amount: {
        type: Number,
        required: true,
    },
    position: {
        type: Object,
        default: () => ({ x: 0, y: 0 }),
    },
});

const emit = defineEmits(['done']);
const visible = ref(true);

onMounted(() => {
    setTimeout(() => {
        visible.value = false;
        emit('done');
    }, 1000);
});
</script>

<template>
    <div
        v-if="visible"
        class="pointer-events-none absolute z-50 font-bold text-violet-400 animate-float-up-fade"
        :style="{ left: position.x + 'px', top: position.y + 'px' }"
    >
        +{{ amount }} XP
    </div>
</template>
