<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ categories: Array });

const form = useForm({
    name: '',
    code: '',
    category_id: '',
    description: '',
    quantity: 1,
    unit: 'buc',
    location: '',
    unit_price: '',
    currency: 'RON',
    condition: 'good',
    status: 'available',
    purchase_date: '',
    warranty_until: '',
    serial_number: '',
    notes: '',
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
                            <InputError :message="form.errors.name" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="code" value="Cod" />
                            <TextInput id="code" v-model="form.code" class="mt-1 block w-full" />
                            <InputError :message="form.errors.code" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="category_id" value="Categorie" />
                            <select id="category_id" v-model="form.category_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Fără categorie</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                            <InputError :message="form.errors.category_id" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="serial_number" value="Serie / Nr. Inventar" />
                            <TextInput id="serial_number" v-model="form.serial_number" class="mt-1 block w-full" />
                            <InputError :message="form.errors.serial_number" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="location" value="Locație" />
                            <TextInput id="location" v-model="form.location" class="mt-1 block w-full" />
                            <InputError :message="form.errors.location" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="quantity" value="Cantitate" :required="true" />
                            <TextInput id="quantity" v-model="form.quantity" type="number" min="0" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.quantity" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="unit" value="Unitate" />
                            <TextInput id="unit" v-model="form.unit" class="mt-1 block w-full" placeholder="buc, kg, m, etc." />
                            <InputError :message="form.errors.unit" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="unit_price" value="Preț Unitar" />
                            <TextInput id="unit_price" v-model="form.unit_price" type="number" step="0.01" min="0" class="mt-1 block w-full" />
                            <InputError :message="form.errors.unit_price" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="currency" value="Monedă" />
                            <select id="currency" v-model="form.currency" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="RON">RON</option>
                                <option value="EUR">EUR</option>
                                <option value="USD">USD</option>
                            </select>
                            <InputError :message="form.errors.currency" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="condition" value="Stare" />
                            <select id="condition" v-model="form.condition" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="new">Nou</option>
                                <option value="good">Bun</option>
                                <option value="fair">Acceptabil</option>
                                <option value="poor">Uzat</option>
                            </select>
                            <InputError :message="form.errors.condition" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="status" value="Status" />
                            <select id="status" v-model="form.status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="available">Disponibil</option>
                                <option value="in_use">În folosință</option>
                                <option value="maintenance">Mentenanță</option>
                                <option value="retired">Retras</option>
                            </select>
                            <InputError :message="form.errors.status" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="purchase_date" value="Data Achiziție" />
                            <TextInput id="purchase_date" v-model="form.purchase_date" type="date" class="mt-1 block w-full" />
                            <InputError :message="form.errors.purchase_date" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="warranty_until" value="Garanție Până La" />
                            <TextInput id="warranty_until" v-model="form.warranty_until" type="date" class="mt-1 block w-full" />
                            <InputError :message="form.errors.warranty_until" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <InputLabel for="description" value="Descriere" />
                            <textarea id="description" v-model="form.description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <InputLabel for="notes" value="Note" />
                            <textarea id="notes" v-model="form.notes" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                            <InputError :message="form.errors.notes" class="mt-2" />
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
