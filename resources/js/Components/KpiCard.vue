<script setup>
defineProps({
    label: {
        type: String,
        required: true,
    },
    value: {
        type: [Number, String],
        required: true,
    },
    subtitle: {
        type: String,
        default: '',
    },
    accent: {
        type: String,
        default: 'indigo',
        validator: (val) => ['indigo', 'emerald', 'amber', 'rose', 'slate'].includes(val),
    },
});

const accentClasses = {
    indigo: 'bg-indigo-50 text-indigo-700 border-indigo-100',
    emerald: 'bg-emerald-50 text-emerald-700 border-emerald-100',
    amber: 'bg-amber-50 text-amber-700 border-amber-100',
    rose: 'bg-rose-50 text-rose-700 border-rose-100',
    slate: 'bg-slate-50 text-slate-700 border-slate-200',
};
</script>

<template>
    <article
        class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md"
    >
        <div class="flex items-start justify-between gap-3">
            <p class="text-sm font-medium text-slate-500">{{ label }}</p>
            <span
                class="inline-flex h-2.5 w-2.5 shrink-0 rounded-full border"
                :class="accentClasses[accent]"
                aria-hidden="true"
            />
        </div>
        <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">
            {{ value }}
        </p>
        <p v-if="subtitle" class="mt-1.5 text-xs text-slate-500">
            {{ subtitle }}
        </p>
    </article>
</template>