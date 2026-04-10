import { RouteRecordRaw } from "vue-router";

import List from "@/views/category/List.vue";
import Create from "@/views/category/Create.vue";
import Edit from "@/views/category/Edit.vue";

const categoryRoutes: Array<RouteRecordRaw> = [
    {
        path: '/category/index',
        name: 'CategoryIndex',
        component: List,
        meta: { requiresAuth: true }
    },
    {
        path: '/category/register',
        name: 'CategoryRegister',
        component: Create,
        meta: { requiresAuth: true }
    },
    {
        path: '/category/edit/:id',
        name: 'CategoryEdit',
        component: Edit,
        meta: { requiresAuth: true }
    }
];

export default categoryRoutes;