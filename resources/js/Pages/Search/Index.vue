<script setup>
import { ref, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, Link } from '@inertiajs/vue3';

defineOptions({ layout: AuthenticatedLayout });

const props = defineProps({
    users: Array,
    query: String,
});

const search = ref(props.query || '');
let debounceTimer = null;

watch(search, (value) => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        router.get('/search', { query: value }, {
            preserveState: true,
            preserveScroll: true,
        });
    }, 300);
});
</script>

<template>
    <Head title="Search" />

    <div class="max-w-2xl mx-auto py-6 px-4 sm:px-0">
        <div class="bg-white rounded-xl shadow p-4 mb-6">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search people..."
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
            </div>
        </div>

        <div v-if="users && users.length" class="bg-white rounded-xl shadow divide-y divide-gray-100">
            <Link
                v-for="user in users"
                :key="user.id"
                :href="`/users/${user.username}`"
                class="flex items-center space-x-3 p-4 hover:bg-gray-50 transition-colors"
            >
                <img
                    :src="user.avatar || '/images/default-avatar.png'"
                    :alt="user.name"
                    class="w-12 h-12 rounded-full object-cover"
                />
                <div>
                    <p class="font-semibold text-gray-900">{{ user.name }}</p>
                    <p class="text-sm text-gray-500">@{{ user.username }}</p>
                </div>
            </Link>
        </div>

        <div v-else-if="search && (!users || !users.length)" class="bg-white rounded-xl shadow p-8 text-center text-gray-500">
            <p>No users found for "{{ search }}"</p>
        </div>
    </div>
</template>
