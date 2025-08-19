<script setup lang="ts">

import FeatureItem from "@/components/apps/index/FeatureItem.vue";

const list = [1, 2, 3]
</script>

<template>
  <ul>
    <li v-for="item in list" class="flex even:flex-row-reverse">
      <FeatureItem>{{ item }}</FeatureItem>
    </li>
  </ul>
</template>

<style scoped>

</style>
