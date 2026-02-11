<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const canvasRef = ref(null);
let animationId = null;
let renderer = null;

onMounted(async () => {
    try {
        const THREE = await import('three');

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(50, 1, 0.1, 100);
        camera.position.z = 5;

        renderer = new THREE.WebGLRenderer({
            canvas: canvasRef.value,
            alpha: true,
            antialias: true,
        });
        renderer.setSize(200, 200);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

        // Create "VS" using two box-based letters
        const material = new THREE.MeshStandardMaterial({
            color: 0x8b5cf6,
            metalness: 0.8,
            roughness: 0.2,
            emissive: 0x4c1d95,
            emissiveIntensity: 0.3,
        });

        // V shape - two angled boxes
        const vGroup = new THREE.Group();
        const boxGeo = new THREE.BoxGeometry(0.2, 1.4, 0.3);
        const leftV = new THREE.Mesh(boxGeo, material);
        leftV.position.set(-0.35, 0, 0);
        leftV.rotation.z = 0.2;
        vGroup.add(leftV);
        const rightV = new THREE.Mesh(boxGeo, material);
        rightV.position.set(0.35, 0, 0);
        rightV.rotation.z = -0.2;
        vGroup.add(rightV);
        vGroup.position.x = -0.9;

        // S shape - three horizontal boxes stacked
        const sGroup = new THREE.Group();
        const hBoxGeo = new THREE.BoxGeometry(0.8, 0.25, 0.3);
        const sTop = new THREE.Mesh(hBoxGeo, material);
        sTop.position.y = 0.55;
        sGroup.add(sTop);
        const sMid = new THREE.Mesh(hBoxGeo, material);
        sGroup.add(sMid);
        const sBot = new THREE.Mesh(hBoxGeo, material);
        sBot.position.y = -0.55;
        sGroup.add(sBot);
        // Vertical connectors
        const vBoxGeo = new THREE.BoxGeometry(0.25, 0.35, 0.3);
        const sLeftUp = new THREE.Mesh(vBoxGeo, material);
        sLeftUp.position.set(-0.3, 0.3, 0);
        sGroup.add(sLeftUp);
        const sRightDown = new THREE.Mesh(vBoxGeo, material);
        sRightDown.position.set(0.3, -0.3, 0);
        sGroup.add(sRightDown);
        sGroup.position.x = 0.9;

        const vsGroup = new THREE.Group();
        vsGroup.add(vGroup);
        vsGroup.add(sGroup);
        scene.add(vsGroup);

        // Lights
        const pointLight = new THREE.PointLight(0xec4899, 2, 20);
        pointLight.position.set(0, 0, 4);
        scene.add(pointLight);

        const ambientLight = new THREE.AmbientLight(0x8b5cf6, 0.5);
        scene.add(ambientLight);

        const backLight = new THREE.PointLight(0x06b6d4, 1.5, 15);
        backLight.position.set(0, 2, -3);
        scene.add(backLight);

        // Particle system
        const particleCount = 50;
        const positions = new Float32Array(particleCount * 3);
        for (let i = 0; i < particleCount * 3; i++) {
            positions[i] = (Math.random() - 0.5) * 6;
        }
        const particleGeo = new THREE.BufferGeometry();
        particleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        const particleMat = new THREE.PointsMaterial({
            color: 0xec4899,
            size: 0.03,
            transparent: true,
            opacity: 0.6,
        });
        const particles = new THREE.Points(particleGeo, particleMat);
        scene.add(particles);

        // Animation loop
        function animate() {
            animationId = requestAnimationFrame(animate);
            vsGroup.rotation.y += 0.008;
            particles.rotation.y -= 0.002;
            particles.rotation.x += 0.001;
            renderer.render(scene, camera);
        }
        animate();
    } catch (e) {
        console.warn('VersusExplosion 3D failed:', e);
    }
});

onUnmounted(() => {
    if (animationId) cancelAnimationFrame(animationId);
    if (renderer) renderer.dispose();
});
</script>

<template>
    <div class="flex items-center justify-center">
        <canvas ref="canvasRef" width="200" height="200" class="w-[120px] h-[120px] md:w-[160px] md:h-[160px]" />
        <!-- Fallback text behind canvas -->
        <span class="absolute text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-violet-500 to-pink-500 animate-pulse-glow select-none opacity-0">
            VS
        </span>
    </div>
</template>
