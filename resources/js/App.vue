<template>
    <div style="padding: 20px; background: gray;">
        <h1>這是我的 Vue 3 作品集</h1>
        <p>目前計數：{{ count }}</p>
        <button @click="count++">點我加 1</button>
    </div>
</template>

<script setup>
import { ref } from 'vue';
const count = ref(0);
</script>