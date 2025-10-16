<script setup lang="ts">

import axios from "axios";
import {onMounted, ref} from "vue";
import DashboardHeader from "@/components/apps/dashboard/DashboardHeader.vue";
import DashboardTable from "@/components/apps/dashboard/DashboardTable.vue";
import {goToPage} from "@/lib/utils.ts";
import {toast} from "vue-sonner";
import {Toaster} from "@/components/ui/sonner";
import ScrollUp from "@/components/ScrollUp.vue";

let user = ref(null);
const maps = ref([]);

onMounted(() => {
        axios.get(import.meta.env.VITE_BACKEND_URL + '/dashboard', {
            withCredentials: true
        })
            .then(response => {
                if (response.status === 200) {
                    user.value = response.data.user;
                    maps.value = response.data.maps
                }
            })
            .catch(error => {
                if (error.status === 401) {
                    goToPage('/')
                } else {
                    toast.error('Womp womp');
                    console.error(error);
                }
            })
    }
)
</script>

<template>
    <DashboardHeader v-if="user" :user="user" @update:user="updated => user = updated"/>
    <DashboardTable v-if="user" :data="maps"/>
    <Toaster/>
    <ScrollUp/>
</template>

<style scoped>

</style>
