<script setup>
import { defineAsyncComponent, ref, onMounted } from 'vue';
import gsap from 'gsap';

const VersusExplosion = defineAsyncComponent(() =>
    import('@/Components/3D/VersusExplosion.vue')
);

const containerRef = ref(null);
const webglSupported = ref(true);

onMounted(() => {
    try {
        const canvas = document.createElement('canvas');
        const gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
        webglSupported.value = !!gl;
    } catch (e) {
        webglSupported.value = false;
    }

    if (containerRef.value) {
        gsap.from(containerRef.value, {
            scale: 0,
            duration: 0.6,
            ease: 'elastic.out(1, 0.5)',
            delay: 0.2,
        });
    }
});
</script>

<template>
    <div ref="containerRef" class="flex items-center justify-center py-4 relative">
        <VersusExplosion v-if="webglSupported" />
        <!-- SVG Fallback -->
        <span v-else class="text-5xl md:text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r from-violet-500 to-pink-500 animate-pulse-glow select-none">
            VS
        </span>
    </div>
</template>
