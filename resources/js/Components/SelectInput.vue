<script setup>
defineProps({
    modelValue: [String, Number],
    options: Array,
    placeholder: {
        type: String,
        default: 'Selectează...',
    },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <select
        :value="modelValue"
        @change="$emit('update:modelValue', $event.target.value)"
        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
    >
        <option value="">{{ placeholder }}</option>
        <option v-for="option in options" :key="option.value" :value="option.value">
            {{ option.label }}
        </option>
    </select>
</template>
