<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { PencilIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ team: Object, availableEmployees: Array });

const memberForm = useForm({ employee_id: '', role: '' });
const addMember = () => {
    memberForm.post(route('teams.add-member', props.team.id), { onSuccess: () => memberForm.reset() });
};
const removeMember = (employeeId) => {
    if (confirm('Elimini acest membru?')) router.delete(route('teams.remove-member', [props.team.id, employeeId]));
};
</script>

<template>
    <Head :title="team.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800">{{ team.name }}</h2>
                    <p v-if="team.leader" class="text-gray-500">Lider: {{ team.leader.first_name }} {{ team.leader.last_name }}</p>
                </div>
                <Link :href="route('teams.edit', team.id)">
                    <SecondaryButton><PencilIcon class="h-4 w-4 mr-2" />Editează</SecondaryButton>
                </Link>
            </div>
        </template>

        <div class="px-4 sm:px-0 space-y-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Membri</h3>
                <div class="space-y-3 mb-6">
                    <div v-for="member in team.active_members" :key="member.id" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-medium mr-3">
                                {{ member.first_name?.charAt(0) }}{{ member.last_name?.charAt(0) }}
                            </div>
                            <div>
                                <Link :href="route('employees.show', member.id)" class="font-medium text-gray-900 hover:text-indigo-600">
                                    {{ member.first_name }} {{ member.last_name }}
                                </Link>
                                <p class="text-sm text-gray-500">{{ member.position }}<span v-if="member.pivot?.role"> · {{ member.pivot.role }}</span></p>
                            </div>
                        </div>
                        <button @click="removeMember(member.id)" class="text-red-600 hover:text-red-800 text-sm">Elimină</button>
                    </div>
                    <p v-if="!team.active_members?.length" class="text-gray-500 text-center py-4">Nu există membri.</p>
                </div>
                <div v-if="availableEmployees.length" class="border-t pt-4">
                    <h4 class="font-medium text-gray-700 mb-3">Adaugă Membru</h4>
                    <form @submit.prevent="addMember" class="flex gap-3">
                        <select v-model="memberForm.employee_id" class="flex-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Selectează angajat</option>
                            <option v-for="emp in availableEmployees" :key="emp.id" :value="emp.id">{{ emp.first_name }} {{ emp.last_name }}</option>
                        </select>
                        <input v-model="memberForm.role" type="text" placeholder="Rol (opțional)" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
                        <PrimaryButton :disabled="!memberForm.employee_id">Adaugă</PrimaryButton>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
