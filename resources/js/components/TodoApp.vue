<template>
    <div class="p-6 max-w-md mx-auto bg-white rounded-xl shadow-md space-y-4">
        <h1 class="text-2xl font-bold">ToDo-App</h1>  
        <form @submit.prevent="addTask" class="space-y-2">
            <input type="text" class="w-full p-2 border rounded" placeholder="Neue Aufgabe" v-model="newTask" />
            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded">Hinzufügen</button>
        </form>
        <ul class="space-y-2">
            <li v-for="(task, index) in tasks" :key="index" class="flex items-center p-2 border-b">
                <input type="checkbox" v-model="task.done" @change="toggleTask(task)" />&nbsp;
                {{ task.id }}&nbsp;
                <span :class="{ 'line-through': task.done }">{{ task.name }}</span>&nbsp;
                <button class="text-red-500" @click="deleteTask(task)">Löschen</button>
            </li>
        </ul>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            tasks: [],
            newTask: ""
        };
    },
    methods: {
        async fetchTasks() {
            const { data } = await axios.get('/todos');
            this.tasks = data.sort((a, b) => {
                // 1. nach done sortieren: false zuerst
                if (a.done !== b.done) {
                    return a.done - b.done; // false = 0, true = 1
                }

                // 2. nach id absteigend sortieren
                return b.id - a.id;
            });
        },
        async addTask() {
            const { data } = await axios.post('/todos', { name: this.newTask });
            var newTasks = this.tasks;
            newTasks.push(data);
            newTasks.sort((a, b) => {
                // 1. nach done sortieren: false zuerst
                if (a.done !== b.done) {
                    return a.done - b.done; // false = 0, true = 1
                }

                // 2. nach id absteigend sortieren
                return b.id - a.id;
            });
            this.tasks = newTasks;
            this.newTask = "";
        },
        async toggleTask(task) {
            await axios.put(`/todos/${task.id}`, { done: task.done });
        },
        async deleteTask(task) {
            await axios.delete(`/todos/${task.id}`);
            this.tasks = this.tasks.filter(function (t) {
                return t.id !== task.id;
            }).sort((a, b) => {
                // 1. nach done sortieren: false zuerst
                if (a.done !== b.done) {
                    return a.done - b.done; // false = 0, true = 1
                }

                // 2. nach id absteigend sortieren
                return b.id - a.id;
            });
        }
    },
    mounted() {
        this.fetchTasks();
    }
};

</script>