<script setup lang="ts">
interface Props {
  variant?: 'default' | 'destructive' | 'success' | 'warning'
  title?: string
  dismissible?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  variant: 'default',
  dismissible: false,
})

const emit = defineEmits<{
  (e: 'dismiss'): void
}>()

const show = ref(true)

const alertClasses = computed(() => {
  const classes = ['relative w-full rounded-lg border p-4']
  
  if (props.variant === 'destructive') {
    classes.push('border-destructive/50 text-destructive bg-destructive/10')
  } else if (props.variant === 'success') {
    classes.push('border-primary/50 text-primary bg-primary/10')
  } else if (props.variant === 'warning') {
    classes.push('border-yellow-500/50 text-yellow-700 bg-yellow-50')
  } else {
    classes.push('border-border bg-background')
  }
  
  return classes.join(' ')
})

const handleDismiss = () => {
  show.value = false
  emit('dismiss')
}
</script>

<template>
  <div v-if="show" :class="alertClasses" role="alert">
    <div class="flex items-start justify-between gap-2">
      <div class="flex-1">
        <h5 v-if="title" class="mb-1 font-medium leading-none tracking-tight">
          {{ title }}
        </h5>
        <div class="text-sm [&_p]:leading-relaxed">
          <slot />
        </div>
      </div>
      <button
        v-if="dismissible"
        type="button"
        class="opacity-70 hover:opacity-100 transition-opacity"
        @click="handleDismiss"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="18"
          height="18"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <line x1="18" y1="6" x2="6" y2="18" />
          <line x1="6" y1="6" x2="18" y2="18" />
        </svg>
        <span class="sr-only">Закрыть</span>
      </button>
    </div>
  </div>
</template>

