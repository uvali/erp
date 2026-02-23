<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ employees: Object, teams: Array, filters: Object });

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const type = ref(props.filters.type || '');

watch([search, status, type], () => {
    router.get(route('employees.index'), { search: search.value, status: status.value, type: type.value }, { preserveState: true, replace: true });
}, { debounce: 300 });

const typeLabels = { employee: 'Angajat', volunteer: 'Voluntar', contractor: 'Contractor' };
const statusLabels = { active: 'Activ', inactive: 'Inactiv', on_leave: 'Concediu' };
const statusColors = { active: 'bg-green-100 text-green-800', inactive: 'bg-gray-100 text-gray-800', on_leave: 'bg-yellow-100 text-yellow-800' };
</script>

<template>
    <Head title="Angajați" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Angajați și Voluntari</h2>
                <div class="flex gap-2">
<Link :href="route('teams.index')"><SecondaryButton>Echipe</SecondaryButton></Link>
                    <Link :href="route('employees.create')">
                        <PrimaryButton><PlusIcon class="h-4 w-4 mr-2" />Adaugă</PrimaryButton>
                    </Link>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg mb-6 p-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="relative">
                        <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
                        <TextInput v-model="search" type="text" placeholder="Caută..." class="pl-10" />
                    </div>
                    <select v-model="type" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate tipurile</option>
                        <option value="employee">Angajat</option>
                        <option value="volunteer">Voluntar</option>
                        <option value="contractor">Contractor</option>
                    </select>
                    <select v-model="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Toate statusurile</option>
                        <option value="active">Activ</option>
                        <option value="inactive">Inactiv</option>
                        <option value="on_leave">Concediu</option>
                    </select>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nume</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Poziție</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Echipă</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tip</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="relative px-6 py-3"><span class="sr-only">Acțiuni</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="employee in employees.data" :key="employee.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-medium">
                                        {{ employee.first_name?.charAt(0) }}{{ employee.last_name?.charAt(0) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ employee.first_name }} {{ employee.last_name }}</div>
                                        <div class="text-sm text-gray-500">{{ employee.email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ employee.position }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ employee.primary_team?.name || '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ typeLabels[employee.type] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="[statusColors[employee.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[employee.status] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <Link :href="route('employees.show', employee.id)" class="text-indigo-600 hover:text-indigo-900 mr-3">Vezi</Link>
                                <Link :href="route('employees.edit', employee.id)" class="text-indigo-600 hover:text-indigo-900">Editează</Link>
                            </td>
                        </tr>
                        <tr v-if="employees.data.length === 0">
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Nu există angajați.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <Pagination :links="employees.links" />
        </div>
    </AuthenticatedLayout>
</template>

<script>
import SecondaryButton from '@/Components/SecondaryButton.vue';
export default { components: { SecondaryButton } };
</script>
