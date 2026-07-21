<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';

const canvas = ref<HTMLCanvasElement | null>(null);
const ready = ref(false);
let disposeScene: (() => void) | undefined;

onMounted(async () => {
    if (!canvas.value || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const testCanvas = document.createElement('canvas');
    if (!testCanvas.getContext('webgl2') && !testCanvas.getContext('webgl')) {
        return;
    }

    const THREE = await import('three');
    const host = canvas.value.parentElement;
    if (!host) {
        return;
    }

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, 1, 0.1, 100);
    camera.position.z = 5.3;

    const renderer = new THREE.WebGLRenderer({
        canvas: canvas.value,
        alpha: true,
        antialias: window.devicePixelRatio < 2,
        powerPreference: 'high-performance',
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.75));

    const geometry = new THREE.IcosahedronGeometry(1.48, 5);
    const material = new THREE.ShaderMaterial({
        transparent: true,
        uniforms: {
            uTime: { value: 0 },
            uPointer: { value: new THREE.Vector2() },
            uColorA: { value: new THREE.Color('#d9ff43') },
            uColorB: { value: new THREE.Color('#a98bff') },
        },
        vertexShader: `
            uniform float uTime;
            uniform vec2 uPointer;
            varying float vPulse;
            varying vec3 vNormal;

            void main() {
                vNormal = normalize(normalMatrix * normal);
                float wave = sin(position.y * 4.2 + uTime * 1.15) * 0.07;
                wave += sin(position.x * 5.1 - uTime * 0.7) * 0.035;
                vPulse = wave;
                vec3 displaced = position + normal * wave;
                displaced.xy += uPointer * 0.08 * (1.0 + position.z);
                gl_Position = projectionMatrix * modelViewMatrix * vec4(displaced, 1.0);
            }
        `,
        fragmentShader: `
            uniform vec3 uColorA;
            uniform vec3 uColorB;
            varying float vPulse;
            varying vec3 vNormal;

            void main() {
                float fresnel = pow(1.0 - abs(dot(normalize(vNormal), vec3(0.0, 0.0, 1.0))), 2.15);
                vec3 color = mix(uColorB, uColorA, fresnel + vPulse * 2.0);
                float alpha = 0.1 + fresnel * 0.84;
                gl_FragColor = vec4(color, alpha);
            }
        `,
    });

    const sculpture = new THREE.Mesh(geometry, material);
    scene.add(sculpture);

    const particleCount = window.innerWidth < 700 ? 320 : 760;
    const positions = new Float32Array(particleCount * 3);
    for (let index = 0; index < particleCount; index += 1) {
        const radius = 2.05 + Math.random() * 1.6;
        const theta = Math.random() * Math.PI * 2;
        const phi = Math.acos(2 * Math.random() - 1);
        positions[index * 3] = radius * Math.sin(phi) * Math.cos(theta);
        positions[index * 3 + 1] = radius * Math.sin(phi) * Math.sin(theta);
        positions[index * 3 + 2] = radius * Math.cos(phi);
    }

    const particleGeometry = new THREE.BufferGeometry();
    particleGeometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    const particleMaterial = new THREE.PointsMaterial({
        color: '#d9ff43',
        size: 0.018,
        transparent: true,
        opacity: 0.55,
        sizeAttenuation: true,
    });
    const particles = new THREE.Points(particleGeometry, particleMaterial);
    scene.add(particles);

    const clock = new THREE.Clock();
    const pointer = new THREE.Vector2();
    let animationFrame = 0;
    let visible = true;

    const resize = (): void => {
        const bounds = host.getBoundingClientRect();
        renderer.setSize(bounds.width, bounds.height, false);
        camera.aspect = bounds.width / Math.max(bounds.height, 1);
        camera.updateProjectionMatrix();
    };

    const onPointerMove = (event: PointerEvent): void => {
        const bounds = host.getBoundingClientRect();
        pointer.set(
            ((event.clientX - bounds.left) / bounds.width - 0.5) * 2,
            -((event.clientY - bounds.top) / bounds.height - 0.5) * 2,
        );
    };

    const render = (): void => {
        animationFrame = requestAnimationFrame(render);
        if (!visible) {
            return;
        }

        const elapsed = clock.getElapsedTime();
        material.uniforms.uTime.value = elapsed;
        material.uniforms.uPointer.value.lerp(pointer, 0.04);
        sculpture.rotation.y = elapsed * 0.11 + pointer.x * 0.12;
        sculpture.rotation.x = elapsed * 0.06 - pointer.y * 0.1;
        particles.rotation.y = -elapsed * 0.018;
        renderer.render(scene, camera);
    };

    const observer = new IntersectionObserver(([entry]) => {
        visible = entry?.isIntersecting ?? false;
    });
    observer.observe(host);
    window.addEventListener('resize', resize);
    host.addEventListener('pointermove', onPointerMove);
    resize();
    render();
    ready.value = true;

    disposeScene = () => {
        cancelAnimationFrame(animationFrame);
        observer.disconnect();
        window.removeEventListener('resize', resize);
        host.removeEventListener('pointermove', onPointerMove);
        geometry.dispose();
        material.dispose();
        particleGeometry.dispose();
        particleMaterial.dispose();
        renderer.dispose();
    };
});

onBeforeUnmount(() => {
    disposeScene?.();
});
</script>

<template>
    <canvas ref="canvas" class="signal-canvas" :class="{ 'is-ready': ready }"></canvas>
</template>
