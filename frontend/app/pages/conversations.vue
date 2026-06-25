<script setup lang="ts">
definePageMeta({ middleware: 'auth' })
const api = useApi()
const { data, refresh } = await useAsyncData('conversation-events', () => api<any>('/webhooks/events'))
const inboundEvents = computed(() => (data.value?.data || []).filter((event: any) =>
  ['message.inbound.created', 'message.echo.created'].includes(event.event_name),
))
</script>

<template>
  <div>
    <PageHeader title="Conversaciones" description="Bandeja básica alimentada por los webhooks de mensajes." />
    <div class="grid gap-4">
      <article v-for="event in inboundEvents" :key="event.id" class="rounded-2xl border border-white/10 bg-slate-900 p-5">
        <div class="flex items-center justify-between gap-4">
          <div>
            <p class="font-medium">{{ event.payload.from || event.payload.to }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ event.event_name }}</p>
          </div>
          <span class="text-xs text-slate-500">{{ event.payload.timestamp || event.received_at }}</span>
        </div>
        <p class="mt-4 rounded-xl bg-slate-950 p-4 text-sm text-slate-200">
          {{ event.payload.body || `[${event.payload.type || 'mensaje'}]` }}
        </p>
      </article>
      <p v-if="!inboundEvents.length" class="text-slate-500">
        No hay conversaciones todavía. Los mensajes entrantes aparecerán aquí.
      </p>
    </div>
    <button class="mt-4 text-sm underline" @click="refresh()">Actualizar</button>
  </div>
</template>
