<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PostCard from '@/Components/PostCard.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: AuthenticatedLayout });

defineProps({
    post: Object,
});
</script>

<template>
    <Head :title="`Post by ${post.user.name}`" />

    <div class="max-w-2xl mx-auto py-6 px-4 sm:px-0">
        <Link href="/feed" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-4 text-sm font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Feed
        </Link>

        <PostCard :post="post" />
    </div>
</template>
