<script setup lang="ts">
import { Head, Link } from "@inertiajs/vue3";
defineOptions({ layout: { breadcrumbs: [{ title: "Dashboard", href: "/dashboard" }] } });
</script>
<template>
    <Head title="Dashboard" />
    <main class="mx-auto w-full max-w-4xl p-6 md:p-12">
        <h1 class="mb-7 text-3xl font-semibold">Portfolio dashboard</h1>
        <div class="grid gap-6 sm:grid-cols-2">
            <Link
                v-for="item in [
                    {
                        title: 'Manage Projects',
                        path: '/projects',
                        cover: 'BG.png',
                        detail: 'Add, edit or remove published work.',
                    },
                    {
                        title: 'Inbox',
                        path: '/inbox',
                        cover: 'BG-2.png',
                        detail: 'Read messages from visitors.',
                    },
                ]"
                :key="item.path"
                :href="item.path"
                class="overflow-hidden rounded-xl border hover:bg-muted"
            >
                <img :src="'/images/' + item.cover" class="h-40 w-full object-cover" alt="" />
                <div class="p-5">
                    <h2 class="text-xl font-semibold">{{ item.title }}</h2>
                    <p class="mt-2 text-sm text-muted-foreground">{{ item.detail }}</p>
                </div>
            </Link>
        </div>
    </main>
</template>
