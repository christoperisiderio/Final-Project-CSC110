<script setup lang="ts">
import { Head, router } from "@inertiajs/vue3";
import { Button } from "@/components/ui/button";
defineOptions({ layout: { breadcrumbs: [{ title: "Inbox", href: "/inbox" }] } });
defineProps<{
    messages: {
        id: number;
        name: string;
        email: string;
        subject: string;
        message: string;
        created_at: string;
        read_at: string | null;
    }[];
}>();
</script>
<template>
    <Head title="Inbox" />
    <main class="mx-auto w-full max-w-3xl p-6">
        <h1 class="mb-5 text-3xl font-semibold">Inbox</h1>
        <p v-if="!messages.length">No messages yet.</p>
        <article
            v-for="item in messages"
            :key="item.id"
            class="mb-4 rounded-xl border p-5 wrap-anywhere"
        >
            <h2 class="text-lg font-semibold">{{ item.subject }}</h2>
            <p class="text-sm text-muted-foreground">
                {{ item.name }} · {{ item.email }} ·
                {{ new Date(item.created_at).toLocaleString() }}
            </p>
            <p class="my-4 whitespace-pre-wrap">{{ item.message }}</p>
            <Button
                v-if="!item.read_at"
                @click="router.patch('/inbox/' + item.id, {}, { preserveScroll: true })"
                >Mark as read</Button
            >
            <span v-else class="text-sm text-muted-foreground">Read</span>
        </article>
    </main>
</template>
