<script setup>
import { ref } from 'vue';
import { router, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    post: Object,
});

const showComments = ref(false);
const showFullImage = ref(false);

const commentForm = useForm({
    body: '',
});

function timeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);

    if (seconds < 60) return 'just now';
    const minutes = Math.floor(seconds / 60);
    if (minutes < 60) return `${minutes}m ago`;
    const hours = Math.floor(minutes / 60);
    if (hours < 24) return `${hours}h ago`;
    const days = Math.floor(hours / 24);
    if (days < 7) return `${days}d ago`;
    const weeks = Math.floor(days / 7);
    if (weeks < 4) return `${weeks}w ago`;
    return date.toLocaleDateString();
}

function toggleLike() {
    router.post(`/likes/post/${props.post.id}`, {}, {
        preserveScroll: true,
    });
}

function submitComment() {
    commentForm.post(`/posts/${props.post.id}/comments`, {
        preserveScroll: true,
        onSuccess: () => {
            commentForm.reset();
        },
    });
}
</script>

<template>
    <div class="bg-white rounded-xl shadow mb-4 overflow-hidden">
        <!-- Post Header -->
        <div class="p-4 flex items-center space-x-3">
            <Link :href="`/users/${post.user.username}`">
                <img
                    :src="post.user.avatar || '/images/default-avatar.png'"
                    :alt="post.user.name"
                    class="w-10 h-10 rounded-full object-cover"
                />
            </Link>
            <div class="flex-1">
                <Link :href="`/users/${post.user.username}`" class="font-semibold text-gray-900 hover:underline">
                    {{ post.user.name }}
                </Link>
                <div class="text-sm text-gray-500">
                    @{{ post.user.username }} &middot; {{ timeAgo(post.created_at) }}
                </div>
            </div>
        </div>

        <!-- Post Body -->
        <div class="px-4 pb-3">
            <p class="text-gray-800 whitespace-pre-wrap">{{ post.body }}</p>
        </div>

        <!-- Post Image -->
        <div v-if="post.image" class="relative">
            <img
                :src="post.image"
                alt="Post image"
                class="w-full max-h-96 object-cover cursor-pointer"
                @click="showFullImage = true"
            />
        </div>

        <!-- Actions -->
        <div class="px-4 py-3 flex items-center space-x-6 border-t border-gray-100">
            <button
                @click="toggleLike"
                class="flex items-center space-x-1 transition-colors"
                :class="post.is_liked ? 'text-red-500' : 'text-gray-500 hover:text-red-500'"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" :fill="post.is_liked ? 'currentColor' : 'none'" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <span class="text-sm font-medium">{{ post.likes_count }}</span>
            </button>

            <button
                @click="showComments = !showComments"
                class="flex items-center space-x-1 text-gray-500 hover:text-blue-600 transition-colors"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                <span class="text-sm font-medium">{{ post.comments_count }}</span>
            </button>
        </div>

        <!-- Comments Section -->
        <div v-if="showComments" class="border-t border-gray-100 px-4 py-3">
            <!-- Comment List -->
            <div v-if="post.comments && post.comments.length" class="space-y-3 mb-3 max-h-64 overflow-y-auto">
                <div v-for="comment in post.comments" :key="comment.id" class="flex space-x-2">
                    <Link :href="`/users/${comment.user.username}`">
                        <img
                            :src="comment.user.avatar || '/images/default-avatar.png'"
                            :alt="comment.user.name"
                            class="w-8 h-8 rounded-full object-cover flex-shrink-0"
                        />
                    </Link>
                    <div class="bg-gray-100 rounded-lg px-3 py-2 flex-1">
                        <Link :href="`/users/${comment.user.username}`" class="text-sm font-semibold text-gray-900 hover:underline">
                            {{ comment.user.name }}
                        </Link>
                        <p class="text-sm text-gray-700">{{ comment.body }}</p>
                        <span class="text-xs text-gray-400">{{ timeAgo(comment.created_at) }}</span>
                    </div>
                </div>
            </div>

            <!-- Comment Form -->
            <form @submit.prevent="submitComment" class="flex space-x-2">
                <input
                    v-model="commentForm.body"
                    type="text"
                    placeholder="Write a comment..."
                    class="flex-1 border border-gray-200 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
                <button
                    type="submit"
                    :disabled="!commentForm.body || commentForm.processing"
                    class="bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                >
                    Send
                </button>
            </form>
        </div>
    </div>

    <!-- Full Image Modal -->
    <Teleport to="body">
        <div v-if="showFullImage" class="fixed inset-0 z-50 bg-black bg-opacity-80 flex items-center justify-center p-4" @click="showFullImage = false">
            <img :src="post.image" alt="Post image" class="max-w-full max-h-full object-contain rounded-lg" />
        </div>
    </Teleport>
</template>