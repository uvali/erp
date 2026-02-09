<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { MagnifyingGlassIcon, PlusIcon, ExclamationTriangleIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ resources: Object, categories: Array, filters: Object, stats: Object });

const search = ref(props.filters.search || '');
const category = ref(props.filters.category || '');
const status = ref(props.filters.status || '');

watch([search, category, status], () => {
    router.get(route('resources.index'), { search: search.value, category: category.value, status: status.value }, { preserveState: true, replace: true });
}, { debounce: 300 });

const statusLabels = { available: 'Disponibil', in_use: 'În folosință', maintenance: 'Mentenanță', retired: 'Retras' };
const statusColors = { available: 'bg-green-100 text-green-800', in_use: 'bg-blue-100 text-blue-800', maintenance: 'bg-yellow-100 text-yellow-800', retired: 'bg-gray-100 text-gray-800' };
</script>

<template>
    <Head title="Resurse" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Resurse</h2>
                <Link :href="route('resources.create')">
                    <PrimaryButton><PlusIcon class="h-4 w-4 mr-2" />Adaugă Resursă</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500">Total Resurse</p>
                    <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-sm text-gray-500">În Folosință</p>
                    <p class="text-2xl font-bold text-blue-600">{{ stats.in_use }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-4" :class="stats.low_stock > 0 ? 'border-2 border-orange-300' : ''">
                    <div class="flex items-center">
                        <ExclamationTriangleIcon v-if="stats.low_stock > 0" class="h-5 w-5 text-orange-500 mr-2" />
                        <p class="text-sm text-gray-500">Stoc Redus</p>
                    </div>
                    <p class="text-2xl font-bold" :class="stats.low_stock > 0 ? 'text-orange-600' : 'text-gray-900'">{{ stats.low_stock }}</p>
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
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="relative px-6 py-3"><span class="sr-only">Acțiuni</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="resource in resources.data" :key="resource.id" class="hover:bg-gray-50" :class="resource.quantity <= resource.min_quantity ? 'bg-orange-50' : ''">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ resource.name }}</div>
                                <div v-if="resource.code" class="text-sm text-gray-500">{{ resource.code }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ resource.category?.name || '-' }}</td>
                            <td class="px-6 py-4 text-sm" :class="resource.quantity <= resource.min_quantity ? 'text-orange-600 font-medium' : 'text-gray-900'">
                                {{ resource.quantity }} {{ resource.unit }}
                                <span v-if="resource.quantity <= resource.min_quantity" class="text-xs">(min: {{ resource.min_quantity }})</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ resource.location || '-' }}</td>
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
