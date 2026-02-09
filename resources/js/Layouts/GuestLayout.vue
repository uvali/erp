<script setup>
import {Link, usePage} from '@inertiajs/vue3';
import {computed} from "vue";

const page = usePage();
const appName = computed(() => page.props.appName || 'ERP Asociație');
</script>

<template>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <div>
            <Link :href="route('login')">
                <span class="text-3xl font-bold text-indigo-600">{{ appName }}</span>
            </Link>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            <slot />
        </div>
    </div>
</template>
