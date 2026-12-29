<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import KpiCard from '@/Components/KpiCard.vue';
import CandidateDashboard from '@/Pages/Dashboard/CandidateDashboard.vue';
import EmployerDashboard from '@/Pages/Dashboard/EmployerDashboard.vue';

defineProps({
    role: {
        type: String,
        required: true,
    },
    candidateStats: {
        type: Object,
        default: null,
    },
    employerStats: {
        type: Object,
        default: null,
    },
    adminStats: {
        type: Object,
        default: null,
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-lg font-semibold leading-tight text-slate-900 sm:text-xl">
                {{ role === 'employer' ? 'Employer Dashboard' : role === 'admin' ? 'Admin Dashboard' : 'Candidate Dashboard' }}
            </h1>
        </template>

        <CandidateDashboard v-if="role === 'candidate' && candidateStats" :stats="candidateStats" />

        <EmployerDashboard v-else-if="role === 'employer' && employerStats" :stats="employerStats" />

        <section
            v-else-if="role === 'admin' && adminStats"
            aria-label="Platform Overview"
            class="grid grid-cols-1 gap-4 sm:grid-cols-3"
        >
            <KpiCard label="Companies" :value="adminStats.companiesCount" accent="indigo" />
            <KpiCard label="Active Opportunities" :value="adminStats.activeOpportunities" accent="emerald" />
            <KpiCard label="Total Applications" :value="adminStats.totalApplications" accent="amber" />
        </section>
    </AuthenticatedLayout>
</template>