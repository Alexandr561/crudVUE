<script setup>
import { ref } from 'vue';
import axios from 'axios';

const name = ref(''); // Референс на имя с реактивностью
const age = ref(''); // Референс на возраст с реактивностью

const addPerson = async () => {
    try {
        const response = await axios.post('/api/persons', { // Отправляем POST-запрос
            name: name.value,
            age: age.value
        });
        console.log(response.data); // Логируем ответ сервера
        // Очищаем поля после успешной отправки
        name.value = '';
        age.value = '';
    } catch (error) {
        console.error(error.response ? error.response.data : error.message); // Обработка ошибок
    }
};



</script>



<template>
    <h1 class="w-97 mx-auto pt-8 bg-amber-700 mb-10">Это Create: </h1>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="mb-3">
                    <label for="name" class="form-label">Name:</label>
                    <input type="text" v-model="name" class="form-control w-100" id="name" placeholder="Enter name" required>
                </div>

                <div class="mb-3">
                    <label for="age" class="form-label">Age:</label>
                    <input type="number" v-model="age" class="form-control w-100" id="age" placeholder="Enter age" required>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    <button @click="addPerson" type="submit" class="btn btn-primary bg-primary text-white px-4 py-2 rounded-pill shadow-sm" style="background-color: #007bff;">Create Person</button>
                </div>
            </div>
        </div>
    </div>



</template>

<style scoped>

</style>
