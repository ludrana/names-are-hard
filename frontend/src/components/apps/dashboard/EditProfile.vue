<template>
  <Dialog v-model:open="isOpen">
    <DialogContent class="sm:max-w-md">
      <DialogHeader>
        <DialogTitle>Edit Profile</DialogTitle>
      </DialogHeader>

      <div class="grid gap-4 py-4">
        <!-- Username -->
        <div class="grid grid-cols-4 items-center gap-4">
          <Label for="username" class="text-right">Username</Label>
          <Input id="username" v-model="form.username" class="col-span-3"/>
          <div v-if="error" class="text-sm text-red-500">{{ error }}</div>
        </div>

        <!-- Email (Read-only) -->
        <div class="grid grid-cols-4 items-center gap-4">
          <Label for="email" class="text-right">Email</Label>
          <Input id="email" v-model="form.email" disabled class="col-span-3"/>
        </div>
      </div>

      <DialogFooter class="pt-4">
        <Button type="button" variant="outline" @click="close" :disabled="loading">
          Cancel
        </Button>
        <Button type="submit" @click="save" :disabled="loading || !form.username?.trim()">
          {{ loading ? 'Saving...' : 'Save' }}
        </Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>

<script setup lang="ts">
import {ref, watch} from 'vue';
import {Button} from "@/components/ui/button";
import {Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle,} from '@/components/ui/dialog'
import {Input} from "@/components/ui/input";
import {Label} from "@/components/ui/label";
import axios from "axios";

const props = defineProps<{
  user: {
    id: number;
    username: string;
    email: string;
  } | null;
}>();

const emit = defineEmits<{
  (e: 'update:username', value: string): void;
  (e: 'close'): void;
}>();

const isOpen = ref(false);
const form = ref({
  username: props.user?.username,
  email: props.user?.email
});
const loading = ref(false);
const error = ref('');

// Sync form when user prop changes
watch(
    () => props.user,
    (newUser) => {
      form.value = {
        username: newUser?.username,
        email: newUser?.email
      };
    }
);

function open() {
  isOpen.value = true;
}

function close() {
  isOpen.value = false;
  emit('close');
}

async function save() {
  const trimmedName = form.value.username?.trim();
  if (!trimmedName) return;

  loading.value = true;
  error.value = '';

  try {
    const response = await axios.post(import.meta.env.VITE_BACKEND_URL + '/user',
        {
          username: trimmedName
        },
        {
          withCredentials: true
        }
    );

    if (response.status === 200) {
      emit('update:username', trimmedName);
      isOpen.value = false;
    }
  } catch (err: any) {
    console.error(err);
    error.value = err.response?.data?.message;
  } finally {
    loading.value = false;
  }
}

defineExpose({open, close});
</script>
