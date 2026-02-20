<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import Modal from '@/Components/Modal.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { PlusIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    categories: Array,
});

const showModal = ref(false);
const editingCategory = ref(null);

const form = useForm({
    name: '',
    color: '#6B7280',
    description: '',
    is_active: true,
});

const openCreateModal = () => {
    editingCategory.value = null;
    form.reset();
    form.is_active = true;
    form.color = '#6B7280';
    showModal.value = true;
};

const openEditModal = (category) => {
    editingCategory.value = category;
    form.name = category.name;
    form.color = category.color || '#6B7280';
    form.description = category.description || '';
    form.is_active = category.is_active;
    showModal.value = true;
};

const submit = () => {
    if (editingCategory.value) {
        form.put(route('tasks.categories.update', editingCategory.value.id), {
            onSuccess: () => {
                showModal.value = false;
                form.reset();
            },
        });
    } else {
        form.post(route('tasks.categories.store'), {
            onSuccess: () => {
                showModal.value = false;
                form.reset();
            },
        });
    }
};

const deleteCategory = (category) => {
    if (confirm(`Sigur dori\u021bi s\u0103 \u0219terge\u021bi categoria "${category.name}"?`)) {
        router.delete(route('tasks.categories.destroy', category.id));
    }
};
</script>

<template>
    <Head title="Categorii Sarcini" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categorii Sarcini</h2>
                <div class="flex gap-2">
                    <Link :href="route('tasks.index')">
                        <SecondaryButton>Sarcini</SecondaryButton>
                    </Link>
                    <PrimaryButton @click="openCreateModal">
                        <PlusIcon class="h-4 w-4 mr-2" />Adaug\u0103 Categorie
                    </PrimaryButton>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Culoare</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nume</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sarcini</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="relative px-6 py-3"><span class="sr-only">Ac\u021biuni</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="category in categories" :key="category.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-6 h-6 rounded-full" :style="{ backgroundColor: category.color }"></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ category.name }}</div>
                                <div v-if="category.description" class="text-sm text-gray-500">{{ category.description }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ category.slug }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ category.tasks_count }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="[category.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800', 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ category.is_active ? 'Activ\u0103' : 'Inactiv\u0103' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button @click="openEditModal(category)" class="text-indigo-600 hover:text-indigo-900 mr-3">Editeaz\u0103</button>
                                <button @click="deleteCategory(category)" class="text-red-600 hover:text-red-900">
                                    \u0218terge
                                </button>
                            </td>
                        </tr>
                        <tr v-if="categories.length === 0">
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Nu exist\u0103 categorii.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Modal :show="showModal" @close="showModal = false">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">
                    {{ editingCategory ? 'Editeaz\u0103 Categorie' : 'Categorie Nou\u0103' }}
                </h3>
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <InputLabel for="name" value="Nume *" />
                        <TextInput
                            id="name"
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="color" value="Culoare" />
                        <div class="flex items-center gap-3 mt-1">
                            <input
                                id="color"
                                v-model="form.color"
                                type="color"
                                class="h-10 w-14 rounded border-gray-300 cursor-pointer"
                            />
                            <TextInput
                                v-model="form.color"
                                type="text"
                                class="block w-full"
                                placeholder="#6B7280"
                            />
                        </div>
                        <InputError :message="form.errors.color" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="description" value="Descriere" />
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="2"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        ></textarea>
                        <InputError :message="form.errors.description" class="mt-2" />
                    </div>

                    <div class="flex items-center">
                        <input
                            id="is_active"
                            v-model="form.is_active"
                            type="checkbox"
                            class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                        />
                        <InputLabel for="is_active" value="Activ\u0103" class="ml-2" />
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <SecondaryButton type="button" @click="showModal = false">Anuleaz\u0103</SecondaryButton>
                        <PrimaryButton type="submit" :disabled="form.processing">
                            {{ editingCategory ? 'Actualizeaz\u0103' : 'Salveaz\u0103' }}
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>