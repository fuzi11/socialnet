<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, usePage, Link } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';

defineOptions({ layout: AuthenticatedLayout });

const props = defineProps({
    conversations: Array,
    activeConversation: Object,
});

const currentUser = usePage().props.auth.user;
const messageForm = useForm({ body: '' });
const messagesContainer = ref(null);
let echoChannel = null;

function timeAgo(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);
    if (seconds < 60) return 'just now';
    const minutes = Math.floor(seconds / 60);
    if (minutes < 60) return `${minutes}m`;
    const hours = Math.floor(minutes / 60);
    if (hours < 24) return `${hours}h`;
    const days = Math.floor(hours / 24);
    return `${days}d`;
}

function getOtherUser(conversation) {
    return conversation.users.find(u => u.id !== currentUser.id) || conversation.users[0];
}

function selectConversation(conversation) {
    router.get(`/messages/${conversation.id}`, {}, { preserveState: true });
}

function sendMessage() {
    if (!messageForm.body || !props.activeConversation) return;
    messageForm.post(`/messages/${props.activeConversation.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            messageForm.reset();
            scrollToBottom();
        },
    });
}

function scrollToBottom() {
    nextTick(() => {
        if (messagesContainer.value) {
            messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
        }
    });
}

onMounted(() => {
    scrollToBottom();
    if (props.activeConversation && window.Echo) {
        echoChannel = window.Echo.private(`conversation.${props.activeConversation.id}`)
            .listen('MessageSent', () => {
                router.reload({ preserveScroll: true });
                scrollToBottom();
            });
    }
});

onUnmounted(() => {
    if (echoChannel) {
        echoChannel.stopListening('MessageSent');
    }
});
</script>

<template>
    <Head title="Messages" />

    <div class="max-w-6xl mx-auto py-6 px-4 sm:px-0">
        <div class="bg-white rounded-xl shadow overflow-hidden flex" style="height: calc(100vh - 8rem);">
            <!-- Conversations Sidebar -->
            <div class="w-full sm:w-80 border-r border-gray-200 flex flex-col" :class="{ 'hidden sm:flex': activeConversation }">
                <div class="p-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Messages</h2>
                </div>
                <div class="flex-1 overflow-y-auto">
                    <div
                        v-for="conversation in conversations"
                        :key="conversation.id"
                        @click="selectConversation(conversation)"
                        class="flex items-center space-x-3 p-4 hover:bg-gray-50 cursor-pointer transition-colors border-b border-gray-100"
                        :class="{ 'bg-blue-50': activeConversation && activeConversation.id === conversation.id }"
                    >
                        <img
                            :src="getOtherUser(conversation).avatar || '/images/default-avatar.png'"
                            :alt="getOtherUser(conversation).name"
                            class="w-12 h-12 rounded-full object-cover flex-shrink-0"
                        />
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-center">
                                <p class="font-semibold text-gray-900 truncate">{{ getOtherUser(conversation).name }}</p>
                                <span v-if="conversation.latest_message" class="text-xs text-gray-400">{{ timeAgo(conversation.latest_message.created_at) }}</span>
                            </div>
                            <p v-if="conversation.latest_message" class="text-sm text-gray-500 truncate">{{ conversation.latest_message.body }}</p>
                        </div>
                        <span v-if="conversation.unread_count" class="bg-blue-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center flex-shrink-0">
                            {{ conversation.unread_count }}
                        </span>
                    </div>
                    <div v-if="!conversations.length" class="p-8 text-center text-gray-500">
                        <p>No conversations yet.</p>
                    </div>
                </div>
            </div>

            <!-- Chat Panel -->
            <div class="flex-1 flex flex-col" :class="{ 'hidden sm:flex': !activeConversation }">
                <template v-if="activeConversation">
                    <!-- Chat Header -->
                    <div class="p-4 border-b border-gray-200 flex items-center space-x-3">
                        <button @click="router.get('/messages')" class="sm:hidden text-gray-500 mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <img
                            :src="getOtherUser(activeConversation).avatar || '/images/default-avatar.png'"
                            :alt="getOtherUser(activeConversation).name"
                            class="w-10 h-10 rounded-full object-cover"
                        />
                        <div>
                            <p class="font-semibold text-gray-900">{{ getOtherUser(activeConversation).name }}</p>
                            <p class="text-sm text-gray-500">@{{ getOtherUser(activeConversation).username }}</p>
                        </div>
                    </div>

                    <!-- Messages -->
                    <div ref="messagesContainer" class="flex-1 overflow-y-auto p-4 space-y-3">
                        <div
                            v-for="message in activeConversation.messages"
                            :key="message.id"
                            class="flex"
                            :class="message.user.id === currentUser.id ? 'justify-end' : 'justify-start'"
                        >
                            <div
                                class="max-w-xs sm:max-w-md px-4 py-2 rounded-2xl text-sm"
                                :class="message.user.id === currentUser.id
                                    ? 'bg-blue-600 text-white rounded-br-md'
                                    : 'bg-gray-100 text-gray-900 rounded-bl-md'"
                            >
                                <p>{{ message.body }}</p>
                                <p class="text-xs mt-1" :class="message.user.id === currentUser.id ? 'text-blue-200' : 'text-gray-400'">
                                    {{ timeAgo(message.created_at) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Message Input -->
                    <div class="p-4 border-t border-gray-200">
                        <form @submit.prevent="sendMessage" class="flex space-x-2">
                            <input
                                v-model="messageForm.body"
                                type="text"
                                placeholder="Type a message..."
                                class="flex-1 border border-gray-200 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                @keydown.enter.prevent="sendMessage"
                            />
                            <button
                                type="submit"
                                :disabled="!messageForm.body || messageForm.processing"
                                class="bg-blue-600 text-white px-4 py-2 rounded-full hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </template>

                <div v-else class="flex-1 flex items-center justify-center text-gray-400">
                    <div class="text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <p>Select a conversation to start messaging</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
