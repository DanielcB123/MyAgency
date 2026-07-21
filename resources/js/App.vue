<script setup lang="ts">
import ApproachSection from './Components/Marketing/ApproachSection.vue';
import CapabilitiesSection from './Components/Marketing/CapabilitiesSection.vue';
import ContactSection from './Components/Marketing/ContactSection.vue';
import HeroSection from './Components/Marketing/HeroSection.vue';
import SiteFooter from './Components/Marketing/SiteFooter.vue';
import SiteHeader from './Components/Marketing/SiteHeader.vue';

withDefaults(
    defineProps<{
        contactEndpoint?: string;
    }>(),
    {
        contactEndpoint: '/contact',
    },
);
</script>

<template>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="site-frame">
        <SiteHeader />

        <main id="main-content">
            <HeroSection />

            <section id="manifesto" class="manifesto section-shell" aria-labelledby="manifesto-title">
                <p class="eyebrow">Our point of view</p>
                <h2 id="manifesto-title">
                    Safe work disappears.<br />
                    <span>We build for the second look.</span>
                </h2>
                <div class="manifesto-grid">
                    <p>
                        The web is full of competent sameness. Same grids. Same gradients. Same promises. Your business
                        deserves an experience with a pulse—one that makes the right people pause, understand, and act.
                    </p>
                    <p>
                        That takes more than decoration. It takes a clear idea, a useful system, and engineering that
                        protects the experience on every screen. We bring all three together.
                    </p>
                </div>
                <div class="manifesto-stamp" aria-hidden="true">
                    <span>Clarity</span>
                    <span>Craft</span>
                    <span>Code</span>
                </div>
            </section>

            <div class="ticker" aria-hidden="true">
                <div class="ticker-track">
                    <span>Strategy</span><i>✦</i><span>Design</span><i>✦</i><span>Engineering</span><i>✦</i
                    ><span>Momentum</span><i>✦</i><span>Strategy</span><i>✦</i><span>Design</span><i>✦</i
                    ><span>Engineering</span><i>✦</i><span>Momentum</span><i>✦</i>
                </div>
            </div>

            <CapabilitiesSection />
            <ApproachSection />
            <ContactSection :endpoint="contactEndpoint" />
        </main>

        <SiteFooter />
    </div>
</template>
