<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';

const isOpen = ref(false);

const closeMenu = (): void => {
    isOpen.value = false;
};

const handleEscape = (event: KeyboardEvent): void => {
    if (event.key === 'Escape') {
        closeMenu();
    }
};

watch(isOpen, (open) => {
    document.body.classList.toggle('menu-open', open);
});

onMounted(() => {
    document.addEventListener('keydown', handleEscape);
});

onBeforeUnmount(() => {
    document.removeEventListener('keydown', handleEscape);
    document.body.classList.remove('menu-open');
});
</script>

<template>
    <header class="site-header">
        <a class="brand" href="#top" aria-label="MyBusiness home" @click="closeMenu">
            <span class="brand-mark" aria-hidden="true">
                <span></span>
                <span></span>
            </span>
            <span class="brand-name">MyBusiness</span>
        </a>

        <button
            class="menu-toggle"
            type="button"
            :aria-expanded="isOpen"
            aria-controls="primary-navigation"
            :aria-label="isOpen ? 'Close navigation' : 'Open navigation'"
            @click="isOpen = !isOpen"
        >
            <span></span>
            <span></span>
        </button>

        <nav id="primary-navigation" class="primary-navigation" :class="{ 'is-open': isOpen }" aria-label="Primary">
            <a href="#capabilities" @click="closeMenu">Capabilities</a>
            <a href="#approach" @click="closeMenu">Approach</a>
            <a href="#contact" @click="closeMenu">Start a project</a>
        </nav>

        <a class="header-cta" href="#contact">
            <span>Let’s make something</span>
            <span class="arrow" aria-hidden="true">↗</span>
        </a>
    </header>
</template>
