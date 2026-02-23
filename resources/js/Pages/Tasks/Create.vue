<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    categories: Array,
    teams: Array,
    employees: Array,
    parentTasks: Array,
});

const form = useForm({
    title: '',
    description: '',
    category_id: '',
    assigned_to: '',
    team_id: '',
    priority: 'medium',
    status: 'todo',
    start_date: '',
    due_date: '',
    estimated_hours: '',
    parent_id: '',
});

const submit = () => {
    form.post(route('tasks.store'));
};
</script>

<template>
    <Head title="Adaugă Sarcină" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Adaugă Sarcină</h2>
        </template>

        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg">
                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <InputLabel for="title" value="Titlu" :required="true" />
                            <TextInput id="title" v-model="form.title" type="text" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.title" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <InputLabel for="description" value="Descriere" />
                            <textarea id="description" v-model="form.description" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="category_id" value="Categorie" />
                            <select id="category_id" v-model="form.category_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Fără categorie</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                        </div>

                        <div>
                            <InputLabel for="assigned_to" value="Atribuit" />
                            <select id="assigned_to" v-model="form.assigned_to" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Neatribuit</option>
                                <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.first_name }} {{ emp.last_name }}</option>
                            </select>
                        </div>

                        <div>
                            <InputLabel for="team_id" value="Echipă" />
                            <select id="team_id" v-model="form.team_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Fără echipă</option>
                                <option v-for="team in teams" :key="team.id" :value="team.id">{{ team.name }}</option>
                            </select>
                        </div>

                        <div>
                            <InputLabel for="priority" value="Prioritate" :required="true" />
                            <select id="priority" v-model="form.priority" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="low">Scăzută</option>
                                <option value="medium">Medie</option>
                                <option value="high">Ridicată</option>
                                <option value="urgent">Urgentă</option>
                            </select>
                        </div>

                        <div>
                            <InputLabel for="status" value="Status" :required="true" />
                            <select id="status" v-model="form.status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="todo">De făcut</option>
                                <option value="in_progress">În progres</option>
                                <option value="review">Review</option>
                                <option value="completed">Finalizată</option>
                            </select>
                        </div>

                        <div>
                            <InputLabel for="start_date" value="Data Start" />
                            <TextInput id="start_date" v-model="form.start_date" type="date" class="mt-1 block w-full" />
                        </div>

                        <div>
                            <InputLabel for="due_date" value="Termen Limită" />
                            <TextInput id="due_date" v-model="form.due_date" type="date" class="mt-1 block w-full" />
                        </div>

                        <div>
                            <InputLabel for="estimated_hours" value="Ore Estimate" />
                            <TextInput id="estimated_hours" v-model="form.estimated_hours" type="number" min="1" class="mt-1 block w-full" />
                        </div>

                        <div>
                            <InputLabel for="parent_id" value="Sarcină Părinte" />
                            <select id="parent_id" v-model="form.parent_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Nicio sarcină părinte</option>
                                <option v-for="task in parentTasks" :key="task.id" :value="task.id">{{ task.title }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t">
                        <Link :href="route('tasks.index')"><SecondaryButton type="button">Anulează</SecondaryButton></Link>
                        <PrimaryButton :disabled="form.processing">Salvează</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
