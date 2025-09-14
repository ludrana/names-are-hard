<script setup lang="ts">
import {Button} from "@/components/ui/button"
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from "@/components/ui/dialog"
import {Input} from "@/components/ui/input"
import {Label} from "@/components/ui/label"
import {CheckIcon, ChevronDown, SendHorizontal} from "lucide-vue-next";
import {DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger} from "@/components/ui/dropdown-menu";
import axios from "axios";
import {toast} from "vue-sonner";
import {ref} from "vue";
import {useRoute} from "vue-router";

const shared = ref([])
const owner = ref();
const route = useRoute();
const permission = ref(1);
const email = ref('')
const errorMessage = ref('')

const props = defineProps<{
    currentUser: any
}>()

async function onOpenChange(open) {
    if (open) {
        await loadShares()
    }
}

async function loadShares() {
    try {
        const response = await axios.get(import.meta.env.VITE_BACKEND_URL + '/map/' + route.params.id + '/share-list', {
            withCredentials: true
        })

        if (response.status === 200) {
            shared.value = response.data.shared
            owner.value = response.data.owner
        } else {
            toast.error('Failed to load share data')
        }
    } catch (error) {
        console.error('Error fetching share data:', error)
        toast.error('Failed to load share data')
    }
}

function setAccessLevel(level: number) {
    permission.value = level
}

const sendInvite = async () => {
    const emailValue = email.value.trim()

    if (!emailValue) {
        errorMessage.value = 'Please enter an email address.'
        return
    }
    errorMessage.value = ''
    axios.post(
        import.meta.env.VITE_BACKEND_URL + '/map/' + route.params.id + '/share',
        {
            email: emailValue,
            permission: permission.value
        },
        {
            withCredentials: true
        }
    ).then(response => {
        if (response.status === 200) {
            const newUser = {
                id: response.data.id,
                user: response.data.user,
                permission: response.data.permission,
                status: response.data.status,
            }
            shared.value.push(newUser)
            email.value = ''
            toast.success('Invitation sent!')
        }
    })
        .catch(error => {
            toast.error('Failed to send invite')
        })
}

function revokeAccess(id) {
    axios.delete(
        `${import.meta.env.VITE_BACKEND_URL}/map/share/${id}`,
        {
            withCredentials: true,
        }
    )
        .then(response => {
            if (response.status === 204) {
                const index = shared.value.findIndex(el => el.id === id)
                if (index !== -1) {
                    shared.value.splice(index, 1)
                    toast.success('Access revoked successfully')
                }
            }
        })
        .catch(error => {
            const message =
                error.response?.data?.message ||
                error.response?.status === 403
                    ? 'You do not have permission to revoke this invite'
                    : 'Failed to revoke access. Please try again.'

            toast.error(message)
        })
}

</script>

<template>
    <Dialog @update:open="onOpenChange">
        <DialogTrigger>
            <slot></slot>
        </DialogTrigger>
        <DialogContent class="max-w-[60vw] grid-rows-[auto_minmax(0,1fr)_auto] p-0 max-h-[90dvh]">
            <DialogHeader class="p-6 pb-3">
                <DialogTitle>Share this mindmap</DialogTitle>
                <DialogDescription v-if="props.currentUser.id === owner?.id">Send invites to start working together
                </DialogDescription>
                <div
                    v-if="props.currentUser.id === owner?.id"
                    class="flex gap-2 items-center"
                >
                    <Input
                        :placeholder="'Enter email...'"
                        v-model="email"
                        class="flex-grow { 'border-red-500': errorMessage }"
                    />

                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button variant="outline" class="min-w-[100px] flex items-center justify-between">
                                <span>{{ permission === 1 ? 'Read-only' : 'Edit' }}</span>
                                <ChevronDown class="h-4 w-4 ml-1"/>
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end" class="w-32">
                            <DropdownMenuItem @click="setAccessLevel(1)">
                            <span class="flex items-center">
                                <CheckIcon v-if="permission === 1" class="h-4 w-4 mr-2"/>
                                Read-only
                            </span>
                            </DropdownMenuItem>
                            <DropdownMenuItem @click="setAccessLevel(2)">
                            <span class="flex items-center">
                                <CheckIcon v-if="permission === 2" class="h-4 w-4 mr-2"/>
                                Edit
                            </span>
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>

                    <Button @click="sendInvite">
                        <SendHorizontal/>
                    </Button>
                </div>
                <p v-if="errorMessage" class="mt-1 text-sm text-red-500 px-6">
                    {{ errorMessage }}
                </p>
            </DialogHeader>

            <div class="grid gap-4 pb-4 overflow-y-auto px-6">
                <div v-if="owner" class="flex justify-between items-center py-2 border-b last:border-b-0">
                    <div class="flex items-center">
                        <Label class="font-medium">{{ owner.username }}</Label>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-purple-600 font-medium">Owner</span>
                    </div>
                </div>

                <div
                    v-for="item in shared"
                    :key="item.id"
                    class="flex justify-between items-center py-2 border-b last:border-b-0"
                >
                    <div class="flex items-center">
                        <Label class="font-medium">{{ item.user.username }}</Label>
                    </div>

                    <div class="flex items-center space-x-4">
                        <span :class="{
                        'text-gray-600': item.permission === 1,
                        'text-blue-600': item.permission === 2,
                    }">
                        {{ item.permission === 1 ? 'Read-only' : item.permission === 2 ? 'Edit' : 'Owner' }}
                    </span>

                        <span :class="{
                        'text-yellow-600': item.status === 1,
                        'text-green-600': item.status === 2
                    }">
                        {{ item.status === 1 ? 'Pending' : 'Accepted' }}
                    </span>

                        <Button
                            v-if="props.currentUser.id === owner.id"
                            variant="destructive"
                            size="sm"
                            @click="revokeAccess(item.id)"
                        >
                            Revoke
                        </Button>
                    </div>
                </div>
            </div>

        </DialogContent>
    </Dialog>
</template>

<style scoped>

</style>
