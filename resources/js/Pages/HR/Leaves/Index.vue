<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import Modal from '@/Components/Modal.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { PlusIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    leaves: Object,
    pendingLeaves: Array,
});

const showCreateModal = ref(false);

const form = useForm({
    employee_id: '',
    type: 'vacation',
    start_date: '',
    end_date: '',
    reason: '',
    notes: '',
});

const submit = () => {
    form.post(route('hr.leaves.store'), {
        onSuccess: () => {
            showCreateModal.value = false;
            form.reset();
        },
    });
};

const approveLeave = (leaveId) => {
    router.post(route('hr.leaves.approve', leaveId));
};

const rejectLeave = (leaveId) => {
    router.post(route('hr.leaves.reject', leaveId));
};

const formatDate = (date) => date ? new Date(date).toLocaleDateString('ro-RO') : '-';

const typeLabels = {
    vacation: 'Concediu de odihn\u0103',
    sick: 'Concediu medical',
    personal: 'Concediu personal',
    unpaid: 'Concediu f\u0103r\u0103 plat\u0103',
    other: 'Altele',
};

const statusLabels = {
    pending: '\u00cen a\u0219teptare',
    approved: 'Aprobat',
    rejected: 'Respins',
};

const statusColors = {
    pending: 'bg-yellow-100 text-yellow-800',
    approved: 'bg-green-100 text-green-800',
    rejected: 'bg-red-100 text-red-800',
};
</script>

<template>
    <Head title="Concedii" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Concedii</h2>
                <div class="flex gap-2">
                    <Link :href="route('employees.index')">
                        <SecondaryButton>Angaja\u021bi</SecondaryButton>
                    </Link>
                    <PrimaryButton @click="showCreateModal = true">
                        <PlusIcon class="h-4 w-4 mr-2" />Adaug\u0103 Concediu
                    </PrimaryButton>
                </div>
            </div>
        </template>

        <div class="px-4 sm:px-0">
            <!-- Pending Leaves Alert -->
            <div v-if="pendingLeaves.length > 0" class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded-lg">
                <div class="flex">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-yellow-800">
                            {{ pendingLeaves.length }} cerere(i) de concediu \u00een a\u0219teptare de aprobare
                        </p>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Angajat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tip concediu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data \u00eenceput</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data sf\u00e2r\u0219it</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Zile</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="relative px-6 py-3"><span class="sr-only">Ac\u021biuni</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="leave in leaves.data" :key="leave.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-medium">
                                        {{ leave.employee?.first_name?.charAt(0) }}{{ leave.employee?.last_name?.charAt(0) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ leave.employee?.first_name }} {{ leave.employee?.last_name }}
                                        </div>
                                        <div class="text-sm text-gray-500">{{ leave.employee?.position }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ typeLabels[leave.type] || leave.type }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ formatDate(leave.start_date) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ formatDate(leave.end_date) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                {{ leave.days }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="[statusColors[leave.status], 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full']">
                                    {{ statusLabels[leave.status] || leave.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <template v-if="leave.status === 'pending'">
                                    <button @click="approveLeave(leave.id)" class="text-green-600 hover:text-green-900 mr-3">Aprob\u0103</button>
                                    <button @click="rejectLeave(leave.id)" class="text-red-600 hover:text-red-900">Respinge</button>
                                </template>
                                <span v-else-if="leave.approved_by" class="text-xs text-gray-400">
                                    {{ leave.approved_by_user?.name || '' }}
                                </span>
                            </td>
                        </tr>
                        <tr v-if="leaves.data.length === 0">
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">Nu exist\u0103 concedii \u00eenregistrate.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <Pagination :links="leaves.links" />
        </div>

        <!-- Create Leave Modal -->
        <Modal :show="showCreateModal" @close="showCreateModal = false">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Cerere Concediu Nou\u0103</h3>
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <InputLabel for="employee_id" value="ID Angajat *" />
                        <TextInput
                            id="employee_id"
                            v-model="form.employee_id"
                            type="number"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError :message="form.errors.employee_id" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="type" value="Tip Concediu *" />
                        <select
                            id="type"
                            v-model="form.type"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            required
                        >
                            <option value="vacation">Concediu de odihn\u0103</option>
                            <option value="sick">Concediu medical</option>
                            <option value="personal">Concediu personal</option>
                            <option value="unpaid">Concediu f\u0103r\u0103 plat\u0103</option>
                            <option value="other">Altele</option>
                        </select>
                        <InputError :message="form.errors.type" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="start_date" value="Data \u00eenceput *" />
                            <TextInput
                                id="start_date"
                                v-model="form.start_date"
                                type="date"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError :message="form.errors.start_date" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="end_date" value="Data sf\u00e2r\u0219it *" />
                            <TextInput
                                id="end_date"
                                v-model="form.end_date"
                                type="date"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError :message="form.errors.end_date" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="reason" value="Motiv" />
                        <textarea
                            id="reason"
                            v-model="form.reason"
                            rows="2"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        ></textarea>
                        <InputError :message="form.errors.reason" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="notes" value="Note" />
                        <textarea
                            id="notes"
                            v-model="form.notes"
                            rows="2"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        ></textarea>
                        <InputError :message="form.errors.notes" class="mt-2" />
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <SecondaryButton type="button" @click="showCreateModal = false">Anuleaz\u0103</SecondaryButton>
                        <PrimaryButton type="submit" :disabled="form.processing">Salveaz\u0103</PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>