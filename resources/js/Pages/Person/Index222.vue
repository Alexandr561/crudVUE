<script setup>
import Index222 from "@/Pages/Person/Index222.vue";
import Create from "@/Pages/Person/Create.vue";
import { ref, computed, onMounted } from 'vue';
import axios from "axios";
import { defineProps } from 'vue';
// const name = ref('Vasya'); // Референс на имя
// const age = ref(20); // Референс на возраст
//
// const num1 = ref(10);
// const num2 = ref(20);
// const sum = computed(() => {
//     return num1.value + num2.value;
// });
//
// const vasyaName = computed(()=>{
//    return name.value + ' не работает'
// });
//
// // Данные (обычно приходят из props или store)
// const persons = ref([
//     { name: 'Alice', age: 25 },
//     { name: 'Bob', age: 18 },
//     { name: 'Charlie', age: 30 },
//     { name: 'David', age: 22 }
// ])
//
// // Вычисляемое свойство
// const personAgeMoreTwenty = computed(() => {
//     return persons.value.filter(person => person.age > 20)
// })
//
// // Методы
// const sayHello = () => {
//     console.log('Hello');
// };
// const sayHi = () => {
//     console.log('hi');
// };

// axios!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
const persons = ref([]);
const loading = ref(false);
const error = ref(null);

const props = defineProps({
    persons: Array
});

onMounted(() => {
    // getPosts();
    // getPersons();
});

// const getPersons = async () => {
//     axios.get('/persons')
//         .then((response) => {
//             persons.value = response.data;
//     });
// };

// const getPersons = async () => {// 1. Объявляем асинхронную функцию
//     try {
//         loading.value = true;// 2. Показываем индикатор загрузки
//         const response = await axios.get('/persons');// 3. ЖДЁМ ответа от сервера
//         persons.value = response.data;// 4. Записываем полученные данные
//     }catch (err) { // 5. Если произошла ошибка (сервер не ответил или вернул 500)
//         error.value = err.message; // 6. Сохраняем текст ошибки
//         console.error('ошибочка парень', err);// 7. Логируем в консоль
//     }finally {// 8. Этот блок выполнится ВСЕГДА, даже если была ошибка
//         loading.value = false;// 9. Скрываем индикатор загрузки
//     }
// };
//
// const getPosts = () => {
//     axios.get('/profile')
//         .then((response) => {
//             console.log(response.data);
//         });
// };

</script>


<template>
    <div class="w-96 mx-auto pt-8">
        <h1>Indexxx</h1>

        <!--        <div>-->
        <!--            <p>Job: {{ vasyaName }}</p>-->
        <!--        </div>-->
        <!--        <div>-->
        <!--            <p>Сумма чисел: {{ sum }}</p>-->
        <!--        </div>-->
        <!--        <button @click="sayHello" class="bg-blue-500 text-white px-4 py-2 rounded-md mr-2">hello</button>-->
        <!--        <button @click="sayHi" class="bg-green-500 text-white px-4 py-2 rounded-md">hi</button>-->

        <!--   -->
        <!--    <div>Имя: {{ name }}, Возраст: {{ age }}</div>-->
        <!--    <div>-->
        <!--        <Index222>-->
        <!--        </Index222>-->
        <!--    </div>-->

        <!--    <div>-->
        <div v-if="loading">идёт загрузка.....</div>
        <div v-else>
            <h2>Люди :</h2>
            <ul>
                <li v-for="person in persons" :key="person.name">
                    <div>{{ person.name }}</div>
                    <div>{{ person.age }}</div>
                </li>
            </ul>
        </div>

        <div class="mt-10">
            <Create></Create>
        </div>
    </div>
    <!--        <h2>Люди старше 20 лет:</h2>-->
    <!--        <ul>-->
    <!--            <li v-for="person in personAgeMoreTwenty" :key="person.name">-->
    <!--                {{ person.name }} - {{ person.age }} лет-->
    <!--            </li>-->
    <!--        </ul>-->
    <!--    </div>-->
</template>
