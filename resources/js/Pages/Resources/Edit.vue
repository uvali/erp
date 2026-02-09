<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ resource: Object, categories: Array });

const form = useForm({
    name: props.resource.name,
    code: props.resource.code || '',
    category_id: props.resource.category_id || '',
    description: props.resource.description || '',
    quantity: props.resource.quantity,
    min_quantity: props.resource.min_quantity,
    unit: props.resource.unit,
    location: props.resource.location || '',
    condition: props.resource.condition,
    status: props.resource.status,
});

const submit = () => form.put(route('resources.update', props.resource.id));
</script>

<template>
    <Head title="Editează Resursă" />
    <AuthenticatedLayout>
        <template #header><h2 class="font-semibold text-xl text-gray-800 leading-tight">Editează Resursă</h2></template>
        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg">
                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="name" value="Nume" :required="true" />
                            <TextInput id="name" v-model="form.name" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <InputLabel for="category_id" value="Categorie" />
                            <select id="category_id" v-model="form.category_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Fără categorie</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                        </div>
                        <div>
                            <InputLabel for="quantity" value="Cantitate" />
                            <TextInput id="quantity" v-model="form.quantity" type="number" min="0" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <InputLabel for="min_quantity" value="Cantitate Minimă" />
                            <TextInput id="min_quantity" v-model="form.min_quantity" type="number" min="0" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <InputLabel for="location" value="Locație" />
                            <TextInput id="location" v-model="form.location" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <InputLabel for="status" value="Status" />
                            <select id="status" v-model="form.status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="available">Disponibil</option>
                                <option value="in_use">În folosință</option>
                                <option value="maintenance">Mentenanță</option>
                                <option value="retired">Retras</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-4 pt-4 border-t">
                        <Link :href="route('resources.show', resource.id)"><SecondaryButton type="button">Anulează</SecondaryButton></Link>
                        <PrimaryButton :disabled="form.processing">Salvează</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
