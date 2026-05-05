<script setup>
import { ref } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const page = usePage();
const user = page.props.auth.user;

function isActive(path) {
    return window.location.pathname.startsWith(path);
}
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100">
            <nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-40">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between items-center">
                        <!-- Left: Logo -->
                        <div class="flex items-center">
                            <Link href="/feed" class="text-xl font-bold text-blue-600 hover:text-blue-700 transition-colors">
                                SocialNet
                            </Link>
                        </div>

                        <!-- Center: Navigation Links (Desktop) -->
                        <div class="hidden sm:flex items-center space-x-1">
                            <Link
                                href="/feed"
                                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                                :class="isActive('/feed') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                            >
                                <div class="flex items-center space-x-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <span>Feed</span>
                                </div>
                            </Link>
                            <Link
                                href="/messages"
                                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                                :class="isActive('/messages') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                            >
                                <div class="flex items-center space-x-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <span>Messages</span>
                                </div>
                            </Link>
                            <Link
                                href="/search"
                                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                                :class="isActive('/search') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                            >
                                <div class="flex items-center space-x-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <span>Search</span>
                                </div>
                            </Link>
                        </div>

                        <!-- Right: User Dropdown (Desktop) -->
                        <div class="hidden sm:flex items-center">
                            <div class="relative">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <button class="flex items-center space-x-2 rounded-full p-1 hover:bg-gray-100 transition-colors focus:outline-none">
                                            <img
                                                :src="user.avatar || '/images/default-avatar.png'"
                                                :alt="user.name"
                                                class="w-8 h-8 rounded-full object-cover"
                                            />
                                            <span class="text-sm font-medium text-gray-700">{{ user.name }}</span>
                                            <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </template>

                                    <template #content>
                                        <DropdownLink :href="`/users/${user.username}`">
                                            Profile
                                        </DropdownLink>
                                        <DropdownLink :href="route('profile.edit')">
                                            Settings
                                        </DropdownLink>
                                        <DropdownLink :href="route('logout')" method="post" as="button">
                                            Log Out
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <!-- Hamburger (Mobile) -->
                        <div class="-me-2 flex items-center sm:hidden">
                            <button
                                @click="showingNavigationDropdown = !showingNavigationDropdown"
                                class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-500 focus:outline-none"
                            >
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path
                                        :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Mobile Navigation Menu -->
                <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="sm:hidden border-t border-gray-200">
                    <div class="space-y-1 pb-3 pt-2 px-4">
                        <Link href="/feed" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Feed</Link>
                        <Link href="/messages" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Messages</Link>
                        <Link href="/search" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Search</Link>
                    </div>
                    <div class="border-t border-gray-200 pb-3 pt-4 px-4">
                        <div class="flex items-center space-x-3 mb-3">
                            <img :src="user.avatar || '/images/default-avatar.png'" :alt="user.name" class="w-10 h-10 rounded-full object-cover" />
                            <div>
                                <div class="text-base font-medium text-gray-800">{{ user.name }}</div>
                                <div class="text-sm text-gray-500">{{ $page.props.auth.user.email }}</div>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <Link :href="`/users/${user.username}`" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Profile</Link>
                            <Link :href="route('profile.edit')" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Settings</Link>
                            <Link :href="route('logout')" method="post" as="button" class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Log Out</Link>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main>
                <slot />
            </main>
        </div>
    </div>
</template>
