import { createRouter, createWebHistory } from '@ionic/vue-router';
import { RouteRecordRaw } from 'vue-router';

// Rutas
import authRoutes from './auth';
import categoryRoutes from './category';
import supplierRoutes from './supplier';
import productRoutes from './product';
import inventoryRoutes from './inventory';
import shopRoutes from './shop';
import cartRoutes from './cart';
import orderRoutes from './order';
import userRoutes from './user';

// Vistas
import Admin from '@/views/Admin.vue';
import Home from '@/views/Home.vue';
import Terminos from '@/views/Terminos.vue';
import AcercaDe from '@/views/AcercaDe.vue';
import Vision from '@/views/Vision.vue';

const routes: Array<RouteRecordRaw> = [
  {
    path: '/',
    redirect: '/login',
  },
  {
    path: '/home',
    name: 'Home',
    component: Home,
    meta: { requiresAuth: true }
  },
  {
    path: '/admin',
    name: 'Admin',
    component: Admin,
    meta: { requiresAuth: true }
  },
  {
    path: '/terminos',
    name: 'Terminos',
    component: Terminos,
  },
  {
    path: '/acerca-de',
    name: 'Acerca',
    component: AcercaDe,
  },
  {
    path: '/vision-mision',
    name: 'MisionVision',
    component: Vision,
  },
  ...authRoutes,
  ...categoryRoutes,
  ...supplierRoutes,
  ...productRoutes,
  ...inventoryRoutes,
  ...shopRoutes,
  ...cartRoutes,
  ...orderRoutes,
  ...userRoutes,
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

// Condicional para proteger las rutas con Auth
// verifica que el token este guardado en localstorage 
// Y verifica si la ruta necesita Auth o no, asi condiciona mostrarla o no
router.beforeEach((to, from, next) => {
  const isAuthenticated = !!localStorage.getItem('auth_token'); 

  if (to.matched.some(record => record.meta.requiresAuth)) {
    
    if (!isAuthenticated) {
      next('/login');
    } else {
      next();
    }
  } else {
    
    next();
  }
});


export default router
