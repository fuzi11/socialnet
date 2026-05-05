<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PostCard from '@/Components/PostCard.vue';
import FollowButton from '@/Components/FollowButton.vue';
import { Head, usePage } from '@inertiajs/vue3';

defineOptions({ layout: AuthenticatedLayout });

const props = defineProps({
    user: Object,
});

const currentUser = usePage().props.auth.user;
const isOwnProfile = currentUser.id === props.user.id;
</script>

<template>
    <Head :title="user.name" />

    <div class="max-w-4xl mx-auto py-6 px-4 sm:px-0">
        <!-- Cover Photo -->
        <div class="relative rounded-xl overflow-hidden shadow">
            <div class="h-48 sm:h-64 bg-gradient-to-r from-blue-500 to-blue-700">
                <img
                    v-if="user.cover_photo"
                    :src="user.cover_photo"
                    alt="Cover photo"
                    class="w-full h-full object-cover"
                />
            </div>

            <!-- Avatar -->
            <div class="absolute -bottom-16 left-6">
                <img
                    :src="user.avatar || '/images/default-avatar.png'"
                    :alt="user.name"
                    class="w-32 h-32 rounded-full border-4 border-white object-cover shadow-lg"
                />
            </div>
        </div>

        <!-- Profile Info -->
        <div class="bg-white rounded-b-xl shadow px-6 pt-20 pb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ user.name }}</h1>
                    <p class="text-gray-500">@{{ user.username }}</p>
                    <p v-if="user.bio" class="mt-2 text-gray-700">{{ user.bio }}</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <FollowButton
                        v-if="!isOwnProfile"
                        :user-id="user.id"
                        :is-followed="user.is_followed"
                    />
                </div>
            </div>

            <div class="flex space-x-6 mt-4 text-sm">
                <div>
                    <span class="font-bold text-gray-900">{{ user.followers_count }}</span>
                    <span class="text-gray-500 ml-1">Followers</span>
                </div>
                <div>
                    <span class="font-bold text-gray-900">{{ user.following_count }}</span>
                    <span class="text-gray-500 ml-1">Following</span>
                </div>
            </div>
        </div>

        <!-- User Posts -->
        <div class="mt-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Posts</h2>
            <div v-if="user.posts && user.posts.data && user.posts.data.length">
                <PostCard
                    v-for="post in user.posts.data"
                    :key="post.id"
                    :post="post"
                />
            </div>
            <div v-else class="bg-white rounded-xl shadow p-8 text-center text-gray-500">
                <p>No posts yet.</p>
            </div>
        </div>
    </div>
</template>