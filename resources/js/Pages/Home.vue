<script setup>
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import { computed, onMounted, ref, defineAsyncComponent } from 'vue';
import gsap from 'gsap';

const VantaBackground = defineAsyncComponent(() =>
    import('@/Components/3D/VantaBackground.vue')
);

const page = usePage();
const isAuthenticated = computed(() => !!page.props.auth?.user);

const titleRef = ref(null);
const vsRef = ref(null);
const taglineRef = ref(null);
const ctaRef = ref(null);
const footerRef = ref(null);

const titleLetters = 'VERSUS'.split('');

onMounted(() => {
    if (isAuthenticated.value) {
        router.visit(route('dashboard'));
        return;
    }

    const tl = gsap.timeline({ defaults: { ease: 'elastic.out(1, 0.5)' } });

    tl.from('.title-letter', {
        y: 80,
        opacity: 0,
        rotateX: -90,
        stagger: 0.08,
        duration: 1,
    })
    .from(vsRef.value, {
        scale: 0,
        rotation: 720,
        opacity: 0,
        duration: 0.8,
        ease: 'back.out(2)',
    }, '-=0.3')
    .from(taglineRef.value, {
        y: 20,
        opacity: 0,
        duration: 0.6,
        ease: 'power2.out',
    }, '-=0.2')
    .from('.cta-btn', {
        y: 30,
        opacity: 0,
        stagger: 0.15,
        duration: 0.5,
        ease: 'power2.out',
    }, '-=0.2')
    .from(footerRef.value, {
        opacity: 0,
        duration: 0.5,
        ease: 'power2.out',
    }, '-=0.1');
});
</script>

<template>
    <Head title="Home" />

    <div class="relative min-h-screen flex flex-col items-center justify-center px-4 overflow-hidden">
        <!-- Animated background -->
        <VantaBackground effect="waves" :config="{ color: 0x1a0533, shininess: 50, waveHeight: 20, waveSpeed: 0.8 }" />

        <!-- Content -->
        <div class="relative z-10 text-center max-w-3xl mx-auto">
            <!-- Title with staggered letter animation -->
            <h1 ref="titleRef" class="text-7xl sm:text-8xl md:text-9xl font-black mb-4 select-none" style="perspective: 800px;">
                <span
                    v-for="(letter, i) in titleLetters"
                    :key="i"
                    class="title-letter inline-block text-transparent bg-clip-text bg-gradient-to-b from-violet-300 via-violet-400 to-pink-500"
                    style="text-shadow: 0 0 40px rgba(139,92,246,0.5), 0 0 80px rgba(139,92,246,0.3);"
                >
                    {{ letter }}
                </span>
            </h1>

            <!-- VS Badge -->
            <div class="my-8" ref="vsRef">
                <span class="inline-flex items-center justify-center w-20 h-20 rounded-full neon-border-strong bg-violet-500/20 text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-violet-300 to-pink-400 animate-pulse-glow select-none">
                    VS
                </span>
            </div>

            <!-- Tagline -->
            <p ref="taglineRef" class="text-xl md:text-2xl text-gray-300 mb-12 font-light tracking-wide">
                Choose the best. <span class="text-violet-400 font-semibold">Earn your rank.</span>
            </p>

            <!-- CTA Buttons -->
            <div ref="ctaRef" class="flex flex-col sm:flex-row gap-5 justify-center">
                <Link
                    :href="route('login')"
                    class="cta-btn relative px-10 py-4 bg-gradient-to-r from-violet-600 to-pink-600 hover:from-violet-500 hover:to-pink-500 text-white font-bold text-lg rounded-2xl transition-all shadow-lg shadow-violet-600/30 hover:shadow-violet-500/50 hover:scale-105 active:scale-95"
                >
                    Start Battling
                </Link>
                <Link
                    :href="route('register')"
                    class="cta-btn px-10 py-4 border-2 border-violet-500/50 text-violet-300 hover:bg-violet-500/10 hover:border-violet-400 font-bold text-lg rounded-2xl transition-all hover:scale-105 active:scale-95"
                >
                    Sign Up
                </Link>
            </div>
        </div>

        <!-- Footer text -->
        <div ref="footerRef" class="absolute bottom-8 text-violet-500/40 text-sm font-medium tracking-widest uppercase">
            Battle. Vote. Rise.
        </div>
    </div>
</template>
