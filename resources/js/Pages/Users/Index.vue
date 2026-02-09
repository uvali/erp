<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { PencilIcon, TrashIcon, PlusIcon, MagnifyingGlassIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    users: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');
const role = ref(props.filters.role || '');

watch([search, role], ([searchVal, roleVal]) => {
    router.get(route('users.index'), {
        search: searchVal || undefined,
        role: roleVal || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
});

const deleteUser = (user) => {
    if (confirm(`Ești sigur că vrei să ștergi utilizatorul "${user.name}"?`)) {
        router.delete(route('users.destroy', user.id));
    }
};

const roleLabels = {
    admin: 'Administrator',
    manager: 'Manager',
    member: 'Membru',
};

const roleColors = {
    admin: 'bg-red-100 text-red-800',
    manager: 'bg-blue-100 text-blue-800',
    member: 'bg-gray-100 text-gray-800',
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('ro-RO');
};
</script>

<template>
    <Head title="Utilizatori" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Utilizatori</h2>
                <Link :href="route('users.create')">
                    <PrimaryButton>
                        <PlusIcon class="h-4 w-4 mr-2" />
                        Adaugă Utilizator
                    </PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <!-- Filters -->
            <div class="bg-white shadow rounded-lg p-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="relative">
                        <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
                        <TextInput
                            v-model="search"
                            type="text"
                            placeholder="Caută după nume sau email..."
                            class="pl-10 w-full"
                        />
                    </div>
                    <div>
                        <select v-model="role" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Toate rolurile</option>
                            <option value="admin">Administrator</option>
                            <option value="manager">Manager</option>
                            <option value="member">Membru</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nume</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Creat</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ user.email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="[roleColors[user.role], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ roleLabels[user.role] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ formatDate(user.created_at) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <Link :href="route('users.edit', user.id)" class="text-indigo-600 hover:text-indigo-900">
                                        <PencilIcon class="h-5 w-5" />
                                    </Link>
                                    <button @click="deleteUser(user)" class="text-red-600 hover:text-red-900">
                                        <TrashIcon class="h-5 w-5" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="users.data.length === 0">
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Nu există utilizatori.
                            </td>
                        </tr>
                    </tbody>
                </table>

                <Pagination :links="users.links" class="p-4 border-t" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
