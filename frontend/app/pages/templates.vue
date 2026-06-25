<script setup lang="ts">
definePageMeta({ middleware: 'auth' })
const api = useApi()
const { data: accounts } = await useAsyncData('template-accounts', () => api<any>('/boty-connect/accounts'))
const selectedAccount = ref('')
const templates = ref<any[]>([])

watchEffect(async () => {
  const accountId = selectedAccount.value || accounts.value?.data?.[0]?.id
  if (!accountId) return
  selectedAccount.value = accountId
  templates.value = (await api<any>(`/boty-connect/accounts/${accountId}/templates`)).data
})
</script>

<template>
  <div>
    <PageHeader title="Plantillas" description="Plantillas aprobadas disponibles para campañas." />
    <select v-model="selectedAccount" class="mb-6 rounded-lg border border-white/10 bg-slate-900 px-4 py-3">
      <option v-for="account in accounts?.data" :key="account.id" :value="account.id">{{ account.label }}</option>
    </select>
    <div class="grid gap-5 lg:grid-cols-2">
      <article v-for="template in templates" :key="template.id" class="rounded-2xl border border-white/10 bg-slate-900 p-6">
        <div class="flex justify-between gap-4"><h2 class="font-semibold">{{ template.display_name || template.name }}</h2><StatusBadge :status="template.status" /></div>
        <p class="mt-2 text-xs text-slate-500">{{ template.name }} · {{ template.language }} · {{ template.category }}</p>
        <p class="mt-4 text-sm leading-6 text-slate-300">{{ template.body_text }}</p>
      </article>
    </div>
  </div>
</template>
