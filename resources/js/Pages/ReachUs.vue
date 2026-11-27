<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const messageSent = ref(false);

function submitMessage() {
    messageSent.value = true;
}
</script>

<template>
    <Head title="Reach us" />

    <div class="min-h-screen bg-slate-50 text-slate-900">
        <header class="border-b border-slate-200 bg-white">
            <nav
                aria-label="Main navigation"
                class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-8"
            >
                <Link href="/" class="text-lg font-bold tracking-tight text-slate-900">
                    PF302
                </Link>
                <div class="flex items-center gap-6 text-sm font-medium">
                    <Link href="/" class="text-slate-600 transition hover:text-slate-900">
                        Home
                    </Link>
                    <span aria-current="page" class="text-emerald-700">Reach us</span>
                </div>
            </nav>
        </header>

        <main class="mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-700">
                    We'd love to hear from you
                </p>
                <h1 class="mt-4 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                    Reach us
                </h1>
                <p class="mt-5 text-lg leading-8 text-slate-600">
                    Have a question, some feedback, or an idea to share? Send us a message
                    and tell us how we can help.
                </p>
            </div>

            <div class="mx-auto mt-12 grid max-w-5xl gap-8 lg:grid-cols-[0.8fr_1.2fr]">
                <aside class="rounded-2xl bg-slate-900 p-8 text-white sm:p-10">
                    <p class="text-sm font-semibold uppercase tracking-[0.16em] text-emerald-300">
                        Get in touch
                    </p>
                    <h2 class="mt-4 text-2xl font-semibold tracking-tight">
                        Let's start a conversation.
                    </h2>
                    <p class="mt-4 leading-7 text-slate-300">
                        Share a little about what you're looking for. We'll be glad to
                        hear from you.
                    </p>
                    <div class="mt-10 border-t border-white/15 pt-6">
                        <p class="text-sm leading-6 text-slate-300">
                            Fill out the form and include the best way to reach you.
                        </p>
                    </div>
                    <div class="mt-10 flex items-center gap-3 text-sm text-slate-300">
                        <svg
                            aria-hidden="true"
                            class="h-5 w-5 text-emerald-300"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"
                            />
                        </svg>
                        Your message goes straight to our team.
                    </div>
                </aside>

                <section class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm sm:p-10">
                    <h2 class="text-xl font-semibold text-slate-900">Send us a message</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Complete the fields below and we'll be in touch.
                    </p>

                    <form class="mt-8 space-y-6" @submit.prevent="submitMessage">
                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-700">
                                    Your name
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    autocomplete="name"
                                    required
                                    class="mt-2 block w-full rounded-lg border-slate-300 px-4 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:ring-emerald-600"
                                    placeholder="Jane Smith"
                                />
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700">
                                    Email address
                                </label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    autocomplete="email"
                                    required
                                    class="mt-2 block w-full rounded-lg border-slate-300 px-4 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:ring-emerald-600"
                                    placeholder="jane@example.com"
                                />
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-slate-700">
                                Subject
                            </label>
                            <input
                                id="subject"
                                name="subject"
                                type="text"
                                required
                                class="mt-2 block w-full rounded-lg border-slate-300 px-4 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:ring-emerald-600"
                                placeholder="What would you like to talk about?"
                            />
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-slate-700">
                                Message
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                required
                                class="mt-2 block w-full resize-y rounded-lg border-slate-300 px-4 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:ring-emerald-600"
                                placeholder="Tell us a little more..."
                            ></textarea>
                        </div>

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-emerald-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
                            >
                                Send message
                                <svg
                                    aria-hidden="true"
                                    class="ml-2 h-4 w-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                                </svg>
                            </button>
                            <p v-if="messageSent" role="status" class="text-sm text-emerald-700">
                                Thanks for reaching out. Your message has been noted.
                            </p>
                            <p v-else class="text-xs leading-5 text-slate-500">
                                We only use your details to respond to your message.
                            </p>
                        </div>
                    </form>
                </section>
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-6 py-6 text-center text-sm text-slate-500 lg:px-8">
                Thank you for stopping by.
            </div>
        </footer>
    </div>
</template>
