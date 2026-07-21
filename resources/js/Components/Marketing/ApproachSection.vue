<script setup lang="ts">
const phases = [
    {
        index: 'A',
        title: 'Find the signal',
        body: 'We align on the real business problem, the people involved, and the clearest opportunity to stand apart.',
        output: 'Direction',
    },
    {
        index: 'B',
        title: 'Make it tangible',
        body: 'Ideas become narratives, prototypes, and a visual system you can see, use, challenge, and believe in.',
        output: 'Prototype',
    },
    {
        index: 'C',
        title: 'Engineer the edge',
        body: 'We build for speed, resilience, accessibility, and the small details that make software feel exceptional.',
        output: 'Product',
    },
    {
        index: 'D',
        title: 'Keep it moving',
        body: 'Launch is a beginning. We learn from real behavior, sharpen the system, and help the work compound.',
        output: 'Momentum',
    },
] as const;
</script>

<template>
    <section id="approach" class="approach" aria-labelledby="approach-title">
        <div class="approach-intro section-shell">
            <div>
                <p class="eyebrow">How we work</p>
                <h2 id="approach-title">
                    Less theater.<br />
                    More <em>momentum.</em>
                </h2>
            </div>
            <p class="approach-lede">
                Senior people stay close to the work. Every phase produces something useful. Every decision connects
                creative ambition to a result your business can feel.
            </p>
        </div>

        <div class="process-rail section-shell">
            <article v-for="phase in phases" :key="phase.index" class="process-step">
                <div class="step-index">{{ phase.index }}</div>
                <div class="step-copy">
                    <h3>{{ phase.title }}</h3>
                    <p>{{ phase.body }}</p>
                </div>
                <div class="step-output">
                    <span>Outcome</span>
                    {{ phase.output }}
                </div>
            </article>
        </div>

        <div class="principles section-shell">
            <p class="principles-kicker">The standard</p>
            <p class="principles-statement">
                Beautiful enough to stop the scroll.
                <span>Useful enough to earn the next one.</span>
            </p>
            <div class="principle-tags" aria-label="Our working principles">
                <span>Clarity over clutter</span>
                <span>Motion with purpose</span>
                <span>Accessible by default</span>
                <span>Performance is design</span>
            </div>
        </div>
    </section>
</template>
