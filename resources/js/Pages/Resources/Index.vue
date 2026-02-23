<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { MagnifyingGlassIcon, PlusIcon, TagIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ resources: Object, categories: Array, filters: Object, stats: Object });

const search = ref(props.filters.search || '');
const category = ref(props.filters.category || '');
const status = ref(props.filters.status || '');

watch([search, category, status], () => {
    router.get(route('resources.index'), { search: search.value, category: category.value, status: status.value }, { preserveState: true, replace: true });
}, { debounce: 300 });

const statusLabels = { available: 'Disponibil', in_use: 'În folosință', maintenance: 'Mentenanță', retired: 'Retras' };
const statusColors = { available: 'bg-green-100 text-green-800', in_use: 'bg-blue-100 text-blue-800', maintenance: 'bg-yellow-100 text-yellow-800', retired: 'bg-gray-100 text-gray-800' };
const conditionLabels = { new: 'Nou', good: 'Bun', fair: 'Acceptabil', poor: 'Uzat' };
const conditionColors = { new: 'bg-green-100 text-green-800', good: 'bg-blue-100 text-blue-800', fair: 'bg-yellow-100 text-yellow-800', poor: 'bg-red-100 text-red-800' };

const truncateText = (text, maxLength = 30) => {
    if (!text) return '-';
    return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
};
</script>

<template>
    <Head title="Resurse" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Resurse</h2>
                <div class="flex gap-2">
                    <Link :href="route('resources.categories')">
                        <SecondaryButton><TagIcon class="h-4 w-4 mr-2" />Categorii</SecondaryButton>
                    </Link>
                    <Link :href="route('resources.create')">
                        <PrimaryButton><PlusIcon class="h-4 w-4 mr-2" />Adaugă Resursă</PrimaryButton>
                    </Link>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500">Total Resurse</p>
                    <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500">În Folosință</p>
                    <p class="text-2xl font-bold text-blue-600">{{ stats.in_use }}</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white shadow rounded-lg mb-6 p-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="relative">
                        <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
                        <TextInput v-model="search" type="text" placeholder="Caută..." class="pl-10" />
                    </div>
                    <select v-model="category" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate categoriile</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                    </select>
                    <select v-model="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate statusurile</option>
                        <option value="available">Disponibil</option>
                        <option value="in_use">În folosință</option>
                        <option value="maintenance">Mentenanță</option>
                        <option value="retired">Retras</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Resursă</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categorie</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cantitate</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Locație</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stare</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="relative px-6 py-3"><span class="sr-only">Acțiuni</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="resource in resources.data" :key="resource.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900 cursor-help" :title="resource.name">
                                    {{ truncateText(resource.name, 30) }}
                                </div>
                                <div v-if="resource.code" class="text-sm text-gray-500">{{ resource.code }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ resource.category?.name || '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ resource.quantity }} {{ resource.unit }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ resource.location || '-' }}</td>
                            <td class="px-6 py-4">
                                <span :class="[conditionColors[resource.condition], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ conditionLabels[resource.condition] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="[statusColors[resource.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[resource.status] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <Link :href="route('resources.show', resource.id)" class="text-indigo-600 hover:text-indigo-900 mr-3">Vezi</Link>
                                <Link :href="route('resources.edit', resource.id)" class="text-indigo-600 hover:text-indigo-900">Editează</Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <Pagination :links="resources.links" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
