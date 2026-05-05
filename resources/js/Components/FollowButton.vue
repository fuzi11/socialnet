<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    userId: Number,
    isFollowed: Boolean,
});

const loading = ref(false);

function toggle() {
    loading.value = true;
    router.post(`/users/${props.userId}/follow`, {}, {
        preserveScroll: true,
        onFinish: () => {
            loading.value = false;
        },
    });
}
</script>

<template>
    <button
        @click="toggle"
        :disabled="loading"
        :class="[
            'px-4 py-2 rounded-full text-sm font-semibold transition-colors duration-200',
            isFollowed
                ? 'bg-gray-200 text-gray-700 hover:bg-red-100 hover:text-red-600'
                : 'bg-blue-600 text-white hover:bg-blue-700',
        ]"
    >
        <span v-if="loading">...</span>
        <span v-else-if="isFollowed">Following</span>
        <span v-else>Follow</span>
    </button>
</template>
