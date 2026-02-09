<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    sponsors: Object,
    supporterTypes: Array,
    filters: Object,
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const type = ref(props.filters.type || '');

watch([search, status, type], () => {
    router.get(route('sponsors.index'), {
        search: search.value,
        status: status.value,
        type: type.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, { debounce: 300 });

const statusLabels = {
    active: 'Activ',
    inactive: 'Inactiv',
    pending: 'În așteptare',
};

const statusColors = {
    active: 'bg-green-100 text-green-800',
    inactive: 'bg-gray-100 text-gray-800',
    pending: 'bg-yellow-100 text-yellow-800',
};
</script>

<template>
    <Head title="Sponsori" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sponsori și Susținători</h2>
                <Link :href="route('sponsors.create')">
                    <PrimaryButton>
                        <PlusIcon class="h-4 w-4 mr-2" />
                        Adaugă Sponsor
                    </PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <!-- Filters -->
            <div class="bg-white shadow rounded-lg mb-6 p-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="relative">
                        <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
                        <TextInput
                            v-model="search"
                            type="text"
                            placeholder="Caută sponsori..."
                            class="pl-10"
                        />
                    </div>
                    <select v-model="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate statusurile</option>
                        <option value="active">Activ</option>
                        <option value="inactive">Inactiv</option>
                        <option value="pending">În așteptare</option>
                    </select>
                    <select v-model="type" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate tipurile</option>
                        <option v-for="t in supporterTypes" :key="t.id" :value="t.id">{{ t.name }}</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Sponsor
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tip
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Contact
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">Acțiuni</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="sponsor in sponsors.data" :key="sponsor.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ sponsor.name }}</div>
                                        <div v-if="sponsor.company_name" class="text-sm text-gray-500">{{ sponsor.company_name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ sponsor.supporter_type?.name }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ sponsor.email || '-' }}</div>
                                <div class="text-sm text-gray-500">{{ sponsor.phone || '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="[statusColors[sponsor.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[sponsor.status] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <Link :href="route('sponsors.show', sponsor.id)" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    Vezi
                                </Link>
                                <Link :href="route('sponsors.edit', sponsor.id)" class="text-indigo-600 hover:text-indigo-900">
                                    Editează
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="sponsors.data.length === 0">
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                Nu există sponsori înregistrați.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination :links="sponsors.links" />
        </div>
    </AuthenticatedLayout>
</template>
