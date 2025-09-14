<script setup lang="ts">

import {Button} from "@/components/ui/button";
import {History, Moon, Plus, Share2, Sun} from "lucide-vue-next";
import {useRouter} from "vue-router";
import {ref} from "vue";
import {Tooltip, TooltipContent, TooltipProvider, TooltipTrigger} from "@/components/ui/tooltip";
import {Label} from "@/components/ui/label";
import Logo from "@/components/Logo.vue";
import ShareModal from "@/components/apps/shared/ShareModal.vue";
import HistoryModal from "@/components/apps/editor/HistoryModal.vue";
import {useColorMode} from "@vueuse/core";

const router = useRouter();

const header = ref()
const mode = useColorMode();

// Expose the DOM element to parent components
defineExpose({header})

const props = defineProps<{
    addNode: Function,
    user: any
}>()

</script>

<template>
    <header ref="header" class="flex justify-between items-center py-4 px-5">
        <div class="flex gap-3 items-center">
            <Logo @click="router.push('/dashboard')"/>
            <TooltipProvider>
                <Tooltip>
                    <TooltipTrigger as-child>
                        <Button @click="props.addNode" variant="ghost">
                            <Plus/>
                        </Button>
                    </TooltipTrigger>
                    <TooltipContent>
                        <p>New Node</p>
                    </TooltipContent>
                </Tooltip>
            </TooltipProvider>

            <TooltipProvider>
                <Tooltip>
                    <TooltipTrigger as-child>
                        <HistoryModal>
                            <Button variant="ghost">
                                <History/>
                            </Button>
                        </HistoryModal>
                    </TooltipTrigger>
                    <TooltipContent>
                        <p>History</p>
                    </TooltipContent>
                </Tooltip>
            </TooltipProvider>
        </div>
        <div class="flex gap-4">
            <Button variant="ghost" @click="mode = mode === 'dark' ? 'light' : 'dark'">
                <Sun v-if="mode === 'light'"/>
                <Moon v-else/>
            </Button>
            <TooltipProvider>
                <Tooltip>
                    <TooltipTrigger as-child>
                        <ShareModal :currentUser="props.user">
                            <Button variant="ghost">
                                <Share2/>
                            </Button>
                        </ShareModal>
                    </TooltipTrigger>
                    <TooltipContent>
                        <p>Share</p>
                    </TooltipContent>
                </Tooltip>
            </TooltipProvider>
            <Label>{{ props.user.username }}</Label>
        </div>
    </header>
</template>

<style scoped>
</style>
