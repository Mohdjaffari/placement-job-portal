<script setup>
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import KpiCard from '@/Components/KpiCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import EmptyState from '@/Components/EmptyState.vue';

const props = defineProps({
    stats: {
        type: Object,
        required: true,
    },
});

const showPostModal = ref(false);

const form = useForm({
    company_id: props.stats.primaryCompanyId ?? '',
    title: '',
    description: '',
    employment_type: 'internship',
    work_mode: 'remote',
    city: '',
    status: 'active',
});

const submitOpportunity = () => {
    form.post(route('opportunities.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('title', 'description', 'city');
            showPostModal.value = false;
            router.reload({ only: ['employerStats'] });
        },
    });
};

const funnelPercent = (count) => {
    const total = props.stats.funnel.total || 0;
    return total > 0 ? Math.round((count / total) * 100) : 0;
};
</script>

<template>
    <div class="space-y-6">
        <!-- Quick Action Header -->
        <section class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Hiring Overview</h2>
                <p class="mt-0.5 text-sm text-slate-500">
                    Track live roles, applicants, and hiring pipeline conversion.
                </p>
            </div>
            <button
                type="button"
                :disabled="!stats.hasCompany"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                @click="showPostModal = true"
            >
                + Post Opportunity
            </button>
        </section>

        <!-- KPI Grid -->
        <section aria-label="Employer Metrics" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <KpiCard
                label="Published Jobs"
                :value="stats.publishedJobs"
                subtitle="Currently active"
                accent="emerald"
            />
            <KpiCard
                label="Pending Jobs"
                :value="stats.pendingJobs"
                subtitle="Draft or paused"
                accent="amber"
            />
            <KpiCard
                label="Total Applicants"
                :value="stats.funnel.total"
                subtitle="Across company roles"
                accent="indigo"
            />
            <KpiCard
                label="Shortlisted / Hired"
                :value="`${stats.funnel.shortlisted} / ${stats.funnel.hired}`"
                subtitle="Pipeline conversion"
                accent="emerald"
            />
        </section>

        <!-- Funnel Summary -->
        <section aria-labelledby="funnel-heading" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 id="funnel-heading" class="mb-4 text-base font-semibold text-slate-900">
                Hiring Funnel Summary
            </h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="stage in [
                        { label: 'Submitted', value: stats.funnel.submitted, bar: 'bg-amber-500' },
                        { label: 'Shortlisted', value: stats.funnel.shortlisted, bar: 'bg-indigo-500' },
                        { label: 'Interview', value: stats.funnel.interview, bar: 'bg-blue-500' },
                        { label: 'Hired', value: stats.funnel.hired, bar: 'bg-emerald-500' },
                    ]"
                    :key="stage.label"
                    class="rounded-lg bg-slate-50 p-3.5"
                >
                    <div class="flex items-center justify-between text-xs font-medium text-slate-600">
                        <span>{{ stage.label }}</span>
                        <span>{{ stage.value }} ({{ funnelPercent(stage.value) }}%)</span>
                    </div>
                    <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                        <div class="h-full rounded-full transition-all" :class="stage.bar" :style="{ width: `${funnelPercent(stage.value)}%` }" />
                    </div>
                </div>
            </div>
        </section>

        <!-- Recent Opportunities (Responsive Table -> Cards on Mobile) -->
        <section aria-labelledby="opps-heading" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 id="opps-heading" class="mb-4 text-base font-semibold text-slate-900">
                Recent Opportunities
            </h2>

            <EmptyState
                v-if="!stats.recentOpportunities.length"
                title="No opportunities posted yet"
                description="Create your first job or internship listing to start receiving candidate applications."
            />

            <template v-else>
                <!-- Mobile Cards -->
                <div class="space-y-3 md:hidden">
                    <article
                        v-for="opp in stats.recentOpportunities"
                        :key="opp.id"
                        class="rounded-lg border border-slate-200 p-4"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-sm font-semibold text-slate-900">{{ opp.title }}</h3>
                            <StatusBadge :status="opp.status" />
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ opp.work_mode }} &middot; {{ opp.city || 'Remote' }} &middot; {{ opp.applications_count }} applicants
                        </p>
                    </article>
                </div>

                <!-- Desktop Table -->
                <div class="hidden overflow-x-auto md:block">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Title</th>
                                <th class="px-4 py-3">Mode</th>
                                <th class="px-4 py-3">City</th>
                                <th class="px-4 py-3">Applicants</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="opp in stats.recentOpportunities" :key="opp.id">
                                <td class="px-4 py-3 font-medium text-slate-900">{{ opp.title }}</td>
                                <td class="px-4 py-3 capitalize text-slate-600">{{ opp.work_mode }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ opp.city || 'Remote' }}</td>
                                <td class="px-4 py-3 text-slate-900">{{ opp.applications_count }}</td>
                                <td class="px-4 py-3"><StatusBadge :status="opp.status" /></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </template>
        </section>

        <!-- Post Opportunity Modal -->
        <div
            v-if="showPostModal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="post-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
        >
            <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-center justify-between">
                    <h3 id="post-modal-title" class="text-lg font-semibold text-slate-900">Post Opportunity</h3>
                    <button
                        type="button"
                        class="text-slate-400 hover:text-slate-600"
                        aria-label="Close modal"
                        @click="showPostModal = false"
                    >
                        &times;
                    </button>
                </div>

                <form class="space-y-4" @submit.prevent="submitOpportunity">
                    <div>
                        <label class="block text-sm font-medium text-slate-700" for="opp-title">Title</label>
                        <input
                            id="opp-title"
                            v-model="form.title"
                            type="text"
                            required
                            class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        />
                        <p v-if="form.errors.title" class="mt-1 text-xs text-rose-600">{{ form.errors.title }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700" for="opp-desc">Description</label>
                        <textarea
                            id="opp-desc"
                            v-model="form.description"
                            rows="3"
                            required
                            class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        />
                        <p v-if="form.errors.description" class="mt-1 text-xs text-rose-600">{{ form.errors.description }}</p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700" for="opp-mode">Work Mode</label>
                            <select
                                id="opp-mode"
                                v-model="form.work_mode"
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="remote">Remote</option>
                                <option value="hybrid">Hybrid</option>
                                <option value="onsite">Onsite</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700" for="opp-city">City</label>
                            <input
                                id="opp-city"
                                v-model="form.city"
                                type="text"
                                class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button
                            type="button"
                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                            @click="showPostModal = false"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50"
                        >
                            <span v-if="form.processing">Publishing...</span>
                            <span v-else>Publish Opportunity</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>