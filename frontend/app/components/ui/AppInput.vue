<script setup lang="ts">
interface Props {
  modelValue: string
  label?: string
  type?: 'text' | 'email' | 'password' | 'number'
  placeholder?: string
  error?: string | null
  disabled?: boolean
  required?: boolean
  autocomplete?: string
}

interface Emits {
  (e: 'update:modelValue', value: string): void
  (e: 'blur'): void
}

const props = withDefaults(defineProps<Props>(), {
  type: 'text',
  error: null,
  disabled: false,
  required: false,
})

const emit = defineEmits<Emits>()

const inputId = useId()
const hasError = computed(() => !!props.error)

const handleInput = (event: Event) => {
  const target = event.target as HTMLInputElement
  emit('update:modelValue', target.value)
}

const handleBlur = () => {
  emit('blur')
}
</script>

<template>
  <div class="w-full">
    <label 
      v-if="label" 
      :for="inputId"
      class="block text-sm font-medium mb-1.5"
      :class="hasError ? 'text-destructive' : 'text-foreground'"
    >
      {{ label }}
      <span v-if="required" class="text-destructive ml-0.5">*</span>
    </label>
    
    <input
      :id="inputId"
      :type="type"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      :required="required"
      :autocomplete="autocomplete"
      :aria-invalid="hasError"
      :aria-describedby="hasError ? `${inputId}-error` : undefined"
      class="input"
      :class="{
        'border-destructive focus-visible:ring-destructive': hasError,
      }"
      @input="handleInput"
      @blur="handleBlur"
    />
    
    <p
      v-if="hasError"
      :id="`${inputId}-error`"
      class="mt-1.5 text-sm text-destructive"
    >
      {{ error }}
    </p>
  </div>
</template>

