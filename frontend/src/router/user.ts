import { RouteRecordRaw } from "vue-router";

import Perfil from "@/views/user/Perfil.vue";
import ListManagement from "@/views/user/ListManagement.vue";

const userRoutes: Array<RouteRecordRaw> = [
    {
        path: '/user/perfil',
        name: 'UserPerfil',
        component:Perfil,
        meta: { requiresAuth: true }
    },
    {
        path: '/user/list',
        name: 'UserList',
        component:ListManagement,
        meta: { requiresAuth: true }
    }
]

export default userRoutes;