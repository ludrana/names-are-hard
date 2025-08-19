<script setup lang="ts">

import Header from "@/components/apps/index/Header.vue";
import {Button} from "@/components/ui/button";
import Features from "@/components/apps/index/Features.vue";
import ScrollUp from "@/components/ScrollUp.vue";
import {useRouter} from "vue-router";

const router = useRouter()
</script>

<template>
  <Header/>
  <div class="flex flex-col content-center items-center h-screen justify-center">
    <img src="../assets/logo.svg" class="size-28" alt="logo">
    <p class="m-2 text-7xl font-bold text-center w-2/3">
        The Greatest Mindmapping Software Ever
    </p>
    <p class="m-2 text-4xl italic">
      ...and that's not Vue.js logo upside down (true)
    </p>
    <Button class="m-4" @click="router.push('login')">Why not try now?</Button>
  </div>
  <Features/>
  <ScrollUp/>
</template>

<style scoped>

</style>
