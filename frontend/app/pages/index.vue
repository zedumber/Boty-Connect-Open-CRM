<script setup lang="ts">
interface HealthResponse {
  status: string
  service: string
  framework: string
  version: string
}

const api = useApi()

const {
  data: health,
  error,
  status,
  refresh,
} = await useAsyncData('api-health', () => api<HealthResponse>('/health'))

const modules = [
  {
    title: 'Conversaciones',
    description: 'Bandeja compartida para organizar y responder conversaciones de WhatsApp.',
  },
  {
    title: 'Contactos',
    description: 'Gestión centralizada de clientes, etiquetas y actividad comercial.',
  },
  {
    title: 'Campañas',
    description: 'Base preparada para campañas, plantillas y seguimiento de resultados.',
  },
]
</script>

<template>
  <div>
    <AppHeader />

    <main class="mx-auto max-w-6xl px-6 py-16 sm:py-24">
      <section class="max-w-3xl">
        <span class="rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-sm text-emerald-300">
          Laravel + Nuxt + Tailwind
        </span>

        <h1 class="mt-6 text-4xl font-bold tracking-tight text-white sm:text-6xl">
          Un CRM abierto para construir sobre Boty Connect
        </h1>

        <p class="mt-6 text-lg leading-8 text-slate-300">
          Base monorepo preparada para desarrollar conversaciones, contactos,
          campañas, webhooks y automatizaciones de forma modular.
        </p>
      </section>

      <section class="mt-12 rounded-2xl border border-white/10 bg-slate-900 p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div>
            <p class="text-sm font-medium text-slate-400">Estado del backend</p>
            <p
              class="mt-1 text-lg font-semibold"
              :class="health?.status === 'ok' ? 'text-emerald-400' : 'text-amber-400'"
            >
              <template v-if="health?.status === 'ok'">
                API conectada · {{ health.framework }} {{ health.version }}
              </template>
              <template v-else-if="status === 'pending'">
                Comprobando conexión…
              </template>
              <template v-else>
                API no disponible
              </template>
            </p>
            <p v-if="error" class="mt-2 text-sm text-slate-500">
              Revisa que el servicio backend esté ejecutándose.
            </p>
          </div>

          <button
            type="button"
            class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-emerald-400"
            @click="refresh()"
          >
            Verificar
          </button>
        </div>
      </section>

      <section class="mt-8 grid gap-5 md:grid-cols-3">
        <FeatureCard
          v-for="module in modules"
          :key="module.title"
          v-bind="module"
        />
      </section>
    </main>
  </div>
</template>
