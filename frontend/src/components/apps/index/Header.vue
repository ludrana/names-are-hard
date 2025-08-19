<script setup lang="ts">
import {Button} from "@/components/ui/button";
import {useRouter} from "vue-router";
import {useColorMode} from "@vueuse/core";
import {Sun, Moon} from 'lucide-vue-next'

const router = useRouter();
const mode = useColorMode();
</script>

<template>
    <header class="flex justify-end items-center gap-4 p-2.5">
        <Button variant="ghost" @click="mode = mode === 'dark' ? 'light' : 'dark'">
            <Sun v-if="mode === 'light'"/>
            <Moon v-else/>
        </Button>
        <Button @click="router.push('login')" variant="secondary">Login</Button>
        <Button @click="router.push('sign-up')">Sign Up</Button>
    </header>
</template>

<style scoped>
</style>
