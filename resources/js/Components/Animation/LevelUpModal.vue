<script setup>
import { ref, onMounted } from 'vue';
import { useConfetti } from '@/Composables/useConfetti';

const props = defineProps({
    level: {
        type: Number,
        required: true,
    },
    show: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close']);
const { fireConfetti } = useConfetti();
const animateIn = ref(false);

onMounted(() => {
    if (props.show) {
        requestAnimationFrame(() => {
            animateIn.value = true;
        });
        fireConfetti({ particleCount: 150, spread: 100 });
        setTimeout(() => {
            emit('close');
        }, 3000);
    }
});
</script>

<template>
    <Teleport to="body">
        <div
            v-if="show"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70"
        >
            <div
                class="text-center"
                :class="animateIn ? 'animate-bounce-in' : 'scale-0'"
            >
                <div class="text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r from-violet-400 to-pink-500 mb-4">
                    LEVEL UP!
                </div>
                <div class="relative inline-flex items-center justify-center">
                    <svg class="w-32 h-32" viewBox="0 0 120 120">
                        <circle
                            cx="60" cy="60" r="54"
                            fill="none"
                            stroke="#7c3aed"
                            stroke-width="6"
                            stroke-dasharray="339.292"
                            stroke-dashoffset="0"
                            class="animate-spin-slow"
                        />
                    </svg>
                    <span class="absolute text-5xl font-black text-white">
                        {{ level }}
                    </span>
                </div>
                <div class="mt-4 text-lg text-gray-300">
                    Keep battling to reach the next level!
                </div>
            </div>
        </div>
    </Teleport>
</template>
