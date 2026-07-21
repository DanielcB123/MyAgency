<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import SignalScene from './SignalScene.vue';

const field = ref<HTMLElement | null>(null);
let frame = 0;

const updatePointer = (event: PointerEvent): void => {
    if (!field.value || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(() => {
        if (!field.value) {
            return;
        }

        const bounds = field.value.getBoundingClientRect();
        const x = ((event.clientX - bounds.left) / bounds.width - 0.5) * 2;
        const y = ((event.clientY - bounds.top) / bounds.height - 0.5) * 2;

        field.value.style.setProperty('--pointer-x', x.toFixed(3));
        field.value.style.setProperty('--pointer-y', y.toFixed(3));
    });
};

const resetPointer = (): void => {
    field.value?.style.setProperty('--pointer-x', '0');
    field.value?.style.setProperty('--pointer-y', '0');
};

onMounted(() => {
    field.value?.addEventListener('pointermove', updatePointer);
    field.value?.addEventListener('pointerleave', resetPointer);
});

onBeforeUnmount(() => {
    cancelAnimationFrame(frame);
    field.value?.removeEventListener('pointermove', updatePointer);
    field.value?.removeEventListener('pointerleave', resetPointer);
});
</script>

<template>
    <section id="top" class="hero" aria-labelledby="hero-title">
        <div class="hero-grid">
            <div class="hero-copy">
                <p class="eyebrow reveal">Independent design + engineering studio</p>
                <h1 id="hero-title" class="hero-title">
                    <span class="title-line reveal reveal-delay-1">Digital products</span>
                    <span class="title-line reveal reveal-delay-2">
                        people <em>remember.</em>
                    </span>
                </h1>
                <div class="hero-intro reveal reveal-delay-3">
                    <p>
                        We turn ambitious ideas into category-defining websites, software, and digital systems—built
                        with equal parts clarity, craft, and nerve.
                    </p>
                    <a class="text-link" href="#contact">
                        Start with your boldest idea
                        <span aria-hidden="true">↘</span>
                    </a>
                </div>
            </div>

            <div ref="field" class="signal-field reveal reveal-delay-2" aria-hidden="true">
                <SignalScene />
                <div class="signal-aura"></div>
                <div class="signal-orbit orbit-one"></div>
                <div class="signal-orbit orbit-two"></div>
                <div class="signal-orbit orbit-three"></div>
                <div class="signal-core">
                    <span>MB</span>
                </div>
                <span class="signal-node node-one"></span>
                <span class="signal-node node-two"></span>
                <span class="signal-node node-three"></span>
                <span class="signal-label label-one">Strategy</span>
                <span class="signal-label label-two">Design</span>
                <span class="signal-label label-three">Engineering</span>
                <span class="signal-coordinate coordinate-one">DESIGN / SYSTEMS</span>
                <span class="signal-coordinate coordinate-two">BUILD / EVOLVE</span>
            </div>
        </div>

        <div class="hero-footer reveal reveal-delay-4">
            <span>Web experiences</span>
            <span>Product platforms</span>
            <span>Business systems</span>
            <a href="#manifesto">Scroll to explore <span aria-hidden="true">↓</span></a>
        </div>
    </section>
</template>
