<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ categories: Array });

const form = useForm({
    name: '', code: '', category_id: '', description: '', quantity: 1, min_quantity: 0, unit: 'buc',
    location: '', unit_price: '', currency: 'RON', condition: 'good', status: 'available',
    purchase_date: '', warranty_until: '', serial_number: '', notes: '',
});

const submit = () => form.post(route('resources.store'));
</script>

<template>
    <Head title="Adaugă Resursă" />
    <AuthenticatedLayout>
        <template #header><h2 class="font-semibold text-xl text-gray-800 leading-tight">Adaugă Resursă</h2></template>
        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg">
                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="name" value="Nume" :required="true" />
                            <TextInput id="name" v-model="form.name" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <InputLabel for="code" value="Cod" />
                            <TextInput id="code" v-model="form.code" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <InputLabel for="category_id" value="Categorie" />
                            <select id="category_id" v-model="form.category_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Fără categorie</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                        </div>
                        <div>
                            <InputLabel for="location" value="Locație" />
                            <TextInput id="location" v-model="form.location" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <InputLabel for="quantity" value="Cantitate" :required="true" />
                            <TextInput id="quantity" v-model="form.quantity" type="number" min="0" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <InputLabel for="min_quantity" value="Cantitate Minimă" />
                            <TextInput id="min_quantity" v-model="form.min_quantity" type="number" min="0" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <InputLabel for="unit" value="Unitate" />
                            <TextInput id="unit" v-model="form.unit" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <InputLabel for="condition" value="Stare" />
                            <select id="condition" v-model="form.condition" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="new">Nou</option>
                                <option value="good">Bun</option>
                                <option value="fair">Acceptabil</option>
                                <option value="poor">Uzat</option>
                            </select>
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
                        <div class="md:col-span-2">
                            <InputLabel for="description" value="Descriere" />
                            <textarea id="description" v-model="form.description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-4 pt-4 border-t">
                        <Link :href="route('resources.index')"><SecondaryButton type="button">Anulează</SecondaryButton></Link>
                        <PrimaryButton :disabled="form.processing">Salvează</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
