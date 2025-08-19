<script setup lang="ts">
import {onMounted, onUnmounted, ref} from "vue";

let scrollTopButton = ref(null);

onMounted(() => {
  window.addEventListener("scroll", handleScroll);
});

onUnmounted(() => {
  window.removeEventListener("scroll", handleScroll);
});

function scrollToTop() {
  window.scrollTo({top: 0, behavior: "smooth"});
}

const handleScroll = () => {
  if (window.scrollY > 0) {
    scrollTopButton.value.classList.remove("invisible");
  } else {
    scrollTopButton.value.classList.add("invisible");
  }
};

</script>

<template>
  <div
    ref="scrollTopButton"
    class="invisible sticky w-full flex justify-end bottom-0 pb-3 pr-5 transition"
  >
    <div class="hover:text-gray-400 transition rounded-xl p-2 bg-white">
      <button @click="scrollToTop">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="24" height="24" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          class="lucide lucide-move-up-icon lucide-move-up"
          aria-label="scroll to top"
        >
          <path d="M8 6L12 2L16 6"/><path d="M12 2V22"/>
        </svg>
      </button>
    </div>
  </div>
</template>

<style scoped>

</style>
