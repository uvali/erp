<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    contribution: Object,
    contributionTypes: Array,
    paymentMethods: Array,
    sponsors: Array,
});

const form = useForm({
    sponsor_id: props.contribution.sponsor_id || '',
    contribution_type_id: props.contribution.contribution_type_id,
    payment_method_id: props.contribution.payment_method_id || '',
    amount: props.contribution.amount || '',
    currency: props.contribution.currency,
    description: props.contribution.description || '',
    contribution_date: props.contribution.contribution_date,
    due_date: props.contribution.due_date || '',
    status: props.contribution.status,
    receipt_number: props.contribution.receipt_number || '',
    invoice_number: props.contribution.invoice_number || '',
    notes: props.contribution.notes || '',
});

const submit = () => {
    form.put(route('contributions.update', props.contribution.id));
};
</script>

<template>
    <Head title="Editează Contribuție" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editează Contribuție</h2>
        </template>

        <div class="px-4 sm:px-0">
            <div class="bg-white shadow rounded-lg">
                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="sponsor_id" value="Sponsor" />
                            <select id="sponsor_id" v-model="form.sponsor_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Anonim / Nespecificat</option>
                                <option v-for="sponsor in sponsors" :key="sponsor.id" :value="sponsor.id">{{ sponsor.name }}</option>
                            </select>
                        </div>

                        <div>
                            <InputLabel for="contribution_type_id" value="Tip Contribuție" :required="true" />
                            <select id="contribution_type_id" v-model="form.contribution_type_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option v-for="type in contributionTypes" :key="type.id" :value="type.id">{{ type.name }}</option>
                            </select>
                        </div>

                        <div>
                            <InputLabel for="amount" value="Sumă" />
                            <TextInput id="amount" v-model="form.amount" type="number" step="0.01" min="0" class="mt-1 block w-full" />
                        </div>

                        <div>
                            <InputLabel for="currency" value="Monedă" />
                            <select id="currency" v-model="form.currency" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="RON">RON</option>
                                <option value="EUR">EUR</option>
                                <option value="USD">USD</option>
                            </select>
                        </div>

                        <div>
                            <InputLabel for="status" value="Status" />
                            <select id="status" v-model="form.status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="pending">În așteptare</option>
                                <option value="received">Primită</option>
                                <option value="cancelled">Anulată</option>
                            </select>
                        </div>

                        <div>
                            <InputLabel for="contribution_date" value="Data Contribuției" />
                            <TextInput id="contribution_date" v-model="form.contribution_date" type="date" class="mt-1 block w-full" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t">
                        <Link :href="route('contributions.show', contribution.id)"><SecondaryButton type="button">Anulează</SecondaryButton></Link>
                        <PrimaryButton :disabled="form.processing">Salvează</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
