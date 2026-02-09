<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ parentTeams: Array, employees: Array });

const form = useForm({ name: '', description: '', parent_id: '', leader_id: '', is_active: true });
const submit = () => form.post(route('teams.store'));
</script>

<template>
    <Head title="Adaugă Echipă" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Adaugă Echipă</h2>
        </template>

        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg">
                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <InputLabel for="name" value="Nume Echipă" :required="true" />
                            <TextInput id="name" v-model="form.name" class="mt-1 block w-full" required />
                        </div>
                        <div class="md:col-span-2">
                            <InputLabel for="description" value="Descriere" />
                            <textarea id="description" v-model="form.description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                        </div>
                        <div>
                            <InputLabel for="leader_id" value="Lider Echipă" />
                            <select id="leader_id" v-model="form.leader_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Fără lider</option>
                                <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.first_name }} {{ emp.last_name }}</option>
                            </select>
                        </div>
                        <div>
                            <InputLabel for="parent_id" value="Echipă Părinte" />
                            <select id="parent_id" v-model="form.parent_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Nicio echipă părinte</option>
                                <option v-for="team in parentTeams" :key="team.id" :value="team.id">{{ team.name }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-4 pt-4 border-t">
                        <Link :href="route('teams.index')"><SecondaryButton type="button">Anulează</SecondaryButton></Link>
                        <PrimaryButton :disabled="form.processing">Salvează</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
