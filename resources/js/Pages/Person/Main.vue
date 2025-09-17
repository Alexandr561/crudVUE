<script setup>
import Create from "@/Pages/Person/Create.vue";
import Index from "@/Pages/Person/Index.vue";
import { defineProps } from 'vue';

const props = defineProps({
    persons: Array
});
</script>

<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <!-- Заголовок -->
                <div class="text-center mb-4">
                    <h1 class="display-5 fw-bold text-primary">Main</h1>
                </div>

                <!-- Компонент Create -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <Create></Create>
                    </div>
                </div>

                <!-- Компонент Index -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <Index :persons="persons"></Index>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
