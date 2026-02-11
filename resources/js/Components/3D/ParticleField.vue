<script setup>
const options = {
    fullScreen: { enable: false },
    fpsLimit: 60,
    particles: {
        number: { value: 35, density: { enable: true, area: 900 } },
        color: { value: ['#8b5cf6', '#ec4899', '#06b6d4'] },
        opacity: { value: { min: 0.1, max: 0.4 }, animation: { enable: true, speed: 0.3, minimumValue: 0.1 } },
        size: { value: { min: 1, max: 3 } },
        move: { enable: true, speed: { min: 0.3, max: 0.8 }, direction: 'none', outModes: { default: 'out' } },
        links: { enable: false },
    },
    detectRetina: true,
};

function onLoad(container) {
    // particles loaded
}
</script>

<template>
    <vue-particles
        id="particle-field"
        class="fixed inset-0 z-[1] pointer-events-none"
        :options="options"
        @particles-loaded="onLoad"
    />
</template>
