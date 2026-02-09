<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { PencilIcon, TrashIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ employee: Object });

const formatDate = (date) => date ? new Date(date).toLocaleDateString('ro-RO') : '-';
const deleteEmployee = () => {
    if (confirm('Ești sigur?')) router.delete(route('employees.destroy', props.employee.id));
};

const typeLabels = { employee: 'Angajat', volunteer: 'Voluntar', contractor: 'Contractor' };
const statusLabels = { active: 'Activ', inactive: 'Inactiv', on_leave: 'Concediu' };
const statusColors = { active: 'bg-green-100 text-green-800', inactive: 'bg-gray-100 text-gray-800', on_leave: 'bg-yellow-100 text-yellow-800' };
</script>

<template>
    <Head :title="`${employee.first_name} ${employee.last_name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="h-16 w-16 rounded-full bg-indigo-600 flex items-center justify-center text-white text-xl font-medium mr-4">
                        {{ employee.first_name?.charAt(0) }}{{ employee.last_name?.charAt(0) }}
                    </div>
                    <div>
                        <h2 class="font-semibold text-xl text-gray-800">{{ employee.first_name }} {{ employee.last_name }}</h2>
                        <p class="text-gray-500">{{ employee.position }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Link :href="route('employees.edit', employee.id)">
                        <SecondaryButton><PencilIcon class="h-4 w-4 mr-2" />Editează</SecondaryButton>
                    </Link>
                    <DangerButton @click="deleteEmployee"><TrashIcon class="h-4 w-4 mr-2" />Șterge</DangerButton>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informații Personale</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ employee.email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Telefon</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ employee.phone || '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tip</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ typeLabels[employee.type] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1"><span :class="[statusColors[employee.status], 'px-2 py-1 text-xs font-semibold rounded-full']">{{ statusLabels[employee.status] }}</span></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Echipă</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ employee.primary_team?.name || '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Data Angajării</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ formatDate(employee.hire_date) }}</dd>
                    </div>
                </dl>
            </div>

            <div v-if="employee.teams?.length" class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Echipe</h3>
                <div class="space-y-2">
                    <Link v-for="team in employee.teams" :key="team.id" :href="route('teams.show', team.id)" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                        <span class="font-medium">{{ team.name }}</span>
                        <span v-if="team.pivot?.role" class="text-gray-500 ml-2">- {{ team.pivot.role }}</span>
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
