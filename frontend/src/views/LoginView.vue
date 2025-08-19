<script setup lang="ts">
import LoginForm from '@/components/apps/login/LoginForm.vue'
import {Toaster} from '@/components/ui/sonner'
import 'vue-sonner/style.css'
</script>

<template>
  <div class="bg-background flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
    <div class="w-full max-w-md">
        <Toaster/>
      <LoginForm />
    </div>
  </div>
</template>
