<script setup lang="ts">

import {Button} from "@/components/ui/button";
import {History, Plus, Share2, WandSparkles} from "lucide-vue-next";
import {useRouter} from "vue-router";
import {ref} from "vue";
import {Tooltip, TooltipContent, TooltipProvider, TooltipTrigger} from "@/components/ui/tooltip";
import {Label} from "@/components/ui/label";
import Logo from "@/components/Logo.vue";
import ShareModal from "@/components/apps/shared/ShareModal.vue";

const router = useRouter();

const header = ref()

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
                        <Button variant="ghost">
                            <History/>
                        </Button>
                    </TooltipTrigger>
                    <TooltipContent>
                        <p>History</p>
                    </TooltipContent>
                </Tooltip>
            </TooltipProvider>
            <TooltipProvider>
                <Tooltip>
                    <TooltipTrigger as-child>
                        <Button variant="ghost">
                            <WandSparkles/>
                        </Button>
                    </TooltipTrigger>
                    <TooltipContent>
                        <p>Auto Align</p>
                    </TooltipContent>
                </Tooltip>
            </TooltipProvider>
        </div>
        <div class="flex gap-4">
            <TooltipProvider>
                <Tooltip>
                    <TooltipTrigger as-child>
                        <ShareModal>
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
