<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PostComposer from '@/Components/PostComposer.vue';
import PostCard from '@/Components/PostCard.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AuthenticatedLayout });

defineProps({
    posts: Object,
});
</script>

<template>
    <Head title="Feed" />

    <div class="max-w-2xl mx-auto py-6 px-4 sm:px-0">
        <PostComposer />

        <div v-if="posts.data.length">
            <PostCard
                v-for="post in posts.data"
                :key="post.id"
                :post="post"
            />
        </div>
        <div v-else class="bg-white rounded-xl shadow p-8 text-center text-gray-500">
            <p class="text-lg">No posts yet</p>
            <p class="text-sm mt-1">Follow some people to see their posts here.</p>
        </div>
    </div>
</template>
