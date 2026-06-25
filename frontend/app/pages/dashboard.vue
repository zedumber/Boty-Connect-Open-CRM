<script setup lang="ts">
definePageMeta({ middleware: 'auth' })
const api = useApi()

const { data, error, refresh } = await useAsyncData('dashboard', async () => {
  const [health, accounts, balance, campaigns, settings] = await Promise.all([
    api<any>('/boty-connect/health'),
    api<any>('/boty-connect/accounts'),
    api<any>('/boty-connect/credits/balance'),
    api<any>('/boty-connect/campaigns'),
    api<any>('/settings/boty-connect'),
  ])

  return { health, accounts, balance, campaigns, settings }
})

const setupSteps = computed(() => [
  {
    label: 'Cuenta administradora creada',
    complete: true,
    to: '/settings',
  },
  {
    label: data.value?.settings?.data?.mode === 'live'
      ? 'Integración en modo operativo'
      : 'Activar modo operativo cuando tengas la API key',
    complete: data.value?.settings?.data?.mode === 'live',
    to: '/settings',
  },
  {
    label: 'Número de WhatsApp disponible',
    complete: (data.value?.accounts?.data?.length || 0) > 0,
    to: '/accounts',
  },
  {
    label: 'Webhooks configurados',
    complete: data.value?.settings?.data?.has_webhook_secret === true,
    to: '/settings',
  },
])
</script>

<template>
  <div>
    <PageHeader title="Dashboard" description="Resumen de la integración pública de Boty Connect." />

    <div v-if="error" class="mb-6 rounded-xl border border-red-400/20 bg-red-400/10 p-4 text-red-300">
      No fue posible cargar el resumen.
      <button class="ml-3 underline" @click="refresh()">Reintentar</button>
    </div>

    <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
      <FeatureCard title="Estado API" :description="data?.health?.data?.status || 'Sin conexión'" />
      <FeatureCard title="Números" :description="String(data?.accounts?.meta?.total ?? data?.accounts?.data?.length ?? 0)" />
      <FeatureCard title="Créditos disponibles" :description="String(data?.balance?.data?.available_balance ?? 0)" />
      <FeatureCard title="Campañas" :description="String(data?.campaigns?.meta?.total ?? data?.campaigns?.data?.length ?? 0)" />
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-[1.2fr_1fr]">
      <div class="rounded-2xl border border-white/10 bg-slate-900 p-6">
        <h2 class="text-lg font-semibold">Puesta en marcha</h2>
        <div class="mt-5 space-y-3">
          <NuxtLink
            v-for="step in setupSteps"
            :key="step.label"
            :to="step.to"
            class="flex items-center gap-3 rounded-xl bg-slate-950 p-4 text-sm"
          >
            <span
              class="flex size-7 items-center justify-center rounded-full"
              :class="step.complete ? 'bg-emerald-400 text-slate-950' : 'bg-white/10 text-slate-400'"
            >
              {{ step.complete ? '✓' : '→' }}
            </span>
            <span :class="step.complete ? 'text-slate-300' : 'text-white'">{{ step.label }}</span>
          </NuxtLink>
        </div>
      </div>

      <div class="rounded-2xl border border-emerald-400/20 bg-emerald-400/5 p-6">
        <h2 class="text-lg font-semibold text-emerald-300">
          {{ data?.settings?.data?.mode === 'live' ? 'Sistema operativo' : 'Modo demostración' }}
        </h2>
        <p class="mt-2 text-sm leading-6 text-slate-300">
          <template v-if="data?.settings?.data?.mode === 'live'">
            Las acciones del panel usarán la API real de Boty Connect.
          </template>
          <template v-else>
            Puedes recorrer todas las funciones sin conectar números ni enviar mensajes reales.
          </template>
        </p>
        <NuxtLink to="/settings" class="mt-5 inline-block text-sm font-semibold text-emerald-300 underline">
          Revisar configuración
        </NuxtLink>
      </div>
    </section>
  </div>
</template>
