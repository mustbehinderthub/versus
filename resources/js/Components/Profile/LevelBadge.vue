<script setup>
import { computed } from 'vue';
import { useLevelSystem } from '@/Composables/useLevelSystem';

const props = defineProps({
    level: {
        type: Number,
        required: true,
    },
    xp: {
        type: Number,
        default: 0,
    },
    size: {
        type: String,
        default: 'md',
        validator: (v) => ['sm', 'md', 'lg'].includes(v),
    },
});

const { progressToNextLevel } = useLevelSystem();

const progress = computed(() => progressToNextLevel(props.xp, props.level));

const sizes = {
    sm: { outer: 36, r: 14, stroke: 3, text: 'text-xs' },
    md: { outer: 56, r: 22, stroke: 4, text: 'text-base' },
    lg: { outer: 80, r: 32, stroke: 5, text: 'text-2xl' },
};

const s = computed(() => sizes[props.size]);
const circumference = computed(() => 2 * Math.PI * s.value.r);
const dashOffset = computed(() => circumference.value * (1 - progress.value));
</script>

<template>
    <div class="relative inline-flex items-center justify-center" :style="{ width: s.outer + 'px', height: s.outer + 'px' }">
        <svg :width="s.outer" :height="s.outer" class="absolute inset-0 -rotate-90">
            <circle
                :cx="s.outer / 2"
                :cy="s.outer / 2"
                :r="s.r"
                fill="none"
                stroke="#374151"
                :stroke-width="s.stroke"
            />
            <circle
                :cx="s.outer / 2"
                :cy="s.outer / 2"
                :r="s.r"
                fill="none"
                stroke="url(#levelGradient)"
                :stroke-width="s.stroke"
                stroke-linecap="round"
                :stroke-dasharray="circumference"
                :stroke-dashoffset="dashOffset"
                class="transition-all duration-700"
            />
            <defs>
                <linearGradient id="levelGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#7c3aed" />
                    <stop offset="100%" stop-color="#ec4899" />
                </linearGradient>
            </defs>
        </svg>
        <span class="font-bold text-white" :class="s.text">{{ level }}</span>
    </div>
</template>
