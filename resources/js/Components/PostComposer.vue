<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    body: '',
    image: null,
});

const imagePreview = ref(null);

function handleImageChange(e) {
    const file = e.target.files[0];
    if (file) {
        form.image = file;
        const reader = new FileReader();
        reader.onload = (ev) => {
            imagePreview.value = ev.target.result;
        };
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    form.image = null;
    imagePreview.value = null;
}

function submit() {
    form.post('/posts', {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            form.reset();
            imagePreview.value = null;
        },
    });
}
</script>

<template>
    <div class="bg-white rounded-xl shadow p-4 mb-6">
        <form @submit.prevent="submit">
            <textarea
                v-model="form.body"
                placeholder="What's on your mind?"
                rows="3"
                class="w-full border border-gray-200 rounded-lg p-3 resize-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            ></textarea>

            <div v-if="form.errors.body" class="text-red-500 text-sm mt-1">{{ form.errors.body }}</div>

            <div v-if="imagePreview" class="mt-3 relative inline-block">
                <img :src="imagePreview" class="max-h-48 rounded-lg" alt="Upload preview" />
                <button
                    type="button"
                    @click="removeImage"
                    class="absolute top-1 right-1 bg-gray-800 bg-opacity-60 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm hover:bg-opacity-80"
                >
                    &times;
                </button>
            </div>

            <div class="flex items-center justify-between mt-3">
                <label class="cursor-pointer text-gray-500 hover:text-blue-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <input type="file" accept="image/*" class="hidden" @change="handleImageChange" />
                </label>

                <button
                    type="submit"
                    :disabled="form.processing || (!form.body && !form.image)"
                    class="bg-blue-600 text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                >
                    Post
                </button>
            </div>
        </form>
    </div>
</template>
