<script setup lang="ts">
const { user, logout } = useAuth()

const navigation = [
  {
    title: 'Trabajo diario',
    items: [
      { label: 'Inicio', to: '/dashboard' },
      { label: 'Conversaciones', to: '/conversations' },
      { label: 'Enviar mensaje', to: '/messages' },
      { label: 'Campañas', to: '/campaigns' },
    ],
  },
  {
    title: 'Boty Connect',
    items: [
      { label: 'Número de WhatsApp', to: '/accounts' },
      { label: 'Plantillas', to: '/templates' },
      { label: 'Créditos', to: '/credits' },
    ],
  },
  {
    title: 'Administración',
    items: [
      { label: 'Configuración', to: '/settings' },
      { label: 'Eventos técnicos', to: '/webhooks' },
    ],
  },
]

const mobileNavigation = navigation.flatMap(section => section.items)
</script>

<template>
  <div class="min-h-screen bg-slate-950">
    <aside class="fixed inset-y-0 left-0 hidden w-64 border-r border-white/10 bg-slate-900 lg:block">
      <div class="border-b border-white/10 px-6 py-6">
        <p class="text-lg font-semibold">Boty Connect</p>
        <p class="text-xs uppercase tracking-[0.25em] text-emerald-400">Open CRM</p>
      </div>

      <nav class="space-y-6 p-4">
        <section v-for="section in navigation" :key="section.title">
          <p class="mb-2 px-4 text-xs font-semibold uppercase tracking-wider text-slate-600">
            {{ section.title }}
          </p>
          <NuxtLink
            v-for="item in section.items"
            :key="item.to"
            :to="item.to"
            class="block rounded-lg px-4 py-2.5 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white"
            active-class="bg-emerald-400/10 text-emerald-300"
          >
            {{ item.label }}
          </NuxtLink>
        </section>
      </nav>
    </aside>

    <div class="lg:pl-64">
      <header class="flex min-h-16 items-center justify-between border-b border-white/10 px-6">
        <div class="flex gap-3 overflow-x-auto lg:hidden">
          <NuxtLink
            v-for="item in mobileNavigation"
            :key="item.to"
            :to="item.to"
            class="whitespace-nowrap text-sm text-slate-400"
          >
            {{ item.label }}
          </NuxtLink>
        </div>

        <div class="ml-auto flex items-center gap-4">
          <div class="hidden text-right sm:block">
            <p class="text-sm font-medium">{{ user?.name }}</p>
            <p class="text-xs text-slate-500">Empresa</p>
          </div>
          <button class="text-sm text-slate-400 hover:text-white" @click="logout">
            Salir
          </button>
        </div>
      </header>

      <main class="p-6 lg:p-8">
        <slot />
      </main>
    </div>
  </div>
</template>
