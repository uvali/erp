<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps({
    contribution: Object,
    contributionTypes: Array,
    paymentMethods: Array,
    sponsors: Array,
    contracts: Array,
});

const form = useForm({
    sponsor_id: props.contribution.sponsor_id || '',
    contract_id: props.contribution.contract_id || '',
    contribution_type_id: props.contribution.contribution_type_id,
    payment_method_id: props.contribution.payment_method_id || '',
    amount: props.contribution.amount || '',
    currency: props.contribution.currency,
    description: props.contribution.description || '',
    contribution_date: props.contribution.contribution_date?.split('T')[0],
    due_date: props.contribution.due_date?.split('T')[0] || '',
    status: props.contribution.status,
    receipt_number: props.contribution.receipt_number || '',
    invoice_number: props.contribution.invoice_number || '',
    notes: props.contribution.notes || '',
});

// Filter contracts by selected sponsor
const filteredContracts = computed(() => {
    if (!form.sponsor_id) return props.contracts;
    return props.contracts.filter(c => c.sponsor_id == form.sponsor_id);
});

// When contract is selected, auto-fill sponsor and currency
watch(() => form.contract_id, (contractId) => {
    if (contractId) {
        const contract = props.contracts.find(c => c.id == contractId);
        if (contract) {
            form.sponsor_id = contract.sponsor_id;
        }
    }
});

// When sponsor changes, clear contract if it doesn't belong to sponsor
watch(() => form.sponsor_id, (sponsorId) => {
    if (sponsorId && form.contract_id) {
        const contract = props.contracts.find(c => c.id == form.contract_id);
        if (contract && contract.sponsor_id != sponsorId) {
            form.contract_id = '';
        }
    }
});

// Check if sponsorship type is selected
const isSponsorship = computed(() => {
    if (!form.contribution_type_id) return false;
    const type = props.contributionTypes.find(t => t.id == form.contribution_type_id);
    return type?.slug === 'sponsorizare';
});

const requiresContract = computed(() => {
    return isSponsorship.value && !form.contract_id;
});

// Check if the selected contribution type is financial (requires amount)
const isFinancial = computed(() => {
    if (!form.contribution_type_id) return false;
    const type = props.contributionTypes.find(t => t.id == form.contribution_type_id);
    return type?.category === 'financial';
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
                            <select
                                id="sponsor_id"
                                v-model="form.sponsor_id"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                                <option value="">Anonim / Nespecificat</option>
                                <option v-for="sponsor in sponsors" :key="sponsor.id" :value="sponsor.id">{{ sponsor.name }}</option>
                            </select>
                            <InputError :message="form.errors.sponsor_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="contract_id" :value="isSponsorship ? 'Contract *' : 'Contract (opțional)'" />
                            <select
                                id="contract_id"
                                v-model="form.contract_id"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                :class="{ 'border-red-500': requiresContract }"
                            >
                                <option value="">Fără contract asociat</option>
                                <option v-for="contract in filteredContracts" :key="contract.id" :value="contract.id">
                                    {{ contract.contract_number }} - {{ contract.title }}
                                </option>
                            </select>
                            <p v-if="requiresContract" class="mt-1 text-sm text-orange-600">
                                Sponsorizările necesită obligatoriu contract (Legea 32/1994)
                            </p>
                            <InputError :message="form.errors.contract_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="contribution_type_id" value="Tip Contribuție" :required="true" />
                            <select id="contribution_type_id" v-model="form.contribution_type_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Selectează tipul</option>
                                <option v-for="type in contributionTypes" :key="type.id" :value="type.id">{{ type.name }}</option>
                            </select>
                            <InputError :message="form.errors.contribution_type_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="payment_method_id" value="Metodă Plată" />
                            <select id="payment_method_id" v-model="form.payment_method_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Selectează metoda</option>
                                <option v-for="method in paymentMethods" :key="method.id" :value="method.id">{{ method.name }}</option>
                            </select>
                            <InputError :message="form.errors.payment_method_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="amount" :value="isFinancial ? 'Suma *' : 'Suma'" />
                            <TextInput id="amount" v-model="form.amount" type="number" step="0.01" min="0" class="mt-1 block w-full" :required="isFinancial" />
                            <p v-if="isFinancial && !form.amount" class="mt-1 text-sm text-orange-600">
                                Contributiile financiare necesita obligatoriu o suma.
                            </p>
                            <InputError :message="form.errors.amount" class="mt-2" />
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
                            <InputLabel for="status" value="Status" :required="true" />
                            <select id="status" v-model="form.status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="pending">În așteptare</option>
                                <option value="received">Primită</option>
                                <option value="cancelled">Anulată</option>
                            </select>
                            <InputError :message="form.errors.status" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="contribution_date" value="Data Contribuției" :required="true" />
                            <TextInput id="contribution_date" v-model="form.contribution_date" type="date" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.contribution_date" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="due_date" value="Data Scadentă" />
                            <TextInput id="due_date" v-model="form.due_date" type="date" class="mt-1 block w-full" />
                            <InputError :message="form.errors.due_date" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="receipt_number" value="Nr. Chitanță" />
                            <TextInput id="receipt_number" v-model="form.receipt_number" type="text" class="mt-1 block w-full" />
                            <InputError :message="form.errors.receipt_number" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="invoice_number" value="Nr. Factură" />
                            <TextInput id="invoice_number" v-model="form.invoice_number" type="text" class="mt-1 block w-full" />
                            <InputError :message="form.errors.invoice_number" class="mt-2" />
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
                        <Link :href="route('contributions.show', contribution.id)"><SecondaryButton type="button">Anulează</SecondaryButton></Link>
                        <PrimaryButton :disabled="form.processing">Salvează</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
