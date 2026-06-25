<script setup lang="ts">
definePageMeta({ middleware: 'auth' })
const api = useApi()
const { data: accounts } = await useAsyncData('campaign-accounts', () => api<any>('/boty-connect/accounts'))
const { data: campaigns, refresh } = await useAsyncData('campaigns', () => api<any>('/boty-connect/campaigns'))
const form = reactive({ account_id: '', template_name: 'promocion_mensual', recipients: '573001112233' })
const message = ref('')

const create = async () => {
  const accountId = form.account_id || accounts.value?.data?.[0]?.id
  const recipients = form.recipients.split(/\n|,/).map(value => value.trim()).filter(Boolean)
  await api('/boty-connect/campaigns', {
    method: 'POST',
    body: {
      account_id: accountId,
      template_name: form.template_name,
      language: 'es_CO',
      dedupe: true,
      recipients: recipients.map(wa_id => ({ wa_id })),
    },
  })
  message.value = 'Campaña creada correctamente.'
  await refresh()
}
</script>

<template>
  <div>
    <PageHeader title="Campañas" description="Crea campañas con plantillas aprobadas y consulta su progreso." />
    <form class="mb-8 grid gap-4 rounded-2xl border border-white/10 bg-slate-900 p-6 lg:grid-cols-3" @submit.prevent="create">
      <select v-model="form.account_id" class="rounded-lg bg-slate-950 px-4 py-3"><option value="">Número principal</option><option v-for="account in accounts?.data" :key="account.id" :value="account.id">{{ account.label }}</option></select>
      <input v-model="form.template_name" required class="rounded-lg bg-slate-950 px-4 py-3" placeholder="Nombre de plantilla">
      <textarea v-model="form.recipients" required class="rounded-lg bg-slate-950 px-4 py-3" placeholder="Un número por línea" />
      <button class="rounded-lg bg-emerald-500 px-4 py-3 font-semibold text-slate-950 lg:col-span-3">Crear campaña</button>
      <p v-if="message" class="text-sm text-emerald-400 lg:col-span-3">{{ message }}</p>
    </form>
    <div class="grid gap-5">
      <article v-for="campaign in campaigns?.data" :key="campaign.id" class="rounded-2xl border border-white/10 bg-slate-900 p-6">
        <div class="flex justify-between"><div><h2 class="font-semibold">{{ campaign.template_name }}</h2><p class="text-xs text-slate-500">{{ campaign.id }}</p></div><StatusBadge :status="campaign.status" /></div>
        <div class="mt-5 grid grid-cols-2 gap-4 text-sm md:grid-cols-5"><p>Total: {{ campaign.total_recipients }}</p><p>Enviados: {{ campaign.sent }}</p><p>Entregados: {{ campaign.delivered }}</p><p>Leídos: {{ campaign.read }}</p><p>Fallidos: {{ campaign.failed }}</p></div>
      </article>
    </div>
  </div>
</template>
