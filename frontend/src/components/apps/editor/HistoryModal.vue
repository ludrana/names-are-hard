<template>
    <Dialog @update:open="onOpenChange">
        <DialogTrigger>
            <slot></slot>
        </DialogTrigger>

        <DialogContent class="min-w-[90vw] h-[90vh] max-w-none max-h-screen overflow-hidden p-0">
            <DialogTitle class="sr-only">History</DialogTitle>
            <div class="flex">
                <div class="w-1/3 border-r bg-muted/50 flex flex-col">
                    <div class="p-4 border-b">
                        <h3 class="font-semibold">Editing History</h3>
                    </div>
                    <ScrollArea class="flex-1">
                        <div class="p-2">
                            <div
                                v-for="edit in history"
                                :key="edit.id"
                                class="p-3 mb-2 rounded-md cursor-pointer transition-colors"
                                :class="selectedEdit?.id === edit.id ? 'bg-primary/20 border-l-4 border-primary' : 'hover:bg-accent'"
                                @click="selectEdit(edit)"
                            >
                                <div class="font-medium">{{ edit.author.username }}</div>
                                <div class="text-sm text-muted-foreground">
                                    {{ formatDate(edit.entryDate) }}
                                </div>
                            </div>
                        </div>
                    </ScrollArea>
                </div>

                <!-- Right: VueFlow Preview -->
                <div class="flex-1 relative">
                    <div class="p-4 border-b flex">
                        <h3 class="font-semibold">Preview</h3>
                    </div>

                    <div v-if="selectedEdit" class="w-full h-full">
                        <VueFlow
                            :id="'preview'"
                            ref="flowInstance"
                            :nodes="selectedEdit.nodes"
                            :edges="selectedEdit.edges"
                            fit-view-on-init
                            :pan-on-drag="true"
                            :zoom-on-scroll="true"
                            :nodes-draggable="false"
                            :nodes-connectable="false"
                            :elements-selectable="false"
                            class="w-full h-full"
                        >
                            <template #node-custom="nodeProps">
                                <CustomNode
                                    :data="nodeProps.data"
                                    :id="nodeProps.id"
                                    add-child=""
                                    add-sibling=""
                                    remove-node=""
                                />
                            </template>
                        </VueFlow>
                    </div>

                    <div v-else class="w-full h-full flex items-center justify-center text-muted-foreground">

                    </div>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>

<script setup>
import {ref} from 'vue'
import {VueFlow} from '@vue-flow/core'
import {Dialog, DialogContent, DialogTitle, DialogTrigger} from '@/components/ui/dialog'
import axios from "axios";
import {toast} from "vue-sonner";
import {useRoute} from "vue-router";
import {ScrollArea} from "@/components/ui/scroll-area";
import CustomNode from "@/components/apps/editor/CustomNode.vue";

const selectedEdit = ref(null)
const history = ref([])
const route = useRoute();
const flowInstance = ref()

async function onOpenChange(open) {
    if (open) {
        await loadHistory()
    }
}

async function loadHistory() {
    try {
        const response = await axios.get(import.meta.env.VITE_BACKEND_URL + '/map/' + route.params.id + '/history', {
            withCredentials: true
        })

        if (response.status === 200) {
            history.value = response.data
            if (history.value.length > 0) {
                selectEdit(history.value[0])
            }
        } else {
            toast.error('Failed to load history')
        }
    } catch (error) {
        console.error('Error fetching history:', error)
        toast.error('Failed to load history')
    }
}

const selectEdit = (edit) => {
    selectedEdit.value = edit
}

const formatDate = (isoString) => {
    const date = new Date(isoString)
    return new Intl.DateTimeFormat('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    }).format(date)
}
</script>

<style scoped>

</style>
