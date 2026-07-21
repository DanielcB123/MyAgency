<script setup lang="ts">
import { reactive, ref } from 'vue';

const props = defineProps<{
    endpoint: string;
}>();

type ContactField = 'name' | 'email' | 'subject' | 'message';
type ContactErrors = Partial<Record<ContactField, string>>;

const form = reactive({
    name: '',
    email: '',
    subject: '',
    message: '',
});

const errors = ref<ContactErrors>({});
const status = ref<'idle' | 'submitting' | 'success' | 'error'>('idle');

const csrfToken = (): string =>
    document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';

const submit = async (): Promise<void> => {
    status.value = 'submitting';
    errors.value = {};

    try {
        const response = await fetch(props.endpoint, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                name: form.name,
                email: form.email,
                subject: form.subject || null,
                message: form.message,
                preferred_contact: 'email',
            }),
        });

        if (response.status === 422) {
            const payload = (await response.json()) as {
                errors?: Partial<Record<ContactField, string[]>>;
            };

            errors.value = Object.fromEntries(
                Object.entries(payload.errors ?? {}).map(([field, messages]) => [field, messages?.[0] ?? 'Invalid value']),
            );
            status.value = 'error';
            return;
        }

        if (!response.ok) {
            throw new Error(`Contact request failed with status ${response.status}`);
        }

        Object.assign(form, {
            name: '',
            email: '',
            subject: '',
            message: '',
        });
        status.value = 'success';
    } catch {
        status.value = 'error';
    }
};
</script>

<template>
    <section id="contact" class="contact-section" aria-labelledby="contact-title">
        <div class="contact-orbit" aria-hidden="true">
            <span>Have a big idea?</span>
            <span>Have a big idea?</span>
            <span>Have a big idea?</span>
        </div>

        <div class="contact-layout section-shell">
            <div class="contact-copy">
                <p class="eyebrow">Your move</p>
                <h2 id="contact-title">Let’s build the thing they can’t ignore.</h2>
                <p>
                    Tell us what you’re trying to change—not just what you think you need built. We’ll come back with
                    thoughtful questions and a clear next step.
                </p>
                <div class="contact-meta">
                    <span>Now considering</span>
                    <strong>Ambitious new projects</strong>
                </div>
            </div>

            <form class="contact-form" novalidate @submit.prevent="submit">
                <div class="form-row">
                    <div class="field">
                        <label for="contact-name">Your name</label>
                        <input
                            id="contact-name"
                            v-model.trim="form.name"
                            name="name"
                            type="text"
                            autocomplete="name"
                            required
                            :aria-invalid="Boolean(errors.name)"
                            :aria-describedby="errors.name ? 'contact-name-error' : undefined"
                        />
                        <span v-if="errors.name" id="contact-name-error" class="field-error">{{ errors.name }}</span>
                    </div>
                    <div class="field">
                        <label for="contact-email">Email address</label>
                        <input
                            id="contact-email"
                            v-model.trim="form.email"
                            name="email"
                            type="email"
                            autocomplete="email"
                            required
                            :aria-invalid="Boolean(errors.email)"
                            :aria-describedby="errors.email ? 'contact-email-error' : undefined"
                        />
                        <span v-if="errors.email" id="contact-email-error" class="field-error">{{ errors.email }}</span>
                    </div>
                </div>

                <div class="field">
                    <label for="contact-subject">What are we making? <span>Optional</span></label>
                    <input
                        id="contact-subject"
                        v-model.trim="form.subject"
                        name="subject"
                        type="text"
                        :aria-invalid="Boolean(errors.subject)"
                        :aria-describedby="errors.subject ? 'contact-subject-error' : undefined"
                    />
                    <span v-if="errors.subject" id="contact-subject-error" class="field-error">{{
                        errors.subject
                    }}</span>
                </div>

                <div class="field field-message">
                    <label for="contact-message">What should we know?</label>
                    <textarea
                        id="contact-message"
                        v-model.trim="form.message"
                        name="message"
                        rows="5"
                        required
                        :aria-invalid="Boolean(errors.message)"
                        :aria-describedby="errors.message ? 'contact-message-error' : undefined"
                    ></textarea>
                    <span v-if="errors.message" id="contact-message-error" class="field-error">{{
                        errors.message
                    }}</span>
                </div>

                <div class="form-footer">
                    <p>By sending this, you agree that we can reply about your project. No lists. No noise.</p>
                    <button class="submit-button" type="submit" :disabled="status === 'submitting'">
                        <span>{{ status === 'submitting' ? 'Sending…' : 'Send the signal' }}</span>
                        <span aria-hidden="true">↗</span>
                    </button>
                </div>

                <p v-if="status === 'success'" class="form-status success" role="status">
                    Signal received. We’ll be in touch soon.
                </p>
                <p v-else-if="status === 'error' && Object.keys(errors).length === 0" class="form-status error" role="alert">
                    We couldn’t send that right now. Please try again or email us directly.
                </p>
            </form>
        </div>
    </section>
</template>
