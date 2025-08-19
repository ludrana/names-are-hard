<script setup lang="ts">
import {Button} from "@/components/ui/button";
import {useRouter} from "vue-router";
import {useColorMode} from "@vueuse/core";
import {Moon, Plus, Sun} from 'lucide-vue-next'
import {
    Menubar,
    MenubarContent,
    MenubarItem,
    MenubarMenu,
    MenubarSeparator,
    MenubarTrigger
} from "@/components/ui/menubar";
import axios from "axios";
import {goToPage} from "@/lib/utils.ts";
import {Dialog,} from '@/components/ui/dialog'
import NewMindmap from "@/components/apps/dashboard/NewMindmap.vue";
import {ref} from "vue";
import EditProfile from "@/components/apps/dashboard/EditProfile.vue";
import Logo from "@/components/Logo.vue";

const router = useRouter();
const mode = useColorMode();
const props = defineProps(['user']);

const newMapModal = ref();

function openNewMapModal() {
    newMapModal.value?.open();
}

function handleNewMap(id: number) {
    goToPage('/editor/' + id);
}

const editProfileModal = ref();

function openEditProfileModal() {
    editProfileModal.value.open();
}

const emit = defineEmits(['update:user']);

function onUpdateUsername(newUsername: string) {
    const updatedUser = {
        ...props.user,
        username: newUsername
    };
    emit('update:user', updatedUser);
}

const logout = () => {
    axios.post(import.meta.env.VITE_BACKEND_URL + '/logout',
        null,
        {
            withCredentials: true
        })
        .then(() => {
                goToPage('/');
            }
        )
}
</script>

<template>
    <header class="flex justify-between items-center gap-4 p-2.5">
        <div class="flex justify-between items-center gap-4 w-fit">
            <Logo/>
            <Button @click="openNewMapModal">
                <Plus/>
                New Mindmap
            </Button>
        </div>
        <div class="flex justify-between items-center gap-4 w-fit">
            <Button variant="ghost" @click="mode = mode === 'dark' ? 'light' : 'dark'">
                <Sun v-if="mode === 'light'"/>
                <Moon v-else/>
            </Button>
            <Menubar class="w-fit">
                <MenubarMenu>
                    <MenubarTrigger>
                        {{ props?.user?.username }}
                    </MenubarTrigger>
                    <Dialog>
                        <MenubarContent>
                            <MenubarItem @click="openEditProfileModal()">
                                Edit Profile
                            </MenubarItem>
                            <MenubarSeparator/>
                            <MenubarItem @click="logout()">Log Out</MenubarItem>
                        </MenubarContent>
                    </Dialog>
                </MenubarMenu>
            </Menubar>
        </div>
    </header>

    <NewMindmap ref="newMapModal" @submit="handleNewMap"/>
    <EditProfile ref="editProfileModal" :user="props.user" @update:username="onUpdateUsername"/>
</template>

<style scoped>
</style>
