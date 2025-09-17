<script setup>
import axios from "axios";
import {defineProps, ref, onMounted} from 'vue';

const props = defineProps({
    persons: Array
});
const error = ref(null);
// const persons = ref([]);
const editPersonId = ref(null);
const editName = ref('');
const editAge = ref('');


// onMounted нужен для того, чтобы выполнить код после того как компонент был смонтирован в DOM (отрисован на странице).
onMounted(() => {
    getPersons();
});

const getPersons = async () => {// 1. Объявляем асинхронную функцию
    try {

        const response = await axios.get('/api/persons');// 3. ЖДЁМ ответа от сервера
        persons.value = response.data;// 4. Записываем полученные данные
    }catch (err) { // 5. Если произошла ошибка (сервер не ответил или вернул 500)
        error.value = err.message; // 6. Сохраняем текст ошибки
        console.error('ошибочка парень', err);// 7. Логируем в консоль
    }
};




const UpdatePerson = async () => {
    try {
        console.log(editName.value, editAge.value)
        const response = await axios.patch(`/api/persons/${editPersonId.value}`, {
            name: editName.value,
            age: editAge.value
        });
        console.log('Responseee:',response.data);
        await   getPersons();
        // Сбрасываем после успешного обновления
        editPersonId.value = null;
        editName.value = '';
        editAge.value = '';
    }
 catch (error) {
    console.error('Update error:', error.response?.data || error.message);
}
};

const changeEditPersonID = (id, name, age) => {
    console.log(id); // Выводим ID в консоль
    console.log('работает'); // Подтверждение работы
    editPersonId.value = id; // Устанавливаем ID для редактирования
    editName.value = name;
    editAge.value = age;
};
const isEdit = (id) => {
    return editPersonId.value === id; // Проверяем, совпадает ли ID с текущим редактируемым
};

</script>

<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <!-- Заголовок -->
                <div class="text-center mb-4">
                    <h1 class="display-6 fw-bold text-warning bg-dark py-3 rounded">Это Index:</h1>
                </div>
                <!-- Таблица -->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead class="table-dark">
                        <tr>
                            <th scope="col" class="text-center">ID</th>
                            <th scope="col" class="text-center">Имя</th>
                            <th scope="col" class="text-center">Возраст</th>
                            <th scope="col" class="text-center">Действия</th>
                        </tr>
                        </thead>
                        <!-- Циклом перебираем всех людей -->
                        <tbody >
                        <template v-for="person in persons" :key="person.id">
                        <tr >
                            <th scope="row" class="text-center">{{ person.id }}</th>
                            <td class="text-center">{{ person.name }}</td>
                            <td class="text-center">{{ person.age }}</td>
                            <td class="text-center">
                                <button @click="changeEditPersonID(person.id, person.name,person.age)" class="btn btn-success btn-sm">
                                    Edit
                                </button>
                            </td>
                        </tr>
                        <tr :class="isEdit(person.id)? '' : 'd-none'" >
                            <th scope="row" class="text-center">#</th>
                            <td><input type="text" v-model="editName" class="form-control"></td>
                            <td><input type="number" v-model="editAge" class="form-control"></td>
                            <td class="text-center">
                                <button @click="UpdatePerson()" class="btn btn-success btn-sm">
                                    Update
                                </button>
<!--                                <a href="#" class="btn btn-success btn-sm">-->
<!--                                    <i class="bi bi-pencil"></i> Update-->
<!--                                </a>-->
                            </td>
                        </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.table-hover tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.1);
}
</style>




<!--Директива v-model в Vue.js предназначена для двусторонней привязки данных между компонентами и формой. Она автоматически синхронизирует значение переменной в коде с содержимым поля ввода (например, <input>, <textarea> или <select>). Благодаря этому любое изменение в форме моментально отражается в переменной, и наоборот — если изменяется переменная, форма автоматически обновляется.-->
