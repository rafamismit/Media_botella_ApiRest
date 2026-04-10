<template>
  <ion-app>
      <!-- Menu -->
      <ion-menu content-id="main-content" v-if="showMenuAndFooter">
          <ion-header>
              <ion-toolbar>
                  <ion-title>Menu</ion-title>
              </ion-toolbar>
          </ion-header>
          <ion-content class="ion-padding menu-content">
            <!-- Contenido del menu -->
            <ion-list class="ion-list-content">
                <ion-item button href="/admin" v-if="showRoleUser">
                    <ion-icon aria-hidden="true" :icon="settingsOutline"/>
                    <ion-label>Administrar</ion-label>
                </ion-item>
                <ion-item button href="/user/perfil">
                    <ion-icon aria-hidden="true" :icon="personOutline"/>
                    <ion-label>Mi Cuenta</ion-label>
                </ion-item>
                <ion-item lines="none" button href="/home">
                    <ion-icon aria-hidden="true" :icon="homeOutline"/>
                    <ion-label>Inicio</ion-label>
                </ion-item>
                <ion-item lines="none" button href="/cart/my-cart">
                    <ion-icon aria-hidden="true" :icon="cartOutline"/>
                    <ion-label>Mi Carrito</ion-label>
                </ion-item>
                <ion-item button href="/order/user-list">
                    <ion-icon aria-hidden="true" :icon="beerOutline"/>
                    <ion-label>Mis Pedidos</ion-label>
                </ion-item>
                <ion-item lines="none" button href="/shop/categories">
                    <ion-icon aria-hidden="true" :icon="listOutline"/>
                    <ion-label>Categorías</ion-label>
                </ion-item>
                <ion-item button href="/acerca-de">
                    <ion-icon aria-hidden="true" :icon="chatbubbleEllipsesOutline"/>
                    <ion-label>Acerca de Nosotros</ion-label>
                </ion-item>
                <ion-item button @click="logout">
                    <ion-icon aria-hidden="true" :icon="exitOutline"/>
                    <ion-label>Cerrar Sesión</ion-label>
                </ion-item>
            </ion-list>
          </ion-content>
      </ion-menu>

      <!-- Contenido -->
      <ion-page id="main-content">
          <ion-content class="ion-padding background">
              <ion-router-outlet />

              <ion-toast
                :is-open="showToast"
                :message="toastMessage"
                duration="2000"
                @did-dismiss="showToast = false">
              </ion-toast>
          </ion-content>

          <!-- INICIO FOOTER -->
        <ion-footer v-if="showMenuAndFooter">
            <ion-toolbar class="footer-toolbar">
              <ion-item lines="none" class="footer-item">
                  <ion-col size="3" class="footer-col">
                      <ion-buttons>
                        <ion-button href="/home" fill="clear">
                            <ion-icon
                            :icon="homeOutline"
                            :class="{'active-icon': isActiveRoute('/home'), 'inactive-icon': !isActiveRoute('/home')}"
                            class="footer-icon"
                            ></ion-icon>
                        </ion-button>
                      </ion-buttons>
                  </ion-col>
                  <ion-col size="3" class="footer-col">
                      <ion-buttons>
                        <ion-button href="/shop/search" fill="clear">
                            <ion-icon
                            :icon="searchOutline"
                            :class="{'active-icon': isActiveRoute('/shop/search'), 'inactive-icon': !isActiveRoute('/shop/search')}"
                            class="footer-icon"
                            ></ion-icon>
                        </ion-button>
                      </ion-buttons>
                  </ion-col>
                  <ion-col size="3" class="footer-col">
                      <ion-buttons>
                        <ion-button href="/cart/my-cart" fill="clear">
                            <ion-icon
                            :icon="cartOutline"
                            :class="{'active-icon': isActiveRoute('/cart/my-cart'), 'inactive-icon': !isActiveRoute('/cart/my-cart')}"
                            class="footer-icon"
                            ></ion-icon>
                        </ion-button>
                      </ion-buttons>
                  </ion-col>
                  <ion-col size="3" class="footer-col">
                      <ion-buttons>
                        <ion-button href="/order/user-list" fill="clear">
                            <ion-icon
                            :icon="giftOutline"
                            :class="{'active-icon': isActiveRoute('/order/user-list'), 'inactive-icon': !isActiveRoute('/order/user-list')}"
                            class="footer-icon"
                            ></ion-icon>
                        </ion-button>
                      </ion-buttons>
                  </ion-col>
                </ion-item>
            </ion-toolbar>
        </ion-footer>
        <!-- FIN FOOTER -->
      </ion-page>
  </ion-app>
