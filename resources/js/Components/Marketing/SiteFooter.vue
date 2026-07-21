<script setup lang="ts">
const year = new Date().getFullYear();
</script>

<template>
    <footer class="site-footer section-shell">
        <a class="footer-brand" href="#top" aria-label="Back to top">
            <span class="brand-mark" aria-hidden="true">
                <span></span>
                <span></span>
            </span>
            <span>MyBusiness</span>
        </a>
        <p>Designing what’s next.<br />Engineering it to last.</p>
        <div class="footer-links">
            <a href="#capabilities">Capabilities</a>
            <a href="#approach">Approach</a>
            <a href="#contact">Contact</a>
        </div>
        <div class="footer-meta">
            <span>© {{ year }} MyBusiness</span>
            <span>Built with care. Built to last.</span>
        </div>
    </footer>
</template>
