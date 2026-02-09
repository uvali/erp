<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ employee: Object, teams: Array });

const form = useForm({
    first_name: props.employee.first_name,
    last_name: props.employee.last_name,
    email: props.employee.email,
    phone: props.employee.phone || '',
    type: props.employee.type,
    position: props.employee.position,
    team_id: props.employee.team_id || '',
    hire_date: props.employee.hire_date,
    end_date: props.employee.end_date || '',
    contract_type: props.employee.contract_type,
    status: props.employee.status,
});

const submit = () => form.put(route('employees.update', props.employee.id));
</script>

<template>
    <Head title="Editează Angajat" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editează Angajat</h2>
        </template>

        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg">
                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="first_name" value="Prenume" :required="true" />
                            <TextInput id="first_name" v-model="form.first_name" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <InputLabel for="last_name" value="Nume" :required="true" />
                            <TextInput id="last_name" v-model="form.last_name" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <InputLabel for="email" value="Email" :required="true" />
                            <TextInput id="email" v-model="form.email" type="email" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <InputLabel for="phone" value="Telefon" />
                            <TextInput id="phone" v-model="form.phone" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <InputLabel for="position" value="Poziție" :required="true" />
                            <TextInput id="position" v-model="form.position" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <InputLabel for="team_id" value="Echipă" />
                            <select id="team_id" v-model="form.team_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Fără echipă</option>
                                <option v-for="team in teams" :key="team.id" :value="team.id">{{ team.name }}</option>
                            </select>
                        </div>
                        <div>
                            <InputLabel for="status" value="Status" />
                            <select id="status" v-model="form.status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="active">Activ</option>
                                <option value="inactive">Inactiv</option>
                                <option value="on_leave">Concediu</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-4 pt-4 border-t">
                        <Link :href="route('employees.show', employee.id)"><SecondaryButton type="button">Anulează</SecondaryButton></Link>
                        <PrimaryButton :disabled="form.processing">Salvează</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
