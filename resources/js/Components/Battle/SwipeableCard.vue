<script setup>
import { ref, onMounted } from 'vue';
import { useSwipe } from '@/Composables/useSwipe';
import ProfileCard from './ProfileCard.vue';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    type: {
        type: String,
        default: 'profile',
    },
});

const emit = defineEmits(['swipe-left', 'swipe-right']);

const cardRef = ref(null);
const { swipeDeltaX, isSwiping, onSwipeLeft, onSwipeRight, bind } = useSwipe();

onSwipeLeft(() => emit('swipe-left'));
onSwipeRight(() => emit('swipe-right'));

onMounted(() => {
    if (cardRef.value) {
        bind(cardRef.value);
    }
});
</script>

<template>
    <div
        ref="cardRef"
        class="touch-none transition-transform"
        :class="{ 'duration-0': isSwiping, 'duration-300': !isSwiping }"
        :style="{ transform: `translateX(${swipeDeltaX}px) rotate(${swipeDeltaX * 0.05}deg)` }"
    >
        <ProfileCard :user="user" :type="type" />
    </div>
</template>
