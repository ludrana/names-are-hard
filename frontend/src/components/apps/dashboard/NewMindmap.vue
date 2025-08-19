<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle>New Map</DialogTitle>
                <DialogDescription>
                    Enter a name for your new map.
                </DialogDescription>
            </DialogHeader>

            <div class="flex flex-col space-y-4">
                <div class="grid flex-1 gap-2">
                    <Label for="map-name">Name</Label>
                    <Input id="map-name" v-model="name" placeholder="My Awesome Map"/>
                </div>

                <!-- Error Message -->
                <div v-if="error" class="text-sm text-red-500">{{ error }}</div>
            </div>

            <DialogFooter class="pt-4">
                <Button type="button" variant="outline" @click="close" :disabled="loading">
                    Cancel
                </Button>
                <Button type="submit" @click="submit" :disabled="loading || !name.trim()">
                    {{ loading ? 'Creating...' : 'Create' }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>

<script setup lang="ts">
import {ref} from 'vue';
import axios from 'axios';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import {Input} from "@/components/ui/input";
import {Button} from "@/components/ui/button";
import {Label} from "reka-ui";

const emit = defineEmits<{
    (e: 'submit', name: string): void;
}>();

const isOpen = ref(false);
const name = ref('');
const loading = ref(false);
const error = ref('');

async function submit() {
    const trimmedName = name.value.trim();
    if (!trimmedName) return;

    loading.value = true;
    error.value = '';

    try {
        const response = await axios.post(import.meta.env.VITE_BACKEND_URL + '/map',
            {
                name: trimmedName
            },
            {
                withCredentials: true
            }
        );

        if (response.status === 200) {
            emit('submit', response.data.map.id);
            isOpen.value = false;
            name.value = '';
        }
    } catch (err: any) {
        console.error(err);
        error.value = err.response?.data?.message || 'Failed to create map.';
    } finally {
        loading.value = false;
    }
}

function open() {
    isOpen.value = true;
}

function close() {
    if (loading.value) return;
    isOpen.value = false;
    name.value = '';
    error.value = '';
}

defineExpose({open, close});
</script>
