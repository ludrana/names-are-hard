<script setup lang="ts">
import {RouterView, useRoute} from 'vue-router'
import {useColorMode} from "@vueuse/core";
import {watch} from "vue";

const mode = useColorMode();

const route = useRoute()

watch(
    () => route.meta,
    (newMeta) => {
        document.title = newMeta.title
    },
    { immediate: true }
)
</script>

<template>
  <RouterView/>
</template>

<style scoped>

</style>
