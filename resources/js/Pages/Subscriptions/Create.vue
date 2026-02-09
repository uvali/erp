<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    services: Array,
    platforms: Array,
});

const form = useForm({
    service_id: '',
    platform_id: '',
    name: '',
    provider: '',
    description: '',
    cost: '',
    currency: 'RON',
    billing_cycle: 'monthly',
    start_date: new Date().toISOString().split('T')[0],
    end_date: '',
    next_billing_date: '',
    auto_renew: true,
    status: 'active',
    notes: '',
});

const submit = () => {
    form.post(route('subscriptions.store'));
};
</script>

<template>
    <Head title="Adaugă Abonament" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Adaugă Abonament</h2>
        </template>

        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg">
                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="name" value="Nume Abonament" :required="true" />
                            <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" required autofocus />
                            <InputError :message="form.errors.name" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="provider" value="Provider" :required="true" />
                            <TextInput id="provider" v-model="form.provider" type="text" class="mt-1 block w-full" required placeholder="ex: Google, Microsoft, AWS" />
                            <InputError :message="form.errors.provider" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="service_id" value="Serviciu Asociat" />
                            <select id="service_id" v-model="form.service_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Fără serviciu</option>
                                <option v-for="service in services" :key="service.id" :value="service.id">{{ service.name }}</option>
                            </select>
                            <InputError :message="form.errors.service_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="platform_id" value="Platformă Asociată" />
                            <select id="platform_id" v-model="form.platform_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Fără platformă</option>
                                <option v-for="platform in platforms" :key="platform.id" :value="platform.id">{{ platform.name }}</option>
                            </select>
                            <InputError :message="form.errors.platform_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="cost" value="Cost" :required="true" />
                            <TextInput id="cost" v-model="form.cost" type="number" step="0.01" min="0" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.cost" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="currency" value="Monedă" :required="true" />
                            <select id="currency" v-model="form.currency" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="RON">RON</option>
                                <option value="EUR">EUR</option>
                                <option value="USD">USD</option>
                            </select>
                            <InputError :message="form.errors.currency" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="billing_cycle" value="Ciclu Facturare" :required="true" />
                            <select id="billing_cycle" v-model="form.billing_cycle" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="monthly">Lunar</option>
                                <option value="quarterly">Trimestrial</option>
                                <option value="yearly">Anual</option>
                                <option value="one_time">O singură dată</option>
                            </select>
                            <InputError :message="form.errors.billing_cycle" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="status" value="Status" :required="true" />
                            <select id="status" v-model="form.status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="active">Activ</option>
                                <option value="cancelled">Anulat</option>
                                <option value="expired">Expirat</option>
                            </select>
                            <InputError :message="form.errors.status" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="start_date" value="Data Început" :required="true" />
                            <TextInput id="start_date" v-model="form.start_date" type="date" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.start_date" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="end_date" value="Data Expirare" />
                            <TextInput id="end_date" v-model="form.end_date" type="date" class="mt-1 block w-full" />
                            <InputError :message="form.errors.end_date" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="next_billing_date" value="Următoarea Facturare" />
                            <TextInput id="next_billing_date" v-model="form.next_billing_date" type="date" class="mt-1 block w-full" />
                            <InputError :message="form.errors.next_billing_date" class="mt-2" />
                        </div>

                        <div class="flex items-center">
                            <input id="auto_renew" v-model="form.auto_renew" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" />
                            <label for="auto_renew" class="ml-2 text-sm text-gray-700">Reînnoire automată</label>
                        </div>

                        <div class="md:col-span-2">
                            <InputLabel for="description" value="Descriere" />
                            <textarea id="description" v-model="form.description" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <InputLabel for="notes" value="Note" />
                            <textarea id="notes" v-model="form.notes" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                            <InputError :message="form.errors.notes" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t">
                        <Link :href="route('subscriptions.index')">
                            <SecondaryButton type="button">Anulează</SecondaryButton>
                        </Link>
                        <PrimaryButton :disabled="form.processing">Salvează</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
