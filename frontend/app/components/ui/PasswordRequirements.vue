<script setup lang="ts">
interface Props {
  requirements: {
    minLength: boolean
    hasLowerCase: boolean
    hasUpperCase: boolean
    hasNumber: boolean
  }
}

defineProps<Props>()
</script>

<template>
  <div class="mt-2 space-y-1.5 rounded-md bg-muted p-3 text-sm">
    <p class="font-medium text-foreground mb-2">Требования к паролю:</p>
    
    <div class="space-y-1">
      <div class="flex items-center gap-2" :class="requirements.minLength ? 'text-primary' : 'text-muted-foreground'">
        <svg
          class="h-4 w-4"
          :class="requirements.minLength ? 'text-primary' : 'text-muted-foreground'"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            v-if="requirements.minLength"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M5 13l4 4L19 7"
          />
          <circle
            v-else
            cx="12"
            cy="12"
            r="10"
            stroke-width="2"
          />
        </svg>
        <span>Минимум 8 символов</span>
      </div>

      <div class="flex items-center gap-2" :class="requirements.hasLowerCase ? 'text-primary' : 'text-muted-foreground'">
        <svg
          class="h-4 w-4"
          :class="requirements.hasLowerCase ? 'text-primary' : 'text-muted-foreground'"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            v-if="requirements.hasLowerCase"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M5 13l4 4L19 7"
          />
          <circle
            v-else
            cx="12"
            cy="12"
            r="10"
            stroke-width="2"
          />
        </svg>
        <span>Хотя бы одна строчная буква</span>
      </div>

      <div class="flex items-center gap-2" :class="requirements.hasUpperCase ? 'text-primary' : 'text-muted-foreground'">
        <svg
          class="h-4 w-4"
          :class="requirements.hasUpperCase ? 'text-primary' : 'text-muted-foreground'"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            v-if="requirements.hasUpperCase"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M5 13l4 4L19 7"
          />
          <circle
            v-else
            cx="12"
            cy="12"
            r="10"
            stroke-width="2"
          />
        </svg>
        <span>Хотя бы одна заглавная буква</span>
      </div>

      <div class="flex items-center gap-2" :class="requirements.hasNumber ? 'text-primary' : 'text-muted-foreground'">
        <svg
          class="h-4 w-4"
          :class="requirements.hasNumber ? 'text-primary' : 'text-muted-foreground'"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            v-if="requirements.hasNumber"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M5 13l4 4L19 7"
          />
          <circle
            v-else
            cx="12"
            cy="12"
            r="10"
            stroke-width="2"
          />
        </svg>
        <span>Хотя бы одна цифра</span>
      </div>
    </div>
  </div>
</template>

