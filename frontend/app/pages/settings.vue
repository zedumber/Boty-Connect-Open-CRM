<script setup lang="ts">
definePageMeta({ middleware: 'auth' })
const api = useApi()
const { data, refresh } = await useAsyncData('boty-settings', () => api<any>('/settings/boty-connect'))
const form = reactive({ mode: 'fake', base_url: '', api_key: '', webhook_secret: '' })
const saved = ref(false)
const connectionMessage = ref('')

watchEffect(() => {
  if (!data.value?.data) return
  form.mode = data.value.data.mode
  form.base_url = data.value.data.base_url
})

const save = async () => {
  await api('/settings/boty-connect', { method: 'PUT', body: form })
  form.api_key = ''
  form.webhook_secret = ''
  saved.value = true
  await refresh()
}

const testConnection = async () => {
  connectionMessage.value = ''
  try {
    await save()
    const response = await api<any>('/boty-connect/health')
    connectionMessage.value = response.data?.status === 'ok'
      ? 'Conexión correcta con Boty Connect.'
      : 'La API respondió, pero no confirmó estado correcto.'
  }
  catch {
    connectionMessage.value = 'No fue posible conectar. Revisa la API key y la URL.'
  }
}
</script>

<template>
  <div>
    <PageHeader title="Configurar Boty Connect" description="Configuración única para toda la empresa." />
    <section class="mb-6 max-w-3xl rounded-2xl border border-emerald-400/20 bg-emerald-400/5 p-5">
      <p class="text-sm font-medium text-emerald-300">Paso 2 de 2</p>
      <p class="mt-2 text-sm leading-6 text-slate-300">
        Puedes empezar en modo demostración. Cuando recibas tu API key, cambia a
        modo operativo y verifica la conexión.
      </p>
    </section>
    <form class="max-w-3xl space-y-5 rounded-2xl border border-white/10 bg-slate-900 p-6" @submit.prevent="save">
      <label class="block"><span class="text-sm text-slate-300">Funcionamiento</span><select v-model="form.mode" class="mt-2 w-full rounded-lg bg-slate-950 px-4 py-3"><option value="fake">Demostración — no envía nada real</option><option value="live">Operativo — usa la API real</option></select></label>
      <label class="block"><span class="text-sm text-slate-300">API key de la empresa {{ data?.data?.has_api_key ? '(configurada)' : '' }}</span><input v-model="form.api_key" type="password" class="mt-2 w-full rounded-lg bg-slate-950 px-4 py-3" placeholder="bc_live_..."></label>
      <details class="rounded-lg border border-white/10 p-4">
        <summary class="cursor-pointer text-sm text-slate-300">Opciones avanzadas</summary>
        <div class="mt-4 space-y-4">
          <label class="block"><span class="text-sm text-slate-300">URL de la API</span><input v-model="form.base_url" required class="mt-2 w-full rounded-lg bg-slate-950 px-4 py-3"></label>
          <label class="block"><span class="text-sm text-slate-300">Secreto de webhooks {{ data?.data?.has_webhook_secret ? '(configurado)' : '' }}</span><input v-model="form.webhook_secret" type="password" class="mt-2 w-full rounded-lg bg-slate-950 px-4 py-3"></label>
          <div class="rounded-lg bg-slate-950 p-4 text-sm"><p class="text-slate-500">URL para recibir webhooks</p><code class="break-all text-emerald-400">{{ data?.data?.webhook_url }}</code></div>
        </div>
      </details>
      <div class="flex flex-wrap gap-3">
        <button class="rounded-lg bg-emerald-500 px-5 py-3 font-semibold text-slate-950">Guardar</button>
        <button type="button" class="rounded-lg border border-white/15 px-5 py-3 font-semibold" @click="testConnection">Verificar conexión</button>
        <NuxtLink to="/dashboard" class="rounded-lg border border-white/15 px-5 py-3 font-semibold">Ir al inicio</NuxtLink>
      </div>
      <p v-if="saved" class="text-sm text-emerald-400">Configuración guardada.</p>
      <p v-if="connectionMessage" class="text-sm text-slate-300">{{ connectionMessage }}</p>
    </form>
  </div>
</template>
