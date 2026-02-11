<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    effect: { type: String, default: 'net' },
    config: { type: Object, default: () => ({}) },
});

const vantaRef = ref(null);
let vantaEffect = null;

onMounted(async () => {
    try {
        const THREE = await import('three');
        window.THREE = THREE;

        let effectModule;
        if (props.effect === 'waves') {
            effectModule = await import('vanta/dist/vanta.waves.min');
        } else if (props.effect === 'topology') {
            effectModule = await import('vanta/dist/vanta.topology.min');
        } else {
            effectModule = await import('vanta/dist/vanta.net.min');
        }

        const effectFn = effectModule.default;
        vantaEffect = effectFn({
            el: vantaRef.value,
            THREE,
            mouseControls: true,
            touchControls: true,
            gyroControls: false,
            minHeight: 200.0,
            minWidth: 200.0,
            scale: 1.0,
            scaleMobile: 1.0,
            backgroundColor: 0x0a0a1a,
            color: 0x8b5cf6,
            color2: 0xec4899,
            points: 8,
            maxDistance: 22,
            spacing: 18,
            ...props.config,
        });
    } catch (e) {
        console.warn('Vanta.js failed to init, falling back to solid bg:', e);
    }
});

onUnmounted(() => {
    if (vantaEffect) {
        vantaEffect.destroy();
        vantaEffect = null;
    }
});
</script>

<template>
    <div ref="vantaRef" class="fixed inset-0 z-0 bg-[#0a0a1a]" />
</template>
