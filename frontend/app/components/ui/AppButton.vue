<script setup lang="ts">
interface Props {
  type?: 'button' | 'submit' | 'reset'
  variant?: 'primary' | 'secondary' | 'destructive' | 'outline' | 'default'
  size?: 'sm' | 'md' | 'lg'
  loading?: boolean
  disabled?: boolean
  fullWidth?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  type: 'button',
  variant: 'primary',
  size: 'md',
  loading: false,
  disabled: false,
  fullWidth: false,
})

const buttonClasses = computed(() => {
  const classes = ['btn']
  
  // Variant
  if (props.variant === 'primary') classes.push('btn-primary')
  if (props.variant === 'secondary') classes.push('btn-secondary')
  if (props.variant === 'destructive') classes.push('btn-destructive')
  if (props.variant === 'outline') classes.push('border border-input bg-background hover:bg-accent hover:text-accent-foreground')
  if (props.variant === 'default') classes.push('btn-default')
  
  // Size
  if (props.size === 'sm') classes.push('h-9 px-3')
  if (props.size === 'md') classes.push('h-10 px-4 py-2')
  if (props.size === 'lg') classes.push('h-11 px-8')
  
  // Full width
  if (props.fullWidth) classes.push('w-full')
  
  return classes.join(' ')
})
</script>

<template>
  <button
    :type="type"
    :disabled="disabled || loading"
    :class="buttonClasses"
  >
    <svg
      v-if="loading"
      class="animate-spin -ml-1 mr-2 h-4 w-4"
      xmlns="http://www.w3.org/2000/svg"
      fill="none"
      viewBox="0 0 24 24"
    >
      <circle
        class="opacity-25"
        cx="12"
        cy="12"
        r="10"
        stroke="currentColor"
        stroke-width="4"
      />
      <path
        class="opacity-75"
        fill="currentColor"
        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
      />
    </svg>
    <slot />
  </button>
</template>