</template>

<script setup lang="ts">
import { IonApp, IonRouterOutlet, IonContent, IonHeader, IonMenu, IonButton,
  IonPage, IonTitle, IonToolbar, IonItem, IonList, IonLabel, IonButtons,
  IonToast, IonIcon, IonCol, IonFooter
  } from '@ionic/vue';

import { homeOutline, settingsOutline, personOutline, cartOutline, beerOutline, 
  listOutline, bagOutline, callOutline, chatbubbleEllipsesOutline,  exitOutline, 
  searchOutline, giftOutline 
} from 'ionicons/icons';

import { useRouter, useRoute } from 'vue-router';
import AuthService from './services/AuthService';
import { User } from './interfaces/User';
import UserService from './services/UserService';
import { ref, computed, onMounted} from 'vue';
import { nextTick } from 'vue';

// Instancias
const authService = new AuthService();
const userService = new UserService();
const router = useRouter();
const route = useRoute(); 

// Mensajes toast
const showToast = ref(false);
const toastMessage = ref('');

const user =ref<User>({id: 0, name: '', email: '', password: '', phone: '', id_role: 0, created_at:''})

onMounted(() => {
  getRoleUser();
});

// Metodo para mostrar u ocultar el menu y footer
const showMenuAndFooter = computed(() => {
  return route.name !== 'Login' && route.name !== 'Register' && route.name !== 'Admin' 
  && route.name !== 'OrderDetail' && route.name !== 'OrderSales' && route.name !== 'ShopCategories'
  && route.name !== 'Terminos' && route.name !== 'Acerca' && route.name !== 'MisionVision';
});

// Metodo para mostrar u ocultar el item de Administrar, segun rol del usuario
const showRoleUser = computed(() => {
  return user.value.id_role !== 2;
});

// Metodo para ver la ruta activa, y cambiar de color el icono del footer
const isActiveRoute = (path: string) => route.path.startsWith(path)

const logout = async () => {

    const response = await authService.logout();

    if (response.message === 'success') {
      
      user.value = { id: 0, name: '', email: '', password: '', phone: '', id_role: 0, created_at:''};

      nextTick(() => {
            router.push({ name: 'Login' });
        });

    } else {

      toastMessage.value = 'Error al cerrar sesion';
      showToast.value = true;
    }
};

// Metodo para obtener el usuario logueado
const getRoleUser = async () => {

  user.value = await userService.getRoleUser();
}


</script>

<style scoped>

ion-toolbar {
  --background: #640b8d; 
  --color: white; 
}

.menu-content{
  --background: white;
}

ion-icon{
  margin-right: 15px;
}

.ion-list-content{
  --background: white;
}

ion-item{
  --background: white;
}

/*ESTILOS DEL FOOTER*/ 
.footer-toolbar{
    --background: white;
    box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.2);
}

.footer-item{
    --background: white;
    padding: 0;
}

.footer-icon {
  font-size: 29px;
}


.footer-col {
  display: flex;
  justify-content: center;
  align-items: center;
}

/**ESTILOS PARA CAMBIAR DE COLOR DEL ICONO DEL FOOTER */
.inactive-icon {
  color: gray; 
}

.active-icon {
  color: #640b8d; 
}
</style>
