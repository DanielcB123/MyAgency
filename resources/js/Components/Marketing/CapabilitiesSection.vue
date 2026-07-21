<script setup lang="ts">
const capabilities = [
    {
        number: '01',
        title: 'Brand-defining web',
        description:
            'Editorial storytelling, art direction, and high-performance engineering for websites that become your strongest salesperson.',
        details: ['Creative direction', 'UX + UI systems', 'Vue experiences', 'Content architecture'],
        accent: 'acid',
    },
    {
        number: '02',
        title: 'Software that fits',
        description:
            'Purpose-built platforms and portals that turn complicated work into calm, confident experiences for teams and customers.',
        details: ['Product strategy', 'Laravel platforms', 'Client portals', 'Workflow automation'],
        accent: 'violet',
    },
    {
        number: '03',
        title: 'Systems built to grow',
        description:
            'Durable foundations, thoughtful integrations, and measurable performance—so your next stage is an evolution, not another rebuild.',
        details: ['Architecture', 'API + integrations', 'Performance', 'Long-term partnership'],
        accent: 'coral',
    },
] as const;
</script>

<template>
    <section id="capabilities" class="capabilities section-shell" aria-labelledby="capabilities-title">
        <div class="section-heading">
            <p class="eyebrow">What we make</p>
            <h2 id="capabilities-title">One studio.<br />The whole digital picture.</h2>
            <p>
                Strategy, design, and engineering stay in the same room. The result is sharper thinking, fewer
                handoffs, and work that feels intentional all the way down.
            </p>
        </div>

        <div class="capability-list">
            <article
                v-for="capability in capabilities"
                :key="capability.number"
                class="capability"
                :class="`accent-${capability.accent}`"
            >
                <div class="capability-number">{{ capability.number }}</div>
                <div class="capability-main">
                    <h3>{{ capability.title }}</h3>
                    <p>{{ capability.description }}</p>
                </div>
                <ul class="capability-details" :aria-label="`${capability.title} services`">
                    <li v-for="detail in capability.details" :key="detail">{{ detail }}</li>
                </ul>
                <span class="capability-arrow" aria-hidden="true">↗</span>
            </article>
        </div>
    </section>
</template>
