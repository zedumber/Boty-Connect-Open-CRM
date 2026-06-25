<script setup lang="ts">
definePageMeta({ middleware: 'auth' })
const api = useApi()
const { data, refresh } = await useAsyncData('webhook-events', () => api<any>('/webhooks/events'))
const { data: settings } = await useAsyncData('webhook-settings', () => api<any>('/settings/boty-connect'))
const { data: endpoints, refresh: refreshEndpoints } = await useAsyncData(
  'webhook-endpoints',
  () => api<any>('/boty-connect/webhooks/endpoints'),
)
const createdSecret = ref('')

const registerEndpoint = async () => {
  const response = await api<any>('/boty-connect/webhooks/endpoints', {
    method: 'POST',
    body: {
      url: settings.value?.data?.webhook_url.replace('http://', 'https://'),
      events: [
        'account.connected',
        'campaign.created',
        'campaign.completed',
        'message.sent',
        'message.delivered',
        'message.read',
        'message.failed',
        'message.inbound.created',
        'message.echo.created',
      ],
    },
  })
  createdSecret.value = response.data.signing_secret || ''
  await refreshEndpoints()
}
</script>

<template>
  <div>
    <PageHeader title="Webhooks" description="Eventos recibidos, verificados y deduplicados por Laravel." />
    <section class="mb-8 rounded-2xl border border-white/10 bg-slate-900 p-6">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h2 class="font-semibold">Endpoints registrados</h2>
          <p class="mt-1 text-sm text-slate-400">{{ endpoints?.meta?.total ?? endpoints?.data?.length ?? 0 }} activos o históricos</p>
        </div>
        <button class="rounded-lg bg-emerald-500 px-4 py-2 font-semibold text-slate-950" @click="registerEndpoint">
          Registrar este CRM
        </button>
      </div>
      <p v-if="createdSecret" class="mt-4 rounded-lg bg-amber-400/10 p-4 text-sm text-amber-200">
        Guarda este signing secret ahora: <code>{{ createdSecret }}</code>
      </p>
    </section>
    <div class="space-y-4">
      <article v-for="event in data?.data" :key="event.id" class="rounded-2xl border border-white/10 bg-slate-900 p-5">
        <div class="flex justify-between gap-4"><StatusBadge :status="event.event_name" /><span class="text-xs text-slate-500">{{ event.received_at }}</span></div>
        <pre class="mt-4 overflow-auto text-xs text-slate-400">{{ JSON.stringify(event.payload, null, 2) }}</pre>
      </article>
      <p v-if="!data?.data?.length" class="text-slate-500">Todavía no hay eventos.</p>
    </div>
    <button class="mt-4 text-sm underline" @click="refresh()">Actualizar</button>
  </div>
</template>
